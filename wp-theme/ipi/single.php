<?php
/**
 * One article (article.html). Share links now carry the article's real address, and the
 * compliance disclosure comes from Site Settings so it is the same on every article.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$ipi_news_id = (int) get_option( 'page_for_posts' );
$ipi_news    = $ipi_news_id ? get_permalink( $ipi_news_id ) : home_url( '/' );

while ( have_posts() ) :
	the_post();
	$ipi_title = wp_strip_all_tags( get_the_title() );

	get_template_part( 'template-parts/components/page-hero', null, array(
		'heading' => esc_html( $ipi_title ),
		'lead'    => esc_html( sprintf( /* translators: 1: author line, 2: minutes */ __( 'By %1$s  ·  %2$d min read', 'ipi' ), ipi_byline(), ipi_read_time() ) ),
		'crumbs'  => array(
			( $ipi_news_id ? get_the_title( $ipi_news_id ) : __( 'News & Insights', 'ipi' ) ) => $ipi_news,
			__( 'Article', 'ipi' ) => '',
		),
		'meta'    => true,
		'small'   => true,
	) );

	$ipi_thumb   = get_post_thumbnail_id();
	$ipi_caption = $ipi_thumb ? wp_get_attachment_caption( $ipi_thumb ) : '';
	$ipi_url     = get_permalink();
	?>
	<div class="uk-section uk-section-default">
		<div class="uk-container uk-container-small">

			<?php if ( $ipi_thumb ) : ?>
				<figure class="article-figure">
					<?php the_post_thumbnail( 'large', array( 'loading' => false ) ); ?>
					<?php if ( $ipi_caption ) : ?>
						<figcaption><?php echo esc_html( $ipi_caption ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<article <?php post_class( 'article-body' ); ?>>
				<?php the_content(); ?>
				<?php if ( ipi_opt( 'article_disclosure' ) ) : ?>
					<p class="article-disclosure"><?php echo esc_html( ipi_opt( 'article_disclosure' ) ); ?></p>
				<?php endif; ?>
			</article>

			<div class="article-share">
				<a href="<?php echo esc_url( $ipi_news ); ?>" class="uk-button uk-button-primary alt"><span uk-icon="icon: arrow-left; ratio: .8"></span> <?php esc_html_e( 'All News', 'ipi' ); ?></a>
				<div class="article-share-links">
					<span><?php esc_html_e( 'Share', 'ipi' ); ?></span>
					<a href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( $ipi_url ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'ipi' ); ?>" uk-icon="linkedin"></a>
					<a href="<?php echo esc_url( 'mailto:?subject=' . rawurlencode( $ipi_title ) . '&body=' . rawurlencode( $ipi_url ) ); ?>" aria-label="<?php esc_attr_e( 'Share by email', 'ipi' ); ?>" uk-icon="mail"></a>
				</div>
			</div>

		</div>
	</div>
	<?php
	$ipi_related = new WP_Query( array(
		'posts_per_page'      => 3,
		'post__not_in'        => array( get_the_ID() ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	if ( $ipi_related->have_posts() ) :
		?>
		<div class="uk-section uk-section-muted">
			<div class="uk-container">
				<h2 class="title"><?php echo wp_kses( __( 'More <em>Insights</em>', 'ipi' ), array( 'em' => array() ) ); ?></h2>
				<div class="uk-child-width-1-2@s uk-child-width-1-3@m uk-grid-match news-grid related-grid uk-margin-medium-top" uk-grid>
					<?php
					while ( $ipi_related->have_posts() ) :
						$ipi_related->the_post();
						?>
						<div><?php get_template_part( 'template-parts/components/news-card' ); ?></div>
					<?php endwhile; ?>
				</div>
				<p class="uk-text-center uk-margin-large-top"><a href="<?php echo esc_url( $ipi_news ); ?>" class="uk-button uk-button-primary alt"><?php esc_html_e( 'View All News', 'ipi' ); ?></a></p>
			</div>
		</div>
		<?php
		wp_reset_postdata();
	endif;
endwhile;

get_template_part( 'template-parts/components/cta-band' );

get_footer();
