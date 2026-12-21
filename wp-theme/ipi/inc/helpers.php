<?php
/**
 * Output helpers shared by the templates.
 */

defined( 'ABSPATH' ) || exit;

function ipi_acf_active() {
	return function_exists( 'get_field' );
}

/** Value from Site Settings (ACF options page), or $default when empty. */
function ipi_opt( $name, $default = '' ) {
	if ( ! ipi_acf_active() ) {
		return $default;
	}
	$value = get_field( $name, 'option' );
	return ( null === $value || false === $value || '' === $value || array() === $value ) ? $default : $value;
}

function ipi_asset( $path ) {
	return IPI_URI . '/assets/' . ltrim( $path, '/' );
}

/** Attachment ID from an ACF image array or an ID. */
function ipi_img_id( $image ) {
	if ( is_array( $image ) ) {
		return (int) ( isset( $image['ID'] ) ? $image['ID'] : ( isset( $image['id'] ) ? $image['id'] : 0 ) );
	}
	return (int) $image;
}

/**
 * <img> for an attachment. Lazy by default; pass 'loading' => false above the fold.
 * Falls back to a plain tag for files WordPress can't size (SVG).
 */
function ipi_img( $image, $attrs = array(), $size = 'full' ) {
	$id = ipi_img_id( $image );
	if ( ! $id ) {
		return '';
	}
	$attrs = array_merge( array( 'loading' => 'lazy' ), $attrs );
	$html  = wp_get_attachment_image( $id, $size, false, $attrs );
	if ( $html ) {
		return $html;
	}
	$url = wp_get_attachment_url( $id );
	if ( ! $url ) {
		return '';
	}
	if ( ! isset( $attrs['alt'] ) ) {
		$attrs['alt'] = get_post_meta( $id, '_wp_attachment_image_alt', true );
	}
	$out = '<img src="' . esc_url( $url ) . '"';
	foreach ( $attrs as $key => $value ) {
		if ( false === $value || null === $value ) {
			continue;
		}
		$out .= ' ' . esc_attr( $key ) . ( '' === $value ? '' : '="' . esc_attr( $value ) . '"' );
	}
	return $out . '>';
}

function ipi_img_url( $image, $size = 'full' ) {
	$id = ipi_img_id( $image );
	return $id ? (string) wp_get_attachment_image_url( $id, $size ) : '';
}

/** Inline background-image declaration for an image ('' when none). */
function ipi_bg( $image, $size = 'full' ) {
	$url = ipi_img_url( $image, $size );
	return $url ? 'background-image:url(\'' . esc_url( $url ) . '\');' : '';
}

/** UIkit button classes for a button style choice. */
function ipi_button_class( $style ) {
	$map = array(
		'primary'      => 'uk-button uk-button-primary',
		'primary-alt'  => 'uk-button uk-button-primary alt',
		'contrast-alt' => 'uk-button uk-button-contrast alt',
		'secondary'    => 'uk-button uk-button-secondary',
		'tri'          => 'uk-button uk-button-tri',
	);
	return isset( $map[ $style ] ) ? $map[ $style ] : $map['primary'];
}

/** Anchor for an ACF link array. */
function ipi_link( $link, $class = '', $default_title = '' ) {
	if ( empty( $link['url'] ) ) {
		return '';
	}
	$title  = ! empty( $link['title'] ) ? $link['title'] : ( $default_title ? $default_title : __( 'Learn More', 'ipi' ) );
	$target = ! empty( $link['target'] ) ? ' target="' . esc_attr( $link['target'] ) . '" rel="noopener"' : '';
	return sprintf( '<a href="%s"%s%s>%s</a>', esc_url( $link['url'] ), $class ? ' class="' . esc_attr( $class ) . '"' : '', $target, esc_html( $title ) );
}

/** Button paragraph for an ACF link and a style. */
function ipi_button( $link, $style = 'primary', $p_class = '' ) {
	$a = ipi_link( $link, ipi_button_class( $style ) );
	if ( $a ) {
		echo '<p' . ( $p_class ? ' class="' . esc_attr( $p_class ) . '"' : '' ) . '>' . $a . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in ipi_link().
	}
}

/** The current ACF row's "buttons" repeater, one paragraph per button (as in the static build). */
function ipi_buttons() {
	$rows = get_sub_field( 'buttons' );
	foreach ( (array) $rows as $row ) {
		if ( ! empty( $row['link'] ) ) {
			ipi_button( $row['link'], isset( $row['style'] ) ? $row['style'] : 'primary' );
		}
	}
}

/** Heading text: editors may use <em> for the italic accent and Enter for a line break. */
function ipi_heading( $text ) {
	return wp_kses( nl2br( trim( (string) $text ), false ), array( 'em' => array(), 'br' => array(), 'strong' => array() ) );
}

