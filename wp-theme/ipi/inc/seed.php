<?php
/**
 * Tools > IPI Setup: one click imports the approved static-site content into WordPress
 * (images, pages and their sections, articles, menus and Site Settings).
 *
 * Safe to run again: anything that already exists with the same slug or title is left alone.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', 'flush_rewrite_rules' );

add_action( 'admin_menu', function () {
	add_management_page( __( 'IPI Setup', 'ipi' ), __( 'IPI Setup', 'ipi' ), 'manage_options', 'ipi-setup', 'ipi_seed_screen' );
} );

add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( get_option( 'ipi_seeded' ) || ! current_user_can( 'manage_options' ) || ( $screen && 'tools_page_ipi-setup' === $screen->id ) ) {
		return;
	}
	printf(
		'<div class="notice notice-info"><p>%s <a href="%s">%s</a></p></div>',
		esc_html__( 'The IPI Wealth Management theme is active.', 'ipi' ),
		esc_url( admin_url( 'tools.php?page=ipi-setup' ) ),
		esc_html__( 'Import the site content', 'ipi' )
	);
} );

function ipi_seed_screen() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'IPI Setup', 'ipi' ); ?></h1>
		<?php
		$report = get_transient( 'ipi_seed_report' );
		if ( isset( $_GET['ipi_seeded'] ) && $report ) : // phpcs:ignore WordPress.Security.NonceVerification
			delete_transient( 'ipi_seed_report' );
			?>
			<div class="notice notice-success"><p><strong><?php esc_html_e( 'Import finished.', 'ipi' ); ?></strong></p><ul style="list-style:disc; margin-left:20px;">
				<?php foreach ( $report as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul></div>
		<?php endif; ?>

		<p><?php esc_html_e( 'This imports the approved IPI content: photos into the Media Library, the Home, Solutions (with its five solution pages), News & Insights and Let’s Connect pages with all their sections, sample articles, the three menus and Site Settings. It also sets Home as the front page and News & Insights as the posts page.', 'ipi' ); ?></p>
		<p><?php esc_html_e( 'Anything that already exists with the same name is left alone, so it is safe to run more than once.', 'ipi' ); ?></p>

		<?php if ( ! function_exists( 'update_field' ) || ! function_exists( 'acf_add_options_page' ) ) : ?>
			<div class="notice notice-error inline"><p><?php esc_html_e( 'Activate Advanced Custom Fields PRO first.', 'ipi' ); ?></p></div>
		<?php else : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="ipi_seed">
				<?php wp_nonce_field( 'ipi_seed' ); ?>
				<?php submit_button( get_option( 'ipi_seeded' ) ? __( 'Run the import again', 'ipi' ) : __( 'Import content', 'ipi' ) ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

add_action( 'admin_post_ipi_seed', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'ipi' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'ipi_seed' );
	if ( ! function_exists( 'update_field' ) ) {
		wp_die( esc_html__( 'Advanced Custom Fields PRO must be active.', 'ipi' ) );
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 600 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	$report = ipi_seed();
	update_option( 'ipi_seeded', time(), false );
	set_transient( 'ipi_seed_report', $report, 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( admin_url( 'tools.php?page=ipi-setup&ipi_seeded=1' ) );
	exit;
} );

/* ----------------------------------------------------------------------
 * Helpers
 * ---------------------------------------------------------------------- */

