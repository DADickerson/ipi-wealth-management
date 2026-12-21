<?php
/**
 * Prints a meta description: the page excerpt, or the site tagline.
 * Steps aside when an SEO plugin is active.
 */
add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) ) {
		return;
	}
	$text = is_singular() && has_excerpt() ? get_the_excerpt() : get_bloginfo( 'description' );
	$text = trim( wp_strip_all_tags( $text ) );
	if ( '' !== $text ) {
		echo '<meta name="description" content="' . esc_attr( $text ) . '">' . "\n";
	}
}, 1 );
