<?php
/**
 * Front-page template part — hero through submit CTA.
 * Topbar/masthead are rendered by header.php; footer by footer.php.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ── Data ──────────────────────────────────────────────────────── */
$current_issue  = unilaglaw_get_current_issue();
$volume         = $current_issue ? unilaglaw_get_acf_post_object( 'related_volume', $current_issue->ID ) : null;
$issue_articles = $current_issue ? unilaglaw_get_issue_articles( $current_issue->ID ) : array();

$lead_article = ! empty( $issue_articles ) ? $issue_articles[0] : null;
if ( ! $lead_article ) {
	$recent       = unilaglaw_get_recent_articles( 1 );
	$lead_article = ! empty( $recent ) ? $recent[0] : null;
}

$toc_articles = ! empty( $issue_articles ) ? $issue_articles : unilaglaw_get_recent_articles( 7 );

$current_year    = gmdate( 'Y' );
$issue_year      = $current_issue ? get_the_date( 'Y', $current_issue ) : $current_year;
$volume_title    = $volume ? get_the_title( $volume ) : '';
$issue_title_raw = $current_issue ? get_the_title( $current_issue ) : '';

$badge_parts = array();
if ( $volume_title )    $badge_parts[] = unilaglaw_format_journal_label( $volume_title, 'volume' );
if ( $issue_title_raw ) $badge_parts[] = unilaglaw_format_journal_label( $issue_title_raw, 'issue' );
$badge_parts[] = $issue_year;
$badge_text = implode( ' · ', $badge_parts );

$current_issue_url = $current_issue
	? get_permalink( $current_issue )
	: get_post_type_archive_link( 'issue' );
$submissions_page = get_page_by_path( 'submissions' );
$submissions_url  = $submissions_page ? get_permalink( $submissions_page ) : home_url( '/submissions/' );
$about_page  = get_page_by_path( 'about' );
$about_url   = $about_page ? get_permalink( $about_page ) : home_url( '/about/' );
$archive_url = get_post_type_archive_link( 'article' ) ?: home_url( '/articles/' );
$front_page_content = '';
$front_page_id      = get_queried_object_id();

if ( $front_page_id ) {
	$front_page_content = trim( (string) get_post_field( 'post_content', $front_page_id ) );
}
?>

<main id="site-content" role="main">

