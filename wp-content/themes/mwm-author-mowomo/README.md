# Vittarial WordPress Theme + Gutenberg Blocks

Documentación técnica del tema personalizado `mwm vittarial` y del plugin companion `mwm Blocks`.

Este documento está pensado para mantenimiento futuro: explica la arquitectura del tema, el registro de assets, la integración con WooCommerce/ACF y el catálogo de bloques nativos de Gutenberg que componen las páginas del proyecto.

## Visión General

| Elemento | Valor |
| --- | --- |
| Tema | `mwm vittarial` |
| Carpeta | `themes/mwm-author-mowomo` |
| Descripción | Tema base para proyectos mwm. Bloques dinámicos Gutenberg. |
| Versión | `1.0.0` |
| Autor | `mowomo` |
| Text domain | `mwm-author-mowomo` |
| Plugin de bloques | `plugins/mwm-blocks` |
| Text domain plugin | `mwm-blocks` |

El tema define la capa visual y funcional principal del sitio Vittarial: plantillas PHP clásicas, soporte para Gutenberg, estilos compartidos entre editor y front-end, integración con WooCommerce, campos ACF locales y piezas reutilizables en `template-parts`.

El plugin `mwm-blocks` aporta los bloques Gutenberg dinámicos. Cada bloque se registra desde `block.json`, se renderiza en servidor mediante `render_callback` y se edita con una UI ES5 en `assets/js/editor.js` usando `ServerSideRender` para previsualizar el HTML final dentro del editor.

## Arquitectura Del Tema

### Estructura Principal

| Ruta | Propósito |
| --- | --- |
| `style.css` | Cabecera del tema: nombre, descripción, versión, autor y text domain. |
| `functions.php` | Bootstrap del tema: soportes, assets, menús, includes, campos de categorías y shortcode de patrones. |
| `theme.json` | Paleta, tamaños tipográficos y metadatos de diseño para el editor de bloques. |
| `header.php` / `footer.php` | Estructura global de cabecera, navegación y pie. |
| `index.php` | Plantilla base del blog/listados. |
| `single.php` | Plantilla de entrada individual, con índice de contenidos generado desde headings. |
| `page.php` / `page-text.php` | Plantillas de páginas. |
| `category.php` | Plantilla de categorías del blog, apoyada por campos extra de term meta. |
| `single-team.php` | Plantilla del CPT `team`. |
| `404.php` | Página de error. |
| `searchform.php` | Formulario de búsqueda personalizado. |

### Template Parts

Los parciales viven en `template-parts` y centralizan tarjetas o secciones reutilizables.

| Ruta | Uso |
| --- | --- |
| `template-parts/mwm-card-blog.php` | Tarjeta de post para listados/blog. |
| `template-parts/mwm-card-featured.php` | Tarjeta destacada de post. |
| `template-parts/mwm-card-team.php` | Tarjeta del CPT `team`, usada también por el bloque `mwm/equipo`. |
| `template-parts/mwm-product-hero.php` | Hero de producto. |
| `template-parts/mwm-product-related.php` | Productos relacionados. |
| `template-parts/woocommerce/single-product-breadcrumbs.php` | Breadcrumbs personalizados de producto. |
| `template-parts/woocommerce/single-product-gallery.php` | Galería del producto. |
| `template-parts/woocommerce/single-product-summary.php` | Resumen del producto. |
| `template-parts/woocommerce/single-product-tabs.php` | Render de pestañas de producto. |
| `template-parts/woocommerce/single-product-related.php` | Productos relacionados en ficha. |

### WooCommerce

El tema declara soporte para WooCommerce con:

```php
add_theme_support( 'woocommerce' );
```

Las plantillas principales están en:

| Ruta | Propósito |
| --- | --- |
| `woocommerce/single-product.php` | Wrapper de ficha de producto. |
| `woocommerce/archive-product.php` | Archivo/listado de productos. |
| `woocommerce/content-single-product.php` | Contenido de ficha individual. |

La personalización del layout se concentra en `include/woocommerce.php`. En páginas de producto se retiran los hooks nativos de WooCommerce y se sustituyen por template parts del tema:

```php
add_action( 'mwm_wc_single_product_breadcrumbs', 'mwm_wc_single_product_render_breadcrumbs', 10 );
add_action( 'woocommerce_before_single_product_summary', 'mwm_wc_single_product_render_gallery', 10 );
add_action( 'woocommerce_single_product_summary', 'mwm_wc_single_product_render_summary', 10 );
add_action( 'woocommerce_after_single_product_summary', 'mwm_wc_single_product_render_tabs', 10 );
add_action( 'woocommerce_after_single_product', 'mwm_wc_single_product_render_related', 10 );
```

También se restaura la generación de JSON-LD de WooCommerce después del summary personalizado.

### Assets Del Tema

Los assets se encolan desde `functions.php` con versionado por `filemtime()` cuando el archivo existe.