/** Imports assets/images/{file} into the Media Library once and returns its ID. */
function ipi_seed_img( $file, $alt = '' ) {
	static $cache = array();
	if ( isset( $cache[ $file ] ) ) {
		return $cache[ $file ];
	}
	$existing = get_posts( array(
		'post_type'   => 'attachment',
		'post_status' => 'inherit',
		'numberposts' => 1,
		'fields'      => 'ids',
		'meta_key'    => '_ipi_seed_file', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'  => $file, // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	if ( $existing ) {
		return $cache[ $file ] = (int) $existing[0];
	}
	$src = IPI_DIR . '/assets/images/' . $file;
	if ( ! file_exists( $src ) ) {
		return $cache[ $file ] = 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( $file );
	if ( ! $tmp || ! copy( $src, $tmp ) ) {
		return $cache[ $file ] = 0;
	}
	$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		return $cache[ $file ] = 0;
	}
	update_post_meta( $id, '_ipi_seed_file', $file );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return $cache[ $file ] = (int) $id;
}

/** URL for a seeded page slug ("home#about", "connect?topic=advisor"), or an absolute/tel/mailto/# link as given. */
function ipi_seed_url( $target ) {
	if ( preg_match( '/^(https?:|tel:|mailto:|#)/', $target ) ) {
		return $target;
	}
	$hash  = '';
	$query = '';
	if ( false !== strpos( $target, '#' ) ) {
		list( $target, $hash ) = explode( '#', $target, 2 );
		$hash = '#' . $hash;
	}
	if ( false !== strpos( $target, '?' ) ) {
		list( $target, $query ) = explode( '?', $target, 2 );
		$query = '?' . $query;
	}
	$pages = isset( $GLOBALS['ipi_seed_pages'] ) ? $GLOBALS['ipi_seed_pages'] : array();
	if ( 'home' === $target ) {
		$url = home_url( '/' );
	} elseif ( ! empty( $pages[ $target ] ) ) {
		$url = get_permalink( $pages[ $target ] );
	} else {
		$url = home_url( '/' . $target . '/' );
	}
	return $url . $query . $hash;
}

function ipi_seed_link( $target, $title ) {
	return array( 'url' => ipi_seed_url( $target ), 'title' => $title, 'target' => '' );
}

function ipi_seed_btn( $target, $title, $style ) {
	return array( 'link' => ipi_seed_link( $target, $title ), 'style' => $style );
}

function ipi_seed_find( $post_type, $title ) {
	$found = get_posts( array(
		'post_type'   => $post_type,
		'post_status' => 'any',
		'title'       => $title,
		'numberposts' => 1,
		'fields'      => 'ids',
	) );
	return $found ? (int) $found[0] : 0;
}

/* ----------------------------------------------------------------------
 * The import
 * ---------------------------------------------------------------------- */

function ipi_seed() {
	$report = array();

	if ( '' === get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$report[] = 'Permalinks set to "Post name".';
	}

	foreach ( array( array( 'hello-world', 'post' ), array( 'sample-page', 'page' ) ) as $sample ) {
		$found = get_page_by_path( $sample[0], OBJECT, $sample[1] );
		if ( $found && 'trash' !== $found->post_status ) {
			wp_trash_post( $found->ID );
			$report[] = sprintf( 'Moved WordPress sample %s "%s" to the trash.', $sample[1], $found->post_title );
		}
	}

	// slug => [title, parent slug, menu order]
	$pages = array(
		'home'                 => array( 'Home', '', 0 ),
		'solutions'            => array( 'Solutions', '', 1 ),
		'compliance'           => array( 'Compliance', 'solutions', 0 ),
		'technology'           => array( 'Technology', 'solutions', 1 ),
		'operational-support'  => array( 'Operational Support', 'solutions', 2 ),
		'investment-solutions' => array( 'Investment Solutions', 'solutions', 3 ),
		'marketing'            => array( 'Marketing', 'solutions', 4 ),
		'news'                 => array( 'News & Insights', '', 2 ),
		'connect'              => array( 'Let’s Connect', '', 3 ),
	);
	$GLOBALS['ipi_seed_pages'] = array();
	$created                   = array();
	foreach ( $pages as $slug => $page ) {
		list( $title, $parent, $order ) = $page;
		$path     = $parent ? $parent . '/' . $slug : $slug;
		$existing = get_page_by_path( $path );
		if ( $existing ) {
			$GLOBALS['ipi_seed_pages'][ $slug ] = $existing->ID;
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => $title,
			'post_name'   => $slug,
			'post_parent' => $parent && ! empty( $GLOBALS['ipi_seed_pages'][ $parent ] ) ? $GLOBALS['ipi_seed_pages'][ $parent ] : 0,
			'menu_order'  => $order,
		), true );
		if ( ! is_wp_error( $id ) ) {
			$GLOBALS['ipi_seed_pages'][ $slug ] = $id;
			$created[]                          = $slug;
		}
	}
	$report[] = sprintf( '%d pages created, %d already existed.', count( $created ), count( $pages ) - count( $created ) );

	$ids = $GLOBALS['ipi_seed_pages'];
	if ( in_array( 'home', $created, true ) || ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
		update_option( 'page_for_posts', $ids['news'] );
		$report[] = 'Home set as the front page, News & Insights as the posts page.';
	}

	if ( ! get_field( 'phone', 'option' ) ) {
		ipi_seed_options();
		$report[] = 'Site Settings filled in.';
	}

	$report[] = ipi_seed_posts();

	$sections = ipi_seed_sections();
	$filled   = 0;
	foreach ( $created as $slug ) {
		if ( ! empty( $sections[ $slug ] ) ) {
			update_field( 'field_ipi_page_sections', $sections[ $slug ], $ids[ $slug ] );
			$filled++;
		}
	}
	$report[] = sprintf( 'Sections added to %d pages.', $filled );

	// Solution card taglines (and the Technology card's own photo, as in the static build).
	$cards = array(
		'compliance'           => 'Serve Clients Without Worry',
		'technology'           => 'Make Powerful Decisions',
		'operational-support'  => 'Evolve With Strategic Growth',
		'investment-solutions' => 'Advise Using World-Class Expertise',
		'marketing'            => 'Reach Your Audience',
	);
	foreach ( $cards as $slug => $tagline ) {
		if ( in_array( $slug, $created, true ) ) {
			update_field( 'field_ipi_card_card_tagline', $tagline, $ids[ $slug ] );
		}
	}
	if ( in_array( 'technology', $created, true ) ) {
		update_field( 'field_ipi_card_card_image', ipi_seed_img( 'hero-tech.jpg' ), $ids['technology'] );
	}

	$descriptions = array(
		'home'                 => 'IPI Wealth Management connects independent financial professionals with compliance, technology, operations, investment and marketing support.',
		'solutions'            => 'Compliance, technology, operational, investment and marketing support for independent financial professionals.',
		'compliance'           => 'A common-sense compliance partner for independent financial professionals: branch processing, audits, E&O insurance and ongoing training.',
		'technology'           => 'The IPI Technology Suite: Wealthbox, Envestnet, Docupace, Smarsh, ClientWatch and a multi-custodial approach.',
		'operational-support'  => 'Consulting, training and workflow support that helps independent financial professionals scale.',
		'investment-solutions' => 'Model portfolios, research and market commentary backed by a team of CFAs, CFPs and CPAs.',
		'marketing'            => 'Branding, social media and marketing support for independent financial professionals.',
		'connect'              => 'Contact IPI Wealth Management in Decatur, IL: call (217) 425-6340 or send us a message.',
	);
	foreach ( $descriptions as $slug => $desc ) {
		if ( in_array( $slug, $created, true ) ) {
			update_field( 'field_ipi_seo_meta_description', $desc, $ids[ $slug ] );
		}
	}

	if ( in_array( 'news', $created, true ) ) {
		update_field( 'field_ipi_news_news_heading', 'Insights &amp; News', $ids['news'] );
		update_field( 'field_ipi_news_news_lead', 'Don’t Miss The Latest From Our Team', $ids['news'] );
		update_field( 'field_ipi_news_featured_heading', 'Featured <em>Story</em>', $ids['news'] );
		update_field( 'field_ipi_news_list_heading', 'Latest <em>Articles</em>', $ids['news'] );
	}

	$report[] = ipi_seed_menus();

	flush_rewrite_rules();

	return array_filter( $report );
}

