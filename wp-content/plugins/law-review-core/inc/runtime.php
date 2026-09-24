<?php
/**
 * Theme-independent journal runtime and query policy.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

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

/**
 * Safely expose the standard Order field after CPT UI registration.
 */
function unilaglaw_enable_article_editor_order() {
	if ( post_type_exists( 'article' ) && ! post_type_supports( 'article', 'page-attributes' ) ) {
		add_post_type_support( 'article', 'page-attributes' );
	}
}
add_action( 'init', 'unilaglaw_enable_article_editor_order', 100 );
