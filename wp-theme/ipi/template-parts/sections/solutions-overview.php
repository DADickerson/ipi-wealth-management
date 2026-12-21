<?php
/**
 * Solutions overview: pill buttons that jump to each solution block below.
 * (The static page also attached a UIkit switcher to the pills pointing at an element that
 * didn't exist; the pills only need uk-scroll, and site.js highlights the one on screen.)
 */

defined( 'ABSPATH' ) || exit;

$ipi_blocks = array_values( array_filter( (array) get_sub_field( 'blocks' ) ) );
foreach ( $ipi_blocks as $ipi_i => $ipi_block ) {
	$ipi_blocks[ $ipi_i ]['anchor'] = sanitize_title( $ipi_block['anchor'] ? $ipi_block['anchor'] : ( $ipi_block['pill'] ? $ipi_block['pill'] : 'solution-' . ( $ipi_i + 1 ) ) );
}
$ipi_rows      = array( array_slice( $ipi_blocks, 0, 3 ), array_slice( $ipi_blocks, 3 ) );
$ipi_row_style = 'background-color: #fff; border: 2px solid #1e294a; list-style: none; margin: 0; padding-left: 0;';
?>
<div class="uk-section uk-section-large uk-section-default" style="background: linear-gradient(to bottom, #ebe5dc 0%, #ffffff 100%);">
	<div class="uk-container">
		<div class="uk-width-1-1@m uk-margin-auto">
			<h2 class="uk-text-center"><?php echo ipi_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>

			<nav class="pill-container" style="max-width: 680px; margin-left: auto; margin-right: auto;" aria-label="<?php esc_attr_e( 'Jump to a solution', 'ipi' ); ?>">
				<?php foreach ( $ipi_rows as $ipi_r => $ipi_row ) : ?>
					<?php if ( $ipi_row ) : ?>
						<ul class="pill-row uk-flex uk-flex-center uk-border-pill uk-flex-nowrap uk-padding-small<?php echo 0 === $ipi_r && $ipi_rows[1] ? ' uk-margin-small-bottom' : ''; ?>" style="<?php echo esc_attr( $ipi_row_style ); ?>">
							<?php foreach ( $ipi_row as $ipi_block ) : ?>
								<li style="margin: 0 4px;">
									<a href="#<?php echo esc_attr( $ipi_block['anchor'] ); ?>" uk-scroll class="pill-nav-button uk-button uk-button-small uk-border-pill"><?php echo esc_html( $ipi_block['pill'] ? $ipi_block['pill'] : $ipi_block['eyebrow'] ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>

			<div class="uk-width-3-4@m uk-margin-auto uk-margin-large-top">
				<?php foreach ( $ipi_blocks as $ipi_block ) : ?>
					<div id="<?php echo esc_attr( $ipi_block['anchor'] ); ?>" class="uk-margin-large-top fps-block">
						<?php if ( $ipi_block['eyebrow'] ) : ?>
							<p class="uk-text-center" style="color: rgb(157, 159, 132); margin-bottom: 0.1em;"><?php echo esc_html( $ipi_block['eyebrow'] ); ?></p>
						<?php endif; ?>
						<h3 class="uk-text-center uk-text-capitalize" style="margin-top: 0;"><?php echo esc_html( $ipi_block['heading'] ); ?></h3>

						<div class="uk-container">
							<div class="uk-child-width-1-2@m uk-margin-top uk-grid" uk-grid>
								<div>
									<div class="uk-text-left">
										<?php if ( $ipi_block['text'] ) : ?>
											<p><?php echo esc_html( $ipi_block['text'] ); ?></p>
										<?php endif; ?>
										<?php ipi_check_list( $ipi_block['list'] ); ?>
										<?php echo ipi_link( $ipi_block['link'], 'uk-button uk-button-tri uk-margin-top' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
									</div>
								</div>
								<div<?php echo $ipi_block['image_first'] ? ' class="uk-flex-first@m"' : ''; ?>>
									<?php echo ipi_img( $ipi_block['image'], array( 'alt' => '' ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>
