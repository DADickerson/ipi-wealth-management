<?php
/**
 * Hero: photo on the right, color panel on the left.
 *
 * The static solution pages built this twice (a desktop copy and a mobile copy, so two <h1>s).
 * Here it is one block; the .split rules in site.css stack it below 960px.
 */

defined( 'ABSPATH' ) || exit;

$ipi_color = 'dirt' === get_sub_field( 'color' ) ? 'dirt' : 'chambray';
$ipi_short = 'short' === get_sub_field( 'size' );
$ipi_ratio = $ipi_short ? 'ratio: 825:500; min-height:400px;' : 'ratio: 1116:960; min-height:650px;';
$ipi_light = 'chambray' === $ipi_color ? ' uk-light' : '';
$ipi_sfx   = $ipi_short ? '@m' : '';
?>
<div class="hero uk-clearfix uk-position-relative split split-<?php echo esc_attr( $ipi_color ); ?>">
	<div class="uk-width-2-3<?php echo esc_attr( $ipi_sfx ); ?> uk-float-right split-media">
		<div class="uk-position-relative uk-visible-toggle" tabindex="-1" uk-slideshow="<?php echo esc_attr( $ipi_ratio ); ?>">
			<div class="uk-slideshow-items">
				<div><?php echo ipi_img( get_sub_field( 'image' ), array( 'alt' => '', 'uk-cover' => '', 'loading' => false, 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
		</div>
	</div>

	<div class="overlay uk-position-top-left uk-width-2-5<?php echo esc_attr( $ipi_sfx ); ?> <?php echo esc_attr( $ipi_color ); ?>"></div>

	<div class="uk-position-center uk-width-1-1<?php echo esc_attr( $ipi_sfx . $ipi_light ); ?> split-text">
		<div class="uk-container">
			<div class="<?php echo $ipi_short ? 'uk-width-2-5@m' : 'uk-width-1-3'; ?> split-copy">
				<?php if ( get_sub_field( 'eyebrow' ) ) : ?>
					<div class="w600"><?php echo esc_html( get_sub_field( 'eyebrow' ) ); ?></div>
				<?php endif; ?>
				<h1 class="uk-margin-small"><?php echo ipi_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1>
				<?php if ( get_sub_field( 'text' ) ) : ?>
					<p><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
				<?php endif; ?>
				<?php ipi_buttons(); ?>
			</div>
		</div>
	</div>
</div>