function ipi_seed_options() {
	$o = 'option';
	update_field( 'field_ipi_opt_phone', '(217) 425-6340', $o );
	update_field( 'field_ipi_opt_email', 'info@ipi.com', $o );
	update_field( 'field_ipi_opt_address', "226 W Eldorado Street\nDecatur, IL 62522", $o );
	update_field( 'field_ipi_opt_map_link', 'https://www.google.com/maps/search/?api=1&query=226+W+Eldorado+St+Decatur+IL+62522', $o );
	update_field( 'field_ipi_opt_hours', 'Hours coming soon', $o );
	update_field( 'field_ipi_opt_brokercheck', 'https://brokercheck.finra.org/', $o );

	update_field( 'field_ipi_opt_cta_image', ipi_seed_img( 'bg-extra01.jpg' ), $o );
	update_field( 'field_ipi_opt_cta_heading', "Ready To See How\nYour <em>Business</em> Can Grow?", $o );
	update_field( 'field_ipi_opt_cta_text', 'There’s so much we could do to help, but why just read about it? We look forward to learning more about your business and sharing what services would be relevant to your needs.', $o );
	update_field( 'field_ipi_opt_cta_button', ipi_seed_link( 'connect', 'Let’s Connect' ), $o );

	update_field( 'field_ipi_opt_form_email', get_option( 'admin_email' ), $o );
	update_field( 'field_ipi_opt_topics', "professional : A financial professional exploring IPI\nadvisor : Looking for an advisor\nclient : A current client\nother : Something else", $o );

	update_field( 'field_ipi_opt_article_disclosure', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.', $o );

	update_field( 'field_ipi_opt_firm_line', 'Securities and investment advice offered through Investment Planners, Inc. (Member FINRA/SIPC) and IPI Wealth Management, Inc., 226 W. Eldorado St. Decatur, IL 62522. 217-425-6340.', $o );
	$docs = array();
	foreach ( array( 'IPI Form CRS', 'IPIWM Form CRS', 'Reg BI Disclosure', 'Privacy Policy', 'Disclosures', 'Best Execution', 'Business Continuity' ) as $label ) {
		$docs[] = array( 'label' => $label, 'url' => '' );
	}
	update_field( 'field_ipi_opt_disclosure_links', $docs, $o );
	update_field( 'field_ipi_opt_legal', '<p>Securities are not FDIC insured, are not guaranteed against market risk and may lose value. All illustrations used on this website are hypothetical and assume certain facts, figures or rates of return. Some illustrations may show how a market index has performed. An investor cannot invest in an index, although there are some investments designed to mirror index performance. Past performance is not a guarantee of future results.</p>' . "\n" . '<p>Any guarantees for insurance products are based on the claims paying ability of the issuing insurance company. Annuities are long-term contracts intended for retirement purposes, and should not be purchased with funds for which there will be an immediate or short-term need, as early withdrawals can result in tax penalties and/or surrender charges. Neither IPI, IPI Wealth nor any of its financial professionals are permitted to give legal or tax advice on behalf of IPI or IPI Wealth, its subsidiaries or affiliates. Some individuals who are financial professionals of IPI and/or IPI Wealth may be attorneys or accountants and may separately provide tax advice or services under a name other than IPI and/or IPI Wealth, its subsidiaries or affiliates. For purposes of an investor’s overall financial, estate or retirement plan, IPI and/or IPI Wealth highly encourages its investors to obtain the independent advice and services of legal and tax professionals.</p>', $o );
}

function ipi_seed_posts() {
	$cats = array(
		'insights' => 'Insights',
		'market'   => 'Market Commentary',
		'press'    => 'Press Releases',
	);
	$cat_ids = array();
	foreach ( $cats as $slug => $name ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( ! $term ) {
			$new  = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
			$term = is_wp_error( $new ) ? null : get_term( $new['term_id'], 'category' );
		}
		$cat_ids[ $slug ] = $term ? (int) $term->term_id : 0;
	}

	$body = '<p class="article-lead">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim.</p>' . "\n\n"
		. '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis.</p>' . "\n\n"
		. '<h2>Section <em>Heading</em></h2>' . "\n\n"
		. '<p>Lorem ipsum dolor sit amet, consectetur.</p>' . "\n\n"
		. '<ul class="lightening-list"><li>Key point one</li><li>Key point two</li><li>Key point three</li></ul>' . "\n\n"
		. '<blockquote><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut.</p><cite>[Name], [Title]</cite></blockquote>' . "\n\n"
		. '<h2>Another <em>Heading</em></h2>' . "\n\n"
		. '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed. <a href="' . esc_url( ipi_seed_url( 'connect' ) ) . '">contact the IPI team</a> with questions.</p>';

	$summary = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.';
	// Oldest first; the featured story is published last so it is the newest.
	$posts = array(
		array( 'Article title nine', 'press', 'compliance-img2.jpg' ),
		array( 'Article title eight', 'market', 'photo01.jpg' ),
		array( 'Article title seven', 'insights', 'cta01.jpg' ),
		array( 'Article title six', 'press', 'cta03.jpg' ),
		array( 'Article title five', 'market', 'cta02.jpg' ),
		array( 'Article title four', 'insights', 'blog04.jpg' ),
		array( 'Article title three', 'press', 'blog03.jpg' ),
		array( 'Article title two', 'market', 'blog02.jpg' ),
		array( 'Article title one', 'insights', 'blog01.jpg' ),
		array( 'Featured article title', 'insights', 'compliance-img1.jpg', true ),
	);
	$made  = 0;
	$count = count( $posts );
	foreach ( $posts as $i => $p ) {
		$title = 'TBD' . $p[0];
		if ( ipi_seed_find( 'post', $title ) ) {
			continue;
		}
		$featured = ! empty( $p[3] );
		$id       = wp_insert_post( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $title,
			'post_content'  => $body,
			'post_excerpt'  => $featured ? 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim.' : $summary,
			'post_category' => array_filter( array( $cat_ids[ $p[1] ] ) ),
			'post_date'     => wp_date( 'Y-m-d H:i:s', time() - ( $count - $i ) * DAY_IN_SECONDS ),
		), true );
		if ( is_wp_error( $id ) ) {
			continue;
		}
		$thumb = ipi_seed_img( $p[2] );
		if ( $thumb ) {
			set_post_thumbnail( $id, $thumb );
		}
		update_field( 'field_ipi_post_author_line', '[Author Name], [Title]', $id );
		if ( $featured ) {
			stick_post( $id );
		}
		$made++;
	}
	return sprintf( '%d sample articles added (with sample text).', $made );
}