<!-- =================== HERO =================== -->
<section class="hero">
  <div class="wrap">

    <div class="hero-meta rise">
      <?php if ( $badge_text ) : ?>
        <span class="badge"><span class="dot"></span><?php echo esc_html( $badge_text ); ?></span>
      <?php endif; ?>
      <span class="badge solid"><?php esc_html_e( 'New issue · Out now', 'unilaglaw' ); ?></span>
      <?php if ( ! empty( $issue_articles ) ) : ?>
        <span class="eyebrow">
          <span class="num"><?php echo esc_html( sprintf( '%02d', count( $issue_articles ) ) ); ?></span>
          <?php esc_html_e( 'articles in this issue', 'unilaglaw' ); ?>
        </span>
      <?php endif; ?>
    </div>

    <div class="hero-grid">

      <div class="hero-body rise">
        <h1 class="h-display">
          <?php if ( $current_issue && get_the_title( $current_issue ) ) :
            echo esc_html( get_the_title( $current_issue ) );
          else :
            echo wp_kses(
              __( 'The quiet <em>jurisprudence</em><br>of Nigerian federalism.', 'unilaglaw' ),
              array( 'em' => array(), 'br' => array() )
            );
          endif; ?>
        </h1>

        <?php if ( $current_issue && has_excerpt( $current_issue ) ) : ?>
          <p class="lead" style="max-width:56ch;"><?php echo wp_kses_post( get_the_excerpt( $current_issue ) ); ?></p>
        <?php else : ?>
          <p class="lead" style="max-width:56ch;"><?php esc_html_e( 'A peer-reviewed journal of legal scholarship from the Faculty of Law, University of Lagos — publishing rigorous analysis of African law, comparative constitutionalism, and the legal questions shaping West Africa, since 1968.', 'unilaglaw' ); ?></p>
        <?php endif; ?>

        <div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:8px;">
          <?php if ( $current_issue_url ) : ?>
            <a class="btn accent" href="<?php echo esc_url( $current_issue_url ); ?>"><?php esc_html_e( 'Read current issue →', 'unilaglaw' ); ?></a>
          <?php endif; ?>
          <a class="btn ghost" href="<?php echo esc_url( $submissions_url ); ?>"><?php esc_html_e( 'Call for papers →', 'unilaglaw' ); ?></a>
        </div>
      </div>

      <aside class="rise">
        <?php
        $cover = $current_issue ? get_the_post_thumbnail( $current_issue, 'large' ) : '';
        if ( ! $cover && $volume ) $cover = get_the_post_thumbnail( $volume, 'large' );
        ?>
        <div class="imgslot" data-label="<?php esc_attr_e( 'Volume cover', 'unilaglaw' ); ?>" style="aspect-ratio:3/4;">
          <?php echo $cover; ?>
        </div>
        <dl class="hero-cite" style="margin-top:22px;">
          <dt><?php esc_html_e( 'Cite as', 'unilaglaw' ); ?></dt>
          <dd><?php
            echo $volume_title
              ? esc_html( sprintf( '(%s) %s UNILAG L. Rev.', $issue_year, unilaglaw_format_journal_label( $volume_title, 'volume', 'bare' ) ) )
              : 'UNILAG L. Rev.';
          ?></dd>
          <dt><?php esc_html_e( 'ISSN', 'unilaglaw' ); ?></dt>
          <dd>0331-7064 &middot; Online: 2536-7986</dd>
        </dl>
      </aside>

    </div>
  </div>
</section>

