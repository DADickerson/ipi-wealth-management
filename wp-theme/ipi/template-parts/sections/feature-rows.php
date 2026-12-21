<?php
/**
 * Blue band of text + photo rows (the body of every solution page).
 * A row without a photo shows the dashed placeholder from the static build.
 */

defined( 'ABSPATH' ) || exit;

$ipi_rows   = array_values( array_filter( (array) get_sub_field( 'rows' ) ) );
$ipi_title  = get_sub_field( 'title' );
$ipi_narrow = 'narrow' === get_sub_field( 'text_layout' );
?>
<div class="uk-section uk-section-large uk-text-contrast uk-position-relative<?php echo $ipi_narrow ? ' uk-background-cover' : ''; ?> bg-not-chambray">
	<?php if ( $ipi_narrow ) : ?>
		<div class="uk-position-cover"></div>
	<?php endif; ?>
	<?php if ( $ipi_title ) : ?>
		<div class="uk-container uk-margin-large-bottom">
			<div class="uk-width-1-2@m">
				<h2 class="title-alt"><?php echo ipi_heading( $ipi_title ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			</div>
		</div>
	<?php endif; ?>

	<?php foreach ( $ipi_rows as $ipi_i => $ipi_row ) : ?>
		<div class="uk-container uk-position-relative<?php echo $ipi_i ? ' uk-margin-xlarge-top' : ''; ?>">
			<div class="uk-grid-medium uk-child-width-1-2@m<?php echo $ipi_narrow ? '' : ' uk-flex-middle'; ?>" uk-grid>
				<div>
					<div class="<?php echo $ipi_narrow ? 'uk-width-3-4@m' : 'uk-width-5-6@l'; ?>">
						<h2><?php echo esc_html( $ipi_row['heading'] ); ?></h2>
						<?php if ( $ipi_row['subheading'] ) : ?>
							<h3><?php echo ipi_highlight( $ipi_row['subheading'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?></h3>
						<?php endif; ?>
						<?php if ( $ipi_row['text'] ) : ?>
							<p><?php echo esc_html( $ipi_row['text'] ); ?></p>
						<?php endif; ?>
						<?php ipi_check_list( $ipi_row['list'], true ); ?>
					</div>
				</div>
				<div<?php echo $ipi_row['image_first'] ? ' class="uk-flex-first@m"' : ''; ?>>
					<?php if ( $ipi_row['image'] ) : ?>
						<?php echo ipi_img( $ipi_row['image'], array( 'class' => 'uk-width-1-1 uk-border-rounded uk-box-shadow-large' ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php else : ?>
						<div class="ph-photo uk-border-rounded"><?php esc_html_e( 'Placeholder photo', 'ipi' ); ?></div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php endforeach; ?>

	<?php if ( get_sub_field( 'button' ) ) : ?>
		<div class="uk-container uk-text-center uk-margin-xlarge-top">
			<?php ipi_button( get_sub_field( 'button' ), 'contrast-alt' ); ?>
		</div>
	<?php endif; ?>
</div>