| Handle | Archivo | Contexto | Dependencias |
| --- | --- | --- | --- |
| `mwm-blocks-front` | `assets/css/blocks-mwm.css` | Front-end | Ninguna |
| `mwm-layout-header` | `assets/css/layout-header.css` | Front-end | `mwm-blocks-front` |
| `mwm-fonts` | `assets/fonts/font.css` | Front-end/editor | Ninguna |
| `mwm-swiper` | `assets/js/swiper/swiper-bundle.min.css` | Front-end | Ninguna |
| `mwm-swiper` | `assets/js/swiper/swiper-bundle.min.js` | Front-end | Ninguna |
| `mwm-site-navigation` | `assets/js/site-navigation.js` | Front-end | Ninguna |
| `mwm-theme-script` | `assets/js/script.js` | Front-end | `jquery`, `mwm-swiper` |
| `mwm-editor-blocks` | `assets/css/blocks-mwm.css` | Editor | Ninguna |
| `mwm-editor-layout-header` | `assets/css/layout-header.css` | Editor | `mwm-editor-blocks` |
| `mwm-editor-fonts` | `assets/fonts/font.css` | Editor | Ninguna |
| `mwm-editor-overrides` | `assets/css/editor-overrides.css` | Editor | `mwm-editor-blocks` |

Los mismos estilos se registran como editor styles mediante `add_editor_style()` para acercar la edición Gutenberg al resultado del front-end.

### Menús

El tema registra las siguientes ubicaciones:

| Location | Descripción |
| --- | --- |
| `primary` | Menú principal. También lo usa el bloque `mwm/breadcrumbs`. |
| `footer-informacion` | Footer - Información. |
| `footer-servicios` | Footer - Servicios. |
| `footer-cuenta` | Footer - Mi cuenta. |
| `footer-legal` | Footer - Legal. |

### CPT Y ACF

| Archivo | Función |
| --- | --- |
| `include/cpt-equipo.php` | Registra el CPT `team` y grupos de campos ACF locales para el equipo. |
| `include/acf-product-fields.php` | Registra campos ACF locales para productos. |

Los grupos ACF se cargan con `acf/init` y comprueban la existencia de `acf_add_local_field_group`, por lo que ACF debe estar activo para disponer de esos campos.

### Campos Extra De Categorías

`functions.php` añade term meta a la taxonomía `category`:

| Meta key | Uso |
| --- | --- |
| `vittarial_cat_hero_image_id` | Imagen de cabecera de categoría. |
| `vittarial_cat_title_wysiwyg` | Título enriquecido. |
| `vittarial_cat_title_emphasis` | Texto destacado dentro del título. |
| `vittarial_cat_desc_wysiwyg` | Descripción enriquecida. |
| `vittarial_cat_quote` | Cita o texto destacado. |
| `vittarial_cat_shortcode` | Shortcode asociado a la categoría. |

Se gestionan con los hooks `category_add_form_fields`, `category_edit_form_fields`, `created_category` y `edited_category`. En admin se encola `assets/js/admin-category-fields.js` y se usa `wp_enqueue_media()` para seleccionar imágenes.

### Shortcode De Patrones

El shortcode `[pattern id="123"]` renderiza un patrón reutilizable (`post_type: wp_block`) por ID.

```text
[pattern id="123"]
```

Internamente usa `do_blocks()`, permite shortcodes dentro del patrón con `do_shortcode()` y cachea la salida mediante `wp_cache_get()` / `wp_cache_set()` en el grupo `mwm`.

## Arquitectura Del Plugin De Bloques

| Archivo | Propósito |
| --- | --- |
| `plugins/mwm-blocks/mwm-blocks.php` | Bootstrap del plugin, categorías de bloques, mapa de render callbacks, registro de bloques y assets del editor. |
| `plugins/mwm-blocks/includes/render-mwm.php` | Funciones `mwm_render_*` que generan el HTML dinámico de cada bloque. |
| `plugins/mwm-blocks/assets/js/editor.js` | Registro JS de los bloques, controles del inspector y previsualización con `ServerSideRender`. |
| `plugins/mwm-blocks/assets/js/extend-blocks.js` | Extensión de bloques core con formato de énfasis y color/clase extra. |
| `plugins/mwm-blocks/blocks/*/block.json` | Metadata de cada bloque: nombre, título, categoría, atributos y supports. |
| `plugins/mwm-blocks/templates/blocks/comunidad-director.tpl.php` | Plantilla PHP específica para `mwm/comunidad-director`. |

### Categorías Gutenberg

El plugin añade categorías propias mediante `block_categories_all`:

| Slug | Título |
| --- | --- |
| `mwm` | Vittarial Home |
| `vittarial-categorias` | Vittarial - Categorías |
| `vittarial-contacto` | Vittarial Contacto |
| `vittarial-quienes-somos` | Vittarial Quiénes somos |
| `vittarial-blog` | Vittarial - Blog |
| `vittarial-comunidad` | Vittarial - Comunidad |

