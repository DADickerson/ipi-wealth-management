<?php
/**
 * Scrolling highlights band. site.js repeats the items so the loop is seamless.
 */

defined( 'ABSPATH' ) || exit;

$ipi_items = ipi_lines( get_sub_field( 'items' ) );
if ( ! $ipi_items ) {
	return;
}
?>
<div class="uk-section uk-section-secondary scroller" aria-label="<?php esc_attr_e( 'Highlights', 'ipi' ); ?>">
	<ul class="scrolling-text">
		<?php foreach ( $ipi_items as $ipi_item ) : ?>
			<li><?php echo esc_html( $ipi_item ); ?></li>
		<?php endforeach; ?>
	</ul>
</div>