/** "With {Wealthbox}" → With <span class="hl">Wealthbox</span> (gold accent words). */
function ipi_highlight( $text ) {
	$text = esc_html( (string) $text );
	return preg_replace( '/\{([^}]+)\}/', '<span style="color:#fc6;">$1</span>', $text );
}

/** Non-empty trimmed lines of a textarea value. */
function ipi_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

/** <ul class="lightening-list"> from textarea lines. */
function ipi_check_list( $text, $alt = false ) {
	$lines = ipi_lines( $text );
	if ( ! $lines ) {
		return;
	}
	echo '<ul class="lightening-list' . ( $alt ? ' alt' : '' ) . '">';
	foreach ( $lines as $line ) {
		echo '<li>' . esc_html( $line ) . '</li>';
	}
	echo '</ul>';
}

/**
 * The striped divider. Each one gets its own pattern id: the static pages reused one id,
 * so every divider on a page drew in the first one's color (the gold line showed navy).
 */
function ipi_border_lines( $color = 'navy', $background = '' ) {
	$stroke = 'gold' === $color ? '#F0C660' : '#1E294A';
	$id     = wp_unique_id( 'ipi-lines-' );
	$style  = $background && preg_match( '/^#[0-9a-f]{3,8}$/i', $background ) ? ' style="background-color:' . $background . ';"' : '';
	printf(
		'<div class="border-lines"%1$s aria-hidden="true"><svg class="diagonal-border" viewBox="0 0 500 10" preserveAspectRatio="none"><defs><pattern id="%2$s" patternUnits="userSpaceOnUse" width="5" height="10" patternTransform="rotate(20)"><line x1="0" y1="0" x2="0" y2="10" stroke="%3$s" stroke-width="1"/></pattern></defs><rect width="100%%" height="10" fill="url(#%2$s)" /></svg></div>',
		$style, // phpcs:ignore WordPress.Security.EscapeOutput -- validated hex.
		esc_attr( $id ),
		esc_attr( $stroke )
	);
}

function ipi_page_link( $path ) {
	$page = get_page_by_path( $path );
	return $page ? get_permalink( $page ) : home_url( '/' . trim( $path, '/' ) . '/' );
}

function ipi_connect_url( $topic = '' ) {
	$url = ipi_page_link( 'connect' );
	return $topic ? add_query_arg( 'topic', $topic, $url ) : $url;
}

function ipi_phone_href( $phone ) {
	$digits = preg_replace( '/\D+/', '', (string) $phone );
	if ( 10 === strlen( $digits ) ) {
		$digits = '1' . $digits;
	}
	return 'tel:+' . $digits;
}

function ipi_map_url() {
	$link = ipi_opt( 'map_link' );
	if ( $link ) {
		return $link;
	}
	$address = preg_replace( '/\s+/', ' ', (string) ipi_opt( 'address', '226 W Eldorado Street Decatur, IL 62522' ) );
	return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $address );
}

/** The firm's logo (white SVG by default). */
function ipi_logo( $class = 'logo', $lazy = true, $size = array( 230, 39 ) ) {
	$alt   = get_bloginfo( 'name' );
	$image = ipi_opt( 'logo' );
	if ( $image ) {
		return ipi_img( $image, array( 'alt' => $alt, 'class' => $class, 'loading' => $lazy ? 'lazy' : false ) );
	}
	return sprintf(
		'<img src="%s" alt="%s" class="%s"%s%s>',
		esc_url( ipi_asset( 'images/logo.svg' ) ),
		esc_attr( $alt ),
		esc_attr( $class ),
		$size ? sprintf( ' width="%d" height="%d"', $size[0], $size[1] ) : '',
		$lazy ? ' loading="lazy"' : ''
	);
}

/* ----------------------------------------------------------------------
 * Menus
 * ---------------------------------------------------------------------- */

/** Top-level items of a menu location with ->children and ->is_current / ->is_ancestor set. */
function ipi_menu_tree( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations[ $location ] );
	if ( ! $items ) {
		return array();
	}
	$current = (int) get_queried_object_id();
	// Articles and category pages belong to News & Insights.
	if ( is_singular( 'post' ) || is_category() || is_home() ) {
		$current = (int) get_option( 'page_for_posts' );
	}
	$tree = array();
	foreach ( $items as $item ) {
		// Only real pages/posts count as "current": anchor links like /#about would otherwise all light up on the home page.
		$item->is_current  = 'post_type' === $item->type && $current && (int) $item->object_id === $current;
		$item->is_ancestor = false;
		$item->children    = array();
		if ( ! $item->menu_item_parent ) {
			$tree[ $item->ID ] = $item;
		}
	}
	foreach ( $items as $item ) {
		if ( $item->menu_item_parent && isset( $tree[ $item->menu_item_parent ] ) ) {
			$tree[ $item->menu_item_parent ]->children[] = $item;
			if ( $item->is_current ) {
				$tree[ $item->menu_item_parent ]->is_ancestor = true;
			}
		}
	}
	// A solution page also lights up its parent ("Solutions") when it isn't in the menu itself.
	if ( is_page() && $current ) {
		$parents = get_post_ancestors( $current );
		foreach ( $tree as $item ) {
			if ( 'post_type' === $item->type && in_array( (int) $item->object_id, $parents, true ) ) {
				$item->is_ancestor = true;
			}
		}
	}
	return $tree;
}