### Registro Y Renderizado

El flujo de registro es:

1. `mwm-blocks.php` define `$render_callbacks`, un mapa entre nombres `mwm/*` y funciones `mwm_render_*`.
2. En `init`, recorre `$block_folders`.
3. Si existe `blocks/<folder>/block.json`, lee su `name`.
4. Si el `name` tiene callback asociado, llama a `register_block_type( dirname( $block_json ), [ 'render_callback' => ... ] )`.
5. En el editor, `editor.js` vuelve a registrar los bloques con `registerBlockType`, renderiza controles en `InspectorControls` y devuelve `save: null`.

Ejemplo simplificado:

```php
register_block_type(
	dirname( $block_json ),
	array(
		'render_callback' => 'mwm_render_hero',
	)
);
```

Todos los bloques declarados en `block.json` usan `apiVersion: 3` y soportan alineación `wide` y `full`.

## Instalación Y Uso

### Requisitos

| Dependencia | Obligatoria | Uso |
| --- | --- | --- |
| WordPress con Gutenberg | Sí | Editor de bloques, registro de bloques y render dinámico. |
| PHP compatible con WordPress activo | Sí | Tema, plugin y render callbacks. |
| WooCommerce | Recomendado/según sitio | Plantillas y layout personalizado de producto. |
| Advanced Custom Fields | Recomendado/según sitio | Campos locales para equipo y productos. |
| Contact Form 7 | Según uso | Bloque `mwm/contacto-cf7`. |
| jQuery | Core WordPress | Dependencia de `mwm-theme-script` y scripts admin. |
| Swiper.js | Incluido en el tema | Carruseles de tests, servicios y testimonios. |

### Activación

1. Copiar o mantener el tema en `wp-content/themes/mwm-author-mowomo`.
2. Copiar o mantener el plugin en `wp-content/plugins/mwm-blocks`.
3. Activar el tema `mwm vittarial` desde Apariencia > Temas.
4. Activar el plugin `mwm Blocks` desde Plugins.
5. Activar WooCommerce si se usan productos.
6. Activar ACF si se necesitan los campos locales.
7. Activar Contact Form 7 si se usa el bloque de contacto.

### Build De Assets

No hay `package.json`, `composer.json` ni pipeline `@wordpress/scripts` detectado en el tema o el plugin.

Los assets actuales se sirven directamente:

| Tipo | Ubicación |
| --- | --- |
| CSS tema/bloques | `themes/mwm-author-mowomo/assets/css` |
| Fuentes | `themes/mwm-author-mowomo/assets/fonts` |
| JS tema | `themes/mwm-author-mowomo/assets/js` |
| Swiper vendorizado | `themes/mwm-author-mowomo/assets/js/swiper` |
| JS editor de bloques | `plugins/mwm-blocks/assets/js` |
| Definiciones de bloques | `plugins/mwm-blocks/blocks/*/block.json` |

Si en el futuro se añade un build, habrá que documentar aquí los comandos `npm install`, `npm run build` o equivalentes. En el estado actual no hay pasos de compilación.

### Crear O Modificar Un Bloque

Para añadir un bloque nuevo al sistema actual:

1. Crear `plugins/mwm-blocks/blocks/mwm-mi-bloque/block.json`.
2. Añadir el folder a `$block_folders` en `plugins/mwm-blocks/mwm-blocks.php`.
3. Añadir el callback al array `$render_callbacks`.
4. Crear `mwm_render_mi_bloque()` en `plugins/mwm-blocks/includes/render-mwm.php`.
5. Añadir la UI de edición en `controlsForBlock()` dentro de `plugins/mwm-blocks/assets/js/editor.js`.
6. Añadir estilos en `themes/mwm-author-mowomo/assets/css/blocks-mwm.css`.

## Catálogo De Bloques Personalizados

### Resumen

