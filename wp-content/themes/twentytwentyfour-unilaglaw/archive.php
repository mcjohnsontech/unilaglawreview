<?php
/**
 * Default archive fallback.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="ulr-archive">
	<div class="wrap">
		<header class="pagehead">
			<?php the_archive_title( '<h1>', '</h1>' ); ?>
			<?php the_archive_description( '<div class="ulr-archive__description">', '</div>' ); ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="ulr-archive__items">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'ulr-archive__item' ); ?>>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No published entries were found.', 'unilaglaw' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