<?php if ( $front_page_content ) : ?>
<section class="ulr-editor-content ulr-editor-content--home" style="padding:64px 0;border-bottom:1px solid var(--rule);">
  <div class="wrap">
    <?php echo apply_filters( 'the_content', $front_page_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  </div>
</section>
<?php endif; ?>

<!-- =================== JUMP NAV =================== -->
<nav class="jump" aria-label="<?php esc_attr_e( 'On this page', 'unilaglaw' ); ?>">
  <div class="jump-inner">
    <a class="jump-item" href="#lead"><span class="n">01</span> <?php esc_html_e( 'Lead article', 'unilaglaw' ); ?></a>
    <a class="jump-item" href="#issue"><span class="n">02</span> <?php esc_html_e( 'In this issue', 'unilaglaw' ); ?></a>
    <a class="jump-item" href="#forum"><span class="n">03</span> <?php esc_html_e( 'Forum', 'unilaglaw' ); ?></a>
    <a class="jump-item" href="#departments"><span class="n">04</span> <?php esc_html_e( 'Departments', 'unilaglaw' ); ?></a>
    <a class="jump-item" href="#editorial"><span class="n">05</span> <?php esc_html_e( 'Editorial', 'unilaglaw' ); ?></a>
    <a class="jump-item" href="#submit"><span class="n">06</span> <?php esc_html_e( 'Submit', 'unilaglaw' ); ?></a>
  </div>
</nav>

<!-- =================== LEAD ARTICLE =================== -->
<section id="lead" style="padding:88px 0 64px;">
  <div class="wrap">
    <div class="section-label" style="margin-bottom:36px;">
      <span class="num">01</span>
      <span><?php printf( esc_html__( 'Lead article · %s', 'unilaglaw' ), $volume_title ? esc_html( unilaglaw_format_journal_label( $volume_title, 'volume' ) ) : esc_html__( 'Current Volume', 'unilaglaw' ) ); ?></span>
    </div>

    <?php if ( $lead_article ) :
      $la_authors  = unilaglaw_get_article_authors( $lead_article->ID );
      $la_abstract = function_exists( 'get_field' ) ? get_field( 'abstract', $lead_article->ID ) : '';
      $la_cat      = unilaglaw_get_article_type( $lead_article->ID );
      $la_thumb    = get_the_post_thumbnail( $lead_article, 'large' );
      $la_author1  = ! empty( $la_authors ) ? $la_authors[0] : null;
      $la_initial  = $la_author1 ? strtoupper( mb_substr( get_the_title( $la_author1 ), 0, 1 ) ) : 'A';
      $la_affil    = ( $la_author1 && function_exists( 'get_field' ) ) ? get_field( 'institution', $la_author1->ID ) : '';
      if ( ! $la_affil && $la_author1 ) $la_affil = wp_strip_all_tags( get_the_excerpt( $la_author1 ) );
      $la_pages     = function_exists( 'get_field' ) ? get_field( 'page_count',     $lead_article->ID ) : '';
      $la_words     = str_word_count( wp_strip_all_tags( get_the_content( null, false, $lead_article ) ) );
      $la_readtime  = max( 1, (int) round( $la_words / 250 ) );
    ?>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:72px;align-items:start;">
      <div>
        <?php if ( $la_cat ) : ?>
          <div style="font-family:var(--mono);font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:var(--accent);margin-bottom:18px;"><?php echo esc_html( $la_cat ); ?></div>
        <?php endif; ?>
        <h2 class="h-serif" style="font-size:clamp(32px,4vw,56px);margin:0 0 24px;"><?php echo esc_html( get_the_title( $lead_article ) ); ?></h2>
        <?php if ( $la_abstract ) : ?>
          <p class="lead" style="margin:0 0 28px;"><?php echo wp_kses_post( wp_trim_words( $la_abstract, 40, '&hellip;' ) ); ?></p>
        <?php elseif ( has_excerpt( $lead_article ) ) : ?>
          <p class="lead" style="margin:0 0 28px;"><?php echo wp_kses_post( get_the_excerpt( $lead_article ) ); ?></p>
        <?php endif; ?>
        <div style="display:flex;gap:24px;align-items:center;padding:20px 0;border-top:1px solid var(--rule);border-bottom:1px solid var(--rule);">
          <div style="width:56px;height:56px;border-radius:50%;background:var(--paper-2);border:1px solid var(--rule);display:grid;place-items:center;font-family:var(--serif);color:var(--accent);font-style:italic;font-size:22px;flex-shrink:0;"><?php echo esc_html( $la_initial ); ?></div>
          <div style="min-width:0;">
            <?php if ( $la_author1 ) : ?>
              <div style="font-family:var(--serif);font-style:italic;font-size:19px;color:var(--ink);"><?php echo esc_html( get_the_title( $la_author1 ) ); ?></div>
              <?php if ( $la_affil ) : ?><div style="font-family:var(--mono);font-size:11px;letter-spacing:.16em;text-transform:uppercase;color:var(--ink-4);margin-top:4px;"><?php echo esc_html( $la_affil ); ?></div><?php endif; ?>
            <?php else : ?>
              <div style="font-family:var(--serif);font-style:italic;font-size:19px;color:var(--ink);"><?php esc_html_e( 'Editorial Board', 'unilaglaw' ); ?></div>
            <?php endif; ?>
          </div>
          <a class="read-more" href="<?php echo esc_url( get_permalink( $lead_article ) ); ?>" style="margin-left:auto;white-space:nowrap;"><?php esc_html_e( 'Read article →', 'unilaglaw' ); ?></a>
        </div>
      </div>
      <div>
        <div class="imgslot" data-label="<?php esc_attr_e( 'Editorial illustration · 4:5', 'unilaglaw' ); ?>" style="aspect-ratio:4/5;"><?php echo $la_thumb; ?></div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);margin-top:22px;border-top:1px solid var(--rule);">
          <div style="padding:18px 0;border-right:1px solid var(--rule);">
            <div style="font-family:var(--serif);font-size:36px;line-height:1;color:var(--ink);"><?php echo $la_pages ? esc_html( $la_pages ) : '&mdash;'; ?></div>
            <div style="font-family:var(--mono);font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-4);margin-top:6px;"><?php esc_html_e( 'Pages', 'unilaglaw' ); ?></div>
          </div>
          <div style="padding:18px;border-right:1px solid var(--rule);">
            <div style="font-family:var(--serif);font-size:36px;line-height:1;color:var(--ink);"><?php echo $la_footnotes ? esc_html( $la_footnotes ) : '&mdash;'; ?></div>
            <div style="font-family:var(--mono);font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-4);margin-top:6px;"><?php esc_html_e( 'Footnotes', 'unilaglaw' ); ?></div>
          </div>
          <div style="padding:18px;">
            <div style="font-family:var(--serif);font-size:36px;line-height:1;color:var(--ink);">~<?php echo esc_html( $la_readtime ); ?><span style="font-size:18px;color:var(--ink-4);"> min</span></div>
            <div style="font-family:var(--mono);font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-4);margin-top:6px;"><?php esc_html_e( 'Read time', 'unilaglaw' ); ?></div>
          </div>
        </div>
      </div>
    </div>
    <?php else : ?>
      <p style="color:var(--ink-4);font-family:var(--serif);font-size:19px;"><?php esc_html_e( 'No articles published yet. Check back soon.', 'unilaglaw' ); ?></p>
    <?php endif; ?>
  </div>
