<?php
defined( 'ABSPATH' ) || exit;
?>
<section class="termsnap-panel termsnap-guide">
	<h2><?php esc_html_e( 'How to use TermSnap', 'termsnap' ); ?></h2>
	<p><?php esc_html_e( 'Enable a taxonomy above and save your changes. Then open its terms screen, such as Posts → Categories, and edit a term to assign an image.', 'termsnap' ); ?></p>
	<details>
		<summary><?php esc_html_e( 'Display a single term image', 'termsnap' ); ?></summary>
		<p><?php esc_html_e( 'Insert TermSnap Term Image in the block editor or Elementor. Choose a taxonomy, search for a term and select the image size. Toggle the title and archive link independently.', 'termsnap' ); ?></p>
		<p><?php esc_html_e( 'In Elementor, open Style to adjust layout, image effects and title typography. Title controls appear when Show title is on.', 'termsnap' ); ?></p>
	</details>
	<details>
		<summary><?php esc_html_e( 'Create a grid', 'termsnap' ); ?></summary>
		<p><?php esc_html_e( 'Insert TermSnap Grid. Choose a taxonomy and search for one or more terms. Leave the selection empty to list terms alphabetically, including empty terms. Adjust the limit, columns and spacing.', 'termsnap' ); ?></p>
		<p><?php esc_html_e( 'Only terms with assigned images excludes placeholders. WooCommerce product categories use their native thumbnails.', 'termsnap' ); ?></p>
	</details>
	<details>
		<summary><?php esc_html_e( 'Use shortcodes', 'termsnap' ); ?></summary>
		<p><?php esc_html_e( 'Click Copy in the Image shortcode column on the terms screen. Paste into a Shortcode block. Replace the example IDs below with your own term IDs.', 'termsnap' ); ?></p>
		<code>[termsnap 42 show_title="true" link="false" size="large"]</code>
		<code>[termsnap_grid taxonomy="category" ids="12,7,25" columns="3" images_only="true"]</code>
	</details>
	<details>
		<summary><?php esc_html_e( 'Customize a theme template', 'termsnap' ); ?></summary>
		<p><?php esc_html_e( 'Copy views/grid.php or views/term-image.php from the plugin into the termsnap folder of your child theme. Edit that copy to keep changes through plugin updates.', 'termsnap' ); ?></p>
	</details>
</section>