/** Flexible-content rows for each page, keyed by slug. */
function ipi_seed_sections() {
	$img  = 'ipi_seed_img';
	$link = 'ipi_seed_link';
	$btn  = 'ipi_seed_btn';

	$solution_cta = array(
		'acf_fc_layout' => 'cta_band',
		'image'         => $img( 'FPS-bottom.jpg' ),
		'heading'       => 'Solutions For Your Business',
		'text'          => 'We want to see you succeed. Let’s talk about how our services can move your business forward.',
		'button'        => $link( 'connect', 'Contact The IPI Team' ),
	);
	$other  = array( 'acf_fc_layout' => 'solution_cards', 'heading' => 'Explore Other Solutions For Your Business' );
	$lines  = array( 'acf_fc_layout' => 'border_lines', 'color' => 'navy' );
	$finder = $link( 'connect?topic=advisor', 'Find an Advisor' );

	$hero = function ( $image, $heading, $text ) use ( $img ) {
		return array(
			'acf_fc_layout' => 'split_hero',
			'image'         => $img( $image ),
			'color'         => 'chambray',
			'size'          => 'short',
			'eyebrow'       => 'Financial Professional Support',
			'heading'       => $heading,
			'text'          => $text,
		);
	};
	$angles = array(
		'acf_fc_layout' => 'accordion',
		'heading'       => 'Strengthen Your Business From All Angles',
		'items'         => array(
			array( 'title' => 'Increase Efficiency', 'text' => 'From in-person or virtual consulting to training seminars and workflow solutions, IPI works to find growth opportunities for your business.' ),
			array( 'title' => 'Streamline Operations', 'text' => 'Get powerful tools to optimize multiple aspects of your operations including portfolio construction and client communications.' ),
			array( 'title' => 'Grow At Your Own Pace', 'text' => 'Benefit from a scalable structure and pricing model that brings value at every stage of your business.' ),
		),
	);
	$placeholder_row = function ( $what ) {
		return array(
			'heading'     => 'Feature Heading',
			'text'        => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.',
			'list'        => "Benefit one\nBenefit two\nBenefit three",
			'image'       => 0,
			'image_first' => 1,
		);
	};

	return array(

		'home' => array(
			array(
				'acf_fc_layout' => 'split_hero',
				'image'         => $img( 'hero01.jpg' ),
				'color'         => 'dirt',
				'size'          => 'tall',
				'eyebrow'       => 'IPI Investment Solutions',
				'heading'       => 'Independence Doesn’t Mean <em>Going It Alone</em>',
				'text'          => 'The freedom to be independent. With the power of connection. At IPI Wealth Management, we connect financial professionals with holistic support, so that you can thrive and focus on your clients.',
				'buttons'       => array(
					$btn( '#about', 'Learn More About IPI', 'primary' ),
					$btn( 'connect?topic=advisor', 'Find an Advisor', 'primary-alt' ),
				),
			),
			$lines,
			array(
				'acf_fc_layout' => 'intro_cards',
				'anchor'        => 'about',
				'heading'       => 'Personalized Service <em>For Your Needs.</em>',
				'text'          => 'We take the time to learn about you and your business so that we can effectively serve you. Whether you’re just starting as an independent advisor, or looking to grow, our team is equipped to support your business needs.',
				'cards'         => array(
					array( 'image' => $img( 'cta01.jpg' ), 'icon' => $img( 'cta-icon01-white.png' ), 'heading' => "Establish Your Business\n<em>with Personalized Support</em>", 'text' => 'We work with independent financial professionals across the country. Whether you know what your next steps are or not, we’ll help you identify which services benefit your business most and help get you set up.' ),
					array( 'image' => $img( 'cta02.jpg' ), 'icon' => $img( 'cta-icon02-white.png' ), 'heading' => "Grow to your Potential\n<em>with Scalable Services</em>", 'text' => 'For over XX years, we’ve supported independent financial professionals in taking their business to the next level. We can help you refine your marketing, elevate the level of market research you have access to, and even train your team to utilize more efficient technology solutions.' ),
					array( 'image' => $img( 'cta03.jpg' ), 'icon' => $img( 'cta-icon03-white.png' ), 'heading' => "Strengthen Client Relationships\n<em>with Streamlined Operations</em>", 'text' => 'Remain competitive now and into the future. Our services are designed to help you serve your clients for years to come. From optimizing client reports to developing succession plans, we’ve partnered with financial professionals who aim for lasting success and client satisfaction.' ),
				),
			),
			array(
				'acf_fc_layout' => 'split_text',
				'anchor'        => 'services',
				'image'         => $img( 'photo01.jpg' ),
				'heading'       => 'Focus On What <em>You Do Best</em>',
				'content'       => "<p>What would it feel like to have a dedicated partner helping your practice? Someone that collaborates with you on compliance, technology, investment and operational solutions?</p>\n<p><strong>Freedom</strong></p>\n<p>Our goal is to help you be free to truly own your business.</p>",
				'button'        => $link( 'solutions', 'Our Services' ),
			),
			array(
				'acf_fc_layout' => 'split_links',
				'image'         => $img( 'bg-home01.jpg' ),
				'heading'       => 'Your Vision. Our Support. <em>Success Simplified.</em>',
				'subheading'    => 'Effective Solutions For Your Business',
			),
			$lines,
			array(
				'acf_fc_layout' => 'steps',
				'anchor'        => 'get-started',
				'background'    => 'default',
				'heading'       => 'Simplify Your Life <em>With A Simple Call.</em>',
				'steps'         => ipi_seed_steps(),
				'button'        => $link( 'connect', 'Get Started' ),
			),
			array(
				'acf_fc_layout' => 'scroller',
				'items'         => "National Footprint\nWorld-Class Capabilities\nMulti-Generational\nAverage Advisor Tenure of [XX] Years\nTop RIA Firm",
			),
			array(
				'acf_fc_layout' => 'values',
				'anchor'        => 'values',
				'heading'       => 'Believe In <em>Something Bigger</em>',
				'content'       => "<p>We believe that what you build should reflect what you believe and should truly serve the lives of the people you work with. At IPI Wealth Management, there isn’t a hidden agenda. We want to build a better future.</p>\n<p>With you.</p>",
				'button'        => $link( 'solutions', 'Our Solutions' ),
				'images'        => array_values( array_filter( array( $img( 'collage01.jpg' ), $img( 'collage02.jpg' ), $img( 'collage03.jpg' ), $img( 'collage04.jpg' ), $img( 'collage05.jpg' ), $img( 'collage06.jpg' ) ) ) ),
			),
			array( 'acf_fc_layout' => 'border_lines', 'color' => 'gold' ),
			array(
				'acf_fc_layout' => 'insights',
				'anchor'        => 'insights',
				'heading'       => 'Insights &amp; News',
				'text'          => 'Don’t Miss The Latest From Our Team',
				'count'         => 4,
			),
			array( 'acf_fc_layout' => 'cta_band' ),
		),

		'solutions' => array(
			array(
				'acf_fc_layout' => 'split_hero',
				'image'         => $img( 'hero-FPS.jpg' ),
				'color'         => 'chambray',
				'size'          => 'tall',
				'eyebrow'       => 'Financial Professional Support',
				'heading'       => 'The Tools You Need. When You Need Them.',
				'text'          => 'It’s all about you and your clients. When you need a solution, we have an answer—for your business now and as you grow into the future.',
				'buttons'       => array( $btn( 'connect?topic=advisor', 'Find an Advisor', 'contrast-alt' ) ),
			),
			array( 'acf_fc_layout' => 'border_lines', 'color' => 'navy', 'background' => '#EAE4DC' ),
			array(
				'acf_fc_layout' => 'solutions_overview',
				'heading'       => 'Win In Every Area Of Your Business',
				'blocks'        => array(
					array( 'pill' => 'Compliance', 'anchor' => 'comp', 'eyebrow' => 'Compliance', 'heading' => 'Serve Clients Without Worry', 'text' => 'Your reputation is your business. We’re here to help you protect that. The trust you build with clients is of the utmost importance. You don’t have time to worry about the ambiguity of compliance regulations. With our team by your side, you can be confident that we’re doing our due diligence to protect your business.', 'list' => "Choose a structure that suits your needs\nStrengthen your client focus\nAvoid reputational risk", 'link' => $link( 'compliance', 'Learn More' ), 'image' => $img( 'FPS-img1.jpg' ), 'image_first' => 0 ),
					array( 'pill' => 'Technology', 'anchor' => 'tech', 'eyebrow' => 'Technology', 'heading' => 'Make Powerful Decisions', 'text' => 'Access the industry’s leading technology solutions for your business needs. Streamline your management process, offer more to your clients in less time and harness data with a click of a button.', 'list' => "Simplify data aggregation\nOptimize performance reporting\nTrack tasks\nOffload meticulous operations\nGo paperless", 'link' => $link( 'technology', 'Learn More' ), 'image' => $img( 'FPS-img2.jpg' ), 'image_first' => 1 ),
					array( 'pill' => 'Operations', 'anchor' => 'ops', 'eyebrow' => 'Operations', 'heading' => 'Evolve With Strategic Growth', 'text' => 'Stay agile and adapt to the ever-changing industry with our tailored advice and solutions. We’ll collaborate closely with you to support your business growth at every stage. Ready to bring your vision to life?', 'list' => ipi_seed_ops_list(), 'link' => $link( 'operational-support', 'Learn More' ), 'image' => $img( 'FPS-img3.jpg' ), 'image_first' => 0 ),
					array( 'pill' => 'Investment Solutions', 'anchor' => 'invest', 'eyebrow' => 'Investment Solutions', 'heading' => 'Advise Using World-Class Expertise', 'text' => ipi_seed_invest_text(), 'list' => ipi_seed_invest_list(), 'link' => $link( 'investment-solutions', 'Learn More' ), 'image' => $img( 'FPS-img4.jpg' ), 'image_first' => 1 ),
					array( 'pill' => 'Marketing', 'anchor' => 'market', 'eyebrow' => 'Marketing', 'heading' => 'Reach your audience', 'text' => ipi_seed_marketing_text(), 'list' => ipi_seed_marketing_list(), 'link' => $link( 'marketing', 'Learn More' ), 'image' => $img( 'FPS-img5.jpg' ), 'image_first' => 0 ),
				),
			),
			array(
				'acf_fc_layout' => 'cta_band',
				'image'         => $img( 'FPS-bottom.jpg' ),
				'heading'       => 'Partner With IPI',
				'text'          => 'We want to see you succeed. Let’s talk about how our services can move your business forward.',
				'button'        => $link( 'connect', 'Contact The IPI Team' ),
			),
		),

		'compliance' => array(
			$hero( 'hero-compliance.jpg', 'IPI Compliance Solutions', 'With a strong compliance partner, you can protect your business and your clients’ trust. We take the responsibility of compliance seriously, so that you can focus on serving your clients.' ),
			$lines,
			array(
				'acf_fc_layout' => 'accordion',
				'heading'       => 'Benefit From A Proficient Compliance Partner',
				'items'         => array(
					array( 'title' => 'Focus On Your Clients', 'text' => 'We take a common sense approach to compliance, so that you can focus on what you do best.' ),
					array( 'title' => 'Gain Peace-Of-Mind', 'text' => 'Offload the stress, knowing you’re choosing a compliance partner you can trust.' ),
					array( 'title' => 'Protect Your Business', 'text' => 'You no longer have to track every regulation on your own, rather you can rely on IPI to help track and make common sense policy to keep you in compliance with new rules and regulations.' ),
				),
			),
			array(
				'acf_fc_layout' => 'feature_rows',
				'title'         => 'Serve Your Clients Without Worry',
				'text_layout'   => 'narrow',
				'rows'          => array(
					array( 'heading' => 'Grow Your Business Without Headache', 'text' => 'You should be able to focus on your clients without the stress of the fine print—let us handle that for you. Whether you’re just getting your business off the ground, ready to grow or looking to try something new, our compliance department is ready to handle your needs.', 'list' => "Branch Processing, Registration and Education\nErrors and Omissions Insurance\nAudits to help find and fix issues before regulators do\nOngoing training and compliance education required by regulators", 'image' => $img( 'compliance-img1.jpg', 'Team collaboration' ), 'image_first' => 0 ),
					array( 'heading' => 'A Flexible Structure', 'text' => 'We are here to learn what you need and offer services that fit your business type and model whether you’re a fee or commission business.', 'list' => "Stay compliant\nServices to suit your business—now and into the future\nHave a line of defense against fines, suspensions and other repercussions by working with an experienced compliance team\nReceive a compliance package that works with your team and your needs", 'image' => $img( 'compliance-img2.jpg', 'Team collaboration' ), 'image_first' => 0 ),
					array( 'heading' => 'Hear Something Other Than “No”', 'text' => 'We’re here to work side-by-side with you, not against you. In everything you do, the goal is to make decisions that build trust with your clients.', 'list' => "Receive Guidance\nProtect Your Reputation\nBuild Upon Trust and Integrity", 'image' => $img( 'compliance-img3.jpg', 'Team collaboration' ), 'image_first' => 0 ),
				),
				'button'        => $finder,
			),
			$other,
			$solution_cta,
		),

		'technology' => array(
			$hero( 'hero-tech2.0.jpg', 'IPI Technology Solutions', 'As technology advances, so should you. Make your business more efficient without the extra burden. With IPI, you can seamlessly integrate technology solutions that offer flexibility according to your needs and ambition.' ),
			$lines,
			array(
				'acf_fc_layout' => 'accordion',
				'heading'       => 'Access A Powerful Suite Of Technology',
				'items'         => array(
					array( 'title' => 'Save Time', 'text' => 'From client management to performance reports, you could save hours with the right technology.' ),
					array( 'title' => 'Be Efficient', 'text' => 'Turn your headaches into simple clicks. Automate processes to get the job done.' ),
					array( 'title' => 'Do More', 'text' => 'When the tech is doing its job, you can focus on providing your clients with more personalized value.' ),
				),
			),
			array(
				'acf_fc_layout' => 'intro_split',
				'heading'       => 'Technology As Innovative As You',
				'subheading'    => 'Seamless Integration',
				'text'          => 'Every financial professionals’ practice has a unique set of needs when it comes to the utilization of technology. That’s why the IPI Technology Suite is designed to offer you flexibility. You can choose from various technologies to customize a package that makes the most sense for equipping your office and your innovative appetite.',
			),
			array(
				'acf_fc_layout' => 'feature_rows',
				'text_layout'   => 'narrow',
				'rows'          => array(
					array( 'heading' => 'See It All At Once', 'subheading' => 'With {Wealthbox}', 'text' => 'Efficiently manage multiple aspects of your practice in one platform.', 'list' => "Wealthbox benefit one\nWealthbox benefit two\nWealthbox benefit three", 'image' => $img( 'tech-img1.jpg', 'Team collaboration' ), 'image_first' => 0 ),
					array( 'heading' => 'Review Data at a Glance', 'subheading' => 'With {Envestnet}', 'text' => 'A powerful data aggregation, advising, and performance reporting platform. Envestnet makes it possible for you to see your clients’ holdings across all custodians and held-away accounts (401(k)s, 529s, trusts, etc.).', 'list' => "Access market research and advising tools\nGenerate proposals and custom reports\nPortfolio tracking toward investment targets", 'image' => $img( 'tech-img2.jpg', 'Team collaboration' ), 'image_first' => 0 ),
					array( 'heading' => 'Encrypt and Store Documents Online', 'subheading' => 'With {Docupace}', 'text' => 'IPI’s paperless office and automated document generation solution. Docupace utilizes secure encryption and cyber security technologies to store and protect data.', 'list' => "Software that is SEC/FINRA compliant\nState-of-the-art document storage\nCapability with other technology for increased automation", 'image' => $img( 'tech-img3.jpg', 'Team collaboration' ), 'image_first' => 0 ),
					array( 'heading' => 'Automate Delivery of Disclosures', 'subheading' => 'With {Docupace}', 'text' => 'Within Docupace is IPI’s automated Form CRS & Reg BI Disclosure delivery solution.', 'list' => "Generate and deliver disclosures electronically\nOr create a log when you personally deliver it to your client", 'image' => $img( 'tech-img4.jpg', 'Team collaboration' ), 'image_first' => 0 ),
					array( 'heading' => 'Archive Your Digital Footprint', 'subheading' => 'With {Smarsh} & {Cell Trust}', 'text' => 'IPI’s solution for email delivery and archival of email and business-related social media accounts.', 'list' => "Microsoft Outlook and Outlook Web App are included\nSynchronize with your smart phone and tablet email\nText message archive through Cell Trust", 'image' => $img( 'tech-img5.jpg', 'Team collaboration' ), 'image_first' => 0 ),
					array( 'heading' => 'Receive Helpful Cybersecurity Reports', 'subheading' => 'With {ClientWatch}', 'text' => 'A valuable monitoring and reporting tool to help IPI find potential cybersecurity vulnerabilities within your practice.', 'list' => "Remain compliant with the recent cybersecurity rule changes and expectations\nManage the internal cybersecurity policies\nKeep up with any new training requirements", 'image' => $img( 'tech-img6.jpg', 'Team collaboration' ), 'image_first' => 0 ),
					array( 'heading' => 'Explore Open Architecture Options', 'subheading' => 'With {A Multi-Custodial Approach}', 'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod.', 'list' => "We are an advocate for true open architecture and transparent pricing, so that you can provide the right services at a competitive price\nCustodians include RBC Clearing & Custody, Schwab Institutional, and Trade PMR", 'image' => $img( 'tech-img7.jpg', 'Team collaboration' ), 'image_first' => 0 ),
				),
				'button'        => $finder,
			),
			$other,
			$solution_cta,
		),

		'operational-support' => array(
			$hero( 'hero-os.jpg', 'IPI Operational Support', 'IPI Wealth Management leads with innovation, bringing financial professionals the power of industry-leading solutions at an individual level. We provide efficient and effective operational support, meeting you where you are today and partnering in your business’s future growth.' ),
			$lines,
			$angles,
			array(
				'acf_fc_layout' => 'feature_rows',
				'title'         => 'Evolve With Strategic Growth',
				'text_layout'   => 'wide',
				'rows'          => array(
					array( 'heading' => 'Operational Support', 'text' => 'Stay agile and adapt to the ever-changing industry with our tailored advice and solutions. We’ll collaborate closely with you to support your business growth at every stage. Ready to bring your vision to life?', 'list' => ipi_seed_ops_list(), 'image' => $img( 'FPS-img3.jpg' ), 'image_first' => 0 ),
					$placeholder_row( 'operational support' ),
				),
				'button'        => $finder,
			),
			array(
				'acf_fc_layout' => 'partner_band',
				'heading'       => 'Partner With IPI',
				'text'          => 'We want to see you succeed. Let’s talk about how our operational support can move your business forward.',
				'button'        => $link( 'connect', 'Contact The IPI Team' ),
				'side_heading'  => 'Why Work With Us',
				'side_text'     => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut.',
			),
			$other,
			$solution_cta,
		),

		'investment-solutions' => array(
			$hero( 'hero-investment.jpg', 'IPI Investment Support', 'Make decisions with authority and precision, backed by customized strategies, world-class research and a powerhouse investment committee.' ),
			$lines,
			$angles,
			array(
				'acf_fc_layout' => 'feature_rows',
				'title'         => 'Advise Using World-Class Expertise',
				'text_layout'   => 'wide',
				'rows'          => array(
					array( 'heading' => 'Investment Solutions', 'text' => ipi_seed_invest_text(), 'list' => ipi_seed_invest_list(), 'image' => $img( 'FPS-img4.jpg' ), 'image_first' => 0 ),
					$placeholder_row( 'investment' ),
				),
				'button'        => $finder,
			),
			$other,
			$solution_cta,
		),

		'marketing' => array(
			$hero( 'hero-marketing.jpg', 'IPI Marketing Support', 'Today’s RIA landscape is filled with competition and more ways to reach someone than ever before. This evolving environment naturally leads to marketing questions such as: Are you effectively connecting with your target audience? And are you conveying your value? These are key questions we can help answer.' ),
			$lines,
			$angles,
			array(
				'acf_fc_layout' => 'feature_rows',
				'title'         => 'Reach your audience',
				'text_layout'   => 'wide',
				'rows'          => array(
					// The static page had the whole footer menu pasted into this list; only the five benefits are kept.
					array( 'heading' => 'Marketing', 'text' => ipi_seed_marketing_text(), 'list' => ipi_seed_marketing_list(), 'image' => $img( 'FPS-img5.jpg' ), 'image_first' => 0 ),
					$placeholder_row( 'marketing' ),
				),
				'button'        => $finder,
			),
			$other,
			$solution_cta,
		),

		'connect' => array(
			array( 'acf_fc_layout' => 'page_hero', 'heading' => 'Let’s <em>Connect</em>', 'lead' => 'We look forward to learning more about your business and sharing what services would be relevant to your needs.' ),
			array(
				'acf_fc_layout' => 'connect',
				'heading'       => 'Start The <em>Conversation</em>',
				'text'          => 'Tell us a little about yourself and a member of our team will reach out.',
				'note'          => 'Please don’t include account numbers or other sensitive personal information in this form.',
			),
			array(
				'acf_fc_layout' => 'steps',
				'background'    => 'muted',
				'heading'       => 'What Happens <em>Next</em>',
				'steps'         => ipi_seed_steps(),
			),
		),
	);
}