</section>

<!-- =================== IN THIS ISSUE (TOC) =================== -->
<section id="issue" style="padding:64px 0 88px;background:var(--paper-2);">
  <div class="wrap">
    <div style="display:flex;align-items:end;justify-content:space-between;margin-bottom:40px;flex-wrap:wrap;gap:20px;">
      <div>
        <div class="section-label" style="margin-bottom:18px;"><span class="num">02</span><span><?php esc_html_e( 'In this issue', 'unilaglaw' ); ?></span></div>
        <h2 class="h-serif" style="font-size:clamp(36px,5vw,72px);margin:0;max-width:18ch;">
          <?php
          $toc_count = count( $toc_articles );
          echo wp_kses(
            sprintf(
              _n( 'One article. <em style="font-style:italic;color:var(--accent);">One conversation</em> about Nigerian law.', '%d articles. <em style="font-style:italic;color:var(--accent);">One conversation</em> about Nigerian law.', $toc_count, 'unilaglaw' ),
              $toc_count
            ),
            array( 'em' => array( 'style' => array() ) )
          );
          ?>
        </h2>
      </div>
      <?php if ( $current_issue ) : ?>
        <a class="read-more" href="<?php echo esc_url( get_permalink( $current_issue ) ); ?>"><?php esc_html_e( 'View full table of contents →', 'unilaglaw' ); ?></a>
      <?php endif; ?>
    </div>

    <?php if ( ! empty( $toc_articles ) ) : ?>
      <div class="toc">
        <?php foreach ( $toc_articles as $i => $article ) :
          $ta_authors = unilaglaw_get_article_authors( $article->ID );
          $ta_author1 = ! empty( $ta_authors ) ? $ta_authors[0] : null;
          $ta_affil   = ( $ta_author1 && function_exists( 'get_field' ) ) ? get_field( 'institution', $ta_author1->ID ) : '';
          $ta_citation= function_exists( 'get_field' ) ? get_field( 'citation', $article->ID ) : '';
          $ta_cat     = unilaglaw_get_article_type( $article->ID );
          $ta_label   = $ta_cat ?: __( 'Article', 'unilaglaw' );
        ?>
          <a class="toc-row" href="<?php echo esc_url( get_permalink( $article ) ); ?>">
            <div class="toc-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></div>
            <div>
              <div class="toc-cat"><?php echo esc_html( $ta_label ); ?></div>
              <div class="toc-title"><?php echo esc_html( get_the_title( $article ) ); ?></div>
            </div>
            <div class="toc-author">
              <?php if ( $ta_author1 ) :
                echo esc_html( get_the_title( $ta_author1 ) );
                if ( $ta_affil ) : ?><small><?php echo esc_html( $ta_affil ); ?></small><?php endif;
              else : esc_html_e( 'Editorial Board', 'unilaglaw' ); endif; ?>
            </div>
            <div class="toc-meta"><?php echo $ta_citation ? esc_html( $ta_citation ) : ''; ?></div>
            <div class="toc-meta"><?php echo esc_html( $ta_label ); ?> &rarr;<span class="arrow"></span></div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <p style="color:var(--ink-4);font-family:var(--serif);font-size:19px;"><?php esc_html_e( 'No articles in this issue yet.', 'unilaglaw' ); ?></p>
    <?php endif; ?>
  </div>
