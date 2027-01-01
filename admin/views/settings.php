<?php
use TermSnap\Core\Config;
use TermSnap\Admin\Term_Meta;

defined( 'ABSPATH' ) || exit;
?>
<div class="wrap termsnap-settings">
	<h1><span class="dashicons dashicons-format-gallery" aria-hidden="true"></span><?php echo esc_html( Config::NAME ); ?></h1>
	<form method="post" action="options.php">
		<?php settings_fields( Config::SLUG ); ?>
		<div class="termsnap-layout">
			<section class="termsnap-panel">
				<h2><?php esc_html_e( 'Taxonomy images', 'termsnap' ); ?></h2>
				<p><?php esc_html_e( 'Choose where to add term images. Enabled taxonomies are available in blocks, shortcodes and Elementor.', 'termsnap' ); ?></p>
				<?php if ( count( $rows ) > 5 ) : ?>
					<label class="screen-reader-text" for="termsnap-search"><?php esc_html_e( 'Search taxonomies', 'termsnap' ); ?></label>
					<input type="search" id="termsnap-search" placeholder="<?php esc_attr_e( 'Search by taxonomy or post type', 'termsnap' ); ?>">
					<p id="termsnap-empty" role="status" hidden><?php esc_html_e( 'No matching taxonomies.', 'termsnap' ); ?></p>
				<?php endif; ?>
				<?php foreach ( $rows as $termsnap_slug => $termsnap_row ) : ?>
					<label class="termsnap-choice">
						<span class="dashicons <?php echo esc_attr( $termsnap_row['icon'] ); ?>" aria-hidden="true"></span>
						<span class="termsnap-details">
							<strong><?php echo esc_html( $termsnap_row['label'] ); ?></strong>
							<code><?php echo esc_html( $termsnap_slug ); ?></code>
							<span class="termsnap-reference">
								<?php esc_html_e( 'Used by', 'termsnap' ); ?>
								<?php echo esc_html( $termsnap_row['types'] ); ?>
							</span>
						</span>
						<input type="checkbox" role="switch" name="<?php echo esc_attr( $key ); ?>[taxonomies][]" value="<?php echo esc_attr( $termsnap_slug ); ?>" <?php checked( $termsnap_row['enabled'] ); ?>>
					</label>
				<?php endforeach; ?>
				<?php if ( ! $rows ) : ?>
					<p><?php esc_html_e( 'No supported public taxonomies are registered.', 'termsnap' ); ?></p>
				<?php endif; ?>
			</section>
			<section class="termsnap-panel">
				<h2><?php esc_html_e( 'Image defaults', 'termsnap' ); ?></h2>
				<h3><?php esc_html_e( 'Placeholder image', 'termsnap' ); ?></h3>
				<p><?php esc_html_e( 'Choose a replacement for terms without images. Remove it to restore the built-in grid placeholder.', 'termsnap' ); ?></p>
				<?php Term_Meta::picker( $key . '[fallback]', $options['fallback'] ); ?>
				<h3><label for="termsnap-limit"><?php esc_html_e( 'Maximum image size', 'termsnap' ); ?></label></h3>
				<input id="termsnap-limit" type="number" min="0" max="1048576" aria-describedby="termsnap-hint" name="<?php echo esc_attr( $key ); ?>[limit]" value="<?php echo absint( $options['limit'] ); ?>"> KB
				<p id="termsnap-hint"><?php esc_html_e( 'Set to 0 for no limit. WooCommerce uses its own image settings.', 'termsnap' ); ?></p>
			</section>
		</div>
		<footer>
			<label><input type="checkbox" name="<?php echo esc_attr( $key ); ?>[cleanup]" value="1" <?php checked( $options['cleanup'] ); ?>><?php esc_html_e( 'Delete settings on uninstall. Keep images and assignments.', 'termsnap' ); ?></label>
			<?php submit_button( null, 'primary', 'submit', false ); ?>
		</footer>
	</form>
	<?php require Config::path( 'admin/views/how-to-use.php' ); ?>
</div>
