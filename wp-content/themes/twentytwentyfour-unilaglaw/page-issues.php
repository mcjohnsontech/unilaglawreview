<?php
/**
 * Template Name: Issue Listing
 *
 * A custom page template for listing all issues grouped by volume.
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
