<?php
/**
 * Forminator configuration and availability integration.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the configured Forminator form ID.
 *
 * The saved Journal Setting takes precedence. Form ID 91 remains only as a
 * compatibility fallback until the setting has been saved at least once.
 *
 * @return int
 */
function unilaglaw_get_forminator_form_id() {
	$saved = get_option( 'unilaglaw_settings', array() );
	$form_id = is_array( $saved ) && array_key_exists( 'submission_form_id', $saved )
		? absint( $saved['submission_form_id'] )
		: 91;

	return absint( apply_filters( 'unilaglaw_forminator_form_id', $form_id ) );
}

/**
 * Determine whether the configured Forminator form can be resolved.
 *
 * @param int $form_id Form ID.
 * @return bool
 */
function unilaglaw_is_forminator_form_available( $form_id ) {
	$form_id = absint( $form_id );
	if ( ! $form_id || ! shortcode_exists( 'forminator_form' ) ) {
		return false;
	}

	if ( class_exists( 'Forminator_API' ) && is_callable( array( 'Forminator_API', 'get_form' ) ) ) {
		try {
			$form = Forminator_API::get_form( $form_id );
			return ! is_wp_error( $form ) && ! empty( $form );
		} catch ( Throwable $error ) {
			return false;
		}
	}

	$form = get_post( $form_id );
	return $form && 'forminator_forms' === $form->post_type && 'trash' !== $form->post_status;
}
