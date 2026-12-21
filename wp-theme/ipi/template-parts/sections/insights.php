<?php
/**
 * Slider of the latest articles (home "Insights & News"). Updates itself as posts are published.
 */

defined( 'ABSPATH' ) || exit;

$ipi_anchor = sanitize_title( (string) get_sub_field( 'anchor' ) );
$ipi_posts  = get_posts( array(
	'numberposts'         => max( 2, (int) get_sub_field( 'count' ) ),
	'ignore_sticky_posts' => true,
) );
if ( ! $ipi_posts ) {
	return;
}
$ipi_news = (int) get_option( 'page_for_posts' );
?>
<div class="uk-section uk-section-large bg-chambray insights"<?php echo $ipi_anchor ? ' id="' . esc_attr( $ipi_anchor ) . '"' : ''; ?>>
	<div class="uk-container">
		<h2><?php echo ipi_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		<?php if ( get_sub_field( 'text' ) ) : ?>
			<p><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
		<?php endif; ?>
	</div>

	<div class="uk-position-relative uk-margin-large-top" uk-slider>
		<div class="uk-slider-container uk-light uk-margin">
			<div class="uk-slider-items uk-grid-small uk-child-width-4-5 uk-child-width-1-2@s uk-child-width-1-3@m uk-child-width-1-4@l">
				<?php foreach ( $ipi_posts as $ipi_post ) : ?>
					<div>
						<div class="uk-cover-container">
							<canvas width="500" height="500"></canvas>
							<?php echo get_the_post_thumbnail( $ipi_post, 'medium_large', array( 'alt' => '', 'uk-cover' => '', 'loading' => 'lazy' ) ); ?>
							<div class="uk-position-bottom uk-padding-small uk-overlay-gradient" style="padding-top:75px;">
								<h3 style="text-transform:none;"><?php echo esc_html( get_the_title( $ipi_post ) ); ?></h3>
								<a href="<?php echo esc_url( get_permalink( $ipi_post ) ); ?>" class="uk-link-text"><?php esc_html_e( 'Read More', 'ipi' ); ?><span class="uk-hidden-visually"> <?php echo esc_html( get_the_title( $ipi_post ) ); ?></span></a>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="uk-container">
			<div class="insights-controls">
				<a href="#" class="uk-slidenav" uk-slidenav-previous uk-slider-item="previous" aria-label="<?php esc_attr_e( 'Previous', 'ipi' ); ?>"></a>
				<a href="<?php echo esc_url( $ipi_news ? get_permalink( $ipi_news ) : home_url( '/' ) ); ?>" class="uk-button uk-button-contrast alt"><?php esc_html_e( 'Read All', 'ipi' ); ?></a>
				<a href="#" class="uk-slidenav" uk-slidenav-next uk-slider-item="next" aria-label="<?php esc_attr_e( 'Next', 'ipi' ); ?>"></a>
			</div>
		</div>
	</div>
</div>
