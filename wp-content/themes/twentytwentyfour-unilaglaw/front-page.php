<?php
/**
 * Front page template.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
get_template_part( 'template-parts/home/content', 'front' );
get_footer();
