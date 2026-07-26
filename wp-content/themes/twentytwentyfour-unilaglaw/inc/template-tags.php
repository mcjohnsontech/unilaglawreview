<?php
/**
 * Theme helper functions for the Unilag Law Review child theme.
 *
 * @package unilaglaw
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return a linked post object stored in an ACF Post Object field.
 *
 * @param string   $field_name ACF field name.
 * @param int|null $post_id    Post ID.
 * @return WP_Post|null
 */
function unilaglaw_get_acf_post_object( $field_name, $post_id = null ) {
	if ( ! function_exists( 'get_field' ) ) {
		return null;
	}

	$value = get_field( $field_name, $post_id );
	if ( empty( $value ) ) {
		return null;
	}

	if ( is_array( $value ) ) {
		$value = reset( $value );
	}

	if ( is_numeric( $value ) ) {
		$value = get_post( intval( $value ) );
	}

	return $value instanceof WP_Post ? $value : null;
}

/**
 * Return a linked post only when it has the expected post type.
 *
 * @param string $field_name         ACF field name.
 * @param int    $post_id            Source post ID.
 * @param string $expected_post_type Expected linked post type.
 * @return WP_Post|null
 */
function unilaglaw_get_valid_acf_post_object( $field_name, $post_id, $expected_post_type ) {
	$post = unilaglaw_get_acf_post_object( $field_name, $post_id );

	if ( ! $post || $expected_post_type !== $post->post_type ) {
		return null;
	}

	return $post;
}

/**
 * Resolve the canonical relationships for an Article.
 *
 * Volume is derived from Article.issue -> Issue.related_volume. The legacy
 * Article.volume value is used only when no valid Issue-derived Volume exists.
 * Rendering never writes relationship metadata.
 *
 * @param int $article_id Article post ID.
 * @return array{
 *     issue: WP_Post|null,
 *     derived_volume: WP_Post|null,
 *     direct_volume: WP_Post|null,
 *     volume: WP_Post|null,
 *     volume_source: string,
 *     volume_mismatch: bool,
 *     author: WP_Post|null
 * }
 */
function unilaglaw_get_article_relationships( $article_id ) {
	$article_id     = absint( $article_id );
	$issue          = unilaglaw_get_valid_acf_post_object( 'issue', $article_id, 'issue' );
	$direct_volume  = unilaglaw_get_valid_acf_post_object( 'volume', $article_id, 'volume' );
	$author         = unilaglaw_get_valid_acf_post_object( 'authors', $article_id, 'article_author' );
	$derived_volume = $issue
		? unilaglaw_get_valid_acf_post_object( 'related_volume', $issue->ID, 'volume' )
		: null;

	$volume = $derived_volume ?: $direct_volume;
	$source = $derived_volume ? 'issue' : ( $direct_volume ? 'direct' : 'none' );

	return array(
		'issue'           => $issue,
		'derived_volume'  => $derived_volume,
		'direct_volume'   => $direct_volume,
		'volume'          => $volume,
		'volume_source'   => $source,
		'volume_mismatch' => $derived_volume && $direct_volume && $derived_volume->ID !== $direct_volume->ID,
		'author'          => $author,
	);
}

/**
 * Return an array of author posts for a given article.
 *
 * @param int|null $post_id Post ID.
 * @return WP_Post[]
 */
function unilaglaw_get_article_authors( $post_id = null ) {
	if ( ! function_exists( 'get_field' ) ) {
		return array();
	}

	$authors = get_field( 'authors', $post_id );
	if ( empty( $authors ) ) {
		return array();
	}

	if ( $authors instanceof WP_Post ) {
		return array( $authors );
	}

	if ( is_numeric( $authors ) ) {
		$authors = array( intval( $authors ) );
	}

	if ( ! is_array( $authors ) ) {
		return array();
	}

	return array_values( array_filter( array_map( static function( $author ) {
		if ( $author instanceof WP_Post ) {
			return $author;
		}

		if ( is_numeric( $author ) ) {
			return get_post( intval( $author ) );
		}

		return null;
	}, $authors ) ) );
}