</section>

<!-- =================== FORUM =================== -->
<?php
$forum_posts = get_posts( array(
	'post_type'      => 'forum_post',
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'orderby'        => 'date',
	'order'          => 'DESC',
) );
$forum_archive_url = get_post_type_archive_link( 'forum_post' );
$forum_placeholders = array(
	array( '01', 'Nov 14', __( 'What the Tax Reform Acts actually changed.', 'unilaglaw' ), __( 'A clause-by-clause read of the four 2025 fiscal statutes — what is genuinely new, what is repackaged, and what the courts will have to untangle.', 'unilaglaw' ) ),
	array( '02', 'Nov 07', __( 'A judgment in search of a doctrine.', 'unilaglaw' ), __( "The Court of Appeal's recent decision on social media regulation leaves the proportionality test gestured at but undeveloped.", 'unilaglaw' ) ),
	array( '03', 'Oct 31', __( 'Should the NBA have a competition mandate?', 'unilaglaw' ), __( 'The Federal Competition and Consumer Protection Commission has avoided the legal services market. The justification is weakening.', 'unilaglaw' ) ),
	array( '04', 'Oct 24', __( 'Customary land tenure after the Lagos State directive.', 'unilaglaw' ), __( "A practitioner's note on what the September circular changes for family land transactions — and what it deliberately does not.", 'unilaglaw' ) ),
);
?>
<section id="forum" style="padding:96px 0 64px;">
  <div class="wrap">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:end;margin-bottom:44px;">
      <div>
        <div class="section-label" style="margin-bottom:18px;"><span class="num">03</span><span><?php esc_html_e( 'The Forum · Online commentary', 'unilaglaw' ); ?></span></div>
        <h2 class="h-serif" style="font-size:clamp(36px,4.5vw,60px);margin:0;">
          <?php echo wp_kses( __( 'Faster, shorter,<br><em style="color:var(--accent);">in the moment.</em>', 'unilaglaw' ), array( 'br' => array(), 'em' => array( 'style' => array() ) ) ); ?>
        </h2>
      </div>
      <p style="font-family:var(--serif);font-size:19px;color:var(--ink-2);margin:0;max-width:50ch;"><?php esc_html_e( 'The Forum publishes rapid commentary on developments in Nigerian law — judgments, bills, regulatory shifts — peer-reviewed but on a four-week clock. New pieces every Friday.', 'unilaglaw' ); ?></p>
    </div>
    <div class="grid-cards">
      <?php if ( ! empty( $forum_posts ) ) :
        foreach ( $forum_posts as $i => $fpost ) : ?>
          <div class="card">
            <div class="card-num"><?php echo esc_html( sprintf( '%02d · %s', $i + 1, get_the_date( 'M d', $fpost ) ) ); ?></div>
            <h3 class="card-title"><?php echo esc_html( get_the_title( $fpost ) ); ?></h3>
            <p class="card-body"><?php echo wp_kses_post( wp_trim_words( get_the_excerpt( $fpost ), 30, '&hellip;' ) ); ?></p>
            <a class="card-more" href="<?php echo esc_url( get_permalink( $fpost ) ); ?>"><?php esc_html_e( 'Read essay →', 'unilaglaw' ); ?></a>
          </div>
        <?php endforeach;
      else :
        foreach ( $forum_placeholders as list( $num, $date, $title, $body ) ) : ?>
          <div class="card">
            <div class="card-num"><?php echo esc_html( $num . ' · ' . $date ); ?></div>
            <h3 class="card-title"><?php echo esc_html( $title ); ?></h3>
            <p class="card-body"><?php echo esc_html( $body ); ?></p>
            <span class="card-more card-more--unavailable"><?php esc_html_e( 'Coming soon', 'unilaglaw' ); ?></span>
          </div>
        <?php endforeach;
      endif; ?>
    </div>
    <?php if ( ! empty( $forum_posts ) && $forum_archive_url ) : ?>
      <div style="margin-top:32px;text-align:center;">
        <a class="btn ghost" href="<?php echo esc_url( $forum_archive_url ); ?>"><?php esc_html_e( 'All Forum essays →', 'unilaglaw' ); ?></a>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- =================== DEPARTMENTS =================== -->
