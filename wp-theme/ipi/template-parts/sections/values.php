<?php
/**
 * Centered message between two photo collages (home "Believe In Something Bigger").
 */

defined( 'ABSPATH' ) || exit;

$ipi_anchor = sanitize_title( (string) get_sub_field( 'anchor' ) );
$ipi_images = array_values( (array) get_sub_field( 'images' ) );
$ipi_spots  = array( 'uk-position-center-left', 'uk-position-top-center', 'uk-position-bottom-right', 'uk-position-top-left', 'uk-position-bottom-center', 'uk-position-center-right' );

$ipi_collage = function ( $from ) use ( $ipi_images, $ipi_spots ) {
	$set = array_slice( $ipi_images, $from, 3 );
	if ( ! $set ) {
		return;
	}
	echo '<div class="collage uk-position-relative uk-height-medium">';
	foreach ( $set as $i => $image ) {
		echo ipi_img( $image, array( 'alt' => '', 'style' => 'width:250px', 'class' => $ipi_spots[ $from + $i ] ), 'medium_large' ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</div>';
};
?>
<div class="uk-section uk-section-default"<?php echo $ipi_anchor ? ' id="' . esc_attr( $ipi_anchor ) . '"' : ''; ?>>
	<div class="uk-container">

		<?php $ipi_collage( 0 ); ?>

		<div class="uk-text-center">
			<h2><?php echo ipi_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<div class="uk-width-2-3@m uk-align-center font12">
				<?php echo wp_kses_post( get_sub_field( 'content' ) ); ?>
			</div>
			<?php ipi_button( get_sub_field( 'button' ), 'primary-alt' ); ?>
		</div>

		<?php $ipi_collage( 3 ); ?>

	</div>
</div>
