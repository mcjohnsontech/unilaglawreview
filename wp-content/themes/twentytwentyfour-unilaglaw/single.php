<?php
/**
 * Default single-post fallback.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="ulr-single">
	<div class="wrap">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ulr-single__article' ); ?>>
				<header class="pagehead">
					<h1><?php the_title(); ?></h1>
				</header>
				<div class="ulr-editor-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
