<?php
/**
 * Site header — outputs <html><head><body> + topbar + custom masthead.
 * Used by all PHP-based templates in this child theme.
 *
 * @package unilaglaw
 */

$_ulr_current_issue   = unilaglaw_get_current_issue();
$_ulr_submissions_page = get_page_by_path( 'submissions' );
$_ulr_submissions_url  = $_ulr_submissions_page ? get_permalink( $_ulr_submissions_page ) : home_url( '/submissions/' );
$_ulr_about_page       = get_page_by_path( 'about' );
$_ulr_about_url        = $_ulr_about_page ? get_permalink( $_ulr_about_page ) : home_url( '/about/' );
$_ulr_archive_url      = get_post_type_archive_link( 'volume' )
	?: get_post_type_archive_link( 'article' )
	?: home_url( '/articles/' );
$_ulr_current_issue_url = $_ulr_current_issue
	? get_permalink( $_ulr_current_issue )
	: get_post_type_archive_link( 'issue' );
$_ulr_site_name          = trim( (string) get_bloginfo( 'name' ) );
$_ulr_identity_line      = unilaglaw_get_journal_identity_line();
$_ulr_custom_logo_id     = absint( get_theme_mod( 'custom_logo', 0 ) );

// Active-nav detection.
$_ulr_is_home    = is_front_page();
$_ulr_is_issue   = is_singular( 'issue' ) || is_post_type_archive( 'issue' );
$_ulr_is_archive = is_post_type_archive( array( 'volume', 'article' ) ) || is_singular( 'volume' );
$_ulr_is_about   = ( $_ulr_about_page && is_page( $_ulr_about_page->ID ) );
$_ulr_is_submit  = ( $_ulr_submissions_page && is_page( $_ulr_submissions_page->ID ) );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="topbar"></div>

<header class="mast">
  <div class="mast-inner">
    <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <?php if ( $_ulr_custom_logo_id ) : ?>
        <span class="brand-mark brand-mark--custom"><?php echo wp_get_attachment_image( $_ulr_custom_logo_id, 'thumbnail', false, array( 'class' => 'custom-logo', 'alt' => '' ) ); ?></span>
      <?php else : ?>
        <span class="brand-mark" aria-hidden="true"><span>U</span></span>
      <?php endif; ?>
      <span class="brand-text">
        <span class="brand-title"><?php echo esc_html( $_ulr_site_name ?: __( 'Journal', 'unilaglaw' ) ); ?></span>
        <?php if ( $_ulr_identity_line ) : ?><span class="brand-sub"><?php echo esc_html( $_ulr_identity_line ); ?></span><?php endif; ?>
      </span>
    </a>
    <button class="mast-menu-toggle" type="button" aria-expanded="false" aria-controls="mast-navigation">
      <span class="mast-menu-toggle__label"><?php esc_html_e( 'Menu', 'unilaglaw' ); ?></span>
      <span class="mast-menu-toggle__icon" aria-hidden="true"></span>
    </button>
    <nav id="mast-navigation" class="mast-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'unilaglaw' ); ?>">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo $_ulr_is_home ? ' class="is-active" aria-current="page"' : ''; ?>><?php esc_html_e( 'Home', 'unilaglaw' ); ?></a>
      <?php if ( $_ulr_current_issue_url ) : ?>
        <a href="<?php echo esc_url( $_ulr_current_issue_url ); ?>"<?php echo $_ulr_is_issue ? ' class="is-active" aria-current="page"' : ''; ?>><?php esc_html_e( 'Current Issue', 'unilaglaw' ); ?></a>
      <?php endif; ?>
      <a href="<?php echo esc_url( $_ulr_archive_url ); ?>"<?php echo $_ulr_is_archive ? ' class="is-active" aria-current="page"' : ''; ?>><?php esc_html_e( 'Archive', 'unilaglaw' ); ?></a>
      <a href="<?php echo esc_url( $_ulr_about_url ); ?>"<?php echo $_ulr_is_about ? ' class="is-active" aria-current="page"' : ''; ?>><?php esc_html_e( 'About', 'unilaglaw' ); ?></a>
      <a href="<?php echo esc_url( $_ulr_submissions_url ); ?>"<?php echo $_ulr_is_submit ? ' class="is-active" aria-current="page"' : ''; ?>><?php esc_html_e( 'Submissions', 'unilaglaw' ); ?></a>
      <a class="nav-cta" href="<?php echo esc_url( $_ulr_submissions_url ); ?>"><?php esc_html_e( 'Submit a paper →', 'unilaglaw' ); ?></a>
    </nav>
  </div>
</header>
