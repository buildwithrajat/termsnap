<?php
use TermSnap\Core\Config;
use TermSnap\Admin\Term_Meta;

defined( 'ABSPATH' ) || exit;
?>
<?php if ( $edit ) : ?>
	<tr class="form-field"><th><?php esc_html_e( 'Term image', 'termsnap' ); ?></th><td>
<?php else : ?>
	<div class="form-field"><label><?php esc_html_e( 'Term image', 'termsnap' ); ?></label>
<?php endif; ?>
<?php
wp_nonce_field( Config::PREFIX . 'save_image', Config::PREFIX . 'nonce', false );
Term_Meta::picker( Config::META_KEY, $id );
?>
<?php if ( $edit ) : ?>
	</td></tr>
<?php else : ?>
	</div>
<?php endif; ?>
