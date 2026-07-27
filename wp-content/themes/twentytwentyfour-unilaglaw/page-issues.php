<?php
/**
 * Slug-specific template for the "issues" page.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="site-content" role="main" class="page-issues-page">
	<?php get_template_part( 'template-parts/page/content', 'issues' ); ?>
</main>

<?php
get_footer();
