<?php
/**
 * Template part for a single article — 3-column reader design.
 * Renders breadcrumb + reader layout + "continue reading" strip.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id       = get_the_ID();
$relationships = unilaglaw_get_article_relationships( $post_id );
$volume        = $relationships['volume'];
$issue         = $relationships['issue'];
$authors    = unilaglaw_get_article_authors( $post_id );
$author1    = ! empty( $authors ) ? $authors[0] : null;
$affil      = ( $author1 && function_exists( 'get_field' ) ) ? get_field( 'institution', $author1->ID ) : '';
if ( ! $affil && $author1 ) $affil = wp_strip_all_tags( get_the_excerpt( $author1 ) );
$citation   = function_exists( 'get_field' ) ? get_field( 'citation',       $post_id ) : '';
$abstract   = function_exists( 'get_field' ) ? get_field( 'abstract',       $post_id ) : '';
$keywords   = function_exists( 'get_field' ) ? unilaglaw_get_article_keywords( get_field( 'keywords', $post_id ) ) : array();
$pdf_file   = function_exists( 'get_field' ) ? get_field( 'pdf_file',       $post_id ) : null;
$pdf        = $pdf_file ? unilaglaw_get_pdf_file( $pdf_file ) : null;
$pub_date   = get_the_date( 'j F Y', $post_id );
$vol_label  = $volume ? unilaglaw_format_journal_label( get_the_title( $volume ), 'volume', 'bare' ) : '';
$art_cat    = unilaglaw_get_article_type( $post_id );
$page_count = function_exists( 'get_field' ) ? get_field( 'page_count',     $post_id ) : '';
$missing_relationships = array();

if ( ! $issue ) {
	$missing_relationships[] = __( 'Issue', 'unilaglaw' );
}
if ( ! $volume ) {
	$missing_relationships[] = __( 'Volume', 'unilaglaw' );
}
if ( ! $author1 ) {
	$missing_relationships[] = __( 'Author', 'unilaglaw' );
}

// Breadcrumb parts.
$crumbs = array();
$crumbs[] = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'unilaglaw' ) . '</a>';
if ( $issue ) $crumbs[] = '<a href="' . esc_url( get_permalink( $issue ) ) . '">' . esc_html( get_the_title( $issue ) ) . '</a>';
$crumbs[] = '<span style="color:var(--ink);">' . esc_html( get_the_title() ) . '</span>';

// Next article in the same issue.
$next_article = null;
if ( $issue ) {
	$issue_arts = unilaglaw_get_issue_articles( $issue->ID );
	$issue_article_count = count( $issue_arts );
	foreach ( $issue_arts as $idx => $art ) {
		if ( (int) $art->ID === $post_id && isset( $issue_arts[ $idx + 1 ] ) ) {
			$next_article = $issue_arts[ $idx + 1 ];
			break;
		}
	}
}
?>

<!-- =================== BREADCRUMB =================== -->
<div class="breadcrumb-bar">
  <div class="wrap">
    <?php echo implode( ' · ', $crumbs ); ?>
  </div>
</div>

<!-- =================== 3-COLUMN READER =================== -->
<div class="reader">

  <!-- Left rail: table of contents (auto-generated from h2s) -->
  <aside class="side" aria-label="<?php esc_attr_e( 'Table of contents', 'unilaglaw' ); ?>">
    <div class="side-block">
      <h5><?php esc_html_e( 'Contents', 'unilaglaw' ); ?></h5>
      <?php
      $toc_items = unilaglaw_get_article_toc( get_the_content() );
      if ( $toc_items ) : ?>
        <ol>
          <?php foreach ( $toc_items as $toc_item ) : ?>
            <li><a href="#<?php echo esc_attr( $toc_item['id'] ); ?>"><span class="n"><?php echo esc_html( $toc_item['number'] ); ?></span><span><?php echo esc_html( $toc_item['label'] ); ?></span></a></li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    </div>
    <?php if ( $citation ) : ?>
    <div class="side-block">
      <h5><?php esc_html_e( 'Cite', 'unilaglaw' ); ?></h5>
      <p><?php echo esc_html( $citation ); ?></p>
    </div>
    <?php endif; ?>
  </aside>

  <!-- Article body -->
  <article class="article" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

    <div class="article-meta">
      <?php if ( $vol_label ) : ?><span><span class="key"><?php esc_html_e( 'Vol.', 'unilaglaw' ); ?></span><?php echo esc_html( $vol_label ); ?></span><?php endif; ?>
      <?php if ( $page_count ) : ?><span><span class="key"><?php esc_html_e( 'Pages', 'unilaglaw' ); ?></span><?php echo esc_html( $page_count ); ?></span><?php endif; ?>
      <span><span class="key"><?php esc_html_e( 'Published', 'unilaglaw' ); ?></span><?php echo esc_html( $pub_date ); ?></span>
      <?php if ( $citation ) : ?><span><span class="key"><?php esc_html_e( 'Cite', 'unilaglaw' ); ?></span><?php echo esc_html( $citation ); ?></span><?php endif; ?>
    </div>

    <?php if ( $art_cat ) : ?>
      <div style="font-family:var(--mono);font-size:11px;letter-spacing:.22em;text-transform:uppercase;color:var(--accent);margin-bottom:14px;">
        <?php echo esc_html( '01 · Article · ' . $art_cat ); ?>
      </div>
    <?php endif; ?>

    <h1><?php echo esc_html( get_the_title() ); ?></h1>

    <?php if ( $missing_relationships ) : ?>
      <div class="article-relationship-notice" role="note">
        <?php
        printf(
          esc_html__( 'Publication details awaiting editorial completion: %s.', 'unilaglaw' ),
          esc_html( implode( ', ', $missing_relationships ) )
        );
        ?>
      </div>
    <?php endif; ?>

    <?php if ( $relationships['volume_mismatch'] && current_user_can( 'edit_post', $post_id ) ) : ?>
      <div class="article-relationship-notice article-relationship-notice--admin" role="status">
        <?php esc_html_e( 'Editorial notice: the Article volume differs from the Volume linked through its Issue. The Issue-linked Volume is being displayed.', 'unilaglaw' ); ?>
      </div>
    <?php endif; ?>

    <?php if ( $author1 ) : ?>
      <p class="byline"><?php esc_html_e( 'By', 'unilaglaw' ); ?> <a href="<?php echo esc_url( get_permalink( $author1 ) ); ?>"><?php echo esc_html( get_the_title( $author1 ) ); ?></a></p>
      <?php if ( $affil ) : ?><p class="affil"><?php echo esc_html( $affil ); ?></p><?php endif; ?>
    <?php elseif ( ! empty( $authors ) ) : ?>
      <p class="byline"><?php echo wp_kses_post( unilaglaw_get_article_author_list( $authors ) ); ?></p>
    <?php endif; ?>

    <?php if ( $abstract ) : ?>
      <div class="abstract"><?php echo wp_kses_post( wpautop( $abstract ) ); ?></div>
    <?php endif; ?>

    <div class="article-body">
      <?php the_content(); ?>
    </div>

    <?php if ( ! empty( $keywords ) ) : ?>
      <div style="margin-top:48px;padding-top:24px;border-top:1px solid var(--rule);">
        <div style="font-family:var(--mono);font-size:11px;letter-spacing:.22em;text-transform:uppercase;color:var(--accent);margin-bottom:12px;"><?php esc_html_e( 'Keywords', 'unilaglaw' ); ?></div>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
          <?php foreach ( $keywords as $kw ) : ?>
            <span style="font-family:var(--mono);font-size:11px;letter-spacing:.14em;text-transform:uppercase;border:1px solid var(--rule);padding:6px 12px;color:var(--ink-2);"><?php echo esc_html( $kw ); ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

  </article>

  <!-- Right rail: tools + author + subject -->
  <aside class="side" aria-label="<?php esc_attr_e( 'Article tools', 'unilaglaw' ); ?>">
    <div class="side-block">
      <h5><?php esc_html_e( 'Article tools', 'unilaglaw' ); ?></h5>
      <ul>
        <?php if ( $pdf ) : ?>
          <li><a href="<?php echo esc_url( $pdf['url'] ); ?>" download="<?php echo esc_attr( $pdf['filename'] ); ?>"><?php esc_html_e( 'Download PDF →', 'unilaglaw' ); ?></a></li>
        <?php elseif ( $pdf_file && current_user_can( 'edit_post', $post_id ) ) : ?>
          <li><span class="article-pdf-warning"><?php esc_html_e( 'Editorial notice: the Article PDF is not a valid PDF attachment or approved PDF URL.', 'unilaglaw' ); ?></span></li>
        <?php endif; ?>
        <?php if ( $citation ) : ?>
          <li><button type="button" class="article-tool-button" data-copy-citation="<?php echo esc_attr( $citation ); ?>" data-success-message="<?php esc_attr_e( 'Citation copied.', 'unilaglaw' ); ?>" data-error-message="<?php esc_attr_e( 'Citation could not be copied. Please select and copy it manually.', 'unilaglaw' ); ?>"><?php esc_html_e( 'Copy citation →', 'unilaglaw' ); ?></button></li>
        <?php endif; ?>
        <li><button type="button" class="article-tool-button" data-print-article><?php esc_html_e( 'Print article →', 'unilaglaw' ); ?></button></li>
      </ul>
      <p class="screen-reader-text" role="status" aria-live="polite" aria-atomic="true" data-article-action-status></p>
    </div>
    <?php if ( $author1 ) : ?>
    <div class="side-block">
      <h5><?php esc_html_e( 'Author', 'unilaglaw' ); ?></h5>
      <p style="font-family:var(--serif);font-style:italic;font-size:17px;color:var(--ink);margin:0 0 6px;letter-spacing:0;text-transform:none;"><?php echo esc_html( get_the_title( $author1 ) ); ?></p>
      <?php if ( $affil ) : ?><p><?php echo esc_html( $affil ); ?></p><?php endif; ?>
    </div>
    <?php endif; ?>
    <?php if ( $art_cat || ! empty( $keywords ) ) : ?>
    <div class="side-block">
      <h5><?php esc_html_e( 'Subject', 'unilaglaw' ); ?></h5>
      <p style="letter-spacing:0;text-transform:none;">
        <?php if ( $art_cat ) echo esc_html( $art_cat ); ?>
        <?php foreach ( $keywords as $keyword ) : ?><br><?php echo esc_html( $keyword ); ?><?php endforeach; ?>
      </p>
    </div>
    <?php endif; ?>
  </aside>

</div><!-- .reader -->

<!-- =================== CONTINUE READING =================== -->
<section style="background:var(--paper-2);padding:64px 0;">
  <div class="wrap">
    <div class="section-label" style="margin-bottom:28px;"><?php esc_html_e( 'Continue reading', 'unilaglaw' ); ?></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px;">
      <?php if ( $next_article ) :
        $na_cat = unilaglaw_get_article_type( $next_article->ID );
        $na_authors = unilaglaw_get_article_authors( $next_article->ID );
        $na_author1 = ! empty( $na_authors ) ? $na_authors[0] : null;
      ?>
        <a href="<?php echo esc_url( get_permalink( $next_article ) ); ?>" style="padding:32px;background:var(--card);border:1px solid var(--rule);display:flex;flex-direction:column;gap:14px;text-decoration:none;color:inherit;">
          <?php if ( $na_cat ) : ?><div style="font-family:var(--mono);font-size:11px;letter-spacing:.2em;color:var(--accent);"><?php echo esc_html( strtoupper( $na_cat ) ); ?></div><?php endif; ?>
          <h3 style="font-family:var(--serif);font-size:24px;font-weight:500;margin:0;line-height:1.2;"><?php echo esc_html( get_the_title( $next_article ) ); ?></h3>
          <?php if ( $na_author1 ) : ?><div style="font-family:var(--serif);font-style:italic;color:var(--ink-2);"><?php echo esc_html( get_the_title( $na_author1 ) ); ?></div><?php endif; ?>
          <span class="read-more"><?php esc_html_e( 'Next article →', 'unilaglaw' ); ?></span>
        </a>
      <?php endif; ?>
      <?php if ( $issue ) : ?>
        <a href="<?php echo esc_url( get_permalink( $issue ) ); ?>" style="padding:32px;background:var(--card);border:1px solid var(--rule);display:flex;flex-direction:column;gap:14px;text-decoration:none;color:inherit;">
          <div style="font-family:var(--mono);font-size:11px;letter-spacing:.2em;color:var(--accent);">&larr; <?php esc_html_e( 'ALL ARTICLES', 'unilaglaw' ); ?></div>
          <h3 style="font-family:var(--serif);font-size:24px;font-weight:500;margin:0;line-height:1.2;"><?php echo esc_html( sprintf( __( 'Back to %s', 'unilaglaw' ), get_the_title( $issue ) ) ); ?></h3>
          <div style="font-family:var(--serif);font-style:italic;color:var(--ink-2);">
            <?php printf( esc_html( _n( '%d article', '%d articles', $issue_article_count, 'unilaglaw' ) ), esc_html( $issue_article_count ) ); ?>
          </div>
          <span class="read-more"><?php esc_html_e( 'View issue →', 'unilaglaw' ); ?></span>
        </a>
      <?php endif; ?>
    </div>
  </div>
</section>