| Bloque | Categoría | Función |
| --- | --- | --- |
| `mwm/hero` | `mwm` | Hero principal con imagen, textos y dos CTAs. |
| `mwm/breadcrumbs` | `mwm` | Migas basadas en la jerarquía del menú principal. |
| `mwm/propuesta-valor` | `mwm` | Tres pilares/tarjetas de propuesta de valor con CTA. |
| `mwm/logros` | `mwm` | Sección de credibilidad con estadísticas e imagen. |
| `mwm/tests` | `mwm` | Carrusel Swiper de tests o servicios diagnósticos. |
| `mwm/confianza` | `mwm` | Tarjetas de confianza y features inferiores. |
| `mwm/proceso` | `mwm` | Pasos del proceso de trabajo con CTA. |
| `mwm/trabajamos-contigo` | `vittarial-categorias` | Variante de proceso para páginas de categorías. |
| `mwm/testimonio` | `mwm` | Carrusel Swiper de testimonios con secciones internas. |
| `mwm/plan-estrella` | `mwm` | Plan destacado con precio, imagen y CTAs. |
| `mwm/servicios` | `mwm` | Carrusel Swiper de servicios/sueroterapias. |
| `mwm/refuerzo-suero` | `mwm` | Bloque imagen + texto para orientar sobre sueroterapia. |
| `mwm/comunidad` | `mwm` | Suscripción comunidad con planes mensual/anual. |
| `mwm/prefooter` | `mwm` | CTA final con imagen, feature y dos botones. |
| `mwm/cta-2` | `mwm` | CTA simple con imagen, texto y dos botones. |
| `mwm/informacion-comunidad-cta` | `vittarial-comunidad` | Hero CTA con bloque informativo de comunidad. |
| `mwm/contacto-cf7` | `vittarial-contacto` | Sección con formulario Contact Form 7. |
| `mwm/te-atendemos` | `vittarial-contacto` | Tarjetas de vías de contacto. |
| `mwm/hero-informacion` | `vittarial-quienes-somos` | Hero centrado para páginas informativas. |
| `mwm/nuestra-mision` | `vittarial-quienes-somos` | Dos columnas con acordeón de valores e imagen. |
| `mwm/equipo` | `vittarial-quienes-somos` | Grid de equipo desde CPT `team` o fallback manual. |
| `mwm/origen` | `vittarial-quienes-somos` | Historia/origen con hero, cita, columnas y bullets. |
| `mwm/servicios-destacados` | `vittarial-quienes-somos` | Grid 2x2 de servicios sobre fondo oscuro. |
| `mwm/faq-qs` | `vittarial-quienes-somos` | FAQ con subtítulo y CTA de contacto. |
| `mwm/faqs-categorias` | `vittarial-categorias` | FAQ para páginas de categorías. |
| `mwm/indicaciones-beneficios` | `vittarial-categorias` | Indicaciones, beneficios y CTA. |
| `mwm/imagen-texto` | `vittarial-categorias` | Bloque dos columnas con opción de invertir layout. |
| `mwm/ayudanos-a-mejorar` | `vittarial-categorias` | Intro con CTA y lista de áreas. |
| `mwm/hero-blog` | `vittarial-blog` | Hero de blog con imagen. |
| `mwm/categorias-blog` | `vittarial-blog` | Grid de categorías con imagen y enlace. |
| `mwm/comunidad-director` | `vittarial-comunidad` | Presentación del director de la comunidad. |
| `mwm/comunidad-propuesta` | `vittarial-comunidad` | Propuesta de valor de comunidad con tarjetas. |
| `mwm/comunidad-plan-mensual` | `vittarial-comunidad` | Plan mensual con recursos e imagen. |
| `mwm/refuerzo-sueroterapias` | `mwm` | Variante de recursos/refuerzo para sueroterapias. |
| `mwm/post-featured` | `vittarial-blog` | Último post por especialidades fijas. |
| `mwm/beneficios-categorias` | `vittarial-categorias` | Intro enriquecida de categorías. |
| `mwm/hero-comunidad` | `vittarial-comunidad` | Hero específico de comunidad. |
| `mwm/cards-comunidad` | `vittarial-comunidad` | Cuatro tarjetas de beneficios de comunidad. |

### Fichas De Bloques

#### `mwm/hero`

Hero principal con imagen, título, subtítulo opcional, descripción y dos botones.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título principal. |
| `subtitle` | `string` | Texto secundario opcional. |
| `description` | `string` | Cuerpo descriptivo. |
| `cta1Text`, `cta1Url` | `string` | CTA primario. |
| `cta2Text`, `cta2Url` | `string` | CTA secundario. |
| `imageUrl` | `string` | Imagen del hero. |

Variaciones: no declara `variations`.

#### `mwm/breadcrumbs`

Renderiza breadcrumbs a partir de la ubicación de menú `primary`. Solo muestra la ruta si la página actual es subelemento dentro del menú.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| - | - | No declara atributos. |

Variaciones: no declara `variations`.

#### `mwm/propuesta-valor`

Sección de propuesta de valor con título, CTA y tarjetas.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título de la sección. |
| `ctaText`, `ctaUrl` | `string` | Enlace principal. |
| `items` | `array` | Tarjetas con contenido e imagen de fondo, gestionadas desde el editor. |

Variaciones: no declara `variations`.

#### `mwm/logros`

Bloque de credibilidad con imagen ancha y estadísticas.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `description` | `string` | Descripción introductoria. |
| `imageUrl` | `string` | Imagen principal. |
| `stats` | `array` | Estadísticas o logros. |

Variaciones: no declara `variations`.

#### `mwm/tests`

Carrusel Swiper de tests funcionales o servicios diagnósticos.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título de sección. |
| `subtitle` | `string` | Texto introductorio. |
| `items` | `array` | Tarjetas con categoría, nombre, descripción, precio, imagen, CTA, tags y estrellas. |
| `helpText` | `string` | Texto inferior de ayuda. |
| `helpCtaText`, `helpCtaUrl` | `string` | CTA inferior. |

