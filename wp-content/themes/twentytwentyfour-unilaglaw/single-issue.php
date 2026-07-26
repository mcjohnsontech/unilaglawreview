<?php
/**
 * Single issue template.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/issue/content', 'issue' );
endwhile;

get_footer();