/**
 * Return published article posts written by a given article_author.
 *
 * The "authors" ACF field on `article` is a single-value Post Object field
 * (not a multi-value Relationship field), so ACF stores one scalar post ID
 * per article — a plain numeric meta_value, never a serialized array. A
 * straight numeric `=` comparison is therefore the correct (and only
 * necessary) match; LIKE/serialized-array matching would be solving for a
 * storage format this field doesn't use.
 *
 * @param int $author_id article_author post ID.
 * @return WP_Post[]
 */
function unilaglaw_get_articles_by_author( $author_id ) {
	if ( empty( $author_id ) ) {
		return array();
	}

	return get_posts(
		array(
			'post_type'      => 'article',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
			'meta_query'     => array(
				array(
					'key'     => 'authors',
					'value'   => intval( $author_id ),
					'compare' => '=',
					'type'    => 'NUMERIC',
				),
			),
		)
	);
}

/**
 * Return a list of keyword strings for output.
 *
 * @param string|array|null $keywords Keyword value from ACF.
 * @return string[]
 */
function unilaglaw_get_article_keywords( $keywords ) {
	if ( empty( $keywords ) ) {
		return array();
	}

	if ( is_array( $keywords ) ) {
		return array_map( 'trim', $keywords );
	}

	$keywords = explode( ',', $keywords );
	return array_filter( array_map( 'trim', $keywords ) );
}

/**
 * Build a post link for a related entity.
 *
 * @param WP_Post $post Post object.
 * @return string HTML markup.
 */
function unilaglaw_get_related_post_link( WP_Post $post ) {
	if ( ! $post instanceof WP_Post ) {
		return '';
	}

	return sprintf(
		'<a href="%1$s">%2$s</a>',
		esc_url( get_permalink( $post ) ),
		esc_html( get_the_title( $post ) )
	);
}

/**
 * Build a comma-separated author list for the article.
 *
 * @param WP_Post[] $authors Author post objects.
 * @return string HTML markup.
 */
function unilaglaw_get_article_author_list( array $authors ) {
	$list = array();

	foreach ( $authors as $author ) {
		if ( ! $author instanceof WP_Post ) {
			continue;
		}

		$author_name = get_the_title( $author );
		$author_url  = get_permalink( $author );

		if ( $author_url ) {
			$list[] = sprintf(
				'<a href="%1$s">%2$s</a>',
				esc_url( $author_url ),
				esc_html( $author_name )
			);
		} else {
			$list[] = esc_html( $author_name );
		}
	}

	return implode( ', ', $list );
}

/**
 * Get a sanitized PDF download URL from ACF file field.
 *
 * @param mixed $file ACF file field value.
 * @return string
 */
function unilaglaw_get_pdf_file_url( $file ) {
	if ( empty( $file ) ) {
		return '';
	}

	if ( is_array( $file ) && ! empty( $file['url'] ) ) {
		return esc_url_raw( $file['url'] );
	}

	return esc_url_raw( $file );
}

/**
 * Return the display category/type label for an article.
 *
 * Tries the `article_category` taxonomy first, then the `article_type` ACF
 * field, then returns an empty string so callers can fall back gracefully.
 *
 * @param int $post_id Article post ID.
 * @return string
 */
function unilaglaw_get_article_type( $post_id ) {
	$terms = get_the_terms( $post_id, 'article_category' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}

	if ( function_exists( 'get_field' ) ) {
		$type = get_field( 'article_type', $post_id );
		if ( $type ) {
			return $type;
		}
	}

	return '';
}

/**
 * Return published article posts attached to a specific issue.
 *
 * @param int $issue_id Issue post ID.
 * @return WP_Post[]
 */
function unilaglaw_get_issue_articles( $issue_id ) {
	if ( empty( $issue_id ) ) {
		return array();
	}

	return get_posts(
		array(
			'post_type'      => 'article',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'title',
			'order'          => 'ASC',
			'meta_query'     => array(
				array(
					'key'     => 'issue',
					'value'   => intval( $issue_id ),
					'compare' => '=',
					'type'    => 'NUMERIC',
				),
			),
		)
	);
}

