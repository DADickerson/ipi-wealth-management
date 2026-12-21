<?php
/**
 * Numbered steps (home "Simplify Your Life", Let's Connect "What Happens Next").
 */

defined( 'ABSPATH' ) || exit;

$ipi_anchor = sanitize_title( (string) get_sub_field( 'anchor' ) );
$ipi_muted  = 'muted' === get_sub_field( 'background' );
$ipi_steps  = array_filter( (array) get_sub_field( 'steps' ) );
?>
<div class="uk-section uk-section-large <?php echo $ipi_muted ? 'uk-section-muted' : 'uk-section-default'; ?>"<?php echo $ipi_anchor ? ' id="' . esc_attr( $ipi_anchor ) . '"' : ''; ?>>
	<div class="uk-container">

		<h2 class="title"><?php echo ipi_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>

		<?php if ( $ipi_steps ) : ?>
			<div class="uk-child-width-1-3@m uk-grid-divider uk-grid-large uk-margin-large-top steps" uk-grid>
				<?php foreach ( array_values( $ipi_steps ) as $ipi_i => $ipi_step ) : ?>
					<div>
						<h3 class="uk-text-secondary uk-margin-small">#<?php echo (int) $ipi_i + 1; ?></h3>
						<h3 class="uk-margin-small"><?php echo esc_html( $ipi_step['title'] ); ?></h3>
						<div class="font8 lh3"><p><?php echo esc_html( $ipi_step['text'] ); ?></p></div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php ipi_button( get_sub_field( 'button' ), 'primary-alt' ); ?>

	</div>
</div>
