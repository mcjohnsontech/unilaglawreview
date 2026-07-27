<?php
/**
 * Forminator integration for manuscript submissions.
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
 * @param int $form_id Forminator form ID.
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

/**
 * Render the configured Forminator form or an honest availability message.
 *
 * @return void
 */
function unilaglaw_render_submission_form() {
	$form_id = unilaglaw_get_forminator_form_id();

	if ( $form_id > 0 && shortcode_exists( 'forminator_form' ) ) {
		$output = do_shortcode(
			sprintf( '[forminator_form id="%d"]', $form_id )
		);

		if ( trim( wp_strip_all_tags( $output ) ) || false !== strpos( $output, '<form' ) ) {
			echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted plugin shortcode output.
			return;
		}
	}

	if ( current_user_can( unilaglaw_get_settings_capability() ) ) {
		printf(
			'<div class="ulr-admin-warning" role="status"><strong>%1$s</strong> %2$s <a href="%3$s">%4$s</a></div>',
			esc_html__( 'Submission form unavailable.', 'unilaglaw' ),
			esc_html(
				$form_id
				? sprintf(
					/* translators: %d: Forminator form ID. */
					__( 'Confirm that Forminator is active and form ID %d exists.', 'unilaglaw' ),
					$form_id
				)
				: __( 'Choose a Forminator form ID.', 'unilaglaw' )
			),
			esc_url( unilaglaw_get_journal_settings_url() ),
			esc_html__( 'Open Journal Settings', 'unilaglaw' )
		);
		return;
	}

	echo '<p class="ulr-form-unavailable">';
	esc_html_e( 'Online submissions are temporarily unavailable. Please contact the editorial team for assistance.', 'unilaglaw' );
	echo '</p>';
}
