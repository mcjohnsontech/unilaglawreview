<?php
/**
 * PDF validation and delivery policy.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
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
