<?php
/**
 * Copy to your child theme under termsnap/shortcode-grid.php for shortcodes
 * or termsnap/grid.php for all grids. Keep dynamic output escaped.
 *
 * @var array  $items  Each contains a WP_Term, archive URL and image ID.
 * @var string $style  Grid CSS variables.
 * @var array  $values Validated layout and link settings.
 */
defined( 'ABSPATH' ) || exit;
?>
<ul class="<?php echo esc_attr( trim( 'termsnap-grid ' . $values['class'] ) ); ?>" style="<?php echo esc_attr( $style ); ?>">
	<?php foreach ( $items as $termsnap_item ) : ?>
		<li>
			<?php if ( $termsnap_item['url'] ) : ?>
				<a href="<?php echo esc_url( $termsnap_item['url'] ); ?>">
			<?php else : ?>
				<div class="termsnap-card">
			<?php endif; ?>
				<?php if ( $termsnap_item['image_id'] ) : ?>
					<?php echo wp_get_attachment_image( $termsnap_item['image_id'], 'medium_large', false, array( 'alt' => $values['show_title'] ? '' : $termsnap_item['term']->name ) ); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( \TermSnap\Core\Config::url( 'assets/placeholder.svg' ) ); ?>" width="640" height="480" alt="<?php echo $values['show_title'] ? '' : esc_attr( $termsnap_item['term']->name ); ?>">
				<?php endif; ?>
				<?php if ( $values['show_title'] ) : ?>
					<span><?php echo esc_html( $termsnap_item['term']->name ); ?></span>
				<?php endif; ?>
			<?php if ( $termsnap_item['url'] ) : ?>
				</a>
			<?php else : ?>
				</div>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