function ipi_menu_link( $item, $class = '', $inner = '' ) {
	$target = $item->target ? ' target="' . esc_attr( $item->target ) . '" rel="noopener"' : '';
	$label  = esc_html( $item->title );
	if ( $item->description && false !== strpos( $item->description, "\n" ) ) {
		$label = nl2br( esc_html( $item->description ), false );
	}
	return sprintf(
		'<a href="%s"%s%s%s>%s%s</a>',
		esc_url( $item->url ),
		$class ? ' class="' . esc_attr( $class ) . '"' : '',
		$target,
		$item->is_current ? ' aria-current="page"' : '',
		$label,
		$inner
	);
}

/** <li> class for an item in a UIkit nav. */
function ipi_menu_li_class( $item, $extra = '' ) {
	$classes = array_filter( array( $extra, ( $item->is_current || $item->is_ancestor ) ? 'uk-active' : '' ) );
	return $classes ? ' class="' . esc_attr( implode( ' ', $classes ) ) . '"' : '';
}

/* ----------------------------------------------------------------------
 * Sections
 * ---------------------------------------------------------------------- */

/** Renders the page's flexible-content sections. Returns false when there are none. */
function ipi_render_sections( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! ipi_acf_active() || ! have_rows( 'sections', $post_id ) ) {
		return false;
	}
	while ( have_rows( 'sections', $post_id ) ) {
		the_row();
		get_template_part( 'template-parts/sections/' . str_replace( '_', '-', get_row_layout() ) );
	}
	return true;
}

/** Child pages of the Solutions page, in menu order. */
function ipi_solution_pages() {
	$parent = get_page_by_path( 'solutions' );
	if ( ! $parent ) {
		return array();
	}
	return get_pages( array(
		'parent'      => $parent->ID,
		'sort_column' => 'menu_order,post_title',
		'post_status' => 'publish',
	) );
}

/** Card image for a solution page: its hero photo, else the featured image. */
function ipi_solution_card_image( $page_id ) {
	$card = (int) get_post_meta( $page_id, 'card_image', true );
	if ( $card ) {
		return $card;
	}
	$layouts = get_post_meta( $page_id, 'sections', true );
	if ( is_array( $layouts ) ) {
		foreach ( array_values( $layouts ) as $i => $layout ) {
			if ( 'split_hero' === $layout ) {
				$image = (int) get_post_meta( $page_id, 'sections_' . $i . '_image', true );
				if ( $image ) {
					return $image;
				}
			}
		}
	}
	return (int) get_post_thumbnail_id( $page_id );
}

/* ----------------------------------------------------------------------
 * News
 * ---------------------------------------------------------------------- */

/** Primary category of a post as WP_Term|null (skips Uncategorized). */
function ipi_post_category( $post_id = null ) {
	foreach ( get_the_category( $post_id ) as $cat ) {
		if ( 'uncategorized' !== $cat->slug ) {
			return $cat;
		}
	}
	return null;
}

/** The small category + date line above article titles. */
function ipi_news_meta( $post_id = null ) {
	$cat = ipi_post_category( $post_id );
	echo '<div class="news-meta">';
	if ( $cat ) {
		echo '<span class="news-cat">' . esc_html( $cat->name ) . '</span>';
	}
	echo '<span class="news-date">' . esc_html( get_the_date( '', $post_id ) ) . '</span></div>';
}

function ipi_read_time( $post_id = null ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

function ipi_byline( $post_id = null ) {
	$line = ipi_acf_active() ? get_field( 'author_line', $post_id ) : '';
	return $line ? $line : get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) );
}

/** News categories with posts, for the filter links. */
function ipi_news_categories() {
	return array_values( array_filter( get_categories( array( 'hide_empty' => true, 'orderby' => 'term_order' ) ), function ( $cat ) {
		return 'uncategorized' !== $cat->slug;
	} ) );
}

/** The featured story: the newest sticky post, else the newest post. */
function ipi_featured_post_id() {
	$sticky = get_option( 'sticky_posts' );
	if ( $sticky ) {
		$ids = get_posts( array( 'post__in' => $sticky, 'numberposts' => 1, 'fields' => 'ids', 'ignore_sticky_posts' => true ) );
		if ( $ids ) {
			return (int) $ids[0];
		}
	}
	$ids = get_posts( array( 'numberposts' => 1, 'fields' => 'ids' ) );
	return $ids ? (int) $ids[0] : 0;
}
