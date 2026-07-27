<?php
/**
 * Template part for displaying a single issue — redesigned for v2.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id        = get_the_ID();
$volume         = unilaglaw_get_acf_post_object( 'related_volume', $post_id );
$issue_articles = unilaglaw_get_issue_articles( $post_id );
$article_count  = count( $issue_articles );
$volume_title   = $volume ? get_the_title( $volume ) : '';
$issue_year     = get_the_date( 'Y', $post_id );
$pub_date       = get_the_date( 'F j, Y', $post_id );
$editor_note    = trim( (string) get_the_content() );

$submissions_page = get_page_by_path( 'submissions' );
$pdf_file = function_exists( 'get_field' ) ? get_field( 'pdf_file', $post_id ) : null;
$pdf      = $pdf_file ? unilaglaw_get_pdf_file( $pdf_file ) : null;

// Separate lead article from the rest, and split by type.
$lead_article  = ! empty( $issue_articles ) ? $issue_articles[0] : null;
$rest_articles = array_slice( $issue_articles, 1 );

// Eyebrow badge.
$eyebrow_parts = array();
if ( $volume_title ) $eyebrow_parts[] = unilaglaw_format_journal_label( $volume_title, 'volume', 'short' );
$issue_title = get_the_title();
if ( $issue_title ) $eyebrow_parts[] = unilaglaw_format_journal_label( $issue_title, 'issue', 'short' );
if ( $issue_year ) $eyebrow_parts[] = strtoupper( get_the_date( 'F Y', $post_id ) );
$eyebrow_text = implode( ' · ', $eyebrow_parts );
?>

<!-- =================== ISSUE PAGEHEAD =================== -->
<section class="pagehead">
  <div class="wrap" style="display:grid;grid-template-columns:1.4fr 1fr;gap:64px;align-items:end;">
    <div>
      <div class="eyebrow" style="margin-bottom:24px;">
        <span class="dot"></span>
        <?php echo esc_html( $eyebrow_text ); ?>
      </div>
      <h1>
        <?php if ( $volume_title ) : ?>
          <?php echo esc_html( unilaglaw_format_journal_label( $volume_title, 'volume' ) . ',' ); ?><br>
          <em><?php echo esc_html( $issue_title ? unilaglaw_format_journal_label( $issue_title, 'issue' ) . '.' : $pub_date . '.' ); ?></em>
        <?php else : ?>
          <?php the_title(); ?>
        <?php endif; ?>
      </h1>
      <?php if ( has_excerpt() ) : ?>
        <p class="lead" style="margin-top:24px;max-width:60ch;"><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
      <?php endif; ?>
      <div style="display:flex;gap:14px;margin-top:28px;flex-wrap:wrap;">
        <?php if ( $lead_article ) : ?>
          <a class="btn accent" href="<?php echo esc_url( get_permalink( $lead_article ) ); ?>"><?php esc_html_e( 'Start reading →', 'unilaglaw' ); ?></a>
        <?php endif; ?>
        <?php if ( $pdf ) : ?>
          <a class="btn ghost" href="<?php echo esc_url( $pdf['url'] ); ?>" download="<?php echo esc_attr( $pdf['filename'] ); ?>"><?php esc_html_e( 'Download issue (PDF)', 'unilaglaw' ); ?></a>
        <?php elseif ( $pdf_file && current_user_can( 'edit_post', $post_id ) ) : ?>
          <p class="issue-pdf-warning" role="status"><?php esc_html_e( 'Editorial notice: the full-Issue file is not a valid PDF attachment or approved PDF URL.', 'unilaglaw' ); ?></p>
        <?php endif; ?>
      </div>
    </div>
    <div>
      <?php
      $cover = get_the_post_thumbnail( $post_id, 'large' );
      if ( ! $cover && $volume ) $cover = get_the_post_thumbnail( $volume, 'large' );
      ?>
      <div class="imgslot" data-label="<?php esc_attr_e( 'Issue cover · 3:4', 'unilaglaw' ); ?>" style="aspect-ratio:3/4;"><?php echo $cover; ?></div>
      <dl class="hero-cite" style="margin-top:20px;">
        <dt><?php esc_html_e( 'Cite', 'unilaglaw' ); ?></dt>
        <dd><?php echo $volume_title ? esc_html( sprintf( '(%s) %s UNILAG L. Rev.', $issue_year, unilaglaw_format_journal_label( $volume_title, 'volume', 'bare' ) ) ) : 'UNILAG L. Rev.'; ?></dd>
        <dt><?php esc_html_e( 'Articles', 'unilaglaw' ); ?></dt>
        <dd><?php echo esc_html( $article_count ); ?></dd>
        <dt><?php esc_html_e( 'Published', 'unilaglaw' ); ?></dt>
        <dd><?php echo esc_html( $pub_date ); ?></dd>
      </dl>
    </div>
  </div>
</section>

<!-- =================== JUMP NAV =================== -->
<nav class="jump" aria-label="<?php esc_attr_e( 'Sections', 'unilaglaw' ); ?>">
  <div class="jump-inner">
    <a class="jump-item" href="#articles"><span class="n">01</span>
      <?php printf( esc_html( _n( 'Articles · %d', 'Articles · %d', $article_count, 'unilaglaw' ) ), $article_count ); ?>
    </a>
    <?php if ( $editor_note ) : ?><a class="jump-item" href="#editor"><span class="n">02</span> <?php esc_html_e( "Editor's note", 'unilaglaw' ); ?></a><?php endif; ?>
  </div>
</nav>

<!-- =================== ARTICLES =================== -->
<section id="articles" style="padding:72px 0 32px;">
  <div class="wrap">
    <div class="section-label" style="margin-bottom:36px;"><span class="num">01</span><span><?php esc_html_e( 'Articles', 'unilaglaw' ); ?></span></div>

    <?php if ( $lead_article ) :
      $la_authors  = unilaglaw_get_article_authors( $lead_article->ID );
      $la_author1  = ! empty( $la_authors ) ? $la_authors[0] : null;
      $la_abstract = function_exists( 'get_field' ) ? get_field( 'abstract', $lead_article->ID ) : '';
      $la_affil    = ( $la_author1 && function_exists( 'get_field' ) ) ? get_field( 'institution', $la_author1->ID ) : '';
      $la_cat      = unilaglaw_get_article_type( $lead_article->ID );
      $la_citation = function_exists( 'get_field' ) ? get_field( 'citation', $lead_article->ID ) : '';
      $la_thumb    = get_the_post_thumbnail( $lead_article, 'large' );
    ?>
    <!-- Featured lead article -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:56px;padding-bottom:56px;border-bottom:1px solid var(--rule);align-items:start;">
      <div>
        <div style="font-family:var(--mono);font-size:11px;letter-spacing:.2em;color:var(--accent);margin-bottom:16px;">
          01<?php echo $la_cat ? ' · ' . esc_html( strtoupper( $la_cat ) ) : ''; ?>
        </div>
        <h2 style="font-family:var(--serif);font-size:clamp(32px,3.6vw,48px);font-weight:500;margin:0 0 20px;line-height:1.08;">
          <?php echo esc_html( get_the_title( $lead_article ) ); ?>
        </h2>
        <?php if ( $la_abstract ) : ?>
          <p style="font-family:var(--serif);font-size:18px;line-height:1.55;color:var(--ink-2);margin:0 0 24px;"><?php echo wp_kses_post( wp_trim_words( $la_abstract, 40, '&hellip;' ) ); ?></p>
        <?php elseif ( has_excerpt( $lead_article ) ) : ?>
          <p style="font-family:var(--serif);font-size:18px;line-height:1.55;color:var(--ink-2);margin:0 0 24px;"><?php echo wp_kses_post( get_the_excerpt( $lead_article ) ); ?></p>
        <?php endif; ?>
        <?php if ( $la_author1 ) : ?>
          <div style="font-family:var(--serif);font-style:italic;font-size:18px;color:var(--ink);"><?php echo esc_html( get_the_title( $la_author1 ) ); ?></div>
          <?php if ( $la_affil ) : ?><div style="font-family:var(--mono);font-size:11px;letter-spacing:.16em;text-transform:uppercase;color:var(--ink-4);margin:4px 0 24px;"><?php echo esc_html( $la_affil ); ?></div><?php else : ?><div style="margin-bottom:24px;"></div><?php endif; ?>
        <?php endif; ?>
        <a class="read-more" href="<?php echo esc_url( get_permalink( $lead_article ) ); ?>">
          <?php
          $la_pages = function_exists( 'get_field' ) ? get_field( 'page_count', $lead_article->ID ) : '';
          echo $la_pages
            ? esc_html( sprintf( __( 'Read article (%s pp) →', 'unilaglaw' ), $la_pages ) )
            : esc_html__( 'Read article →', 'unilaglaw' );
          ?>
        </a>
      </div>
      <div class="imgslot" data-label="<?php esc_attr_e( 'Article hero · 4:3', 'unilaglaw' ); ?>" style="aspect-ratio:4/3;"><?php echo $la_thumb; ?></div>
    </div>
    <?php endif; ?>

    <!-- Remaining articles as TOC -->
    <?php if ( ! empty( $rest_articles ) ) : ?>
      <div class="toc" style="border-top:0;">
        <?php foreach ( $rest_articles as $i => $article ) :
          $a_authors  = unilaglaw_get_article_authors( $article->ID );
          $a_author1  = ! empty( $a_authors ) ? $a_authors[0] : null;
          $a_affil    = ( $a_author1 && function_exists( 'get_field' ) ) ? get_field( 'institution', $a_author1->ID ) : '';
          $a_citation = function_exists( 'get_field' ) ? get_field( 'citation', $article->ID ) : '';
          $a_cat      = unilaglaw_get_article_type( $article->ID );
          $a_label    = $a_cat ?: __( 'Article', 'unilaglaw' );
          $a_pages    = function_exists( 'get_field' ) ? get_field( 'page_count', $article->ID ) : '';
          $a_meta     = array_filter( array(
            $a_pages ? $a_pages . ' pp' : '',
          ) );
        ?>
          <a class="toc-row" href="<?php echo esc_url( get_permalink( $article ) ); ?>">
            <div class="toc-num"><?php echo esc_html( sprintf( '%02d', $i + 2 ) ); ?></div>
            <div>
              <div class="toc-cat"><?php echo esc_html( $a_label ); ?></div>
              <div class="toc-title"><?php echo esc_html( get_the_title( $article ) ); ?></div>
            </div>
            <div class="toc-author">
              <?php if ( $a_author1 ) :
                echo esc_html( get_the_title( $a_author1 ) );
                if ( $a_affil ) : ?><small><?php echo esc_html( $a_affil ); ?></small><?php endif;
              else : esc_html_e( 'Editorial Board', 'unilaglaw' ); endif; ?>
            </div>
            <div class="toc-meta"><?php echo $a_meta ? esc_html( implode( ' · ', $a_meta ) ) : ( $a_citation ? esc_html( $a_citation ) : '' ); ?></div>
            <div class="toc-meta"><?php esc_html_e( 'Read', 'unilaglaw' ); ?> &rarr;<span class="arrow"></span></div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php elseif ( ! $lead_article ) : ?>
      <p style="color:var(--ink-4);font-family:var(--serif);font-size:19px;"><?php esc_html_e( 'No articles published for this issue yet.', 'unilaglaw' ); ?></p>
    <?php endif; ?>
  </div>
</section>

<!-- =================== EDITOR'S NOTE =================== -->
<?php if ( $editor_note ) : ?>
<section id="editor" style="padding:96px 0;background:var(--ink);color:#fff;">
  <div class="wrap">
    <div class="section-label" style="color:#c5c8cf;margin-bottom:32px;">
      <span class="num" style="color:var(--accent);">02</span><span><?php esc_html_e( "Editor's note", 'unilaglaw' ); ?></span>
    </div>
    <div style="font-family:var(--serif);font-size:18px;line-height:1.65;color:#c5c8cf;max-width:80ch;">
      <?php the_content(); ?>
    </div>
  </div>
</section>
<?php endif; ?>
