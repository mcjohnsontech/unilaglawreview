<?php
/**
 * Archive template for the volume custom post type.
 * Full redesign: pagehead with stats, search, decade-grouped tables.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Use the paginated main query and batch relationships for this page only.
$page_volumes       = $GLOBALS['wp_query']->posts;
$page_volume_ids    = wp_list_pluck( $page_volumes, 'ID' );
$issues_by_volume   = unilaglaw_get_issues_by_volume( $page_volume_ids );
$page_issue_ids     = array();
$volume_post_counts = wp_count_posts( 'volume' );
$article_post_counts = wp_count_posts( 'article' );

foreach ( $issues_by_volume as $volume_issues ) {
	$page_issue_ids = array_merge( $page_issue_ids, wp_list_pluck( $volume_issues, 'ID' ) );
}

$article_counts = unilaglaw_get_article_counts_by_issue( $page_issue_ids );
$volume_count   = isset( $volume_post_counts->publish ) ? (int) $volume_post_counts->publish : 0;
$article_count  = isset( $article_post_counts->publish ) ? (int) $article_post_counts->publish : 0;
$establishment_year = absint( unilaglaw_get_setting( 'establishment_year', 0 ) );
$show_year_count     = $establishment_year && $establishment_year <= absint( gmdate( 'Y' ) );

// Group only the current archive page by decade.
$decades = array();
foreach ( $page_volumes as $vol ) {
	$publication_year = function_exists( 'get_field' ) ? get_field( 'publication_year', $vol->ID ) : '';
	$year   = absint( $publication_year ) ?: (int) get_the_date( 'Y', $vol );
	$decade = (int) floor( $year / 10 ) * 10;
	if ( ! isset( $decades[ $decade ] ) ) {
		$decades[ $decade ] = array();
	}
	$decades[ $decade ][] = $vol;
}
krsort( $decades ); // Most recent decade first.
?>

<!-- =================== PAGEHEAD =================== -->
<section class="pagehead">
  <div class="wrap" style="display:grid;grid-template-columns:1.4fr 1fr;gap:56px;align-items:end;">
    <div>
      <div class="eyebrow" style="margin-bottom:22px;"><span class="dot"></span><?php esc_html_e( 'Archive · All volumes', 'unilaglaw' ); ?></div>
      <h1><?php echo wp_kses( __( 'The journal archive.<br><em>Every volume.</em>', 'unilaglaw' ), array( 'br' => array(), 'em' => array() ) ); ?></h1>
      <p class="lead" style="margin-top:22px;max-width:60ch;"><?php esc_html_e( 'Browse the journal’s published volumes, issues, articles, case notes and book reviews.', 'unilaglaw' ); ?></p>
    </div>
    <div style="display:grid;grid-template-columns:repeat(<?php echo $show_year_count ? '3' : '2'; ?>,1fr);border:1px solid var(--rule);background:var(--paper);">
      <div style="padding:22px;border-right:1px solid var(--rule);">
        <div style="font-family:var(--serif);font-size:44px;line-height:1;color:var(--ink);"><?php echo esc_html( $volume_count ); ?></div>
        <div style="font-family:var(--mono);font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-4);margin-top:8px;"><?php esc_html_e( 'Volumes', 'unilaglaw' ); ?></div>
      </div>
      <div style="padding:22px;border-right:1px solid var(--rule);">
        <div style="font-family:var(--serif);font-size:44px;line-height:1;color:var(--ink);"><?php echo esc_html( $article_count ); ?></div>
        <div style="font-family:var(--mono);font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-4);margin-top:8px;"><?php esc_html_e( 'Articles', 'unilaglaw' ); ?></div>
      </div>
      <?php if ( $show_year_count ) : ?>
        <div style="padding:22px;">
          <div style="font-family:var(--serif);font-size:44px;line-height:1;color:var(--ink);"><?php echo esc_html( absint( gmdate( 'Y' ) ) - $establishment_year + 1 ); ?></div>
          <div style="font-family:var(--mono);font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-4);margin-top:8px;"><?php esc_html_e( 'Publication years', 'unilaglaw' ); ?></div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- =================== SEARCH + FILTERS =================== -->
<section style="padding:32px 0 0;">
  <div class="wrap">
    <div style="display:flex;gap:16px;align-items:center;padding:12px 18px;border:1px solid var(--rule);background:var(--card);">
      <span style="font-family:var(--mono);font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-4);"><?php esc_html_e( 'SEARCH', 'unilaglaw' ); ?></span>
      <input style="flex:1;border:0;background:transparent;font-family:var(--serif);font-size:19px;padding:12px 0;outline:none;color:var(--ink);" type="search" placeholder="<?php esc_attr_e( 'Author, title, citation, subject…', 'unilaglaw' ); ?>" name="s" form="archive-search">
      <form id="archive-search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        <input type="hidden" name="post_type" value="article">
        <button class="btn" type="submit"><?php esc_html_e( 'Search', 'unilaglaw' ); ?></button>
      </form>
    </div>

    <?php
    $subjects = array(
      __( 'Constitutional', 'unilaglaw' ),
      __( 'Human Rights', 'unilaglaw' ),
      __( 'Commercial', 'unilaglaw' ),
      __( 'Criminal', 'unilaglaw' ),
      __( 'Energy', 'unilaglaw' ),
      __( 'Comparative', 'unilaglaw' ),
      __( 'Public International', 'unilaglaw' ),
    );
    ?>
    <div class="filterbar">
      <span style="font-family:var(--mono);font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-4);margin-right:8px;"><?php esc_html_e( 'Subject:', 'unilaglaw' ); ?></span>
      <button class="chip active" type="button"><?php esc_html_e( 'All', 'unilaglaw' ); ?></button>
      <?php foreach ( $subjects as $subj ) : ?>
        <button class="chip" type="button"><?php echo esc_html( $subj ); ?></button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =================== ARCHIVE BY DECADE =================== -->
<section style="padding:0 0 32px;">
  <div class="wrap">
    <?php if ( ! empty( $decades ) ) :
      foreach ( $decades as $decade => $decade_volumes ) :
        $decade_label    = $decade . 's';
        $dec_articles    = 0;
        foreach ( $decade_volumes as $dv ) {
          $decade_issues = $issues_by_volume[ $dv->ID ] ?? array();
          foreach ( $decade_issues as $decade_issue ) {
            $dec_articles += $article_counts[ $decade_issue->ID ] ?? 0;
          }
        }
    ?>
      <div class="decade-row">
        <div class="decade-label">
          <div class="num"><?php echo esc_html( $decade_label ); ?></div>
          <div class="lbl"><?php echo $decade >= (int) gmdate( 'Y', strtotime( '-10 years' ) ) ? esc_html__( 'Decade · in progress', 'unilaglaw' ) : esc_html__( 'Decade', 'unilaglaw' ); ?></div>
          <?php if ( $dec_articles ) : ?>
            <div class="count"><?php echo esc_html( sprintf( _n( '%d article', '%d articles', $dec_articles, 'unilaglaw' ), $dec_articles ) ); ?></div>
          <?php endif; ?>
        </div>
        <div>
          <table class="tbl">
            <thead>
              <tr>
                <th><?php esc_html_e( 'Volume', 'unilaglaw' ); ?></th>
                <th><?php esc_html_e( 'Title / theme', 'unilaglaw' ); ?></th>
                <th><?php esc_html_e( 'Year', 'unilaglaw' ); ?></th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ( $decade_volumes as $vol ) :
                $vol_issues     = $issues_by_volume[ $vol->ID ] ?? array();
                $stored_year    = function_exists( 'get_field' ) ? get_field( 'publication_year', $vol->ID ) : '';
                $vol_year       = absint( $stored_year ) ?: get_the_date( 'Y', $vol );
                $vol_title_full = get_the_title( $vol );
                if ( empty( $vol_issues ) ) :
              ?>
                <tr>
                  <td><span class="vol-num"><?php echo esc_html( strtoupper( unilaglaw_format_journal_label( $vol_title_full, 'volume', 'short' ) ) ); ?></span></td>
                  <td><span class="vol-title"><?php esc_html_e( 'Issue details pending', 'unilaglaw' ); ?></span></td>
                  <td style="font-family:var(--mono);font-size:12px;color:var(--ink-3);"><?php echo esc_html( $vol_year ); ?></td>
                  <td style="text-align:right;"><a class="read-more" href="<?php echo esc_url( get_permalink( $vol ) ); ?>"><?php esc_html_e( 'View →', 'unilaglaw' ); ?></a></td>
                </tr>
              <?php
                endif;
                foreach ( $vol_issues as $issue ) :
                  $issue_excerpt = has_excerpt( $issue ) ? get_the_excerpt( $issue ) : get_the_title( $issue );
              ?>
                <tr>
                  <td>
                    <span class="vol-num">
                      <?php echo esc_html( strtoupper( unilaglaw_format_journal_label( $vol_title_full, 'volume', 'short' ) . ' · ' . unilaglaw_format_journal_label( get_the_title( $issue ), 'issue', 'short' ) ) ); ?>
                    </span>
                  </td>
                  <td><span class="vol-title"><?php echo esc_html( $issue_excerpt ); ?></span></td>
                  <td style="font-family:var(--mono);font-size:12px;color:var(--ink-3);"><?php echo esc_html( $vol_year ); ?></td>
                  <td style="text-align:right;"><a class="read-more" href="<?php echo esc_url( get_permalink( $issue ) ); ?>"><?php esc_html_e( 'Read →', 'unilaglaw' ); ?></a></td>
                </tr>
              <?php endforeach; // issues
              endforeach; // volumes ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endforeach;

    else : ?>
      <!-- No volumes in DB yet — show the informational placeholder from the design. -->
      <div class="decade-row">
        <div class="decade-label">
          <?php if ( $establishment_year ) : ?><div class="num"><?php echo esc_html( $establishment_year ); ?><br>– <?php echo esc_html( gmdate( 'Y' ) ); ?></div><?php endif; ?>
          <div class="lbl"><?php esc_html_e( 'Foundational decades', 'unilaglaw' ); ?></div>
        </div>
        <div>
          <p style="font-family:var(--serif);font-size:19px;color:var(--ink-2);line-height:1.55;margin:0 0 24px;max-width:60ch;"><?php esc_html_e( 'Volumes are available on request from the Faculty of Law library. Digitisation of these volumes is ongoing; add volumes via the WordPress admin to populate this archive.', 'unilaglaw' ); ?></p>
        </div>
      </div>
    <?php endif; ?>

    <?php
    the_posts_pagination(
      array(
        'mid_size'  => 1,
        'prev_text' => esc_html__( 'Previous', 'unilaglaw' ),
        'next_text' => esc_html__( 'Next', 'unilaglaw' ),
      )
    );
    ?>
  </div>
</section>

<?php get_footer(); ?>