Variaciones: no declara `variations`.

#### `mwm/confianza`

Sección "Por qué confiar" con tarjetas superiores y un bloque inferior de features.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título principal. |
| `subtitle` | `string` | Subtítulo. |
| `cards` | `array` | Tarjetas de valores/confianza. |
| `bottomTitle` | `string` | Título del bloque inferior. |
| `bottomSubtitle` | `string` | Subtítulo del bloque inferior. |
| `features` | `array` | Lista de features. |

Variaciones: no declara `variations`.

#### `mwm/proceso`

Proceso paso a paso con CTA final.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título de la sección. |
| `steps` | `array` | Pasos del proceso. |
| `ctaText`, `ctaUrl` | `string` | CTA final. |

Variaciones: no declara `variations`.

#### `mwm/trabajamos-contigo`

Proceso adaptado a páginas de categorías.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `eyebrow` | `string` | Texto superior pequeño. |
| `title` | `string` | Título. |
| `steps` | `array` | Pasos del proceso. |

Variaciones: no declara `variations`.

#### `mwm/testimonio`

Carrusel Swiper de testimonios con imagen, nombre, énfasis y secciones internas como problema/solución.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `subtitle` | `string` | Subtítulo. |
| `cards` | `array` | Testimonios con `imageId`, `imageUrl`, `name`, `emphasis` y `sections`. |

Variaciones: no declara `variations`.

#### `mwm/plan-estrella`

Plan destacado con badge, bloques de contenido, precio, imagen y CTAs.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `badge` | `string` | Etiqueta superior. |
| `title` | `string` | Título. |
| `includesTitle`, `includesText` | `string` | Bloque de inclusiones. |
| `idealTitle`, `idealText` | `string` | Bloque de perfil ideal. |
| `imageUrl` | `string` | Imagen. |
| `price` | `string` | Precio mostrado. |
| `ctaText`, `ctaUrl` | `string` | CTA principal. |
| `altCtaLabel`, `altCtaText`, `altCtaUrl` | `string` | CTA alternativo. |

Variaciones: no declara `variations`.

#### `mwm/servicios`

Carrusel Swiper de servicios o sueroterapias.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `subtitle` | `string` | Subtítulo. |
| `items` | `array` | Tarjetas con imagen, precio, estrellas, duración, sesiones, tags y CTA. |

Variaciones: no declara `variations`.

#### `mwm/refuerzo-suero`

Bloque imagen + texto para orientar al usuario hacia una sueroterapia adecuada.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `imageUrl` | `string` | Imagen lateral. |
| `title` | `string` | Título. |
| `description` | `string` | Descripción. |
| `features` | `array` | Beneficios/lista de apoyo. |
| `cta1Text`, `cta1Url` | `string` | CTA primario. |
| `cta2Text`, `cta2Url` | `string` | CTA secundario. |

Variaciones: no declara `variations`.

#### `mwm/comunidad`

Bloque de suscripción a comunidad, con tarjetas, perks y dos modalidades de precio.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `subtitle` | `string` | Subtítulo. |
| `cards` | `array` | Tarjetas de servicios/beneficios. |
| `price`, `billingLabel`, `billingNote` | `string` | Información del plan mensual. |
| `perks` | `array` | Ventajas del plan mensual. |
| `ctaText`, `ctaUrl`, `altCtaText`, `altCtaUrl` | `string` | CTAs del plan mensual. |
| `annualPrice`, `annualBillingLabel`, `annualBillingNote` | `string` | Información del plan anual. |
| `annualPerks` | `array` | Ventajas del plan anual. |
| `annualCtaText`, `annualCtaUrl`, `annualAltCtaText`, `annualAltCtaUrl` | `string` | CTAs del plan anual. |

Variaciones: no declara `variations`.

#### `mwm/prefooter`

CTA de cierre con imagen de fondo, texto, feature chip y dos botones.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `imageUrl` | `string` | Imagen de fondo. |
| `title` | `string` | Título. |
| `description` | `string` | Descripción. |
| `featureText` | `string` | Texto destacado. |
| `cta1Text`, `cta1Url` | `string` | CTA principal. |
| `cta2Text`, `cta2Url` | `string` | CTA secundario. |

Variaciones: no declara `variations`.

#### `mwm/cta-2`

CTA compacto con imagen, título, descripción y dos botones.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `imageUrl` | `string` | Imagen. |
| `title` | `string` | Título. |
| `description` | `string` | Descripción. |
| `ctaText`, `ctaUrl` | `string` | CTA principal. |
| `cta2Text`, `cta2Url` | `string` | CTA secundario. |

Variaciones: no declara `variations`.

#### `mwm/informacion-comunidad-cta`

