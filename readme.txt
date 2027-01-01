=== TermSnap – Taxonomy Images & Grids ===
Contributors: rajat005
Tags: taxonomy, categories, term images, grid, shortcode
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.13
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Assign images to taxonomy terms and display individual images or grids using shortcodes, blocks or optional Elementor widgets.

== Description ==

TermSnap displays public terms alphabetically, including empty terms. Taxonomy switches control where term images are available. Shared taxonomies include terms across all associated post types.

Use [termsnap_grid taxonomy="category" columns="3" gap="20" radius="12" limit="12"] or insert TermSnap Grid in the block editor or Elementor.

Choose 1–6 columns, 0–80 pixels of spacing, a 0–100 pixel corner radius and 1–100 terms. Smaller screens show at most two columns and phones show one.

== Installation ==

1. Upload the termsnap directory to wp-content/plugins and activate TermSnap.
2. Open Settings > TermSnap and enable the relevant taxonomies.
3. Add or edit a term to choose its image. Insert a grid on a page.

== Frequently Asked Questions ==

= Does the size limit change Media Library uploads? =

No. It checks image assignments in TermSnap. WooCommerce manages its own product category images. Existing images remain assigned when the limit changes.

= What happens on uninstall? =

Optional cleanup removes the current site's settings. Media files and term image assignments remain.

== Customizing the grid ==

Images and titles link to their term archives by default. Disable "Link each term to its archive"
in the grid settings or use [termsnap_grid taxonomy="category" link="no"].
In custom templates, only output an anchor when the item's url is nonempty.

Copy views/grid.php to wp-content/themes/your-child-theme/termsnap/shortcode-grid.php for shortcode output only.
Use termsnap/grid.php in the theme for the shared shortcode, block and Elementor layout.
The shortcode-specific template takes priority. WordPress checks the child theme before the parent for each filename.
Remove the overrides to restore the bundled layout.

Each $items entry contains term (WP_Term), url and image_id. $values contains the validated controls.
Keep the termsnap-grid class and escaped $style attribute to retain the responsive styles.

For a custom layout, copy views/grid.php to your child theme as termsnap/grid-cards.php.
Use [termsnap_grid taxonomy="category" template="cards"]. Replace cards with any lowercase layout name.
A missing layout falls back to shortcode-grid.php, then grid.php, then the bundled grid.

== Single term image ==

Insert TermSnap Term Image and select a taxonomy and term in the block settings.
Choose the image size and toggle the title and archive link. Without a term image or fallback, the block renders nothing.
Copy views/term-image.php to termsnap/term-image.php in your child theme to customize its markup.

== Plugin structure ==

* admin/ contains settings, term image controls and their views.
* blocks/ contains Gutenberg registration and the editor script.
* elementor/ contains the optional widget.
* shortcodes/ registers the grid shortcode.
* includes/ contains configuration, startup, image resolution and shared rendering.
* views/grid.php controls the public grid layout.
* assets/ contains stylesheets and the media picker script.

== Individual image shortcode ==

On the terms screen, click Copy beside a term with an assigned image. Paste the result into a Shortcode block.
[termsnap_image id="42"] uses term ID 42 and links to its archive. To display the title without a link, use
[termsnap_image id="42" title="yes" link="no" size="large"]. The term-image.php theme override applies.

The compact form [termsnap 42] uses a term ID. Both it and [termsnap_image id="42"] support
show_title="true" or "false" and class="featured rounded". The default is image only.
The older title attribute still works. show_title takes priority.

[termsnap_grid taxonomy="category" limit="12" show_title="true" class="featured"] shows the first
12 terms by name, including parents, children and empty terms. The grid uses one enabled taxonomy,
regardless of the current post. Grids use the configured placeholder or the bundled image for missing images. Custom grid views can read $values['class'] and $values['show_title'].
Single-image overrides can read $classes and $show_title.

Use [termsnap_grid taxonomy="category" ids="12,7,25" images_only="true"] to select terms in a specific order.
Leave IDs blank for alphabetical order. The assigned image filter excludes placeholders before applying the limit.
In Gutenberg and Elementor, choose a taxonomy and search for terms by name. Leave the selection empty for all terms. Change the placeholder under Settings > TermSnap.
Custom grid templates should use assets/placeholder.svg when image_id is zero.

In Elementor, insert TermSnap Term Image, select the taxonomy and search for a term.
Choose an image size, toggle the title and link, then use Style for responsive layout, image effects and title typography.

== Changelog ==

= 1.0.13 =
* Show Rajat Dhiman as the plugin author with a link to his WordPress.org profile.

= 1.0.12 =
* Load smaller styles and scripts by default and use readable files with SCRIPT_DEBUG.
* Add plugin and author links and make image picker inputs and optional uninstall cleanup explicit.

= 1.0.11 =
* Add a single term image widget for Elementor and a How to use section in Settings.

= 1.0.10 =
* Search and select multiple terms in Gutenberg and Elementor. Load the widget only after Elementor is ready.
* Check assigned images in batches without a metadata join.

= 1.0.9 =
* Add ordered term IDs, assigned-image filtering and a built-in grid placeholder.

= 1.0.8 =
* Add compact term shortcodes, title visibility and custom CSS classes.

= 1.0.7 =
* Copy an individual image shortcode directly from the terms table.

= 1.0.6 =
* Choose taxonomies directly and see their associated post types.

= 1.0.5 =
* Add optional term archive links to grids. Exclude Pages, Media and Post Formats from settings.

= 1.0.4 =
* Add named grid templates and the TermSnap Term Image block.

= 1.0.3 =
* Group admin, block, Elementor and shortcode files by feature.

= 1.0.2 =
* Separate HTML views from plugin logic and support theme overrides.

= 1.0.1 =
* Check optional integrations before registering widgets or using WooCommerce images.

= 1.0.0 =
* Initial release.
