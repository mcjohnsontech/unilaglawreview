<?php
/**
 * Single volume template.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/volume/content', 'volume' );
endwhile;

get_footer();
