<?php
/**
 * Unilag Law Review - Child Theme Functions
 *
 * Loads parent theme styles and initializes child theme functionality.
 *
 * @package unilaglaw
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Enqueue parent theme styles.
 *
 * This is the proper way to load parent theme CSS in a child theme.
 * The parent stylesheet must load first, then child stylesheet on top.
 *
 * @since 1.0.0
 */
function unilaglaw_enqueue_styles() {
	$parent_style = 'twentytwentyfour-style';

	wp_enqueue_style(
		$parent_style,
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( 'twentytwentyfour' )->get( 'Version' )
	);

	wp_enqueue_style(
		'unilaglaw-style',
		get_stylesheet_uri(),
		array( $parent_style ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'unilaglaw_enqueue_styles' );

/**
 * Optionally enqueue externally hosted fonts.
 *
 * @since 1.1.0
 */
function unilaglaw_enqueue_fonts() {
	if ( ! apply_filters( 'unilaglaw_enable_external_fonts', false ) ) {
		return;
	}

	$font_url = (string) apply_filters(
		'unilaglaw_external_fonts_url',
		'https://fonts.googleapis.com/css2?family=Source+Serif+4:ital,opsz,wght@0,8..60,300..700;1,8..60,300..700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap'
	);
	if ( ! $font_url ) {
		return;
	}

	wp_enqueue_style(
		'unilaglaw-fonts',
		esc_url_raw( $font_url ),
		array(),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'unilaglaw_enqueue_fonts' );

/**
 * Load responsive navigation behavior.
 */
function unilaglaw_enqueue_navigation() {
	wp_enqueue_script(
		'unilaglaw-navigation',
		get_stylesheet_directory_uri() . '/assets/js/navigation.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'unilaglaw_enqueue_navigation' );

/**
 * Load Article actions only on Article pages.
 */
function unilaglaw_enqueue_article_actions() {
	if ( ! is_singular( 'article' ) ) {
		return;
	}

	wp_enqueue_script(
		'unilaglaw-article-actions',
		get_stylesheet_directory_uri() . '/assets/js/article-actions.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'unilaglaw_enqueue_article_actions' );

/**
 * Load child theme text domain for translations.
 *
 * @since 1.0.0
 */
function unilaglaw_load_textdomain() {
	load_child_theme_textdomain(
		'unilaglaw',
		get_stylesheet_directory() . '/languages'
	);
}
add_action( 'after_setup_theme', 'unilaglaw_load_textdomain' );

/**
 * Enable WordPress-managed journal branding.
 */
function unilaglaw_setup_theme_support() {
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 160,
			'width'       => 160,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
}
add_action( 'after_setup_theme', 'unilaglaw_setup_theme_support' );

/**
 * Expose a non-sensitive release marker for deployment verification.
 */
function unilaglaw_output_release_marker() {
	$theme = wp_get_theme();

	printf(
		'<meta name="unilaglaw-release" content="%s">' . "\n",
		esc_attr( $theme->get( 'Version' ) )
	);
}
add_action( 'wp_head', 'unilaglaw_output_release_marker', 1 );

require_once get_stylesheet_directory() . '/inc/settings.php';
require_once get_stylesheet_directory() . '/inc/template-tags.php';
require_once get_stylesheet_directory() . '/inc/authors.php';
require_once get_stylesheet_directory() . '/inc/editorial-controls.php';
require_once get_stylesheet_directory() . '/inc/journal-health.php';
require_once get_stylesheet_directory() . '/inc/block-patterns.php';
require_once get_stylesheet_directory() . '/inc/submissions.php';

/**
 * Register the query variable used by paginated Author Article lists.
 *
 * @param string[] $query_vars Public query variables.
 * @return string[]
 */
function unilaglaw_register_author_pagination_query_var( $query_vars ) {
	$query_vars[] = 'author_articles_page';
	return $query_vars;
}
add_filter( 'query_vars', 'unilaglaw_register_author_pagination_query_var' );

/**
 * Keep public journal archives bounded and consistently paginated.
 *
 * @param WP_Query $query Main query.
 */
function unilaglaw_configure_journal_archives( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( array( 'article', 'issue', 'volume' ) ) ) {
		return;
	}

	$post_type = $query->get( 'post_type' );
	if ( is_array( $post_type ) ) {
		$post_type = reset( $post_type );
	}

	$page_size_settings = array(
		'article' => 'article_archive_page_size',
		'issue'   => 'issue_archive_page_size',
		'volume'  => 'volume_archive_page_size',
	);
	$setting_key        = isset( $page_size_settings[ $post_type ] ) ? $page_size_settings[ $post_type ] : '';
	$page_size          = $setting_key ? absint( unilaglaw_get_setting( $setting_key, 12 ) ) : 12;
	$page_size          = max( 6, min( 48, $page_size ) );

	$query->set( 'post_status', 'publish' );
	$query->set( 'posts_per_page', $page_size );
	$query->set( 'ignore_sticky_posts', true );
}
add_action( 'pre_get_posts', 'unilaglaw_configure_journal_archives' );