function ipi_seed_steps() {
	return array(
		array( 'title' => 'Speak With Our Team', 'text' => 'First, we want to get to know you as a person. It’s not about your book of business for us. We’re a high-touch organization founded on strong values, and we want to be sure we’re the right fit for what you’re looking for.' ),
		array( 'title' => 'Receive a Custom Plan', 'text' => 'We don’t have a one-size-fits-all approach. We’re concerned with people, so we’ll do everything we can to learn about your unique needs and your business to determine what will benefit you most.' ),
		array( 'title' => 'Connect to Strong Network', 'text' => 'When you’re ready to leverage a network that’s solely focused on serving you, your experience will be personalized to your business needs. We will help you through each step and make the transition as simple as possible.' ),
	);
}

function ipi_seed_ops_list() {
	return "Scale your capabilities\nAccess a full suite of business support\nStreamline your technology\nManage assets with ease\nTrain your teams in person or virtually\nRefine your marketing\nImprove your research\nPrepare a succession plan";
}

function ipi_seed_invest_text() {
	return 'Access customized strategies, world-class research, and capital markets insight that are backed by a powerhouse investment committee. Our Investment Solutions allow you to make decisions with authority and precision. This isn’t just an investment resource, it’s a competitive edge.';
}

function ipi_seed_invest_list() {
	return "Insights from a team of CFAs, CFPs, and CPAs\nTimely economic commentary and market reviews\nAccess developed model portfolios\nSeamlessly operate on multiple trading platforms\nConnect with top-tier investment managers";
}

