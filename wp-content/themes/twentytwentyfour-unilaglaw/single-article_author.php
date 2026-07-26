<?php
/**
 * Single article_author template.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/article-author/content', 'article-author' );
endwhile;

get_footer();
