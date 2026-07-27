<?php
/**
 * Journal settings backed by the native WordPress Settings API.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the capability required to administer journal settings.
 *
 * @return string
 */
function unilaglaw_get_settings_capability() {
	/**
	 * Filter the capability required to administer journal settings.
	 *
	 * The default deliberately uses a core capability and creates no roles.
	 *
	 * @param string $capability Required capability.
	 */
	return (string) apply_filters( 'unilaglaw_settings_capability', 'manage_options' );
}

/**
 * Apply the same capability to the Settings API save endpoint.
 *
 * @return string
 */
function unilaglaw_filter_settings_page_capability() {
	return unilaglaw_get_settings_capability();
}
add_filter( 'option_page_capability_unilaglaw_journal_settings', 'unilaglaw_filter_settings_page_capability' );

/**
 * Return safe defaults for every supported journal setting.
 *
 * Identity defaults use ordinary WordPress settings. Empty optional values are
 * intentional and do not cause this function to write an option.
 *
 * @return array<string,mixed>
 */
function unilaglaw_get_default_settings() {
	$defaults = array(
		'schema_version'             => 1,
		'current_issue_id'           => 0,
		'submission_form_id'         => 91,
		'establishment_year'         => '',
		'institution_subtitle'       => (string) get_bloginfo( 'description' ),
		'contact_email'              => (string) get_option( 'admin_email', '' ),
		'print_issn'                 => '',
		'online_issn'                => '',
		'publisher_label'            => '',
		'pdf_allowed_hosts'          => array(),
		'r2_public_host'             => '',
		'article_archive_page_size'  => 12,
		'issue_archive_page_size'    => 12,
		'volume_archive_page_size'   => 12,
		'author_archive_page_size'   => 12,
		'show_public_author_emails'  => false,
	);

	/**
	 * Filter journal setting defaults.
	 *
	 * Integrations may add defaults, but schema_version remains controlled by
	 * the theme sanitizer.
	 *
	 * @param array<string,mixed> $defaults Default settings.
	 */
	return (array) apply_filters( 'unilaglaw_default_settings', $defaults );
}

/**
 * Return saved journal settings merged safely with defaults.
 *
 * Unknown saved keys are retained for forward compatibility. No option is
 * created when settings have not yet been saved.
 *
 * @return array<string,mixed>
 */
function unilaglaw_get_settings() {
	$saved = get_option( 'unilaglaw_settings', array() );
	$saved = is_array( $saved ) ? $saved : array();

	return wp_parse_args( $saved, unilaglaw_get_default_settings() );
}

/**
 * Return one journal setting without producing missing-key warnings.
 *
 * @param string $key     Setting key.
 * @param mixed  $default Optional caller fallback.
 * @return mixed
 */
function unilaglaw_get_setting( $key, $default = null ) {
	$settings = unilaglaw_get_settings();

	return array_key_exists( $key, $settings ) ? $settings[ $key ] : $default;
}

/**
 * Return a configured identity value with a WordPress option fallback.
 *
 * @param string $key                Journal setting key.
 * @param string $wordpress_fallback WordPress option or bloginfo field.
 * @return string
 */
function unilaglaw_get_identity_setting( $key, $wordpress_fallback = '' ) {
	$saved = get_option( 'unilaglaw_settings', array() );
	$value = is_array( $saved ) && array_key_exists( $key, $saved )
		? trim( (string) $saved[ $key ] )
		: '';

	if ( '' !== $value ) {
		return $value;
	}

	if ( 'description' === $wordpress_fallback || 'name' === $wordpress_fallback ) {
		return trim( (string) get_bloginfo( $wordpress_fallback ) );
	}

	return trim( (string) get_option( $wordpress_fallback, '' ) );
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
 * Normalize a hostname or return an empty string.
 *
 * @param mixed $value Raw hostname or URL.
 * @return string
 */
function unilaglaw_sanitize_public_host( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}

	$host = wp_parse_url(
		false !== strpos( $value, '://' ) ? $value : 'https://' . $value,
		PHP_URL_HOST
	);

	if ( ! $host ) {
		return '';
	}

	$host = strtolower( trim( $host, ". \t\n\r\0\x0B" ) );

	return preg_match( '/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)*[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/', $host )
		? $host
		: '';
}