/**
 * Return published issue posts attached to a specific volume.
 *
 * @param int $volume_id Volume post ID.
 * @return WP_Post[]
 */
function unilaglaw_get_volume_issues( $volume_id ) {
	if ( empty( $volume_id ) ) {
		return array();
	}

	return get_posts(
		array(
			'post_type'      => 'issue',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
			'meta_query'     => array(
				array(
					'key'     => 'related_volume',
					'value'   => intval( $volume_id ),
					'compare' => '=',
					'type'    => 'NUMERIC',
				),
			),
		)
	);
}

/**
 * Return published article posts attached to a specific volume.
 *
 * @param int $volume_id Volume post ID.
 * @return WP_Post[]
 */
function unilaglaw_get_volume_articles( $volume_id ) {
	if ( empty( $volume_id ) ) {
		return array();
	}

	$issue_ids = wp_list_pluck( unilaglaw_get_volume_issues( $volume_id ), 'ID' );
	if ( empty( $issue_ids ) ) {
		return array();
	}

	return get_posts(
		array(
			'post_type'      => 'article',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'title',
			'order'          => 'ASC',
			'meta_query'     => array(
				array(
					'key'     => 'issue',
					'value'   => array_map( 'intval', $issue_ids ),
					'compare' => 'IN',
					'type'    => 'NUMERIC',
				),
			),
		)
	);
}

/**
 * Return the latest published issue.
 *
 * @return WP_Post|null
 */
function unilaglaw_get_current_issue() {
	$issues = get_posts(
		array(
			'post_type'      => 'issue',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	return ! empty( $issues ) ? $issues[0] : null;
}

/**
 * Return published articles ordered by publication date.
 *
 * @param int $limit Number of articles.
 * @return WP_Post[]
 */
function unilaglaw_get_recent_articles( $limit = 5 ) {
	return get_posts(
		array(
			'post_type'      => 'article',
			'posts_per_page' => absint( $limit ),
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
}

/**
 * Return published issues ordered by publication date.
 *
 * @param int $limit Number of issues.
 * @return WP_Post[]
 */
function unilaglaw_get_recent_issues( $limit = 4 ) {
	return get_posts(
		array(
			'post_type'      => 'issue',
			'posts_per_page' => absint( $limit ),
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
}

/**
 * Return published volumes ordered by publication date.
 *
 * @param int $limit Number of volumes.
 * @return WP_Post[]
 */
function unilaglaw_get_recent_volumes( $limit = 3 ) {
	return get_posts(
		array(
			'post_type'      => 'volume',
			'posts_per_page' => absint( $limit ),
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
}

/**
 * Return issues grouped by volume.
 *
 * @return array{
 *     volume: WP_Post|null,
 *     issues: WP_Post[]
 * }[]
 */
function unilaglaw_get_issues_grouped_by_volume() {
	$issues = get_posts(
		array(
			'post_type'      => 'issue',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	$groups = array();

	foreach ( $issues as $issue ) {
		$volume = unilaglaw_get_acf_post_object( 'related_volume', $issue->ID );
		$key = $volume ? intval( $volume->ID ) : 0;

		if ( ! isset( $groups[ $key ] ) ) {
			$groups[ $key ] = array(
				'volume' => $volume,
				'issues' => array(),
			);
		}

		$groups[ $key ]['issues'][] = $issue;
	}

	usort(
		$groups,
		static function ( $a, $b ) {
			if ( $a['volume'] && $b['volume'] ) {
				return strcasecmp( get_the_title( $a['volume'] ), get_the_title( $b['volume'] ) );
			}

			if ( $a['volume'] ) {
				return -1;
			}

			if ( $b['volume'] ) {
				return 1;
			}

			return 0;
		}
	);

	foreach ( $groups as &$group ) {
		usort(
			$group['issues'],
			static function ( $left, $right ) {
				return strcmp( get_post_time( 'U', false, $right ), get_post_time( 'U', false, $left ) );
			}
		);
	}

	return array_values( $groups );
}
