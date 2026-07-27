<?php
/**
 * Backward-compatible multi-author field integration.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Normalize a legacy scalar Author ID for ACF's multiple Post Object field.
 *
 * This exact-key filter runs only for the Article Authors field. It does not
 * write metadata: a scalar becomes a one-element array in memory so existing
 * Articles remain editable after the field schema allows multiple values.
 *
 * @param mixed      $value   Raw ACF value.
 * @param int|string $post_id Post ID.
 * @param array      $field   ACF field definition.
 * @return mixed
 */
function unilaglaw_normalize_authors_acf_value( $value, $post_id, $field ) {
	unset( $field );

	$post_id = is_numeric( $post_id ) ? absint( $post_id ) : 0;
	if ( ! $post_id || 'article' !== get_post_type( $post_id ) ) {
		return $value;
	}

	if ( is_numeric( $value ) && absint( $value ) ) {
		return array( (string) absint( $value ) );
	}

	return $value;
}
add_filter(
	'acf/load_value/key=field_6a1331d8d1b7f',
	'unilaglaw_normalize_authors_acf_value',
	10,
	3
);

/**
 * Return one Author's normalized public email policy.
 *
 * Empty legacy metadata deliberately follows the global setting.
 *
 * @param int $author_id Author post ID.
 * @return string global, show, or hide.
 */
function unilaglaw_get_author_email_visibility( $author_id ) {
	$visibility = sanitize_key( (string) get_post_meta( absint( $author_id ), 'public_email_visibility', true ) );

	return in_array( $visibility, array( 'show', 'hide' ), true ) ? $visibility : 'global';
}

/**
 * Determine whether an Author's email may be included in public HTML.
 *
 * @param int $author_id Author post ID.
 * @return bool
 */
function unilaglaw_should_display_author_email( $author_id ) {
	$author_id = absint( $author_id );
	if ( ! $author_id || 'article_author' !== get_post_type( $author_id ) ) {
		return false;
	}

	$visibility = unilaglaw_get_author_email_visibility( $author_id );
	if ( 'show' === $visibility ) {
		return true;
	}
	if ( 'hide' === $visibility ) {
		return false;
	}

	return (bool) unilaglaw_get_setting( 'show_public_author_emails', false );
}

/**
 * Return a sanitized public Author email only when policy permits it.
 *
 * @param int $author_id Author post ID.
 * @return string
 */
function unilaglaw_get_public_author_email( $author_id ) {
	if ( ! unilaglaw_should_display_author_email( $author_id ) ) {
		return '';
	}

	return sanitize_email( (string) get_post_meta( absint( $author_id ), 'email', true ) );
}