function ipi_seed_marketing_text() {
	return 'Distinguish yourself as a valuable resource and avoid getting lost in the crowd. We have the tools to elevate your brand, social media presence, web pages, and other marketing materials, whether you use your own brand or the IPI brand. Our marketing team is dedicated to supporting your needs, and you will rarely incur additional charges for their expertise.';
}

function ipi_seed_marketing_list() {
	return "Flexible branding options\nTarget your audience\nStrengthen your brand presence\nMarket to your community\nElevate your advertising";
}

/* ----------------------------------------------------------------------
 * Menus
 * ---------------------------------------------------------------------- */

function ipi_seed_menus() {
	$made = array();

	if ( ipi_seed_menu( 'Main Menu', 'primary', array(
		array( 'About IPI', 'home#about' ),
		array( 'Solutions', 'solutions', array(
			array( 'All Solutions', 'solutions' ),
			array( 'Compliance', 'compliance' ),
			array( 'Technology', 'technology' ),
			array( 'Operational Support', 'operational-support' ),
			array( 'Investment Solutions', 'investment-solutions' ),
			array( 'Marketing', 'marketing' ),
		) ),
		array( 'For Clients', 'home#values' ),
		array( 'For Advisors', 'home#get-started' ),
		array( 'News & Insights', 'news' ),
	) ) ) {
		$made[] = 'Main Menu';
	}

	if ( ipi_seed_menu( 'Login Links', 'login', array(
		array( 'Professional Login', '#' ),
		array( 'Advisor Login', '#' ),
	) ) ) {
		$made[] = 'Login Links';
	}

	if ( ipi_seed_menu( 'Footer Columns', 'footer', array(
		array( 'About IPI', 'home#about', array(
			array( 'Your Local Office', 'connect' ),
			array( 'Mission & Values', 'home#values' ),
			array( 'Leadership & Team', '#' ),
			array( 'History', '#' ),
		) ),
		array( 'Advisor Solutions', 'solutions', array(
			array( 'Compliance', 'compliance' ),
			array( 'Technology', 'technology' ),
			array( 'Operational Support', 'operational-support' ),
			array( 'Investment Solutions', 'investment-solutions' ),
			array( 'Marketing', 'marketing' ),
		) ),
		array( 'For Advisors', 'home#get-started', array(
			array( 'Types of Advisors', '#' ),
			array( 'Success Stories', '#' ),
			array( 'FAQs', '#' ),
		) ),
		array( 'News', 'news', array(
			array( 'Insights', 'category:insights' ),
			array( 'Press Releases', 'category:press' ),
		) ),
		array( 'Login', '#', array(
			array( 'Professional', '#' ),
			array( 'Advisor', '#' ),
		) ),
		array( 'Contact', 'connect', array(
			array( '(217) 425-6340', 'tel:+12174256340' ),
			array( 'info@ipi.com', 'mailto:info@ipi.com' ),
			array( '226 W Eldorado Street, Decatur, IL 62522', 'https://www.google.com/maps/search/?api=1&query=226+W+Eldorado+St+Decatur+IL+62522', array(), "226 W Eldorado Street\nDecatur, IL 62522" ),
			array( 'LinkedIn', '#' ),
		) ),
	) ) ) {
		$made[] = 'Footer Columns';
	}

	return $made ? 'Menus created: ' . implode( ', ', $made ) . '.' : '';
}

