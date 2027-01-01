# TermSnap – Taxonomy Images & Grids

[View TermSnap on WordPress.org](https://wordpress.org/plugins/termsnap/)

Assign images to categories, tags, and custom taxonomy terms in WordPress. Display a single image or a responsive grid with Gutenberg blocks, shortcodes, or Elementor widgets.

## Installation

Requires WordPress 6.2 or later and PHP 7.4 or later. Elementor is optional.

Run this command from your site's `wp-content/plugins` directory.

```sh
git clone https://github.com/buildwithrajat/termsnap.git
```

1. Activate **TermSnap** under **Plugins** in WordPress.
2. Open **Settings → TermSnap** and enable categories.
3. Go to **Posts → Categories**, edit a category, choose an image, and save.
4. Add the **TermSnap Grid** block to a page, select categories, and preview the page. To feature one category, use **TermSnap Term Image** instead.

## Shortcodes

Paste a shortcode into a Shortcode block. For individual images, use **Copy** beside a term with an assigned image to get its shortcode.

| Display | Shortcode |
| --- | --- |
| Up to 12 categories in three columns | `[termsnap_grid taxonomy="category" columns="3" limit="12"]` |
| Tags without archive links | `[termsnap_grid taxonomy="post_tag" link="no"]` |
| A single term image with its title | `[termsnap_image id="42" title="yes"]` |

Replace `42` with your term ID. Grids include empty terms and sort them alphabetically.

## Theme templates

Copy `views/grid.php` to `termsnap/grid.php` in your child theme to customize the shared grid layout. Use `termsnap/shortcode-grid.php` for shortcode grids only. For a single image, copy `views/term-image.php` to `termsnap/term-image.php`.

See the [WordPress readme](readme.txt) for named templates, shortcode options, and release notes.

## License

[GPL v2 or later](LICENSE.txt)

## Rebuilding styles and scripts

Run this from the plugin directory after editing CSS or JavaScript. WordPress loads the readable sources when SCRIPT_DEBUG is enabled.

```sh
npx --yes esbuild@0.25.12 assets/css/admin.css assets/css/frontend.css assets/js/admin.js assets/js/copy.js blocks/block.js blocks/term-image.js --minify --outdir=. --out-extension:.js=.min.js --out-extension:.css=.min.css
```
