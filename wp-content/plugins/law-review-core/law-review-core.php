<?php
/**
 * Plugin Name: Law Review Core
 * Description: Theme-independent application functionality for the UNILAG Law Review.
 * Version: 0.1.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Text Domain: unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'UNILAGLAW_CORE_VERSION', '0.1.0' );
define( 'UNILAGLAW_CORE_PATH', plugin_dir_path( __FILE__ ) );

require_once UNILAGLAW_CORE_PATH . 'inc/settings.php';
require_once UNILAGLAW_CORE_PATH . 'inc/runtime.php';
require_once UNILAGLAW_CORE_PATH . 'inc/pdf.php';
require_once UNILAGLAW_CORE_PATH . 'inc/relationships.php';
require_once UNILAGLAW_CORE_PATH . 'inc/authors.php';
require_once UNILAGLAW_CORE_PATH . 'inc/editorial.php';
require_once UNILAGLAW_CORE_PATH . 'inc/health.php';
require_once UNILAGLAW_CORE_PATH . 'inc/submissions.php';
