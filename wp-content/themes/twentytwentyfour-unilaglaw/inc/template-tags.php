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
 * Prime linked Post Object records and metadata for an archive page.
 *
 * @param int[]    $source_ids Source post IDs from the main query.
 * @param string[] $meta_keys  Post Object meta keys.
 */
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
 *     authors: WP_Post[],
 *     author: WP_Post|null
 * }
 */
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

/**
 * Return an array of author posts for a given article.
 *
 * @param int|null $post_id Post ID.
 * @return WP_Post[]
 */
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

/**
 * Return published article posts written by a given article_author.
 *
 * Legacy Articles store one scalar numeric ID. Multi-author Articles store an
 * ordered PHP-serialized array of string IDs. The quoted LIKE fragment was
 * verified against ACF 6.8.6 raw storage and prevents Author 12 matching 112.
 * Results use the editor-controlled Article order and the configured Author
 * archive page size.
 *
 * @param int $author_id article_author post ID.
 * @param int $paged     Page number.
 * @return WP_Query
 */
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
 * Format a Volume or Issue title without duplicating its label.
 *
 * @param string $title  Raw post title.
 * @param string $entity Either "volume" or "issue".
 * @param string $style  Either "full", "short", or "bare".
 * @return string
 */
function unilaglaw_format_journal_label( $title, $entity, $style = 'full' ) {
	$title  = trim( wp_strip_all_tags( (string) $title ) );
	$entity = strtolower( (string) $entity );

	if ( '' === $title || ! in_array( $entity, array( 'volume', 'issue' ), true ) ) {
		return $title;
	}

	$patterns = array(
		'volume' => '/^(?:volume|vol\.?)\s*/i',
		'issue'  => '/^(?:issue|iss\.?)\s*/i',
	);
	$bare_title = trim( preg_replace( $patterns[ $entity ], '', $title ) );

	// Descriptive titles such as "Special Issue" should remain intact.
	if ( 'issue' === $entity && $bare_title === $title && ! preg_match( '/^\d/', $title ) ) {
		return $title;
	}

	if ( 'bare' === $style || '' === $bare_title ) {
		return $bare_title;
	}

	$labels = array(
		'volume' => array(
			'full'  => __( 'Volume', 'unilaglaw' ),
			'short' => __( 'Vol.', 'unilaglaw' ),
		),
		'issue'  => array(
			'full'  => __( 'Issue', 'unilaglaw' ),
			'short' => __( 'Iss.', 'unilaglaw' ),
		),
	);
	$style  = 'short' === $style ? 'short' : 'full';

	return $labels[ $entity ][ $style ] . ' ' . $bare_title;
}

/**
 * Build a normalized Volume or Issue link.
 *
 * @param WP_Post $post   Journal post.
 * @param string  $entity Either "volume" or "issue".
 * @param string  $style  Label style.
 * @return string HTML markup.
 */
function unilaglaw_get_journal_post_link( WP_Post $post, $entity, $style = 'full' ) {
	return sprintf(
		'<a href="%1$s">%2$s</a>',
		esc_url( get_permalink( $post ) ),
		esc_html( unilaglaw_format_journal_label( get_the_title( $post ), $entity, $style ) )
	);
}

/**
 * Normalize an ACF image value to a URL and alt text.
 *
 * @param mixed  $image    Attachment ID, ACF array, or URL.
 * @param string $fallback Fallback alt text.
 * @return array{url:string,alt:string}
 */
function unilaglaw_normalize_image( $image, $fallback = '' ) {
	$url = '';
	$alt = '';

	if ( is_numeric( $image ) ) {
		$image_id = (int) $image;
		$url      = (string) wp_get_attachment_image_url( $image_id, 'medium_large' );
		$alt      = (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true );
	} elseif ( is_array( $image ) ) {
		$url = $image['sizes']['medium_large'] ?? ( $image['url'] ?? '' );
		$alt = $image['alt'] ?? '';
	} elseif ( is_string( $image ) ) {
		$url = $image;
	}

	return array(
		'url' => esc_url_raw( $url ),
		'alt' => '' !== trim( $alt ) ? $alt : $fallback,
	);
}

/**
 * Extract h2 headings with IDs for the Article table of contents.
 *
 * @param string $content Article HTML.
 * @return array<int,array{id:string,label:string,number:string}>
 */
