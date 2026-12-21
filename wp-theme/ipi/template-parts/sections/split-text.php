<?php
/**
 * Photo on the left, blue panel with text on the right (home "Focus On What You Do Best").
 */

defined( 'ABSPATH' ) || exit;

$ipi_anchor = sanitize_title( (string) get_sub_field( 'anchor' ) );
?>
<div class="uk-clearfix uk-position-relative split split-chambray"<?php echo $ipi_anchor ? ' id="' . esc_attr( $ipi_anchor ) . '"' : ''; ?>>
	<div class="uk-width-2-3 split-media">
		<div class="uk-position-relative uk-visible-toggle" tabindex="-1" uk-slideshow="ratio: 1116:822; min-height:550px;">
			<div class="uk-slideshow-items">
				<div><?php echo ipi_img( get_sub_field( 'image' ), array( 'alt' => '', 'uk-cover' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
		</div>
	</div>

	<div class="overlay uk-position-top-right uk-width-2-5 chambray"></div>

	<div class="uk-position-center uk-width-1-1 split-text">
		<div class="uk-container">
			<div class="uk-width-1-3 uk-float-right uk-text-contrast split-copy">
				<h2><?php echo ipi_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				<?php echo wp_kses_post( get_sub_field( 'content' ) ); ?>
				<?php ipi_button( get_sub_field( 'button' ), 'contrast-alt' ); ?>
			</div>
		</div>
	</div>
</div>
