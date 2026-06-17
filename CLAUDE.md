# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

WordPress site for Vittarial (integrative medicine / nutrition clinic). WordPress core lives at the repo root — treat `wp-admin/`, `wp-includes/`, and root PHP files as vendor code. All custom work is in:

- **Theme:** `wp-content/themes/mwm-author-mowomo/`
- **Block plugin:** `wp-content/plugins/mwm-blocks/`

## Development Commands

There is no build pipeline — no `package.json`, no `composer.json`, no webpack or SASS compiler. Assets are plain CSS/JS files served directly with `filemtime()` versioning.

**WP-CLI** (via Local by Flywheel shell or system PATH):
```bash
wp cache flush                        # clear object cache after theme/plugin changes
wp rewrite flush                      # flush rewrite rules (after CPT/taxonomy changes)
wp cron event run --due-now           # run scheduled tasks
wp plugin list                        # verify active plugins
```

**PHP syntax check** (before committing PHP changes):
```bash
php -l wp-content/themes/mwm-author-mowomo/functions.php
php -l wp-content/plugins/mwm-blocks/mwm-blocks.php
php -l wp-content/plugins/mwm-blocks/includes/render-mwm.php
```

There is no test suite and no linter configuration.

## Architecture

### Theme (`mwm-author-mowomo`)

| Entry point | Purpose |
| --- | --- |
| `functions.php` | Bootstrap: theme support, asset enqueuing, menus, includes, category meta, `[pattern]` shortcode |
| `theme.json` | Design tokens: color palette, font sizes, typography for the block editor |
| `include/cpt-equipo.php` | Registers CPT `team` + ACF local field groups (loaded only when ACF is active) |
| `include/acf-product-fields.php` | ACF local field groups for WooCommerce products |
| `include/woocommerce.php` | Removes native WooCommerce hooks on single-product pages; replaces them with `template-parts/woocommerce/` partials |
| `include/woocommerce-product-tabs.php` | Custom "Pestañas" data panel in the product editor + frontend tab render |
| `template-parts/` | Reusable PHP partials (blog cards, team cards, WooCommerce product layout) |
| `assets/css/blocks-mwm.css` | **Block styles live here, not in the plugin** — both front-end and editor load this file |

**Category meta fields** (`vittarial_cat_*`): hero image, rich title/description, quote, and shortcode — stored as term meta on the `category` taxonomy.

**`[pattern id="123"]` shortcode**: renders a `wp_block` reusable pattern by ID, with `wp_cache_get/set` caching in the `mwm` group.

### Plugin (`mwm-blocks`)

39 server-side rendered Gutenberg blocks, all in the `mwm/` namespace, organized into 6 block categories (`mwm`, `vittarial-categorias`, `vittarial-contacto`, `vittarial-quienes-somos`, `vittarial-blog`, `vittarial-comunidad`).

**Block registration flow:**
1. `mwm-blocks.php` holds `$block_folders` (folder list) and `$render_callbacks` (name → PHP function map).
2. On `init`, each folder's `block.json` is read; if a matching callback exists, `register_block_type()` is called with it.
3. `editor.js` re-registers each block client-side using `registerBlockType` with `ServerSideRender` for preview and `save: null`.

**Three files must stay in sync when adding or modifying a block:**
- `blocks/<name>/block.json` — attribute definitions and block metadata
- `includes/render-mwm.php` — `mwm_render_*()` PHP function generating the HTML
- `assets/js/editor.js` — `controlsForBlock()` branch adding inspector controls

**Global attribute:** All `mwm/*` blocks receive `titleHighlight` automatically via `register_block_type_args`. If set, it appends a `<span>` to the first heading in the rendered HTML.

**Two blocks with render callbacks but no `block.json`** (not registered, editor UI present but non-functional):
- `mwm/faq` — needs `blocks/mwm-faq/block.json` to become active
- `mwm/planes` — needs `blocks/mwm-planes/block.json` to become active

**Core block extensions** (`assets/js/extend-blocks.js`): adds `enableExtraColor` / `extraColorText` attributes to `core/heading`, `core/paragraph`, `core/list`, `core/quote`, and registers the `mwm-blocks/text-emphasis` RichText format.

### Key Conventions

- **Text domains:** `mwm-author-mowomo` (theme), `mwm-blocks` (plugin) — do not mix.
- **Conditional loading:** WooCommerce and ACF includes are guarded with `class_exists()`. Do not assume either is active.
- **Asset versioning:** always use `filemtime( get_template_directory() . '/assets/...' )` — never hardcode versions.
- **Block CSS:** add styles to `wp-content/themes/mwm-author-mowomo/assets/css/blocks-mwm.css`. The plugin has no CSS of its own.
- **JS style:** editor JS is plain ES5 (no JSX, no imports, no arrow functions) loaded directly by WordPress. Do not introduce a build step without updating the enqueue logic.
- **Escaping:** use `esc_html()`, `esc_url()`, `wp_kses_post()` in render callbacks. Existing code follows WordPress coding standards throughout.

### Adding a New Block

1. Create `plugins/mwm-blocks/blocks/mwm-<name>/block.json` (use `apiVersion: 3`, declare all attributes).
2. Add folder name to `$block_folders` in `mwm-blocks.php`.
3. Add `'mwm/<name>' => 'mwm_render_<name>'` to `$render_callbacks` in `mwm-blocks.php`.
4. Add `function mwm_render_<name>( $attrs, $content ) {}` to `includes/render-mwm.php`.
5. Add an `editor.js` branch in `controlsForBlock()` for inspector controls.
6. Add styles to `themes/mwm-author-mowomo/assets/css/blocks-mwm.css`.