<section id="departments" style="padding:64px 0 88px;border-top:1px solid var(--rule);border-bottom:1px solid var(--rule);">
  <div class="wrap">
    <div class="section-label" style="margin-bottom:28px;"><span class="num">04</span><span><?php esc_html_e( 'Departments', 'unilaglaw' ); ?></span></div>
    <h2 class="h-serif" style="font-size:clamp(36px,4.5vw,60px);margin:0 0 44px;max-width:22ch;">
      <?php echo wp_kses( __( 'Six departments. <em style="color:var(--accent);">One scholarly project.</em>', 'unilaglaw' ), array( 'em' => array( 'style' => array() ) ) ); ?>
    </h2>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:48px 56px;">
      <?php
      $departments = array(
        array( '01', __( 'Articles', 'unilaglaw' ),           __( 'Full-length, peer-reviewed scholarship of 20–50 pages on questions of Nigerian, African and comparative law.', 'unilaglaw' ),        get_post_type_archive_link( 'article' ) ?: '#' ),
        array( '02', __( 'Case Notes', 'unilaglaw' ),         __( 'Focused commentary on a single decision — what was held, why it matters, where it may lead.', 'unilaglaw' ),                       '#' ),
        array( '03', __( 'Legislative Review', 'unilaglaw' ), __( 'Analysis of bills before the National Assembly and selected state houses, with comparative scaffolding.', 'unilaglaw' ),            '#' ),
        array( '04', __( 'Student Essays', 'unilaglaw' ),     __( 'A juried selection of the strongest LL.B. and LL.M. essays from each academic year.', 'unilaglaw' ),                               '#' ),
        array( '05', __( 'Book Reviews', 'unilaglaw' ),       __( 'Reviews of monographs and edited collections of significance to Nigerian and African legal thought.', 'unilaglaw' ),               '#' ),
        array( '06', __( 'Symposia', 'unilaglaw' ),           __( "Themed clusters of essays, usually arising from the Faculty's annual law conference.", 'unilaglaw' ),                              '#' ),
      );
      foreach ( $departments as list( $num, $title, $desc, $url ) ) : ?>
        <div>
          <div style="font-family:var(--mono);font-size:11px;letter-spacing:.2em;color:var(--accent);margin-bottom:12px;"><?php echo esc_html( $num ); ?></div>
          <h3 style="font-family:var(--serif);font-size:26px;font-weight:500;margin:0 0 10px;color:var(--ink);"><?php echo esc_html( $title ); ?></h3>
          <p style="font-size:15px;color:var(--ink-3);margin:0 0 14px;line-height:1.55;"><?php echo esc_html( $desc ); ?></p>
          <a class="read-more" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Browse →', 'unilaglaw' ); ?></a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =================== EDITORIAL =================== -->
