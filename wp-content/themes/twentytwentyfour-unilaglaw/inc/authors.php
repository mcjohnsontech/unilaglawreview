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
