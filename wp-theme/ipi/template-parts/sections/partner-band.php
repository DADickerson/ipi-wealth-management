<?php
/**
 * Two-column partner band (Operational Support).
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-text-contrast uk-position-relative partner-band">
	<div class="uk-container uk-position-relative">
		<div class="uk-grid-medium uk-child-width-1-2@m" uk-grid>
			<div>
				<div class="uk-width-3-4@m">
					<h2><?php echo ipi_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
					<?php if ( get_sub_field( 'text' ) ) : ?>
						<p><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
					<?php endif; ?>
					<?php ipi_button( get_sub_field( 'button' ), 'secondary' ); ?>
				</div>
			</div>
			<div>
				<div class="ipi-content-right">
					<?php if ( get_sub_field( 'side_heading' ) ) : ?>
						<h3><?php echo esc_html( get_sub_field( 'side_heading' ) ); ?></h3>
					<?php endif; ?>
					<p><?php echo esc_html( get_sub_field( 'side_text' ) ); ?></p>
				</div>
			</div>
		</div>
	</div>
</div>
