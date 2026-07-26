<?php
/**
 * Block pattern registration for the Unilag Law Review theme.
 *
 * @package unilaglaw
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom block pattern category.
 *
 * @since 1.0.0
 */
function unilaglaw_register_block_pattern_category() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'unilaglaw',
			array(
				'label' => __( 'UNILAG Journal', 'unilaglaw' ),
			)
		);
	}
}
add_action( 'init', 'unilaglaw_register_block_pattern_category' );

/**
 * Register the journal homepage block pattern.
 *
 * @since 1.0.0
 */
function unilaglaw_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	$pattern_file = get_stylesheet_directory() . '/patterns/homepage-journal.php';

	if ( ! file_exists( $pattern_file ) ) {
		return;
	}

	register_block_pattern(
		'unilaglaw/homepage-journal',
		array(
			'title'       => __( 'Journal Homepage Landing', 'unilaglaw' ),
			'description' => __( 'A journal-style homepage layout for the UNILAG Law Review.', 'unilaglaw' ),
			'categories'  => array( 'unilaglaw', 'pages' ),
			'content'     => file_get_contents( $pattern_file ),
		)
	);
}
add_action( 'init', 'unilaglaw_register_block_patterns' );
