<?php
/**
 * Photo band with a heading on the left and a "Read More" link list on the right.
 * With no links entered it lists the solution pages, so a new solution shows up by itself.
 */

defined( 'ABSPATH' ) || exit;

$ipi_links = array();
foreach ( (array) get_sub_field( 'links' ) as $ipi_row ) {
	if ( ! empty( $ipi_row['link']['url'] ) ) {
		$ipi_links[] = array( 'url' => $ipi_row['link']['url'], 'title' => $ipi_row['link']['title'], 'target' => $ipi_row['link']['target'] );
	}
}
if ( ! $ipi_links ) {
	foreach ( ipi_solution_pages() as $ipi_page ) {
		$ipi_links[] = array( 'url' => get_permalink( $ipi_page ), 'title' => get_the_title( $ipi_page ), 'target' => '' );
	}
}
?>
<div class="uk-position-relative uk-clearfix split split-prairie">
	<div class="uk-width-2-3 uk-float-right split-media">
		<div class="uk-position-relative uk-visible-toggle" tabindex="-1" uk-slideshow="ratio: 1460:712; min-height:550px;">
			<div class="uk-slideshow-items">
				<div><?php echo ipi_img( get_sub_field( 'image' ), array( 'alt' => '', 'uk-cover' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
			<div class="uk-position-cover uk-overlay-primary"></div>
		</div>
	</div>

	<div class="overlay uk-position-top-left uk-width-2-5 prairie"></div>

	<div class="uk-position-center uk-width-1-1 split-text">
		<div class="uk-container">
			<div uk-grid>
				<div class="uk-width-2-5@m">
					<h2 class="title"><?php echo ipi_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
					<?php if ( get_sub_field( 'subheading' ) ) : ?>
						<p><?php echo esc_html( get_sub_field( 'subheading' ) ); ?></p>
					<?php endif; ?>
				</div>
				<div class="uk-width-expand">&nbsp;</div>
				<div class="uk-width-2-5@m">
					<ul class="uk-list uk-list-divider learn-more-list">
						<?php foreach ( $ipi_links as $ipi_link ) : ?>
							<li>
								<a href="<?php echo esc_url( $ipi_link['url'] ); ?>"<?php echo $ipi_link['target'] ? ' target="' . esc_attr( $ipi_link['target'] ) . '" rel="noopener"' : ''; ?>>
									<?php echo esc_html( $ipi_link['title'] ); ?>
									<span class="arrow"><span class="text"><?php esc_html_e( 'Read More', 'ipi' ); ?></span><span uk-icon="icon: arrow-right; ratio: .8"></span></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>