/**
 * Normalize a comma- or line-separated hostname list.
 *
 * @param mixed $value Raw host list.
 * @return string[]
 */
function unilaglaw_sanitize_public_hosts( $value ) {
	if ( is_string( $value ) ) {
		$value = preg_split( '/[\r\n,]+/', $value );
	}

	$hosts = array();
	foreach ( (array) $value as $candidate ) {
		$host = unilaglaw_sanitize_public_host( $candidate );
		if ( $host ) {
			$hosts[] = $host;
		}
	}

	return array_values( array_unique( $hosts ) );
}

/**
 * Sanitize the structured settings option.
 *
 * Existing unknown keys and known keys absent from a partial submission are
 * preserved. Unknown submitted keys are ignored. The checkbox is set to false
 * only for a complete settings-page submission, identified by the private
 * `_settings_page_submission` marker.
 *
 * @param mixed $input Submitted option value.
 * @return array<string,mixed>
 */
function unilaglaw_sanitize_settings( $input ) {
	$existing = get_option( 'unilaglaw_settings', array() );
	$existing = is_array( $existing ) ? $existing : array();
	$input    = is_array( $input ) ? $input : array();
	$output   = $existing;
	$is_full_submission = ! empty( $input['_settings_page_submission'] );

	$output['schema_version'] = 1;

	if ( array_key_exists( 'current_issue_id', $input ) ) {
		$issue_id = absint( $input['current_issue_id'] );
		$output['current_issue_id'] = $issue_id && 'issue' === get_post_type( $issue_id ) ? $issue_id : 0;
	}

	if ( array_key_exists( 'submission_form_id', $input ) ) {
		$output['submission_form_id'] = absint( $input['submission_form_id'] );
	}

	if ( array_key_exists( 'establishment_year', $input ) ) {
		$year = absint( $input['establishment_year'] );
		$output['establishment_year'] = $year >= 1000 && $year <= 9999 ? $year : '';
	}

	foreach ( array( 'institution_subtitle', 'publisher_label' ) as $key ) {
		if ( array_key_exists( $key, $input ) ) {
			$output[ $key ] = sanitize_text_field( $input[ $key ] );
		}
	}

	if ( array_key_exists( 'contact_email', $input ) ) {
		$output['contact_email'] = sanitize_email( $input['contact_email'] );
	}

	foreach ( array( 'print_issn', 'online_issn' ) as $key ) {
		if ( array_key_exists( $key, $input ) ) {
			$output[ $key ] = preg_replace( '/[^0-9Xx-]/', '', (string) $input[ $key ] );
		}
	}

	if ( array_key_exists( 'pdf_allowed_hosts', $input ) ) {
		$output['pdf_allowed_hosts'] = unilaglaw_sanitize_public_hosts( $input['pdf_allowed_hosts'] );
	}

	if ( array_key_exists( 'r2_public_host', $input ) ) {
		$output['r2_public_host'] = unilaglaw_sanitize_public_host( $input['r2_public_host'] );
	}

	foreach ( array( 'article_archive_page_size', 'issue_archive_page_size', 'volume_archive_page_size', 'author_archive_page_size' ) as $key ) {
		if ( array_key_exists( $key, $input ) ) {
			$page_size      = absint( $input[ $key ] );
			$output[ $key ] = $page_size ? max( 6, min( 48, $page_size ) ) : 12;
		}
	}

	if ( array_key_exists( 'show_public_author_emails', $input ) || $is_full_submission ) {
		$output['show_public_author_emails'] = ! empty( $input['show_public_author_emails'] );
	}

	return wp_parse_args( $output, unilaglaw_get_default_settings() );
}

