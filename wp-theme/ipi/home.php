<?php
/**
 * News & Insights (the Posts page) and its category pages.
 *
 * The static page filtered and paged 15 hard-coded cards in JavaScript. Here the category
 * buttons are real category pages and the page numbers are WordPress pagination, so every
 * article and filter has its own address and works without JavaScript.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$ipi_news_id = (int) get_option( 'page_for_posts' );
$ipi_news    = $ipi_news_id ? get_permalink( $ipi_news_id ) : home_url( '/' );
$ipi_field   = function ( $name, $default ) use ( $ipi_news_id ) {
	$value = ( ipi_acf_active() && $ipi_news_id ) ? get_field( $name, $ipi_news_id ) : '';
	return $value ? $value : $default;
};
$ipi_cat     = is_category() ? get_queried_object() : null;
$ipi_paged   = max( 1, (int) get_query_var( 'paged' ) );

if ( $ipi_cat ) {
	get_template_part( 'template-parts/components/page-hero', null, array(
		'heading' => $ipi_cat->name,
		'lead'    => $ipi_cat->description ? $ipi_cat->description : $ipi_field( 'news_lead', '' ),
		'crumbs'  => array(
			( $ipi_news_id ? get_the_title( $ipi_news_id ) : __( 'News & Insights', 'ipi' ) ) => $ipi_news,
			$ipi_cat->name => '',
		),
	) );
} else {
	get_template_part( 'template-parts/components/page-hero', null, array(
		'heading' => $ipi_field( 'news_heading', __( 'Insights &amp; News', 'ipi' ) ),
		'lead'    => $ipi_field( 'news_lead', __( 'Don’t Miss The Latest From Our Team', 'ipi' ) ),
		'crumbs'  => array( ( $ipi_news_id ? get_the_title( $ipi_news_id ) : __( 'News & Insights', 'ipi' ) ) => '' ),
	) );
}

// Featured story: first page of the main News page only.
$ipi_featured = ( ! $ipi_cat && 1 === $ipi_paged ) ? ipi_featured_post_id() : 0;
if ( $ipi_featured ) :
	$GLOBALS['post'] = get_post( $ipi_featured ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	setup_postdata( $GLOBALS['post'] );
	?>
	<div class="uk-section uk-section-default">
		<div class="uk-container">
			<h2 class="title"><?php echo ipi_heading( $ipi_field( 'featured_heading', 'Featured <em>Story</em>' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<article class="news-featured uk-margin-medium-top">
				<div class="uk-grid-collapse uk-child-width-1-2@m uk-flex-middle" uk-grid>
					<div>
						<a href="<?php the_permalink(); ?>" class="news-featured-media" tabindex="-1" aria-hidden="true">
							<?php the_post_thumbnail( 'large', array( 'alt' => '' ) ); ?>
						</a>
					</div>
					<div>
						<div class="news-featured-body">
							<?php ipi_news_meta(); ?>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<?php if ( has_excerpt() ) : ?>
								<p><?php echo esc_html( get_the_excerpt() ); ?></p>
							<?php endif; ?>
							<p><a href="<?php the_permalink(); ?>" class="uk-button uk-button-primary"><?php esc_html_e( 'Read Article', 'ipi' ); ?></a></p>
						</div>
					</div>
				</div>
			</article>
		</div>
	</div>
	<?php
	wp_reset_postdata();
endif;

global $wp_query;
$ipi_total = (int) $wp_query->found_posts;
$ipi_per   = max( 1, (int) $wp_query->get( 'posts_per_page' ) );
$ipi_from  = ( $ipi_paged - 1 ) * $ipi_per + 1;
$ipi_to    = $ipi_from + (int) $wp_query->post_count - 1;
?>
<div class="uk-section uk-section-default<?php echo $ipi_featured ? ' uk-padding-remove-top' : ''; ?>" id="articles">
	<div class="uk-container">

		<div class="news-head">
			<h2 class="uk-margin-remove"><?php echo ipi_heading( $ipi_field( 'list_heading', 'Latest <em>Articles</em>' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php $ipi_cats = ipi_news_categories(); ?>
			<?php if ( count( $ipi_cats ) > 1 ) : ?>
				<ul class="news-filter" aria-label="<?php esc_attr_e( 'Filter articles', 'ipi' ); ?>">
					<li<?php echo $ipi_cat ? '' : ' class="uk-active"'; ?>><a href="<?php echo esc_url( $ipi_news ); ?>#articles"<?php echo $ipi_cat ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'All', 'ipi' ); ?></a></li>
					<?php foreach ( $ipi_cats as $ipi_c ) : ?>
						<?php $ipi_on = $ipi_cat && (int) $ipi_cat->term_id === (int) $ipi_c->term_id; ?>
						<li<?php echo $ipi_on ? ' class="uk-active"' : ''; ?>><a href="<?php echo esc_url( get_category_link( $ipi_c ) ); ?>#articles"<?php echo $ipi_on ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $ipi_c->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php if ( have_posts() ) : ?>
			<ul class="uk-child-width-1-2@s uk-child-width-1-3@m uk-grid-match news-grid" uk-grid>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li><?php get_template_part( 'template-parts/components/news-card' ); ?></li>
				<?php endwhile; ?>
			</ul>

			<div class="news-paging">
				<p class="news-count"><?php echo esc_html( sprintf( /* translators: 1: first, 2: last, 3: total */ __( 'Showing %1$d–%2$d of %3$d articles', 'ipi' ), $ipi_from, $ipi_to, $ipi_total ) ); ?></p>
				<?php
				$ipi_links = paginate_links( array(
					'type'      => 'array',
					'prev_text' => '<span uk-pagination-previous></span><span class="uk-hidden-visually">' . esc_html__( 'Previous page', 'ipi' ) . '</span>',
					'next_text' => '<span uk-pagination-next></span><span class="uk-hidden-visually">' . esc_html__( 'Next page', 'ipi' ) . '</span>',
					'add_fragment' => '#articles',
				) );
				if ( $ipi_links ) :
					?>
					<ul class="uk-pagination news-pages" aria-label="<?php esc_attr_e( 'Article pages', 'ipi' ); ?>">
						<?php foreach ( $ipi_links as $ipi_link ) : ?>
							<li<?php echo false !== strpos( $ipi_link, 'current' ) ? ' class="uk-active"' : ''; ?>><?php echo $ipi_link; // phpcs:ignore WordPress.Security.EscapeOutput -- core markup. ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php else : ?>
			<p class="news-count"><?php esc_html_e( 'No articles in this category yet.', 'ipi' ); ?></p>
		<?php endif; ?>

	</div>
</div>

<?php
get_template_part( 'template-parts/components/cta-band' );

get_footer();
