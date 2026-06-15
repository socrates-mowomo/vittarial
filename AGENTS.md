# AGENTS

## Project overview

This repository is a WordPress site with a custom theme and a custom Gutenberg block plugin.

- WordPress core lives in the repository root: `wp-admin/`, `wp-includes/`, and root PHP files.
- Custom theme: `wp-content/themes/mwm-author-mowomo`
- Custom Gutenberg plugin: `wp-content/plugins/mwm-blocks`

> Treat the WordPress core files as upstream/vendor code. Focus changes on the custom theme and plugin unless the task explicitly requires diagnosing or patching core behavior.

## Key entry points

- Theme bootstrap: `wp-content/themes/mwm-author-mowomo/functions.php`
- Theme configuration: `wp-content/themes/mwm-author-mowomo/theme.json`
- Theme documentation: `wp-content/themes/mwm-author-mowomo/README.md`
- Plugin bootstrap: `wp-content/plugins/mwm-blocks/mwm-blocks.php`
- Plugin render logic: `wp-content/plugins/mwm-blocks/includes/render-mwm.php`
- Block metadata: `wp-content/plugins/mwm-blocks/blocks/*/block.json`
- Block editor UI: `wp-content/plugins/mwm-blocks/assets/js/editor.js`

## Important conventions

- The project currently has no detectable `package.json` or `composer.json` build pipeline.
- Theme and plugin assets are served directly via `wp_enqueue_script()` / `wp_enqueue_style()` and `filemtime()` versioning.
- The custom theme supports WooCommerce and uses template parts under `template-parts/` and `woocommerce/`.
- The plugin registers dynamic server-side rendered Gutenberg blocks. Each block folder in `plugins/mwm-blocks/blocks/` maps to a `render_callback` in `mwm-blocks.php`.
- All custom blocks use the `mwm/` namespace and many are organized into custom block categories such as `Vittarial Home`, `Vittarial - Blog`, and `Vittarial Contacto`.
- The plugin adds a global `titleHighlight` block attribute for `mwm/*` blocks.
- ACF local field groups are loaded conditionally when ACF is active, and WooCommerce integration is loaded only when WooCommerce is active.

## Development guidance

- When implementing or extending theme functionality, prefer `wp-content/themes/mwm-author-mowomo/`.
- When adding or updating custom Gutenberg blocks, prefer `wp-content/plugins/mwm-blocks/`.
- Keep translations scoped to the proper text domains:
  - Theme: `mwm-author-mowomo`
  - Plugin: `mwm-blocks`
- Do not assume a JS build system exists: existing JS is plain script files and editor JS is loaded directly.

## What agents should know first

- This repo is not a modern JS app; it is a WordPress PHP theme/plugin project.
- Primary customization area is the `mwm` theme and `mwm-blocks` plugin.
- Existing docs are in `wp-content/themes/mwm-author-mowomo/README.md`.
- Avoid changes to `wp-admin/`, `wp-includes/`, and other core directories unless the task explicitly involves WordPress core.

## Suggested next customizations

- Create a focused skill for custom Gutenberg block development in `wp-content/plugins/mwm-blocks/`.
- Create a focused skill for WooCommerce theme layout and template part conventions in `wp-content/themes/mwm-author-mowomo/`.