/**
 * Register the structured option, sections, and fields.
 */
function unilaglaw_register_journal_settings() {
	register_setting(
		'unilaglaw_journal_settings',
		'unilaglaw_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'unilaglaw_sanitize_settings',
			'default'           => array(),
		)
	);

	add_settings_section(
		'unilaglaw_publication_settings',
		__( 'Publication controls', 'unilaglaw' ),
		'unilaglaw_render_publication_section',
		'unilaglaw-journal-settings'
	);

	add_settings_section(
		'unilaglaw_identity_settings',
		__( 'Journal identity', 'unilaglaw' ),
		'unilaglaw_render_identity_section',
		'unilaglaw-journal-settings'
	);

	add_settings_section(
		'unilaglaw_archive_settings',
		__( 'Archive sizes', 'unilaglaw' ),
		'unilaglaw_render_archive_section',
		'unilaglaw-journal-settings'
	);

	add_settings_section(
		'unilaglaw_file_settings',
		__( 'PDF delivery', 'unilaglaw' ),
		'unilaglaw_render_file_section',
		'unilaglaw-journal-settings'
	);

	$fields = array(
		'current_issue_id'          => array( 'Current Issue', 'unilaglaw_render_current_issue_field', 'unilaglaw_publication_settings' ),
		'submission_form_id'        => array( 'Submission Form ID', 'unilaglaw_render_number_field', 'unilaglaw_publication_settings' ),
		'show_public_author_emails' => array( 'Public Author emails', 'unilaglaw_render_checkbox_field', 'unilaglaw_publication_settings' ),
		'establishment_year'        => array( 'Establishment year', 'unilaglaw_render_number_field', 'unilaglaw_identity_settings' ),
		'institution_subtitle'      => array( 'Institutional subtitle', 'unilaglaw_render_text_field', 'unilaglaw_identity_settings' ),
		'contact_email'             => array( 'Journal contact email', 'unilaglaw_render_email_field', 'unilaglaw_identity_settings' ),
		'print_issn'                => array( 'Print ISSN', 'unilaglaw_render_text_field', 'unilaglaw_identity_settings' ),
		'online_issn'               => array( 'Online ISSN', 'unilaglaw_render_text_field', 'unilaglaw_identity_settings' ),
		'publisher_label'           => array( 'Publisher or faculty label', 'unilaglaw_render_text_field', 'unilaglaw_identity_settings' ),
		'article_archive_page_size' => array( 'Article archive', 'unilaglaw_render_page_size_field', 'unilaglaw_archive_settings' ),
		'issue_archive_page_size'   => array( 'Issue archive', 'unilaglaw_render_page_size_field', 'unilaglaw_archive_settings' ),
		'volume_archive_page_size'  => array( 'Volume archive', 'unilaglaw_render_page_size_field', 'unilaglaw_archive_settings' ),
		'author_archive_page_size'  => array( 'Author archive', 'unilaglaw_render_page_size_field', 'unilaglaw_archive_settings' ),
		'pdf_allowed_hosts'         => array( 'Additional PDF hosts', 'unilaglaw_render_hosts_field', 'unilaglaw_file_settings' ),
		'r2_public_host'            => array( 'Cloudflare R2 public host', 'unilaglaw_render_text_field', 'unilaglaw_file_settings' ),
	);

	$descriptions = unilaglaw_get_setting_descriptions();
	foreach ( $fields as $key => $field ) {
		add_settings_field(
			'unilaglaw_' . $key,
			__( $field[0], 'unilaglaw' ),
			$field[1],
			'unilaglaw-journal-settings',
			$field[2],
			array(
				'key'         => $key,
				'label_for'   => 'unilaglaw_' . $key,
				'description' => $descriptions[ $key ],
			)
		);
	}
}
add_action( 'admin_init', 'unilaglaw_register_journal_settings' );

/**
 * Return field descriptions for administrators.
 *
 * @return array<string,string>
 */
