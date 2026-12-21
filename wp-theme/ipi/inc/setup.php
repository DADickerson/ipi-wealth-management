<?php
/**
 * Theme supports, menus, assets.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus( array(
		'primary' => __( 'Main menu (desktop and mobile)', 'ipi' ),
		'login'   => __( 'Login links (top bar, mobile menu)', 'ipi' ),
		'footer'  => __( 'Footer columns (top level = column heading)', 'ipi' ),
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'ipi-fonts', 'https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap', array(), null );
	wp_enqueue_style( 'ipi-uikit', ipi_asset( 'css/uikit.min.css' ), array(), IPI_VERSION );
	wp_enqueue_style( 'ipi-layout', ipi_asset( 'css/layout.css' ), array( 'ipi-uikit' ), IPI_VERSION );
	wp_enqueue_style( 'ipi-site', ipi_asset( 'css/site.css' ), array( 'ipi-layout' ), IPI_VERSION );

	// UIkit runs in the head (as in the static build) so components initialise before paint.
	wp_enqueue_script( 'ipi-uikit', ipi_asset( 'js/uikit.min.js' ), array(), IPI_VERSION, false );
	wp_enqueue_script( 'ipi-uikit-icons', ipi_asset( 'js/uikit-icons.min.js' ), array( 'ipi-uikit' ), IPI_VERSION, false );
	wp_enqueue_script( 'ipi-site', ipi_asset( 'js/site.js' ), array( 'ipi-uikit' ), IPI_VERSION, array( 'strategy' => 'defer', 'in_footer' => false ) );
} );

add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

// Favicons from the theme until a Site Icon is set in the Customizer.
add_action( 'wp_head', function () {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" type="image/png" href="%s">' . "\n", esc_url( ipi_asset( 'images/favicon.png' ) ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( ipi_asset( 'images/apple-touch-icon.png' ) ) );
}, 5 );

// Meta description from the page's SEO field (or a post's excerpt), unless an SEO plugin handles it.
add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || ! is_singular() ) {
		return;
	}
	$desc = ipi_acf_active() ? get_field( 'meta_description' ) : '';
	if ( ! $desc && has_excerpt() ) {
		$desc = get_the_excerpt();
	}
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $desc ) ) );
	}
}, 2 );

// News & Insights shows six articles per page, as in the static design.
add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_home() || $query->is_category() ) ) {
		$query->set( 'posts_per_page', 6 );
		$query->set( 'ignore_sticky_posts', true );
		// The featured story has its own block on News & Insights, so it isn't repeated in the grid.
		if ( $query->is_home() ) {
			$featured = ipi_featured_post_id();
			if ( $featured ) {
				$query->set( 'post__not_in', array( $featured ) );
			}
		}
	}
} );

// Pages are edited through ACF sections, so they use the classic screen.
add_filter( 'use_block_editor_for_post_type', function ( $use, $post_type ) {
	return 'page' === $post_type ? false : $use;
}, 10, 2 );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
