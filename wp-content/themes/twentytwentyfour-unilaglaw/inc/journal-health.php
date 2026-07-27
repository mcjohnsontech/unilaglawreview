<?php
/**
 * Journal administration notices and Site Health diagnostics.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Safely expose the standard Order field after CPT UI registration.
 */
function unilaglaw_enable_article_editor_order() {
	if ( post_type_exists( 'article' ) && ! post_type_supports( 'article', 'page-attributes' ) ) {
		add_post_type_support( 'article', 'page-attributes' );
	}
}
add_action( 'init', 'unilaglaw_enable_article_editor_order', 100 );

/**
 * Return page-size settings whose raw stored values are invalid.
 *
 * @return string[]
 */
function unilaglaw_get_invalid_archive_size_settings() {
	$saved   = get_option( 'unilaglaw_settings', array() );
	$invalid = array();

	if ( ! is_array( $saved ) ) {
		return $invalid;
	}

	foreach ( array( 'article_archive_page_size', 'issue_archive_page_size', 'volume_archive_page_size', 'author_archive_page_size' ) as $key ) {
		if ( ! array_key_exists( $key, $saved ) ) {
			continue;
		}

		$value = filter_var( $saved[ $key ], FILTER_VALIDATE_INT );
		if ( false === $value || $value < 6 || $value > 48 ) {
			$invalid[] = $key;
		}
	}

	return $invalid;
}

/**
 * Render global dependency and configuration notices only where useful.
 */
function unilaglaw_render_global_health_notices() {
	if ( ! current_user_can( unilaglaw_get_settings_capability() ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'settings_page_unilaglaw-journal-settings' ), true ) ) {
		return;
	}

	$plugins_url  = admin_url( 'plugins.php' );
	$settings_url = unilaglaw_get_journal_settings_url();

	if ( ! function_exists( 'get_field' ) ) {
		printf(
			'<div class="notice notice-error"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
			esc_html__( 'Advanced Custom Fields is inactive. Journal relationships and editorial fields may be unavailable.', 'unilaglaw' ),
			esc_url( $plugins_url ),
			esc_html__( 'Review plugins', 'unilaglaw' )
		);
	}

	if ( ! defined( 'CPTUI_VERSION' ) ) {
		printf(
			'<div class="notice notice-error"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
			esc_html__( 'Custom Post Type UI is inactive. Journal content types depend on its saved registration.', 'unilaglaw' ),
			esc_url( $plugins_url ),
			esc_html__( 'Review plugins', 'unilaglaw' )
		);
	}

	$form_id = unilaglaw_get_forminator_form_id();
	if ( ! shortcode_exists( 'forminator_form' ) ) {
		printf(
			'<div class="notice notice-warning"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
			esc_html__( 'Forminator is inactive, so online manuscript submissions are unavailable.', 'unilaglaw' ),
			esc_url( $plugins_url ),
			esc_html__( 'Review plugins', 'unilaglaw' )
		);
	} elseif ( ! $form_id || ! unilaglaw_is_forminator_form_available( $form_id ) ) {
		printf(
			'<div class="notice notice-warning"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
			esc_html__( 'The configured submission form is missing or invalid.', 'unilaglaw' ),
			esc_url( $settings_url ),
			esc_html__( 'Configure the submission form', 'unilaglaw' )
		);
	}

	if ( unilaglaw_get_invalid_archive_size_settings() ) {
		printf(
			'<div class="notice notice-warning"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
			esc_html__( 'One or more archive page sizes are outside the supported range of 6 to 48. Safe runtime limits are being used.', 'unilaglaw' ),
			esc_url( $settings_url ),
			esc_html__( 'Review archive settings', 'unilaglaw' )
		);
	}
}
add_action( 'admin_notices', 'unilaglaw_render_global_health_notices' );

/**
 * Return the Article or Issue currently being edited.
 *
 * @return WP_Post|null
 */
