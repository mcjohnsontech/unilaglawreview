<?php
/**
 * Editorial controls and contextual diagnostics.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Restrict the lead Article selector to Articles assigned to this Issue.
 *
 * The exact field-key hook prevents unrelated Post Object fields from being
 * changed. New unsaved Issues cannot have relationships yet, so their selector
 * remains searchable across published Articles and runtime validation still
 * applies after save.
 *
 * @param array<string,mixed> $args    ACF query arguments.
 * @param array<string,mixed> $field   ACF field definition.
 * @param int|string          $post_id Current ACF post ID.
 * @return array<string,mixed>
 */
function unilaglaw_filter_lead_article_choices( $args, $field, $post_id ) {
	unset( $field );

	$args['post_type']   = array( 'article' );
	$args['post_status'] = array( 'publish' );

	$issue_id = is_numeric( $post_id ) ? absint( $post_id ) : 0;
	if ( ! $issue_id || 'issue' !== get_post_type( $issue_id ) ) {
		return $args;
	}

	$args['meta_query'] = array(
		array(
			'key'     => 'issue',
			'value'   => $issue_id,
			'compare' => '=',
			'type'    => 'NUMERIC',
		),
	);

	return $args;
}
add_filter(
	'acf/fields/post_object/query/key=field_6a4f2001c5268',
	'unilaglaw_filter_lead_article_choices',
	10,
	3
);

/**
 * Return the Issue currently being edited, when applicable.
 *
 * @return int
 */
function unilaglaw_get_admin_issue_id() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'issue' !== $screen->post_type || 'post' !== $screen->base ) {
		return 0;
	}

	if ( isset( $_GET['post'] ) ) {
		return absint( wp_unslash( $_GET['post'] ) );
	}

	global $post;
	return $post instanceof WP_Post ? absint( $post->ID ) : 0;
}

/**
 * Show scoped, actionable notices for Current Issue and lead configuration.
 */
function unilaglaw_render_editorial_control_notices() {
	if ( ! current_user_can( unilaglaw_get_settings_capability() ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen ) {
		return;
	}

	$settings_screen = 'settings_page_unilaglaw-journal-settings' === $screen->id;
	$dashboard       = 'dashboard' === $screen->id;

	if ( $settings_screen || $dashboard ) {
		$configured_id = absint( unilaglaw_get_setting( 'current_issue_id', 0 ) );
		$configured    = $configured_id ? get_post( $configured_id ) : null;

		if ( ! $configured_id ) {
			printf(
				'<div class="notice notice-warning"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
				esc_html__( 'No Current Issue has been selected. The latest published Issue will be used when one is available.', 'unilaglaw' ),
				esc_url( unilaglaw_get_journal_settings_url() ),
				esc_html__( 'Select the Current Issue', 'unilaglaw' )
			);
		} elseif ( ! $configured || 'issue' !== $configured->post_type || 'publish' !== $configured->post_status ) {
			printf(
				'<div class="notice notice-error"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
				esc_html__( 'The configured Current Issue is missing, unpublished, or invalid. The latest published Issue is being used without changing the saved setting.', 'unilaglaw' ),
				esc_url( unilaglaw_get_journal_settings_url() ),
				esc_html__( 'Review Journal Settings', 'unilaglaw' )
			);
		}
	}

	$issue_id = unilaglaw_get_admin_issue_id();
	if ( ! $issue_id || ! current_user_can( 'edit_post', $issue_id ) ) {
		return;
	}

	$lead_id = absint( get_post_meta( $issue_id, 'lead_article', true ) );
	if ( ! $lead_id || unilaglaw_get_configured_issue_lead_article( $issue_id ) ) {
		return;
	}

	$lead      = get_post( $lead_id );
	$edit_link = $lead && 'article' === $lead->post_type ? get_edit_post_link( $lead_id, 'raw' ) : '';
	$message   = __( 'The selected lead Article is unavailable, unpublished, or assigned to another Issue. The first published Article in editorial order is displayed instead; no relationship was changed.', 'unilaglaw' );

	echo '<div class="notice notice-warning"><p>' . esc_html( $message );
	if ( $edit_link ) {
		printf(
			' <a href="%1$s">%2$s</a>',
			esc_url( $edit_link ),
			esc_html__( 'Review the selected Article', 'unilaglaw' )
		);
	}
	echo '</p></div>';
}
add_action( 'admin_notices', 'unilaglaw_render_editorial_control_notices' );