function unilaglaw_get_setting_descriptions() {
	return array(
		'current_issue_id'           => __( 'Select the published Issue promoted by the homepage and navigation. If it becomes unavailable, the latest published Issue is shown without changing this saved selection.', 'unilaglaw' ),
		'submission_form_id'         => __( 'Positive Forminator form ID. The compatibility default is 91 until an administrator saves another value.', 'unilaglaw' ),
		'show_public_author_emails'  => __( 'When enabled, Author contact links may be public. Public addresses can still be harvested.', 'unilaglaw' ),
		'establishment_year'         => __( 'Four-digit year used in journal identity and archive context. Leave empty when unknown.', 'unilaglaw' ),
		'institution_subtitle'       => __( 'Subtitle shown with the journal identity. The WordPress Tagline is used before this option is first saved.', 'unilaglaw' ),
		'contact_email'              => __( 'Public journal contact address. The WordPress Administration Email is the initial fallback.', 'unilaglaw' ),
		'print_issn'                 => __( 'Optional print publication ISSN.', 'unilaglaw' ),
		'online_issn'                => __( 'Optional online publication ISSN.', 'unilaglaw' ),
		'publisher_label'            => __( 'Optional publisher, faculty, or institution label.', 'unilaglaw' ),
		'article_archive_page_size'  => __( 'Published Articles per archive page, from 6 to 48.', 'unilaglaw' ),
		'issue_archive_page_size'    => __( 'Published Issues per archive page, from 6 to 48.', 'unilaglaw' ),
		'volume_archive_page_size'   => __( 'Published Volumes per archive page, from 6 to 48.', 'unilaglaw' ),
		'author_archive_page_size'   => __( 'Published Articles per Author page, from 6 to 48.', 'unilaglaw' ),
		'pdf_allowed_hosts'          => __( 'Optional hostnames for legacy URL-only PDFs, one per line. Do not enter credentials or private endpoints.', 'unilaglaw' ),
		'r2_public_host'             => __( 'Optional public R2 or CDN hostname. Do not enter an access key, secret, bucket credential, or private endpoint.', 'unilaglaw' ),
	);
}

/** Render publication section text. */
function unilaglaw_render_publication_section() {
	echo '<p>' . esc_html__( 'Choose the journal content and privacy controls used by public templates.', 'unilaglaw' ) . '</p>';
}

/** Render identity section text. */
function unilaglaw_render_identity_section() {
	echo '<p>' . esc_html__( 'The journal name continues to come from WordPress Site Title.', 'unilaglaw' ) . '</p>';
}

/** Render archive section text. */
function unilaglaw_render_archive_section() {
	echo '<p>' . esc_html__( 'These values control the number of published records shown on each public archive page.', 'unilaglaw' ) . '</p>';
}

/** Render file section text. */
function unilaglaw_render_file_section() {
	echo '<p>' . esc_html__( 'Only public hostnames belong here. PDF and storage credentials must remain outside the theme.', 'unilaglaw' ) . '</p>';
}

/**
 * Render a standard field description.
 *
 * @param array<string,string> $args Field arguments.
 */
function unilaglaw_render_setting_description( $args ) {
	printf( '<p class="description">%s</p>', esc_html( $args['description'] ) );
}

/**
 * Render a text setting.
 *
 * @param array<string,string> $args Field arguments.
 */
function unilaglaw_render_text_field( $args ) {
	printf(
		'<input class="regular-text" type="text" id="%1$s" name="unilaglaw_settings[%2$s]" value="%3$s">',
		esc_attr( $args['label_for'] ),
		esc_attr( $args['key'] ),
		esc_attr( (string) unilaglaw_get_setting( $args['key'], '' ) )
	);
	unilaglaw_render_setting_description( $args );
}

/**
 * Render an email setting.
 *
 * @param array<string,string> $args Field arguments.
 */