Hero CTA para comunidad con bloque informativo/avisos.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `imageUrl` | `string` | Imagen de fondo. |
| `title` | `string` | Título. |
| `description` | `string` | Descripción. |
| `ctaText`, `ctaUrl` | `string` | CTA. |
| `infoTitle`, `infoTitleHighlight`, `infoTitleSuffix` | `string` | Título enriquecido del bloque informativo. |
| `infoIntro` | `string` | Introducción. |
| `items` | `array` | Lista de avisos o contenidos informativos. |

Variaciones: no declara `variations`.

#### `mwm/contacto-cf7`

Sección de contacto con formulario Contact Form 7.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `subtitle` | `string` | Subtítulo. |
| `formTitle` | `string` | Título del panel del formulario. |
| `formId` | `string` | ID numérico del formulario Contact Form 7. |
| `legalText` | `string` | Texto legal inferior. |

Variaciones: no declara `variations`.

#### `mwm/te-atendemos`

Cuatro tarjetas oscuras para vías de contacto.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título opcional. |
| `cards` | `array` | Tarjetas de teléfono, email, formulario, consulta u otros canales. |

Variaciones: no declara `variations`.

#### `mwm/hero-informacion`

Hero centrado para páginas de información/quiénes somos.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `description` | `string` | Descripción. |
| `ctaText`, `ctaUrl` | `string` | CTA. |
| `imageUrl` | `string` | Imagen panorámica. |

Variaciones: no declara `variations`.

#### `mwm/nuestra-mision`

Sección de dos columnas con texto, acordeón/lista de valores e imagen.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `description` | `string` | Descripción. |
| `imageUrl` | `string` | Imagen. |
| `items` | `array` | Elementos de acordeón o valores. |

Variaciones: no declara `variations`.

#### `mwm/equipo`

Grid de miembros del equipo. El render prioriza el CPT `team`; si no hay posts, usa el array manual `members`.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `sectionTitle` | `string` | Título de sección. |
| `sectionDesc` | `string` | Descripción. |
| `members` | `array` | Fallback manual de miembros: foto, nombre, cargo, especialidad y descripción. |

Variaciones: no declara `variations`.

#### `mwm/origen`

Sección narrativa sobre el origen de Vittarial.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `sectionTitle` | `string` | Título de sección. |
| `heroImageUrl` | `string` | Imagen hero. |
| `storyText` | `string` | Texto narrativo principal. |
| `storyQuote` | `string` | Cita destacada. |
| `imageUrl` | `string` | Imagen secundaria. |
| `text1`, `text2` | `string` | Textos de apoyo. |
| `bullets` | `array` | Lista de puntos. |
| `linkText`, `linkUrl` | `string` | Enlace externo o relacionado. |

Variaciones: no declara `variations`.

#### `mwm/servicios-destacados`

Grid 2x2 de servicios sobre fondo oscuro.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `sectionTitle` | `string` | Título de sección. |
| `sectionDesc` | `string` | Descripción. |
| `services` | `array` | Servicios con imagen, descripción, bullets y CTA. |

Variaciones: no declara `variations`.

#### `mwm/faq-qs`

Acordeón de preguntas frecuentes para la página de quiénes somos.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `subtitle` | `string` | Subtítulo. |
| `items` | `array` | Preguntas y respuestas. |
| `moreText` | `string` | Texto previo al CTA. |
| `ctaText`, `ctaUrl` | `string` | CTA de contacto. |

Variaciones: no declara `variations`.

#### `mwm/faqs-categorias`

Acordeón de preguntas frecuentes para categorías.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `items` | `array` | Preguntas y respuestas. |
| `moreText` | `string` | Texto previo al CTA. |
| `ctaText`, `ctaUrl` | `string` | CTA de contacto. |

Variaciones: no declara `variations`.

#### `mwm/indicaciones-beneficios`

Sección de indicaciones y beneficios, con CTA.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `indicadaTitle`, `indicadaText` | `string` | Bloque de indicaciones. |
| `beneficiosTitle`, `beneficiosText` | `string` | Bloque de beneficios. |
| `ctaText`, `ctaUrl` | `string` | CTA. |

Variaciones: no declara `variations`.

#### `mwm/imagen-texto`

Bloque de dos columnas con imagen y contenido.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `eyebrow` | `string` | Texto superior. |
| `title` | `string` | Título. |
| `text` | `string` | Cuerpo. |
| `imageUrl`, `imageAlt` | `string` | Imagen y texto alternativo. |
| `ctaText`, `ctaUrl` | `string` | CTA. |
| `reverse` | `boolean` | Invierte el orden visual de columnas. |

Variaciones: no declara `variations`.

#### `mwm/ayudanos-a-mejorar`

Bloque de introducción con CTA y lista de áreas en las que la clínica ayuda.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `introText` | `string` | Texto introductorio. |
| `ctaText`, `ctaUrl` | `string` | CTA. |
| `items` | `array` | Áreas o problemas tratados. |