function unilaglaw_get_article_toc( $content ) {
	if ( '' === trim( (string) $content ) || ! class_exists( 'DOMDocument' ) ) {
		return array();
	}

	$previous = libxml_use_internal_errors( true );
	$document = new DOMDocument();
	$loaded   = $document->loadHTML(
		'<?xml encoding="utf-8" ?><div id="ulr-toc-root">' . $content . '</div>',
		LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
	);
	libxml_clear_errors();
	libxml_use_internal_errors( $previous );

	if ( ! $loaded ) {
		return array();
	}

	$items = array();
	foreach ( $document->getElementsByTagName( 'h2' ) as $heading ) {
		$id = sanitize_title( $heading->getAttribute( 'id' ) );
		if ( '' === $id ) {
			continue;
		}

		$raw_label = trim( $heading->textContent );
		$label     = trim( preg_replace( '/^[IVXLC]+\.\s*/u', '', $raw_label ) );
		$number    = trim( str_replace( $label, '', $raw_label ) );

		$items[] = array(
			'id'     => $id,
			'label'  => $label,
			'number' => $number,
		);
	}

	return $items;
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
 * Return unique Author institutions in editorial Author order.
 *
 * @param WP_Post[] $authors Author post objects.
 * @return string
 */
function unilaglaw_get_article_author_institutions( array $authors ) {
	$institutions = array();

	if ( ! function_exists( 'get_field' ) ) {
		return '';
	}

	foreach ( $authors as $author ) {
		if ( ! $author instanceof WP_Post ) {
			continue;
		}

		$institution = trim( (string) get_field( 'institution', $author->ID ) );
		if ( $institution ) {
			$institutions[] = $institution;
		}
	}

	return implode( '; ', array_values( array_unique( $institutions ) ) );
}

/**
 * Return hosts permitted for legacy URL-only PDF values.
 *
 * Attachment-backed files do not need an allowlist: their URLs are resolved
 * through WordPress, allowing media-offload plugins to substitute an R2 URL.
 * URL-only legacy values are limited to the site host and explicitly configured
 * R2/public hosts.
 *
 * @return string[]
 */
function unilaglaw_get_pdf_allowed_hosts() {
	$hosts     = array();
	$site_host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );

	if ( $site_host ) {
		$hosts[] = strtolower( $site_host );
	}

	$settings_hosts = (array) unilaglaw_get_setting( 'pdf_allowed_hosts', array() );
	$r2_host        = (string) unilaglaw_get_setting( 'r2_public_host', '' );
	foreach ( array_merge( $settings_hosts, array( $r2_host ) ) as $value ) {
		$host = unilaglaw_sanitize_public_host( $value );
		if ( $host ) {
			$hosts[] = $host;
		}
	}

	// Constants remain compatibility inputs for existing deployments.
	foreach ( array( 'UNILAGLAW_R2_PUBLIC_HOST', 'UNILAGLAW_PDF_ALLOWED_HOSTS' ) as $constant ) {
		if ( ! defined( $constant ) ) {
			continue;
		}

		$values = is_array( constant( $constant ) ) ? constant( $constant ) : explode( ',', (string) constant( $constant ) );
		foreach ( $values as $value ) {
			$value = trim( (string) $value );
			$host  = wp_parse_url( false !== strpos( $value, '://' ) ? $value : 'https://' . $value, PHP_URL_HOST );
			if ( $host ) {
				$hosts[] = strtolower( $host );
			}
		}
	}

	/**
	 * Filter hosts permitted for legacy URL-only PDF fields.
	 *
	 * @param string[] $hosts Allowed lowercase hostnames.
	 */
	$hosts = array_map( 'strtolower', array_map( 'trim', (array) apply_filters( 'unilaglaw_pdf_allowed_hosts', $hosts ) ) );

	return array_values( array_unique( array_filter( $hosts ) ) );
}

/**
 * Validate and normalize an ACF PDF file value.
 *
 * Supports attachment IDs, ACF arrays, and legacy URLs. Attachment URLs are
 * always resolved at render time so Cloudflare R2/media-offload URL rewriting
 * remains effective.
 *
 * @param mixed $file ACF file field value.
 * @return array{id:int,url:string,filename:string}|null
 */
