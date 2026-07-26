<?php
/**
 * Template part for displaying a single volume — v2 design system.
 *
 * Pulls every Issue whose ACF "related_volume" Post Object points at this
 * Volume, then renders them as a citation-style list alongside the volume's
 * own metadata (issue count, article count, year, description).
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id       = get_the_ID();
$volume_issues = unilaglaw_get_volume_issues( $post_id );
$issue_count   = count( $volume_issues );
$volume_articles = unilaglaw_get_volume_articles( $post_id );
$article_count   = count( $volume_articles );
$volume_year   = get_the_date( 'Y', $post_id );
$volume_title  = get_the_title();
$volume_label  = unilaglaw_format_journal_label( $volume_title, 'volume' );
$cover         = get_the_post_thumbnail( $post_id, 'large' );
?>

<!-- =================== VOLUME PAGEHEAD =================== -->
<section class="pagehead">
  <div class="wrap" style="display:grid;grid-template-columns:1.4fr 1fr;gap:64px;align-items:end;">
    <div>
      <div class="eyebrow" style="margin-bottom:24px;">
        <span class="dot"></span>
        <?php echo esc_html( sprintf( __( '%1$s · %2$s', 'unilaglaw' ), $volume_label, $volume_year ) ); ?>
      </div>
      <h1><?php echo esc_html( $volume_label ); ?></h1>
      <?php if ( has_excerpt() ) : ?>
        <p class="lead" style="margin-top:24px;max-width:60ch;"><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
      <?php endif; ?>
    </div>
    <div>
      <?php if ( $cover ) : ?>
        <div class="imgslot" style="aspect-ratio:3/4;margin-bottom:20px;"><?php echo $cover; ?></div>
      <?php endif; ?>
      <dl class="hero-cite">
        <dt><?php esc_html_e( 'Issues', 'unilaglaw' ); ?></dt>
        <dd><?php echo esc_html( number_format_i18n( $issue_count ) ); ?></dd>
        <dt><?php esc_html_e( 'Articles', 'unilaglaw' ); ?></dt>
        <dd><?php echo esc_html( number_format_i18n( $article_count ) ); ?></dd>
        <dt><?php esc_html_e( 'Year', 'unilaglaw' ); ?></dt>
        <dd><?php echo esc_html( $volume_year ); ?></dd>
      </dl>
    </div>
  </div>
</section>

<!-- =================== FOREWORD / EDITORIAL WELCOME =================== -->
<?php if ( get_the_content() ) : ?>
<section id="foreword" style="padding:64px 0 16px;">
  <div class="wrap" style="max-width:820px;">
    <div class="eyebrow" style="margin-bottom:26px;">
      <span class="dot"></span>
      <?php esc_html_e( 'Foreword · From the Editorial Board', 'unilaglaw' ); ?>
    </div>
    <div class="prose-editorial">
      <?php the_content(); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- =================== ISSUES IN THIS VOLUME =================== -->
<section id="issues" style="padding:72px 0 32px;">
  <div class="wrap">
    <div class="section-label" style="margin-bottom:36px;">
      <span class="num">01</span>
      <span><?php esc_html_e( 'Issues in this volume', 'unilaglaw' ); ?></span>
    </div>

    <?php if ( $volume_issues ) : ?>
      <div class="toc" style="border-top:0;">
        <?php foreach ( $volume_issues as $i => $issue ) :
          $issue_articles = unilaglaw_get_issue_articles( $issue->ID );
          $issue_arts_n   = count( $issue_articles );
          $issue_excerpt  = has_excerpt( $issue ) ? get_the_excerpt( $issue ) : '';
        ?>
          <a class="toc-row" href="<?php echo esc_url( get_permalink( $issue ) ); ?>">
            <div class="toc-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></div>
            <div>
              <div class="toc-cat"><?php echo esc_html( get_the_date( 'F j, Y', $issue ) ); ?></div>
              <div class="toc-title"><?php echo esc_html( get_the_title( $issue ) ); ?></div>
              <?php if ( $issue_excerpt ) : ?>
                <div class="toc-author"><?php echo wp_kses_post( wp_trim_words( $issue_excerpt, 24, '&hellip;' ) ); ?></div>
              <?php endif; ?>
            </div>
            <div class="toc-meta">
              <?php echo esc_html( sprintf( _n( '%d article', '%d articles', $issue_arts_n, 'unilaglaw' ), $issue_arts_n ) ); ?>
            </div>
            <div class="toc-meta"><?php esc_html_e( 'View issue', 'unilaglaw' ); ?> &rarr;<span class="arrow"></span></div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <p style="color:var(--ink-4);font-family:var(--serif);font-size:19px;">
        <?php esc_html_e( 'No issues have been published for this volume yet.', 'unilaglaw' ); ?>
      </p>
    <?php endif; ?>
  </div>
</section>
