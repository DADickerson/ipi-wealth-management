<?php
/**
 * Pages are built from ACF sections. A page without sections falls back to a title band and its content.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	if ( ! ipi_render_sections() ) {
		get_template_part( 'template-parts/components/page-hero', null, array( 'heading' => esc_html( get_the_title() ) ) );
		echo '<div class="uk-section uk-section-default"><div class="uk-container uk-container-small article-body">';
		the_content();
		echo '</div></div>';
	}
endwhile;

get_footer();
