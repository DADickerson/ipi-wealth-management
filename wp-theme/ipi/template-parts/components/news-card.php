<?php
/**
 * Article card for the News grid and "More Insights". Uses the current post.
 */

defined( 'ABSPATH' ) || exit;
?>
<article class="news-card">
	<a href="<?php the_permalink(); ?>" class="news-card-media" tabindex="-1" aria-hidden="true">
		<?php the_post_thumbnail( 'medium_large', array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
	</a>
	<div class="news-card-body">
		<?php ipi_news_meta(); ?>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( has_excerpt() ) : ?>
			<p><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
		<a href="<?php the_permalink(); ?>" class="news-more"><?php esc_html_e( 'Read More', 'ipi' ); ?><span class="uk-hidden-visually"> <?php the_title(); ?></span> <span uk-icon="icon: arrow-right; ratio: .8"></span></a>
	</div>
</article>
