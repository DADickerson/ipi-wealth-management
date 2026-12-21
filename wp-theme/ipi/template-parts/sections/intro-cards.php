<?php
/**
 * Heading, intro and up to three photo cards (home page "Personalized Service").
 */

defined( 'ABSPATH' ) || exit;

$ipi_anchor = sanitize_title( (string) get_sub_field( 'anchor' ) );
$ipi_cards  = (array) get_sub_field( 'cards' );
?>
<div class="uk-section uk-section-large uk-section-default"<?php echo $ipi_anchor ? ' id="' . esc_attr( $ipi_anchor ) . '"' : ''; ?>>
	<div class="uk-container">

		<div class="uk-width-3-4@m">
			<h2 class="title"><?php echo ipi_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php if ( get_sub_field( 'text' ) ) : ?>
				<div class="uk-width-3-4@m"><p><?php echo esc_html( get_sub_field( 'text' ) ); ?></p></div>
			<?php endif; ?>
		</div>

		<?php if ( array_filter( $ipi_cards ) ) : ?>
			<div class="uk-child-width-1-3@m uk-grid-small uk-grid-match uk-margin-large-top" uk-grid>
				<?php foreach ( $ipi_cards as $ipi_card ) : ?>
					<div>
						<div class="uk-card uk-card-body uk-card-small">
							<?php echo ipi_img( $ipi_card['image'], array( 'alt' => '', 'uk-cover' => '' ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<div class="uk-position-cover uk-overlay-secondary"></div>
							<div class="uk-position-relative uk-text-contrast">
								<?php echo ipi_img( $ipi_card['icon'], array( 'alt' => '', 'width' => 32, 'height' => 32 ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<h3 class="uk-margin-small"><?php echo ipi_heading( $ipi_card['heading'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h3>
								<p class="font8 lh3"><?php echo esc_html( $ipi_card['text'] ); ?></p>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</div>