function ipi_seed_menu( $name, $location, $items ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$existing  = wp_get_nav_menu_object( $name );
	if ( $existing ) {
		if ( empty( $locations[ $location ] ) ) {
			$locations[ $location ] = $existing->term_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
		return false;
	}
	$menu_id = wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return false;
	}
	foreach ( $items as $item ) {
		ipi_seed_menu_item( $menu_id, $item, 0 );
	}
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	return true;
}

/** Item: [title, target, children, two-line label]. Targets: page slug, "category:slug", or a URL. */
function ipi_seed_menu_item( $menu_id, $item, $parent ) {
	$title    = $item[0];
	$target   = $item[1];
	$children = isset( $item[2] ) ? $item[2] : array();
	$pages    = $GLOBALS['ipi_seed_pages'];

	$args = array(
		'menu-item-title'     => $title,
		'menu-item-status'    => 'publish',
		'menu-item-parent-id' => $parent,
	);
	if ( ! empty( $item[3] ) ) {
		$args['menu-item-description'] = $item[3];
	}
	if ( 0 === strpos( $target, 'category:' ) ) {
		$term = get_term_by( 'slug', substr( $target, 9 ), 'category' );
		if ( $term ) {
			$args['menu-item-type']      = 'taxonomy';
			$args['menu-item-object']    = 'category';
			$args['menu-item-object-id'] = $term->term_id;
		}
	} elseif ( isset( $pages[ $target ] ) && 'home' !== $target ) {
		$args['menu-item-type']      = 'post_type';
		$args['menu-item-object']    = 'page';
		$args['menu-item-object-id'] = $pages[ $target ];
	}
	if ( empty( $args['menu-item-type'] ) ) {
		$args['menu-item-type'] = 'custom';
		$args['menu-item-url']  = ipi_seed_url( $target );
	}

	$id = wp_update_nav_menu_item( $menu_id, 0, $args );
	if ( is_wp_error( $id ) ) {
		return;
	}
	foreach ( $children as $child ) {
		ipi_seed_menu_item( $menu_id, $child, $id );
	}
}