function unilaglaw_get_contextual_health_post() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'post' !== $screen->base || ! in_array( $screen->post_type, array( 'article', 'issue' ), true ) ) {
		return null;
	}

	$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0;
	if ( ! $post_id ) {
		global $post;
		$post_id = $post instanceof WP_Post ? $post->ID : 0;
	}

	$context = $post_id ? get_post( $post_id ) : null;
	return $context instanceof WP_Post ? $context : null;
}

/**
 * Render one contextual warning.
 *
 * @param string $message Warning text.
 * @param string $url     Action URL.
 * @param string $label   Action label.
 */
function unilaglaw_render_contextual_health_notice( $message, $url = '', $label = '' ) {
	echo '<div class="notice notice-warning"><p>' . esc_html( $message );
	if ( $url && $label ) {
		printf( ' <a href="%1$s">%2$s</a>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</p></div>';
}

/**
 * Render record-specific diagnostics only on the affected edit screen.
 */
function unilaglaw_render_contextual_health_notices() {
	$context = unilaglaw_get_contextual_health_post();
	if ( ! $context || ! current_user_can( 'edit_post', $context->ID ) ) {
		return;
	}

	$cptui_url = admin_url( 'admin.php?page=cptui_manage_post_types' );
	if ( 'article' === $context->post_type && ! post_type_supports( 'article', 'page-attributes' ) ) {
		unilaglaw_render_contextual_health_notice(
			__( 'Article ordering is unavailable because the Article post type does not support Page Attributes.', 'unilaglaw' ),
			$cptui_url,
			__( 'Review CPT UI configuration', 'unilaglaw' )
		);
	}

	if ( 'publish' === $context->post_status && 'article' === $context->post_type ) {
		if ( ! unilaglaw_get_valid_acf_post_object( 'issue', $context->ID, 'issue' ) ) {
			unilaglaw_render_contextual_health_notice( __( 'This published Article has no valid Issue relationship.', 'unilaglaw' ) );
		}
		if ( ! unilaglaw_get_article_authors( $context->ID ) ) {
			unilaglaw_render_contextual_health_notice( __( 'This published Article has no valid Author relationship.', 'unilaglaw' ) );
		}
	}

	if ( 'publish' === $context->post_status && 'issue' === $context->post_type && ! unilaglaw_get_valid_acf_post_object( 'related_volume', $context->ID, 'volume' ) ) {
		unilaglaw_render_contextual_health_notice( __( 'This published Issue has no valid Volume relationship.', 'unilaglaw' ) );
	}

	$pdf_value = get_post_meta( $context->ID, 'pdf_file', true );
	if ( $pdf_value && ! unilaglaw_get_pdf_file( $pdf_value ) ) {
		unilaglaw_render_contextual_health_notice(
			__( 'The configured PDF is missing, invalid, or not hosted on an approved public host.', 'unilaglaw' ),
			unilaglaw_get_journal_settings_url(),
			__( 'Review PDF host settings', 'unilaglaw' )
		);
	}
}
add_action( 'admin_notices', 'unilaglaw_render_contextual_health_notices' );

/**
 * Return a standard Site Health result.
 *
 * @param string $status      good, recommended, or critical.
 * @param string $label       Result label.
 * @param string $description Result description HTML.
 * @param string $actions     Result actions HTML.
 * @return array<string,mixed>
 */
function unilaglaw_get_site_health_result( $status, $label, $description, $actions = '' ) {
	return array(
		'status'      => $status,
		'label'       => $label,
		'badge'       => array(
			'label' => __( 'Journal', 'unilaglaw' ),
			'color' => 'blue',
		),
		'description' => '<p>' . wp_kses_post( $description ) . '</p>',
		'actions'     => $actions ? '<p>' . wp_kses_post( $actions ) . '</p>' : '',
		'test'        => 'unilaglaw_journal_health',
	);
}

/**
 * Check global journal dependencies and settings for Site Health.
 *
 * @return array<string,mixed>
 */
function unilaglaw_site_health_configuration_test() {
	$problems = array();

	if ( ! function_exists( 'get_field' ) ) {
		$problems[] = __( 'Advanced Custom Fields is inactive.', 'unilaglaw' );
	}
	if ( ! defined( 'CPTUI_VERSION' ) ) {
		$problems[] = __( 'Custom Post Type UI is inactive.', 'unilaglaw' );
	}
	if ( ! shortcode_exists( 'forminator_form' ) ) {
		$problems[] = __( 'Forminator is inactive.', 'unilaglaw' );
	} elseif ( ! unilaglaw_is_forminator_form_available( unilaglaw_get_forminator_form_id() ) ) {
		$problems[] = __( 'The configured Forminator form is unavailable.', 'unilaglaw' );
	}

	$current_id = absint( unilaglaw_get_setting( 'current_issue_id', 0 ) );
	$current    = $current_id ? get_post( $current_id ) : null;
	if ( ! $current_id || ! $current || 'issue' !== $current->post_type || 'publish' !== $current->post_status ) {
		$problems[] = __( 'No valid Current Issue is configured.', 'unilaglaw' );
	}
	if ( unilaglaw_get_invalid_archive_size_settings() ) {
		$problems[] = __( 'One or more archive page sizes are invalid.', 'unilaglaw' );
	}
	if ( post_type_exists( 'article' ) && ! post_type_supports( 'article', 'page-attributes' ) ) {
		$problems[] = __( 'Article ordering support is unavailable.', 'unilaglaw' );
	}

	$actions = sprintf(
		'<a href="%1$s">%2$s</a> · <a href="%3$s">%4$s</a>',
		esc_url( unilaglaw_get_journal_settings_url() ),
		esc_html__( 'Open Journal Settings', 'unilaglaw' ),
		esc_url( admin_url( 'plugins.php' ) ),
		esc_html__( 'Review plugins', 'unilaglaw' )
	);

	if ( ! $problems ) {
		return unilaglaw_get_site_health_result(
			'good',
			__( 'Journal configuration is available', 'unilaglaw' ),
			__( 'Required editorial dependencies and global settings passed the journal checks.', 'unilaglaw' ),
			$actions
		);
	}

	return unilaglaw_get_site_health_result(
		'critical',
		__( 'Journal configuration needs attention', 'unilaglaw' ),
		implode( '<br>', array_map( 'esc_html', $problems ) ),
		$actions
	);
}

/**
 * Scan published journal records in bounded batches.
 *
 * @return array<string,array{count:int,first:int}>
 */
function unilaglaw_get_record_health_summary() {
	$summary = array(
		'article_issue'   => array( 'count' => 0, 'first' => 0 ),
		'article_authors' => array( 'count' => 0, 'first' => 0 ),
		'article_pdf'     => array( 'count' => 0, 'first' => 0 ),
		'issue_volume'    => array( 'count' => 0, 'first' => 0 ),
		'issue_lead'      => array( 'count' => 0, 'first' => 0 ),
		'issue_pdf'       => array( 'count' => 0, 'first' => 0 ),
	);

	foreach ( array( 'article', 'issue' ) as $post_type ) {
		$page = 1;
		do {
			$query = new WP_Query(
				array(
					'post_type'              => $post_type,
					'post_status'            => 'publish',
					'posts_per_page'         => 100,
					'paged'                  => $page,
					'fields'                 => 'ids',
					'orderby'                => 'ID',
					'order'                  => 'ASC',
					'update_post_meta_cache' => true,
					'update_post_term_cache' => false,
				)
			);

			foreach ( $query->posts as $post_id ) {
				if ( 'article' === $post_type ) {
					if ( ! unilaglaw_get_valid_acf_post_object( 'issue', $post_id, 'issue' ) ) {
						unilaglaw_record_health_problem( $summary, 'article_issue', $post_id );
					}
					if ( ! unilaglaw_get_article_authors( $post_id ) ) {
						unilaglaw_record_health_problem( $summary, 'article_authors', $post_id );
					}
					$pdf = get_post_meta( $post_id, 'pdf_file', true );
					if ( $pdf && ! unilaglaw_get_pdf_file( $pdf ) ) {
						unilaglaw_record_health_problem( $summary, 'article_pdf', $post_id );
					}
				} else {
					if ( ! unilaglaw_get_valid_acf_post_object( 'related_volume', $post_id, 'volume' ) ) {
						unilaglaw_record_health_problem( $summary, 'issue_volume', $post_id );
					}
					$lead_id = absint( get_post_meta( $post_id, 'lead_article', true ) );
					if ( $lead_id && ! unilaglaw_get_configured_issue_lead_article( $post_id ) ) {
						unilaglaw_record_health_problem( $summary, 'issue_lead', $post_id );
					}
					$pdf = get_post_meta( $post_id, 'pdf_file', true );
					if ( $pdf && ! unilaglaw_get_pdf_file( $pdf ) ) {
						unilaglaw_record_health_problem( $summary, 'issue_pdf', $post_id );
					}
				}
			}

			++$page;
		} while ( $page <= $query->max_num_pages );
	}

	return $summary;
}

/**
 * Increment one aggregate record-health problem.
 *
 * @param array<string,array{count:int,first:int}> $summary Summary by problem.
 * @param string                                   $key     Problem key.
 * @param int                                      $post_id Affected record.
 */
function unilaglaw_record_health_problem( &$summary, $key, $post_id ) {
	++$summary[ $key ]['count'];
	if ( ! $summary[ $key ]['first'] ) {
		$summary[ $key ]['first'] = absint( $post_id );
	}
}

/**
 * Report aggregate record integrity through Site Health.
 *
 * @return array<string,mixed>
 */
function unilaglaw_site_health_records_test() {
	$summary = unilaglaw_get_record_health_summary();
	$labels  = array(
		'article_issue'   => __( 'Articles without a valid Issue', 'unilaglaw' ),
		'article_authors' => __( 'Articles without valid Authors', 'unilaglaw' ),
		'article_pdf'     => __( 'Articles with invalid PDFs', 'unilaglaw' ),
		'issue_volume'    => __( 'Issues without a valid Volume', 'unilaglaw' ),
		'issue_lead'      => __( 'Issues with an invalid lead Article', 'unilaglaw' ),
		'issue_pdf'       => __( 'Issues with invalid PDFs', 'unilaglaw' ),
	);
	$problems = array();
	$actions  = array();

	foreach ( $summary as $key => $data ) {
		if ( ! $data['count'] ) {
			continue;
		}
		$problems[] = sprintf( '%1$s: %2$d', $labels[ $key ], $data['count'] );
		$edit_url   = get_edit_post_link( $data['first'], 'raw' );
		if ( $edit_url ) {
			$actions[] = sprintf(
				'<a href="%1$s">%2$s</a>',
				esc_url( $edit_url ),
				esc_html( sprintf( __( 'Review first: %s', 'unilaglaw' ), $labels[ $key ] ) )
			);
		}
	}

	if ( ! $problems ) {
		return unilaglaw_get_site_health_result(
			'good',
			__( 'Published journal relationships are valid', 'unilaglaw' ),
			__( 'Published Articles and Issues passed the aggregated relationship and PDF checks.', 'unilaglaw' )
		);
	}

	return unilaglaw_get_site_health_result(
		'recommended',
		__( 'Published journal records need editorial review', 'unilaglaw' ),
		implode( '<br>', array_map( 'esc_html', $problems ) ),
		implode( ' · ', $actions )
	);
}

/**
 * Register direct journal diagnostics with WordPress Site Health.
 *
 * @param array<string,mixed> $tests Site Health tests.
 * @return array<string,mixed>
 */
function unilaglaw_register_site_health_tests( $tests ) {
	$tests['direct']['unilaglaw_journal_configuration'] = array(
		'label' => __( 'Journal configuration', 'unilaglaw' ),
		'test'  => 'unilaglaw_site_health_configuration_test',
	);
	$tests['direct']['unilaglaw_journal_records'] = array(
		'label' => __( 'Journal record integrity', 'unilaglaw' ),
		'test'  => 'unilaglaw_site_health_records_test',
	);

	return $tests;
}
add_filter( 'site_status_tests', 'unilaglaw_register_site_health_tests' );
