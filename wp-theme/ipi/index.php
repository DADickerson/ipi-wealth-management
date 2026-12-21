<?php
/**
 * Fallback for any other listing (search, author, date archives): reuses the News layout.
 */

defined( 'ABSPATH' ) || exit;

if ( is_search() || is_archive() ) {
	get_header();
	get_template_part( 'template-parts/components/page-hero', null, array(
		'heading' => esc_html( is_search() ? sprintf( /* translators: %s: search terms */ __( 'Results for “%s”', 'ipi' ), get_search_query() ) : wp_strip_all_tags( get_the_archive_title() ) ),
	) );
	echo '<div class="uk-section uk-section-default"><div class="uk-container">';
	if ( have_posts() ) {
		echo '<ul class="uk-child-width-1-2@s uk-child-width-1-3@m uk-grid-match news-grid" uk-grid>';
		while ( have_posts() ) {
			the_post();
			echo '<li>';
			get_template_part( 'template-parts/components/news-card' );
			echo '</li>';
		}
		echo '</ul>';
		the_posts_pagination();
	} else {
		echo '<p>' . esc_html__( 'Nothing found.', 'ipi' ) . '</p>';
	}
	echo '</div></div>';
	get_footer();
	return;
}

require get_theme_file_path( 'home.php' );
