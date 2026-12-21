<?php
/**
 * "Explore Other Solutions" cards: every other page under Solutions, automatically.
 */

defined( 'ABSPATH' ) || exit;

$ipi_current = get_queried_object_id();
$ipi_pages   = array_filter( ipi_solution_pages(), function ( $page ) use ( $ipi_current ) {
	return (int) $page->ID !== (int) $ipi_current;
} );
if ( ! $ipi_pages ) {
	return;
}
?>
<div class="uk-section uk-section-large uk-section-default">
	<div class="uk-container">
		<div class="uk-grid-medium uk-child-width-1-1@m" uk-grid>
			<div>
				<h2 class="title"><?php echo ipi_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			</div>
		</div>

		<div class="uk-grid-small uk-child-width-1-2@s uk-child-width-1-4@l uk-grid-match" uk-grid>
			<?php foreach ( $ipi_pages as $ipi_page ) : ?>
				<div>
					<div class="info-box" style="<?php echo esc_attr( ipi_bg( ipi_solution_card_image( $ipi_page->ID ), 'medium_large' ) ); ?>">
						<div class="info-box-content">
							<h3><?php echo esc_html( get_the_title( $ipi_page ) ); ?></h3>
							<?php if ( ipi_acf_active() && get_field( 'card_tagline', $ipi_page->ID ) ) : ?>
								<p><?php echo esc_html( get_field( 'card_tagline', $ipi_page->ID ) ); ?></p>
							<?php endif; ?>
						</div>
						<a href="<?php echo esc_url( get_permalink( $ipi_page ) ); ?>"><?php esc_html_e( 'Learn More', 'ipi' ); ?><span class="uk-hidden-visually"> <?php echo esc_html( get_the_title( $ipi_page ) ); ?></span></a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
