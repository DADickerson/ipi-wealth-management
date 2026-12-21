<?php
/**
 * Blue title band with breadcrumbs (News, articles, Let's Connect), followed by the striped divider.
 * Args: heading, lead, crumbs (label => url, current page last), meta (bool: show category/date), small (narrow container).
 */

defined( 'ABSPATH' ) || exit;

$ipi_a = wp_parse_args( $args, array(
	'heading' => '',
	'lead'    => '',
	'crumbs'  => null,
	'meta'    => false,
	'small'   => false,
) );

if ( null === $ipi_a['crumbs'] ) {
	$ipi_a['crumbs'] = array( wp_strip_all_tags( get_the_title() ) => '' );
}
?>
<div class="page-hero bg-chambray">
	<div class="uk-container<?php echo $ipi_a['small'] ? ' uk-container-small' : ''; ?>">
		<ul class="uk-breadcrumb page-crumbs">
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ipi' ); ?></a></li>
			<?php foreach ( $ipi_a['crumbs'] as $ipi_label => $ipi_url ) : ?>
				<li><?php echo $ipi_url ? '<a href="' . esc_url( $ipi_url ) . '">' . esc_html( $ipi_label ) . '</a>' : '<span>' . esc_html( $ipi_label ) . '</span>'; ?></li>
			<?php endforeach; ?>
		</ul>
		<?php if ( $ipi_a['meta'] ) : ?>
			<?php ipi_news_meta(); ?>
		<?php endif; ?>
		<h1 class="uk-margin-small"><?php echo ipi_heading( $ipi_a['heading'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1>
		<?php if ( $ipi_a['lead'] ) : ?>
			<p class="page-hero-lead"><?php echo wp_kses( $ipi_a['lead'], array( 'br' => array() ) ); ?></p>
		<?php endif; ?>
	</div>
</div>
<?php
ipi_border_lines();