function unilaglaw_render_email_field( $args ) {
	printf(
		'<input class="regular-text" type="email" id="%1$s" name="unilaglaw_settings[%2$s]" value="%3$s">',
		esc_attr( $args['label_for'] ),
		esc_attr( $args['key'] ),
		esc_attr( (string) unilaglaw_get_setting( $args['key'], '' ) )
	);
	unilaglaw_render_setting_description( $args );
}

/**
 * Render a number setting.
 *
 * @param array<string,string> $args Field arguments.
 */
function unilaglaw_render_number_field( $args ) {
	printf(
		'<input class="small-text" type="number" min="0" step="1" id="%1$s" name="unilaglaw_settings[%2$s]" value="%3$s">',
		esc_attr( $args['label_for'] ),
		esc_attr( $args['key'] ),
		esc_attr( (string) unilaglaw_get_setting( $args['key'], '' ) )
	);
	unilaglaw_render_setting_description( $args );
}

/**
 * Render an archive page-size setting.
 *
 * @param array<string,string> $args Field arguments.
 */
function unilaglaw_render_page_size_field( $args ) {
	printf(
		'<input class="small-text" type="number" min="6" max="48" step="1" id="%1$s" name="unilaglaw_settings[%2$s]" value="%3$d">',
		esc_attr( $args['label_for'] ),
		esc_attr( $args['key'] ),
		absint( unilaglaw_get_setting( $args['key'], 12 ) )
	);
	unilaglaw_render_setting_description( $args );
}

/**
 * Render a checkbox setting.
 *
 * @param array<string,string> $args Field arguments.
 */
function unilaglaw_render_checkbox_field( $args ) {
	printf(
		'<label for="%1$s"><input type="checkbox" id="%1$s" name="unilaglaw_settings[%2$s]" value="1" %3$s> %4$s</label>',
		esc_attr( $args['label_for'] ),
		esc_attr( $args['key'] ),
		checked( (bool) unilaglaw_get_setting( $args['key'], false ), true, false ),
		esc_html__( 'Display public Author contact links when no individual override hides them.', 'unilaglaw' )
	);
	unilaglaw_render_setting_description( $args );
}

/**
 * Render the Current Issue selector.
 *
 * @param array<string,string> $args Field arguments.
 */
