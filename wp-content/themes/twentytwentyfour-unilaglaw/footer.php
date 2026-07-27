<?php
/**
 * Site footer — custom dark footer + wp_footer() + </body></html>.
 * Used by all PHP-based templates in this child theme.
 *
 * @package unilaglaw
 */

$_ulr_current_year     = gmdate( 'Y' );
$_ulr_current_issue    = unilaglaw_get_current_issue();
$_ulr_submissions_page = get_page_by_path( 'submissions' );
$_ulr_submissions_url  = $_ulr_submissions_page ? get_permalink( $_ulr_submissions_page ) : home_url( '/submissions/' );
$_ulr_about_page       = get_page_by_path( 'about' );
$_ulr_about_url        = $_ulr_about_page ? get_permalink( $_ulr_about_page ) : home_url( '/about/' );
$_ulr_archive_url      = get_post_type_archive_link( 'volume' )
	?: get_post_type_archive_link( 'article' )
	?: home_url( '/articles/' );
$_ulr_ci_url = $_ulr_current_issue
	? get_permalink( $_ulr_current_issue )
	: get_post_type_archive_link( 'issue' );
$_ulr_site_name       = trim( (string) get_bloginfo( 'name' ) );
$_ulr_identity_line   = unilaglaw_get_journal_identity_line();
$_ulr_publisher_label = trim( (string) unilaglaw_get_setting( 'publisher_label', '' ) );
$_ulr_contact_email   = sanitize_email( unilaglaw_get_identity_setting( 'contact_email', 'admin_email' ) );
$_ulr_print_issn      = trim( (string) unilaglaw_get_setting( 'print_issn', '' ) );
$_ulr_online_issn     = trim( (string) unilaglaw_get_setting( 'online_issn', '' ) );
$_ulr_custom_logo_id  = absint( get_theme_mod( 'custom_logo', 0 ) );
$_ulr_issn_parts      = array();
if ( $_ulr_print_issn ) {
	$_ulr_issn_parts[] = sprintf( __( 'Print ISSN %s', 'unilaglaw' ), $_ulr_print_issn );
}
if ( $_ulr_online_issn ) {
	$_ulr_issn_parts[] = sprintf( __( 'Online ISSN %s', 'unilaglaw' ), $_ulr_online_issn );
}

// Build footer badge text from current issue.
$_ulr_footer_badge = '';
if ( $_ulr_current_issue ) {
	$_ulr_v = unilaglaw_get_acf_post_object( 'related_volume', $_ulr_current_issue->ID );
	$_p = array();
	if ( $_ulr_v ) $_p[] = unilaglaw_format_journal_label( get_the_title( $_ulr_v ), 'volume' );
	$_it = get_the_title( $_ulr_current_issue );
	if ( $_it ) $_p[] = unilaglaw_format_journal_label( $_it, 'issue' );
	$_ulr_footer_badge = implode( ' · ', $_p );
}
?>

<footer class="site-footer">
  <div class="site-footer-top">
    <div>
      <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" style="margin-bottom:18px;display:inline-flex;">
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
      <?php if ( $_ulr_publisher_label ) : ?><p><?php echo esc_html( $_ulr_publisher_label ); ?></p><?php endif; ?>
      <?php if ( $_ulr_issn_parts ) : ?><p style="font-family:var(--mono);font-size:11px;letter-spacing:.18em;text-transform:uppercase;color:#7d828c;"><?php echo esc_html( implode( ' · ', $_ulr_issn_parts ) ); ?></p><?php endif; ?>
      <?php if ( $_ulr_contact_email ) : ?><p><a href="<?php echo esc_url( 'mailto:' . antispambot( $_ulr_contact_email ) ); ?>"><?php esc_html_e( 'Contact the journal', 'unilaglaw' ); ?></a></p><?php endif; ?>
    </div>
    <div>
      <h4><?php esc_html_e( 'The Review', 'unilaglaw' ); ?></h4>
      <ul>
        <?php if ( $_ulr_ci_url ) : ?><li><a href="<?php echo esc_url( $_ulr_ci_url ); ?>"><?php esc_html_e( 'Current issue', 'unilaglaw' ); ?></a></li><?php endif; ?>
        <li><a href="<?php echo esc_url( $_ulr_archive_url ); ?>"><?php esc_html_e( 'Archive', 'unilaglaw' ); ?></a></li>
        <li><a href="<?php echo esc_url( home_url( '/#forum' ) ); ?>"><?php esc_html_e( 'The Forum', 'unilaglaw' ); ?></a></li>
      </ul>
    </div>
    <div>
      <h4><?php esc_html_e( 'Contribute', 'unilaglaw' ); ?></h4>
      <ul>
        <li><a href="<?php echo esc_url( $_ulr_submissions_url . '#guidelines' ); ?>"><?php esc_html_e( 'Submission guidelines', 'unilaglaw' ); ?></a></li>
        <li><a href="<?php echo esc_url( $_ulr_submissions_url . '#guidelines' ); ?>"><?php esc_html_e( 'Style sheet (OSCOLA-NG)', 'unilaglaw' ); ?></a></li>
        <li><a href="<?php echo esc_url( $_ulr_submissions_url . '#process' ); ?>"><?php esc_html_e( 'Peer review process', 'unilaglaw' ); ?></a></li>
      </ul>
    </div>
    <div>
      <h4><?php esc_html_e( 'About', 'unilaglaw' ); ?></h4>
      <ul>
        <li><a href="<?php echo esc_url( $_ulr_about_url . '#editorial-board' ); ?>"><?php esc_html_e( 'Editorial board', 'unilaglaw' ); ?></a></li>
      </ul>
    </div>
  </div>
  <div class="site-footer-bottom">
    <div>
      <?php
      $_ulr_establishment_year = absint( unilaglaw_get_setting( 'establishment_year', 0 ) );
      echo esc_html(
        $_ulr_establishment_year
          ? sprintf( '© %1$d–%2$s %3$s', $_ulr_establishment_year, $_ulr_current_year, $_ulr_site_name ?: __( 'Journal', 'unilaglaw' ) )
          : sprintf( '© %1$s %2$s', $_ulr_current_year, $_ulr_site_name ?: __( 'Journal', 'unilaglaw' ) )
      );
      ?>
    </div>
    <div>
      <?php if ( $_ulr_current_issue ) :
        echo esc_html( ( $_ulr_footer_badge ? $_ulr_footer_badge . ' · ' : '' ) . get_the_date( 'F Y', $_ulr_current_issue ) );
      else :
        echo esc_html( $_ulr_site_name ?: __( 'Journal', 'unilaglaw' ) );
      endif; ?>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