Variaciones: no declara `variations`.

#### `mwm/hero-blog`

Hero de la sección blog.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `description` | `string` | Descripción. |
| `imageUrl` | `string` | Imagen. |

Variaciones: no declara `variations`.

#### `mwm/categorias-blog`

Grid de categorías del blog con tarjetas visuales.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `items` | `array` | Categorías/tarjetas con imagen y enlace. |

Variaciones: no declara `variations`.

#### `mwm/comunidad-director`

Presentación del director de la comunidad. Usa una plantilla PHP dedicada en `templates/blocks/comunidad-director.tpl.php`.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `description` | `string` | Descripción larga. |
| `imageUrl` | `string` | Foto. |
| `personName` | `string` | Nombre. |
| `personBio` | `string` | Biografía/resumen. |

Variaciones: no declara `variations`.

#### `mwm/comunidad-propuesta`

Propuesta de valor de comunidad con grid de contenidos.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `description` | `string` | Descripción. |
| `items` | `array` | Tarjetas de contenido. |

Variaciones: no declara `variations`.

#### `mwm/comunidad-plan-mensual`

Sección oscura con lista de recursos del plan mensual e imagen.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `description` | `string` | Descripción. |
| `features` | `array` | Recursos o beneficios. |
| `bottomText` | `string` | Texto de cierre. |
| `ctaText`, `ctaUrl` | `string` | CTA. |
| `imageUrl` | `string` | Imagen. |

Variaciones: no declara `variations`.

#### `mwm/refuerzo-sueroterapias`

Sección de refuerzo con texto, recursos, CTA e imagen.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `description` | `string` | Descripción. |
| `ctaText`, `ctaUrl` | `string` | CTA. |
| `features` | `array` | Recursos o beneficios. |
| `bottomText` | `string` | Texto inferior. |
| `imageUrl` | `string` | Imagen. |

Variaciones: no declara `variations`.

#### `mwm/post-featured`

Muestra el último post por especialidad usando slugs fijos `medicina-integrativa` y `nutricion-y-dietetica`.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Cabecera opcional. |
| `description` | `string` | Descripción opcional. |

Variaciones: no declara `variations`.

#### `mwm/beneficios-categorias`

Sección introductoria para categorías con título enriquecido.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título base. |
| `subtitle` | `string` | Subtítulo. |
| `description` | `string` | Descripción. |
| `highlightText` | `string` | Texto que se resalta dentro del título/render. |

Variaciones: no declara `variations`.

#### `mwm/hero-comunidad`

Hero específico de comunidad.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `description` | `string` | Descripción. |
| `ctaText`, `ctaUrl` | `string` | CTA. |
| `imageUrl` | `string` | Imagen panorámica. |

Variaciones: no declara `variations`.

#### `mwm/cards-comunidad`

Sección con título, descripción y cuatro tarjetas de beneficios de comunidad.

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `title` | `string` | Título. |
| `titleHighlight` | `string` | Parte destacada del título. |
| `description` | `string` | Descripción. |
| `cards` | `array` | Tarjetas con `imageId`, `imageUrl`, `title`, `description` e `iconKey`. |

Variaciones: no declara `variations`.

## Bloques Referenciados Sin `block.json`

En `mwm-blocks.php`, `editor.js` y `render-mwm.php` aparecen dos bloques adicionales:

| Bloque | Estado | Notas |
| --- | --- | --- |
| `mwm/faq` | Referenciado, no registrado por metadata | Existe `mwm_render_faq()` y UI en editor, pero no existe `blocks/mwm-faq/block.json`; el bucle de registro lo omite si el JSON no existe. |
| `mwm/planes` | Referenciado, no registrado por metadata | Existe `mwm_render_planes()` y UI con planes de variante `teal`/`dark`, pero no existe `blocks/mwm-planes/block.json`. |

Si estos bloques deben estar disponibles en front/editor como bloques dinámicos completos, hay que añadir sus carpetas `blocks/mwm-faq` y `blocks/mwm-planes` con `block.json` correspondiente.

## Campos De Color Extra En Bloques Core

`plugins/mwm-blocks/assets/js/extend-blocks.js` extiende bloques nativos:

| Bloque core | Atributos añadidos |
| --- | --- |
| `core/heading` | `enableExtraColor`, `extraColorText` |
| `core/paragraph` | `enableExtraColor`, `extraColorText` |
| `core/list` | `enableExtraColor`, `extraColorText` |
| `core/quote` | `enableExtraColor`, `extraColorText` |

`extraColorText` acepta valores CSS de color o una clase CSS:

```text
#25DBBF
var(--vit-teal)
rgb(37, 219, 191)
has-vit-teal-color
```

Si el valor empieza por `#`, `rgb`, `hsl` o `var(`, se serializa como `style.color`. En caso contrario, se añade como clase al bloque.

Además se registra un formato RichText:

