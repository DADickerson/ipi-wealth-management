<?php
defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/components/page-hero', null, array(
	'heading' => wp_kses( __( 'Page <em>Not Found</em>', 'ipi' ), array( 'em' => array() ) ),
	'lead'    => esc_html__( 'The page you’re looking for may have moved. Try one of these instead.', 'ipi' ),
	'crumbs'  => array( __( 'Page not found', 'ipi' ) => '' ),
) );
?>
<div class="uk-section uk-section-default">
	<div class="uk-container">
		<p>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="uk-button uk-button-primary"><?php esc_html_e( 'Home', 'ipi' ); ?></a>
			<a href="<?php echo esc_url( ipi_page_link( 'solutions' ) ); ?>" class="uk-button uk-button-primary alt"><?php esc_html_e( 'Our Solutions', 'ipi' ); ?></a>
			<a href="<?php echo esc_url( ipi_connect_url() ); ?>" class="uk-button uk-button-primary alt"><?php esc_html_e( 'Let’s Connect', 'ipi' ); ?></a>
		</p>
	</div>
</div>
<?php
get_footer();