function unilaglaw_render_current_issue_field( $args ) {
	$issues = get_posts(
		array(
			'post_type'              => 'issue',
			'post_status'            => 'publish',
			'posts_per_page'         => -1,
			'orderby'                => array( 'date' => 'DESC', 'ID' => 'DESC' ),
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);
	$current = absint( unilaglaw_get_setting( 'current_issue_id', 0 ) );

	printf( '<select id="%s" name="unilaglaw_settings[current_issue_id]">', esc_attr( $args['label_for'] ) );
	echo '<option value="0">' . esc_html__( 'Select an Issue', 'unilaglaw' ) . '</option>';
	foreach ( $issues as $issue ) {
		printf(
			'<option value="%1$d" %2$s>%3$s</option>',
			absint( $issue->ID ),
			selected( $current, $issue->ID, false ),
			esc_html( get_the_title( $issue ) )
		);
	}
	echo '</select>';
	unilaglaw_render_setting_description( $args );
}

/**
 * Render the additional PDF host list.
 *
 * @param array<string,string> $args Field arguments.
 */
function unilaglaw_render_hosts_field( $args ) {
	$hosts = unilaglaw_get_setting( 'pdf_allowed_hosts', array() );
	printf(
		'<textarea class="large-text code" rows="4" id="%1$s" name="unilaglaw_settings[pdf_allowed_hosts]">%2$s</textarea>',
		esc_attr( $args['label_for'] ),
		esc_textarea( implode( "\n", is_array( $hosts ) ? $hosts : array() ) )
	);
	unilaglaw_render_setting_description( $args );
}

/**
 * Add Journal Settings under the core Settings menu.
 */
function unilaglaw_add_journal_settings_page() {
	add_options_page(
		__( 'Journal Settings', 'unilaglaw' ),
		__( 'Journal Settings', 'unilaglaw' ),
		unilaglaw_get_settings_capability(),
		'unilaglaw-journal-settings',
		'unilaglaw_render_journal_settings_page'
	);
}
add_action( 'admin_menu', 'unilaglaw_add_journal_settings_page' );

/**
 * Return the Journal Settings admin URL.
 *
 * @return string
 */
function unilaglaw_get_journal_settings_url() {
	return admin_url( 'options-general.php?page=unilaglaw-journal-settings' );
}

/**
 * Render an accessible configuration summary.
 */
function unilaglaw_render_settings_status_summary() {
	$issue_id = absint( unilaglaw_get_setting( 'current_issue_id', 0 ) );
	$issue    = $issue_id ? get_post( $issue_id ) : null;
	$form_id  = absint( unilaglaw_get_setting( 'submission_form_id', 91 ) );
	$form_available = $form_id > 0 && shortcode_exists( 'forminator_form' );
	$hosts = unilaglaw_get_setting( 'pdf_allowed_hosts', array() );
	$r2_host = unilaglaw_get_setting( 'r2_public_host', '' );

	$rows = array(
		__( 'Current Issue', 'unilaglaw' ) => $issue && 'issue' === $issue->post_type && 'publish' === $issue->post_status
			? get_the_title( $issue )
			: __( 'Not configured', 'unilaglaw' ),
		__( 'Submission form', 'unilaglaw' ) => $form_available
			? sprintf( __( 'Form ID %d; Forminator shortcode available', 'unilaglaw' ), $form_id )
			: sprintf( __( 'Form ID %d; availability not confirmed', 'unilaglaw' ), $form_id ),
		__( 'Archive sizes', 'unilaglaw' ) => sprintf(
			__( 'Articles %1$d, Issues %2$d, Volumes %3$d, Authors %4$d', 'unilaglaw' ),
			absint( unilaglaw_get_setting( 'article_archive_page_size', 12 ) ),
			absint( unilaglaw_get_setting( 'issue_archive_page_size', 12 ) ),
			absint( unilaglaw_get_setting( 'volume_archive_page_size', 12 ) ),
			absint( unilaglaw_get_setting( 'author_archive_page_size', 12 ) )
		),
		__( 'Public Author emails', 'unilaglaw' ) => unilaglaw_get_setting( 'show_public_author_emails', false )
			? __( 'Enabled globally', 'unilaglaw' )
			: __( 'Hidden globally', 'unilaglaw' ),
		__( 'PDF hosts', 'unilaglaw' ) => empty( $hosts ) && ! $r2_host
			? __( 'Site-hosted and attachment-backed PDFs only', 'unilaglaw' )
			: implode( ', ', array_filter( array_merge( (array) $hosts, array( $r2_host ) ) ) ),
	);

	echo '<h2>' . esc_html__( 'Configuration status', 'unilaglaw' ) . '</h2>';
	echo '<table class="widefat striped" aria-label="' . esc_attr__( 'Journal configuration status', 'unilaglaw' ) . '"><tbody>';
	foreach ( $rows as $label => $value ) {
		printf(
			'<tr><th scope="row">%1$s</th><td>%2$s</td></tr>',
			esc_html( $label ),
			esc_html( $value )
		);
	}
	echo '</tbody></table>';
}

/**
 * Render the Journal Settings page.
 */
function unilaglaw_render_journal_settings_page() {
	if ( ! current_user_can( unilaglaw_get_settings_capability() ) ) {
		wp_die( esc_html__( 'You are not allowed to manage journal settings.', 'unilaglaw' ) );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Journal Settings', 'unilaglaw' ); ?></h1>
		<?php settings_errors(); ?>
		<?php unilaglaw_render_settings_status_summary(); ?>
		<form action="options.php" method="post">
			<?php settings_fields( 'unilaglaw_journal_settings' ); ?>
			<input type="hidden" name="unilaglaw_settings[_settings_page_submission]" value="1">
			<?php do_settings_sections( 'unilaglaw-journal-settings' ); ?>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