<section id="editorial" style="padding:120px 0;">
  <div class="wrap">
    <div class="section-label" style="margin-bottom:32px;"><span class="num">05</span><span><?php esc_html_e( 'From the Editor-in-Chief', 'unilaglaw' ); ?></span></div>
    <div style="display:grid;grid-template-columns:1fr 2fr;gap:64px;align-items:start;">
      <div>
        <div class="imgslot" data-label="<?php esc_attr_e( 'Editor portrait', 'unilaglaw' ); ?>" style="aspect-ratio:4/5;min-height:0;"></div>
        <div style="margin-top:18px;font-family:var(--serif);font-style:italic;font-size:19px;color:var(--ink);"><?php esc_html_e( 'Editor-in-Chief', 'unilaglaw' ); ?></div>
        <div style="font-family:var(--mono);font-size:11px;letter-spacing:.16em;text-transform:uppercase;color:var(--ink-4);margin-top:4px;"><?php echo $volume_title ? esc_html( unilaglaw_format_journal_label( $volume_title, 'volume' ) ) : esc_html__( 'UNILAG Law Review', 'unilaglaw' ); ?></div>
      </div>
      <div>
        <p class="pullquote"><?php esc_html_e( "A law review's most important obligation is to publish what the moment demands — not what the moment finds comfortable.", 'unilaglaw' ); ?></p>
        <div style="margin-top:36px;display:grid;grid-template-columns:1fr 1fr;gap:24px 56px;font-family:var(--serif);font-size:18px;line-height:1.55;color:var(--ink-2);">
          <p style="margin:0;"><?php esc_html_e( 'In this volume our editors set out to assemble a conversation, not a catalogue. The articles you will find here speak to one another — across jurisdictions, across decades, and at times across the table.', 'unilaglaw' ); ?></p>
          <p style="margin:0;"><?php esc_html_e( "We thank our anonymous reviewers, our student editors, and the scholars who entrust us with their work. The next volume's call for papers is now open.", 'unilaglaw' ); ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- =================== SUBMIT CTA =================== -->
<section id="submit" style="background:var(--ink);color:#fff;padding:96px 0;">
  <div class="wrap" style="display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center;">
    <div>
      <div class="section-label" style="color:#c5c8cf;margin-bottom:20px;"><span class="num" style="color:var(--accent);">06</span><span><?php esc_html_e( 'Call for papers · Next volume', 'unilaglaw' ); ?></span></div>
      <h2 class="h-serif" style="color:#fff;font-size:clamp(36px,4.5vw,64px);margin:0;">
        <?php echo wp_kses( __( 'Submit your manuscript and <em style="color:#e8a4a4;font-style:italic;">join the conversation.</em>', 'unilaglaw' ), array( 'em' => array( 'style' => array() ) ) ); ?>
      </h2>
    </div>
    <div>
      <p style="font-family:var(--serif);font-size:19px;color:#c5c8cf;margin:0 0 28px;line-height:1.55;"><?php esc_html_e( 'We accept articles, case notes and book reviews on a rolling basis. See our submission guidelines for word limits, citation style, and the review process.', 'unilaglaw' ); ?></p>
      <div style="display:flex;gap:14px;flex-wrap:wrap;">
        <a class="btn accent" href="<?php echo esc_url( $submissions_url ); ?>"><?php esc_html_e( 'Submission guidelines →', 'unilaglaw' ); ?></a>
        <a class="btn ghost" style="color:#fff;border-color:#fff;" href="<?php echo esc_url( $about_url ); ?>"><?php esc_html_e( 'Meet the editors →', 'unilaglaw' ); ?></a>
      </div>
    </div>
  </div>
</section>

</main><!-- #site-content -->
