<?php
defined( 'ABSPATH' ) || exit;
?>
<div class="termsnap-copy">
	<input type="text" readonly dir="ltr" aria-label="<?php echo esc_attr( $term->name ); ?>" value="<?php echo esc_attr( $code ); ?>">
	<button type="button" class="button button-small"
		data-success="<?php esc_attr_e( 'Copied!', 'termsnap' ); ?>"
		data-manual="<?php esc_attr_e( 'Shortcode selected. Use Ctrl+C or Cmd+C to copy.', 'termsnap' ); ?>"
		aria-label="<?php
		/* translators: %s: Term name. */
		echo esc_attr( sprintf( __( 'Copy image shortcode for %s', 'termsnap' ), $term->name ) );
		?>"><?php esc_html_e( 'Copy', 'termsnap' ); ?></button>
	<span role="status"></span>
</div>
