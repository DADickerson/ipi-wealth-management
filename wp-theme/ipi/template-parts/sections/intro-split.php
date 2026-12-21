<?php
/**
 * Heading on the left, subheading and text on the right, on a light blue band (Technology).
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-default" style="background-color:#e5e8f3;">
	<div class="uk-container">
		<div class="uk-grid-medium uk-child-width-1-2@m" uk-grid>
			<div>
				<div class="uk-width-3-4@m">
					<h2 class="title"><?php echo ipi_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				</div>
			</div>
			<div>
				<div class="uk-width-4-5@m">
					<?php if ( get_sub_field( 'subheading' ) ) : ?>
						<h3 class="uk-text-primary"><?php echo esc_html( get_sub_field( 'subheading' ) ); ?></h3>
					<?php endif; ?>
					<p><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
				</div>
			</div>
		</div>
	</div>
</div>
