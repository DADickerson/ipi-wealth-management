<?php
/**
 * Footer: menu columns, logo, firm statement and disclosures (all editable in Menus and Site Settings).
 */

defined( 'ABSPATH' ) || exit;

$ipi_columns = ipi_menu_tree( 'footer' );
$ipi_broker  = ipi_opt( 'brokercheck', 'https://brokercheck.finra.org/' );
$ipi_docs    = (array) ipi_opt( 'disclosure_links', array() );
?>
</main>

<footer class="footer uk-section uk-section-primary uk-preserve-color uk-text-contrast">
	<div class="uk-container">

		<?php if ( $ipi_columns ) : ?>
			<div class="uk-child-width-1-2 uk-child-width-1-3@s uk-child-width-1-6@l uk-grid-medium uk-margin-large-bottom" uk-grid>
				<?php foreach ( $ipi_columns as $ipi_col ) : ?>
					<div<?php echo false !== stripos( $ipi_col->title, 'contact' ) ? ' id="contact"' : ''; ?>>
						<ul class="uk-nav">
							<li class="uk-parent">
								<?php echo ipi_menu_link( $ipi_col ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<?php if ( $ipi_col->children ) : ?>
									<ul class="uk-nav-sub">
										<?php foreach ( $ipi_col->children as $ipi_item ) : ?>
											<li><?php echo ipi_menu_link( $ipi_item ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</li>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="uk-margin uk-flex uk-flex-between uk-flex-middle uk-flex-wrap" style="gap:16px;">
			<?php echo ipi_logo( 'footer-logo', true, null ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<a href="#top" class="back-top" uk-scroll><?php esc_html_e( 'Back to top', 'ipi' ); ?> <span uk-icon="icon: arrow-up"></span></a>
		</div>
		<hr style="opacity:.3;" />

		<?php if ( ipi_opt( 'firm_line' ) ) : ?>
			<p class="font7"><?php echo esc_html( ipi_opt( 'firm_line' ) ); ?></p>
		<?php endif; ?>

		<div class="font6 lh3">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php esc_html_e( 'Member FINRA/SIPC', 'ipi' ); ?> &nbsp; &nbsp; <?php esc_html_e( 'Check the background of this firm on', 'ipi' ); ?> <a class="inline-link" href="<?php echo esc_url( $ipi_broker ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'FINRA’s BrokerCheck', 'ipi' ); ?></a></p>

			<?php if ( $ipi_docs ) : ?>
				<p class="disclosure-links">
					<?php
					$ipi_out = array();
					foreach ( $ipi_docs as $ipi_doc ) {
						if ( empty( $ipi_doc['label'] ) ) {
							continue;
						}
						$ipi_out[] = ! empty( $ipi_doc['url'] )
							? '<a class="inline-link" href="' . esc_url( $ipi_doc['url'] ) . '" target="_blank" rel="noopener">' . esc_html( $ipi_doc['label'] ) . '</a>'
							: esc_html( $ipi_doc['label'] );
					}
					echo implode( ' | ', $ipi_out ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
					?>
				</p>
			<?php endif; ?>

			<?php echo wp_kses_post( ipi_opt( 'legal' ) ); ?>
		</div>

	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