| Formato | Clase |
| --- | --- |
| `mwm-blocks/text-emphasis` | `mwm-text-emphasis` |

Este formato aparece como botón de toolbar "Énfasis verde" y envuelve el texto seleccionado con un `span`.

## Hooks Y Filtros

### Tema

| Hook/Filtro | Archivo | Uso |
| --- | --- | --- |
| `after_setup_theme` | `functions.php` | Soportes del tema: title tag, thumbnails, align-wide, editor styles, HTML5, WooCommerce y custom logo. |
| `after_setup_theme` | `functions.php` | Registro de menús. |
| `wp_enqueue_scripts` | `functions.php` | Assets front-end del tema. |
| `enqueue_block_editor_assets` | `functions.php` | Estilos de respaldo para editor Gutenberg. |
| `admin_enqueue_scripts` | `functions.php` | JS de categorías y fix WYSIWYG en productos. |
| `category_add_form_fields` | `functions.php` | Campos extra en pantalla de alta de categoría. |
| `category_edit_form_fields` | `functions.php` | Campos extra en pantalla de edición de categoría. |
| `created_category` | `functions.php` | Guardado de term meta al crear categoría. |
| `edited_category` | `functions.php` | Guardado de term meta al editar categoría. |
| `acf/init` | `include/cpt-equipo.php`, `include/acf-product-fields.php` | Registro de field groups locales ACF. |
| `init` | `include/cpt-equipo.php` | Registro del CPT `team`. |
| `woocommerce_product_data_tabs` | `include/woocommerce-product-tabs.php` | Añade panel admin "Pestañas" en productos. |
| `woocommerce_product_data_panels` | `include/woocommerce-product-tabs.php` | Renderiza editores WYSIWYG por pestaña. |
| `woocommerce_admin_process_product_object` | `include/woocommerce-product-tabs.php` | Guarda metas de pestañas personalizadas. |
| `woocommerce_product_tabs` | `include/woocommerce-product-tabs.php` | Sustituye/añade pestañas front de producto. |
| `wp` | `include/woocommerce.php` | Reconfigura hooks de single product solo en ficha de producto. |

### Plugin De Bloques

| Hook/Filtro | Archivo | Uso |
| --- | --- | --- |
| `block_categories_all` | `mwm-blocks.php` | Añade categorías Vittarial al inserter. |
| `init` | `mwm-blocks.php` | Registra todos los bloques con `register_block_type`. |
| `enqueue_block_editor_assets` | `mwm-blocks.php` | Encola `editor.js`, `extend-blocks.js` y localiza `MWM_BLOCKS.iconUrl`. |
| `blocks.registerBlockType` | `extend-blocks.js` | Añade atributos extra a bloques core. |
| `editor.BlockEdit` | `extend-blocks.js` | Añade panel "Color de texto extra". |
| `editor.BlockListBlock` | `extend-blocks.js` | Aplica preview de color/clase en el editor. |
| `blocks.getSaveContent.extraProps` | `extend-blocks.js` | Serializa color/clase extra en el contenido guardado. |

## Dependencias Externas E Integraciones

| Dependencia | Dónde se usa | Notas |
| --- | --- | --- |
| WordPress | Tema y plugin | Plantillas, hooks, bloques, editor, menús, queries y shortcodes. |
| Gutenberg Block Editor | Plugin `mwm-blocks` | `registerBlockType`, `InspectorControls`, `ServerSideRender`, `MediaUpload`. |
| WooCommerce | Tema | Plantillas de producto, hooks de ficha y pestañas personalizadas. |
| Advanced Custom Fields | Tema | Field groups locales para CPT `team` y productos. |
| Contact Form 7 | Bloque `mwm/contacto-cf7` | Renderiza shortcode `[contact-form-7 id="..."]` si existe. |
| Swiper.js | Tema + bloques carrusel | Vendorizado en `assets/js/swiper`; usado por testimonios, tests y servicios. |
| jQuery | Tema/admin | Dependencia de scripts front/admin. |

## Notas De Mantenimiento

- Los estilos de los bloques viven principalmente en el tema (`assets/css/blocks-mwm.css`), no dentro del plugin.
- El plugin depende visualmente del tema: varios renders usan clases y template parts del tema activo.
- Los bloques son dinámicos: `save` devuelve `null`, por lo que el HTML final depende de los callbacks PHP.
- Antes de eliminar o renombrar un atributo, revisar `block.json`, `editor.js` y `render-mwm.php`; actualmente la fuente de verdad está duplicada entre metadata, UI y render.
- Antes de renombrar clases CSS, revisar `blocks-mwm.css`, los callbacks `mwm_render_*` y los scripts Swiper en `assets/js/script.js`.
- Para los bloques que consultan datos (`mwm/equipo`, `mwm/post-featured`, `mwm/breadcrumbs`), comprobar CPT, slugs de categoría y ubicación de menú antes de depurar el render.
