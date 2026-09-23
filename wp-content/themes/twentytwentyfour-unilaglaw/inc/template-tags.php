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
 * Return the compact identity line used by the masthead and footer.
 *
 * @return string
 */
function unilaglaw_get_journal_identity_line() {
	$parts = array();
	$year  = absint( unilaglaw_get_setting( 'establishment_year', 0 ) );

	if ( $year ) {
		$parts[] = sprintf(
			/* translators: %d: journal establishment year. */
			__( 'Est. %d', 'unilaglaw' ),
			$year
		);
	}

	$subtitle = unilaglaw_get_identity_setting( 'institution_subtitle', 'description' );
	if ( $subtitle ) {
		$parts[] = $subtitle;
	}

	return implode( ' · ', $parts );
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

