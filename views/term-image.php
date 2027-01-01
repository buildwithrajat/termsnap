<?php
defined( 'ABSPATH' ) || exit;
?>
<figure class="<?php echo esc_attr( trim( 'termsnap-image ' . $classes ) ); ?>">
	<?php if ( $url ) : ?>
		<a href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $term->name ); ?>">
	<?php endif; ?>
	<?php echo wp_get_attachment_image( $id, $size, false, array( 'alt' => $show_title ? '' : $term->name ) ); ?>
	<?php if ( $show_title ) : ?>
		<span><?php echo esc_html( $term->name ); ?></span>
	<?php endif; ?>
	<?php if ( $url ) : ?>
		</a>
	<?php endif; ?>
</figure>
