<?php
/**
 * Read-only journal relationship and query APIs.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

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

function unilaglaw_get_valid_acf_post_object( $field_name, $post_id, $expected_post_type ) {
	$post = unilaglaw_get_acf_post_object( $field_name, $post_id );

	if ( ! $post || $expected_post_type !== $post->post_type ) {
		return null;
	}

	return $post;
}

function unilaglaw_prime_related_post_caches( array $source_ids, array $meta_keys ) {
	$source_ids = array_values( array_unique( array_filter( array_map( 'absint', $source_ids ) ) ) );
	$meta_keys  = array_values( array_unique( array_filter( array_map( 'sanitize_key', $meta_keys ) ) ) );

	if ( empty( $source_ids ) || empty( $meta_keys ) ) {
		return;
	}

	update_meta_cache( 'post', $source_ids );
	$related_ids = array();

	foreach ( $source_ids as $source_id ) {
		foreach ( $meta_keys as $meta_key ) {
			$related_values = get_post_meta( $source_id, $meta_key, true );
			$related_values = is_array( $related_values ) ? $related_values : array( $related_values );

			foreach ( $related_values as $related_value ) {
				$related_id = absint( $related_value );
				if ( $related_id ) {
					$related_ids[] = $related_id;
				}
			}
		}
	}

	$related_ids = array_values( array_unique( $related_ids ) );
	if ( empty( $related_ids ) ) {
		return;
	}

	get_posts(
		array(
			'post_type'              => 'any',
			'post__in'               => $related_ids,
			'posts_per_page'         => count( $related_ids ),
			'post_status'            => 'publish',
			'orderby'                => 'post__in',
			'no_found_rows'          => true,
			'update_post_meta_cache' => true,
			'update_post_term_cache' => false,
		)
	);
}

function unilaglaw_get_article_relationships( $article_id ) {
	$article_id     = absint( $article_id );
	$issue          = unilaglaw_get_valid_acf_post_object( 'issue', $article_id, 'issue' );
	$direct_volume  = unilaglaw_get_valid_acf_post_object( 'volume', $article_id, 'volume' );
	$authors        = unilaglaw_get_article_authors( $article_id );
	$author         = ! empty( $authors ) ? $authors[0] : null;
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
		'authors'         => $authors,
		'author'          => $author,
	);
}

function unilaglaw_get_article_authors( $post_id = null ) {
	$post_id = null === $post_id ? get_the_ID() : absint( $post_id );
	$authors = function_exists( 'get_field' )
		? get_field( 'field_6a1331d8d1b7f', $post_id )
		: get_post_meta( $post_id, 'authors', true );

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

	$normalized = array_filter( array_map( static function( $author ) {
		if ( $author instanceof WP_Post ) {
			$post = $author;
		} elseif ( is_numeric( $author ) ) {
			$post = get_post( absint( $author ) );
		} else {
			return null;
		}

		if ( ! $post || 'article_author' !== $post->post_type || 'publish' !== $post->post_status ) {
			return null;
		}

		return $post;
	}, $authors ) );

	$unique = array();
	foreach ( $normalized as $author ) {
		$unique[ $author->ID ] = $author;
	}

	return array_values( $unique );
}

function unilaglaw_get_articles_by_author( $author_id, $paged = 1 ) {
	$page_size = absint( unilaglaw_get_setting( 'author_archive_page_size', 12 ) );
	$page_size = max( 6, min( 48, $page_size ) );

	if ( empty( $author_id ) ) {
		return new WP_Query(
			array(
				'post_type'      => 'article',
				'post__in'       => array( 0 ),
				'posts_per_page' => $page_size,
			)
		);
	}

	return new WP_Query(
		array(
			'post_type'      => 'article',
			'posts_per_page' => $page_size,
			'paged'          => max( 1, absint( $paged ) ),
			'post_status'    => 'publish',
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
				'ID'         => 'ASC',
			),
			'order'          => 'ASC',
			'meta_query'     => array(
				'relation' => 'OR',
				array(
					'key'     => 'authors',
					'value'   => intval( $author_id ),
					'compare' => '=',
					'type'    => 'NUMERIC',
				),
				array(
					'key'     => 'authors',
					'value'   => '"' . intval( $author_id ) . '"',
					'compare' => 'LIKE',
				),
			),
		)
	);
}

function unilaglaw_get_issue_articles( $issue_id ) {
	if ( empty( $issue_id ) ) {
		return array();
	}

	$articles = get_posts(
		array(
			'post_type'      => 'article',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
				'ID'         => 'ASC',
			),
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

	$lead_article = unilaglaw_get_configured_issue_lead_article( $issue_id );
	if ( ! $lead_article ) {
		return $articles;
	}

	foreach ( $articles as $index => $article ) {
		if ( $article->ID === $lead_article->ID ) {
			unset( $articles[ $index ] );
			break;
		}
	}

	array_unshift( $articles, $lead_article );

	return array_values( $articles );
}

function unilaglaw_get_configured_issue_lead_article( $issue_id ) {
	$issue_id = absint( $issue_id );
	if ( ! $issue_id || 'issue' !== get_post_type( $issue_id ) ) {
		return null;
	}

	$lead_id = absint( get_post_meta( $issue_id, 'lead_article', true ) );
	if ( ! $lead_id ) {
		return null;
	}

	$lead = get_post( $lead_id );
	if (
		! $lead
		|| 'article' !== $lead->post_type
		|| 'publish' !== $lead->post_status
		|| $issue_id !== absint( get_post_meta( $lead->ID, 'issue', true ) )
	) {
		return null;
	}

	return $lead;
}

function unilaglaw_get_issue_lead_article( $issue_id ) {
	$articles = unilaglaw_get_issue_articles( $issue_id );

	return ! empty( $articles ) ? $articles[0] : null;
}

function unilaglaw_get_article_counts_by_issue( array $issue_ids ) {
	$issue_ids = array_values( array_unique( array_filter( array_map( 'absint', $issue_ids ) ) ) );
	$counts    = array_fill_keys( $issue_ids, 0 );

	if ( empty( $issue_ids ) ) {
		return $counts;
	}

	$article_ids = get_posts(
		array(
			'post_type'              => 'article',
			'posts_per_page'         => -1,
			'post_status'            => 'publish',
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'orderby'                => 'none',
			'update_post_meta_cache' => true,
			'update_post_term_cache' => false,
			'meta_query'             => array(
				array(
					'key'     => 'issue',
					'value'   => $issue_ids,
					'compare' => 'IN',
					'type'    => 'NUMERIC',
				),
			),
		)
	);

	foreach ( $article_ids as $article_id ) {
		$issue_id = absint( get_post_meta( $article_id, 'issue', true ) );
		if ( isset( $counts[ $issue_id ] ) ) {
			++$counts[ $issue_id ];
		}
	}

	return $counts;
}

function unilaglaw_get_issues_by_volume( array $volume_ids ) {
	$volume_ids = array_values( array_unique( array_filter( array_map( 'absint', $volume_ids ) ) ) );
	$grouped    = array_fill_keys( $volume_ids, array() );

	if ( empty( $volume_ids ) ) {
		return $grouped;
	}

	$issues = get_posts(
		array(
			'post_type'              => 'issue',
			'posts_per_page'         => -1,
			'post_status'            => 'publish',
			'orderby'                => array(
				'date' => 'DESC',
				'ID'   => 'DESC',
			),
			'no_found_rows'          => true,
			'update_post_meta_cache' => true,
			'update_post_term_cache' => false,
			'meta_query'             => array(
				array(
					'key'     => 'related_volume',
					'value'   => $volume_ids,
					'compare' => 'IN',
					'type'    => 'NUMERIC',
				),
			),
		)
	);

	foreach ( $issues as $issue ) {
		$volume_id = absint( get_post_meta( $issue->ID, 'related_volume', true ) );
		if ( isset( $grouped[ $volume_id ] ) ) {
			$grouped[ $volume_id ][] = $issue;
		}
	}

	return $grouped;
}

function unilaglaw_get_volume_issues( $volume_id ) {
	if ( empty( $volume_id ) ) {
		return array();
	}

	$grouped = unilaglaw_get_issues_by_volume( array( $volume_id ) );
	return $grouped[ absint( $volume_id ) ] ?? array();
}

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

function unilaglaw_get_current_issue() {
	$configured_id = absint( unilaglaw_get_setting( 'current_issue_id', 0 ) );
	if ( $configured_id ) {
		$configured = get_post( $configured_id );
		if ( $configured && 'issue' === $configured->post_type && 'publish' === $configured->post_status ) {
			return $configured;
		}
	}

	$issues = get_posts(
		array(
			'post_type'      => 'issue',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'orderby'        => array(
				'date' => 'DESC',
				'ID'   => 'DESC',
			),
			'order'          => 'DESC',
			'no_found_rows'  => true,
		)
	);

	return ! empty( $issues ) ? $issues[0] : null;
}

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
