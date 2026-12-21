<?php
/**
 * Heading on the left, accordion on the right (top of each solution page).
 */

defined( 'ABSPATH' ) || exit;

$ipi_items = array_filter( (array) get_sub_field( 'items' ) );
?>
<div class="uk-section uk-section-large uk-section-default">
	<div class="uk-container">
		<div class="uk-grid-medium uk-child-width-1-2@m" uk-grid>
			<div>
				<div class="uk-width-3-4@m">
					<h2 class="title"><?php echo ipi_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				</div>
			</div>

			<div>
				<?php if ( $ipi_items ) : ?>
					<ul uk-accordion="multiple: true" class="ipi-accordion">
						<?php foreach ( $ipi_items as $ipi_item ) : ?>
							<li class="accordion-item">
								<a class="uk-accordion-title" href="#">
									<p class="uk-text-uppercase"><?php echo esc_html( $ipi_item['title'] ); ?></p>
									<span class="accordion-arrow" aria-hidden="true"><span uk-icon="icon: chevron-down"></span></span>
								</a>
								<div class="uk-accordion-content">
									<p><?php echo esc_html( $ipi_item['text'] ); ?></p>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
