<?php

defined( 'ABSPATH' ) || exit;
?>
<div class="termsnap-picker" data-limit="<?php echo esc_attr( $limit ); ?>" data-error="<?php esc_attr_e( 'Choose a smaller image within the configured size limit.', 'termsnap' ); ?>">
	<input type="hidden" name="<?php echo esc_attr( $field_name ); ?>" value="<?php echo absint( $image_id ); ?>">
	<div><?php echo wp_get_attachment_image( $image_id, 'thumbnail' ); ?></div>
	<button type="button" class="button termsnap-select"><?php esc_html_e( 'Choose image', 'termsnap' ); ?></button>
	<button type="button" class="button-link-delete termsnap-remove"><?php esc_html_e( 'Remove', 'termsnap' ); ?></button>
</div>
