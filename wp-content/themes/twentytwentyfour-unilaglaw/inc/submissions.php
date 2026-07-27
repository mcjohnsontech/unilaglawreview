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
 * Define UNILAGLAW_FORMINATOR_FORM_ID in wp-config.php to override the default,
 * or use the unilaglaw_forminator_form_id filter.
 *
 * @return int
 */
function unilaglaw_get_forminator_form_id() {
	$form_id = defined( 'UNILAGLAW_FORMINATOR_FORM_ID' )
		? (int) UNILAGLAW_FORMINATOR_FORM_ID
		: 91;

	return (int) apply_filters( 'unilaglaw_forminator_form_id', $form_id );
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

	if ( current_user_can( 'manage_options' ) ) {
		printf(
			'<div class="ulr-admin-warning" role="status"><strong>%1$s</strong> %2$s</div>',
			esc_html__( 'Submission form unavailable.', 'unilaglaw' ),
			esc_html(
				sprintf(
					/* translators: %d: Forminator form ID. */
					__( 'Confirm that Forminator is active and form ID %d exists.', 'unilaglaw' ),
					$form_id
				)
			)
		);
		return;
	}

	echo '<p class="ulr-form-unavailable">';
	esc_html_e( 'Online submissions are temporarily unavailable. Please contact the editorial team for assistance.', 'unilaglaw' );
	echo '</p>';
}
