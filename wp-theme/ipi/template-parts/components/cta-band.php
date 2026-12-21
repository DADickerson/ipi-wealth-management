<?php
/**
 * Photo-background call to action. Empty arguments fall back to Site Settings → Call to Action.
 */

defined( 'ABSPATH' ) || exit;

$ipi_a = wp_parse_args( $args, array( 'image' => 0, 'heading' => '', 'text' => '', 'button' => array() ) );

$ipi_image   = $ipi_a['image'] ? $ipi_a['image'] : ipi_opt( 'cta_image' );
$ipi_heading = $ipi_a['heading'] ? $ipi_a['heading'] : ipi_opt( 'cta_heading', "Ready To See How\nYour <em>Business</em> Can Grow?" );
$ipi_text    = $ipi_a['text'] ? $ipi_a['text'] : ipi_opt( 'cta_text' );
$ipi_button  = ! empty( $ipi_a['button']['url'] ) ? $ipi_a['button'] : ipi_opt( 'cta_button', array( 'url' => ipi_connect_url(), 'title' => __( 'Let’s Connect', 'ipi' ) ) );
$ipi_style   = $ipi_image ? ipi_bg( $ipi_image ) : 'background-image:url(\'' . esc_url( ipi_asset( 'images/bg-extra01.jpg' ) ) . '\');';
?>
<div class="uk-section uk-section-large uk-text-contrast uk-position-relative uk-background-cover" style="<?php echo esc_attr( $ipi_style ); ?>">
	<div class="uk-position-cover uk-overlay-primary"></div>
	<div class="uk-container uk-container-small uk-position-relative">
		<div class="uk-text-center uk-width-2-3@m uk-align-center">
			<h2><?php echo ipi_heading( $ipi_heading ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php if ( $ipi_text ) : ?>
				<p><?php echo esc_html( $ipi_text ); ?></p>
			<?php endif; ?>
			<?php ipi_button( $ipi_button, 'secondary' ); ?>
		</div>
	</div>
</div>