function unilaglaw_get_pdf_file( $file ) {
	if ( empty( $file ) ) {
		return null;
	}

	$attachment_id = 0;
	$fallback_url  = '';

	if ( is_numeric( $file ) ) {
		$attachment_id = absint( $file );
	} elseif ( is_array( $file ) ) {
		$attachment_id = absint( $file['ID'] ?? $file['id'] ?? 0 );
		$fallback_url  = isset( $file['url'] ) ? (string) $file['url'] : '';
	} elseif ( is_string( $file ) ) {
		$fallback_url = $file;
	}

	if ( ! $attachment_id && $fallback_url ) {
		$attachment_id = attachment_url_to_postid( $fallback_url );
	}

	if ( $attachment_id ) {
		if ( 'attachment' !== get_post_type( $attachment_id ) ) {
			return null;
		}

		$url       = wp_get_attachment_url( $attachment_id );
		$mime_type = get_post_mime_type( $attachment_id );
		$file_path = get_attached_file( $attachment_id );
		$filename  = $file_path ? wp_basename( $file_path ) : wp_basename( (string) wp_parse_url( $url, PHP_URL_PATH ) );
		$filetype  = wp_check_filetype( $filename );

		if ( ! $url || 'application/pdf' !== $mime_type || 'pdf' !== strtolower( (string) $filetype['ext'] ) ) {
			return null;
		}

		$url = esc_url_raw( $url, array( 'http', 'https' ) );
		if ( ! $url ) {
			return null;
		}

		return array(
			'id'       => $attachment_id,
			'url'      => $url,
			'filename' => sanitize_file_name( $filename ),
		);
	}

	$url    = esc_url_raw( $fallback_url, array( 'http', 'https' ) );
	$host   = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$path   = (string) wp_parse_url( $url, PHP_URL_PATH );
	$suffix = strtolower( (string) pathinfo( $path, PATHINFO_EXTENSION ) );

	if ( ! $url || ! $host || 'pdf' !== $suffix || ! in_array( $host, unilaglaw_get_pdf_allowed_hosts(), true ) ) {
		return null;
	}

	return array(
		'id'       => 0,
		'url'      => $url,
		'filename' => sanitize_file_name( wp_basename( $path ) ),
	);
}

/**
 * Get a validated PDF download URL from an ACF file field.
 *
 * @param mixed $file ACF file field value.
 * @return string
 */
function unilaglaw_get_pdf_file_url( $file ) {
	$pdf = unilaglaw_get_pdf_file( $file );

	return $pdf ? $pdf['url'] : '';
}

/**
 * Return the display category/type label for an article.
 *
 * Uses the canonical `article_category` taxonomy and returns an empty string
 * when no term is assigned.
 *
 * @param int $post_id Article post ID.
 * @return string
 */
function unilaglaw_get_article_type( $post_id ) {
	$terms = get_the_terms( $post_id, 'article_category' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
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

/**
 * Return the configured lead Article when it is valid for an Issue.
 *
 * The selected post must be a published Article whose scalar `issue` metadata
 * points to the supplied Issue. Invalid selections are never repaired here.
 *
 * @param int $issue_id Issue post ID.
 * @return WP_Post|null
 */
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

/**
 * Return the valid configured lead or the first Article in editorial order.
 *
 * Fallback ordering is menu_order, publication date, then post ID, all
 * ascending. The fallback does not update the saved lead_article field.
 *
 * @param int $issue_id Issue post ID.
 * @return WP_Post|null
 */
function unilaglaw_get_issue_lead_article( $issue_id ) {
	$articles = unilaglaw_get_issue_articles( $issue_id );

	return ! empty( $articles ) ? $articles[0] : null;
}

/**
 * Count published Articles for multiple Issues with one relationship query.
 *
 * @param int[] $issue_ids Issue post IDs.
 * @return array<int,int> Counts keyed by Issue ID.
 */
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

/**
 * Return published Issues grouped by their related Volume.
 *
 * The input is always a bounded set from the current archive page or a single
 * Volume, so the relationship query cannot expand to the complete archive.
 *
 * @param int[] $volume_ids Volume post IDs.
 * @return array<int,WP_Post[]> Issues keyed by Volume ID.
 */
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

	$grouped = unilaglaw_get_issues_by_volume( array( $volume_id ) );
	return $grouped[ absint( $volume_id ) ] ?? array();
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
 * Return the explicitly configured current Issue with a safe fallback.
 *
 * Resolution order:
 * 1. The published Issue selected in Journal Settings.
 * 2. The latest published Issue by publication date and ID.
 * 3. null when no published Issue exists.
 *
 * Invalid saved values are not overwritten during fallback.
 *
 * @return WP_Post|null
 */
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
