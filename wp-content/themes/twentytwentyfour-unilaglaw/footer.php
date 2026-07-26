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
        <span class="brand-mark"><span>U</span></span>
        <span class="brand-text">
          <span class="brand-title"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'UNILAG Law Review' ); ?></span>
          <span class="brand-sub"><?php esc_html_e( 'Est. 1968 · Lagos', 'unilaglaw' ); ?></span>
        </span>
      </a>
      <p><?php esc_html_e( 'A peer-reviewed journal of legal scholarship published twice yearly by the Faculty of Law, University of Lagos.', 'unilaglaw' ); ?></p>
      <p style="font-family:var(--mono);font-size:11px;letter-spacing:.18em;text-transform:uppercase;color:#7d828c;">ISSN 0331-7064 &middot; Online 2536-7986</p>
    </div>
    <div>
      <h4><?php esc_html_e( 'The Review', 'unilaglaw' ); ?></h4>
      <ul>
        <li><a href="<?php echo esc_url( $_ulr_ci_url ?: '#' ); ?>"><?php esc_html_e( 'Current issue', 'unilaglaw' ); ?></a></li>
        <li><a href="<?php echo esc_url( $_ulr_archive_url ); ?>"><?php esc_html_e( 'Archive', 'unilaglaw' ); ?></a></li>
        <li><a href="#"><?php esc_html_e( 'The Forum', 'unilaglaw' ); ?></a></li>
        <li><a href="#"><?php esc_html_e( 'Symposia', 'unilaglaw' ); ?></a></li>
      </ul>
    </div>
    <div>
      <h4><?php esc_html_e( 'Contribute', 'unilaglaw' ); ?></h4>
      <ul>
        <li><a href="<?php echo esc_url( $_ulr_submissions_url ); ?>"><?php esc_html_e( 'Submission guidelines', 'unilaglaw' ); ?></a></li>
        <li><a href="<?php echo esc_url( $_ulr_submissions_url ); ?>"><?php esc_html_e( 'Style sheet (OSCOLA-NG)', 'unilaglaw' ); ?></a></li>
        <li><a href="#"><?php esc_html_e( 'Peer review process', 'unilaglaw' ); ?></a></li>
        <li><a href="#"><?php esc_html_e( 'Ethics &amp; integrity', 'unilaglaw' ); ?></a></li>
      </ul>
    </div>
    <div>
      <h4><?php esc_html_e( 'About', 'unilaglaw' ); ?></h4>
      <ul>
        <li><a href="<?php echo esc_url( $_ulr_about_url ); ?>"><?php esc_html_e( 'Editorial board', 'unilaglaw' ); ?></a></li>
        <li><a href="<?php echo esc_url( $_ulr_about_url ); ?>"><?php esc_html_e( 'Past Editors-in-Chief', 'unilaglaw' ); ?></a></li>
        <li><a href="#"><?php esc_html_e( 'Faculty of Law', 'unilaglaw' ); ?></a></li>
        <li><a href="#"><?php esc_html_e( 'Contact', 'unilaglaw' ); ?></a></li>
      </ul>
    </div>
  </div>
  <div class="site-footer-bottom">
    <div><?php echo esc_html( sprintf( '© 1968–%s %s', $_ulr_current_year, get_bloginfo( 'name' ) ?: 'UNILAG Law Review' ) ); ?></div>
    <div>
      <?php if ( $_ulr_current_issue ) :
        echo esc_html( ( $_ulr_footer_badge ? $_ulr_footer_badge . ' · ' : '' ) . get_the_date( 'F Y', $_ulr_current_issue ) );
      else :
        esc_html_e( 'UNILAG Law Review', 'unilaglaw' );
      endif; ?>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
