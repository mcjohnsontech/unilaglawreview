<?php
/**
 * Matches slug "about" automatically via page-about.php.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$page_excerpt = '';
$page_content = '';

if ( have_posts() ) {
	the_post();
	$page_excerpt = has_excerpt() ? get_the_excerpt() : '';
	$page_content = trim( (string) get_the_content() );
}

// Query editor CPT for the editorial board section.
$senior_editors = get_posts( array(
	'post_type'      => 'editor',
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'meta_query'     => array( array( 'key' => 'role', 'value' => array( 'Editor-in-Chief', 'Faculty Advisor', 'Articles Editor', 'Notes Editor' ), 'compare' => 'IN' ) ),
) );
$line_editors = get_posts( array(
	'post_type'      => 'editor',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'meta_query'     => array( array( 'key' => 'role', 'value' => array( 'Editor', 'Online Editor', 'Citations Editor' ), 'compare' => 'IN' ) ),
) );

// Fallback placeholder editors when CPT is empty.
$placeholder_senior = array(
	array( 'OO', __( 'Editor-in-Chief', 'unilaglaw' ), __( 'Prof. Olamide Ojo', 'unilaglaw' ),  __( 'Professor of Comparative Law · UNILAG', 'unilaglaw' ) ),
	array( 'EA', __( 'Faculty Advisor',  'unilaglaw' ), __( 'Prof. Emeka Adigwe', 'unilaglaw' ), __( 'Dean, Faculty of Law · UNILAG', 'unilaglaw' ) ),
	array( 'KO', __( 'Articles Editor',  'unilaglaw' ), __( 'Kemi Olatunji', 'unilaglaw' ),      __( 'LL.M. Candidate · 5th year', 'unilaglaw' ) ),
	array( 'BM', __( 'Notes Editor',     'unilaglaw' ), __( 'Bashir Muhammad', 'unilaglaw' ),     __( 'LL.B. Final Year', 'unilaglaw' ) ),
);
$placeholder_line = array(
	array( 'NA', __( 'Editor', 'unilaglaw' ),           __( 'Ngozi Achebe', 'unilaglaw' ),   __( 'LL.B. Final Year', 'unilaglaw' ) ),
	array( 'DK', __( 'Editor', 'unilaglaw' ),           __( 'David Kalu', 'unilaglaw' ),     __( 'LL.B. Final Year', 'unilaglaw' ) ),
	array( 'FB', __( 'Editor', 'unilaglaw' ),           __( 'Fatima Balogun', 'unilaglaw' ), __( 'LL.B. Penultimate', 'unilaglaw' ) ),
	array( 'SE', __( 'Editor', 'unilaglaw' ),           __( 'Soji Eze', 'unilaglaw' ),       __( 'LL.B. Penultimate', 'unilaglaw' ) ),
	array( 'HI', __( 'Editor', 'unilaglaw' ),           __( 'Hauwa Ibrahim', 'unilaglaw' ),  __( 'LL.B. Penultimate', 'unilaglaw' ) ),
	array( 'OO', __( 'Editor', 'unilaglaw' ),           __( 'Obi Okafor', 'unilaglaw' ),     __( 'LL.B. Penultimate', 'unilaglaw' ) ),
	array( 'AY', __( 'Online Editor', 'unilaglaw' ),    __( 'Aisha Yakubu', 'unilaglaw' ),   __( 'LL.M. Candidate', 'unilaglaw' ) ),
	array( 'RO', __( 'Citations Editor', 'unilaglaw' ), __( 'Remi Onyeka', 'unilaglaw' ),    __( 'LL.B. Final Year', 'unilaglaw' ) ),
);

$current_volume = unilaglaw_get_recent_volumes( 1 );
$volume_label   = ! empty( $current_volume ) ? unilaglaw_format_journal_label( get_the_title( $current_volume[0] ), 'volume' ) : __( 'Current volume', 'unilaglaw' );

$advisory_board = array(
	array( '01', __( 'Prof. Margaret Beazley AC QC', 'unilaglaw' ),    __( 'University of New South Wales', 'unilaglaw' ) ),
	array( '02', __( 'Prof. Yvonne Mokgoro', 'unilaglaw' ),            __( 'University of Pretoria', 'unilaglaw' ) ),
	array( '03', __( 'Prof. Christopher McCrudden', 'unilaglaw' ),     __( "Queen's University Belfast", 'unilaglaw' ) ),
	array( '04', __( 'Prof. Ada Okoye', 'unilaglaw' ),                 __( 'SOAS, University of London', 'unilaglaw' ) ),
	array( '05', __( 'Prof. Ifeoma Ajunwa', 'unilaglaw' ),             __( 'Emory Law School', 'unilaglaw' ) ),
	array( '06', __( 'Justice Pius Aderemi (Rtd.)', 'unilaglaw' ),     __( 'Supreme Court of Nigeria', 'unilaglaw' ) ),
);
?>

<!-- =================== PAGEHEAD =================== -->
<section class="pagehead">
  <div class="wrap" style="display:grid;grid-template-columns:1.4fr 1fr;gap:56px;align-items:end;">
    <div>
      <div class="eyebrow" style="margin-bottom:22px;"><span class="dot"></span><?php esc_html_e( 'About · Editorial Board · History', 'unilaglaw' ); ?></div>
      <h1><?php echo wp_kses( __( 'A scholarly project,<br><em>fifty-eight years</em> old.', 'unilaglaw' ), array( 'br' => array(), 'em' => array() ) ); ?></h1>
      <?php if ( $page_excerpt ) : ?>
        <p class="lead" style="margin-top:22px;max-width:62ch;"><?php echo wp_kses_post( $page_excerpt ); ?></p>
      <?php else : ?>
        <p class="lead" style="margin-top:22px;max-width:62ch;"><?php esc_html_e( 'The UNILAG Law Review was founded in 1968 by the Faculty of Law of the then-young University of Lagos. It has been published continuously since, with brief interruptions in 1984 and 1995, and remains the Faculty\'s principal scholarly publication.', 'unilaglaw' ); ?></p>
      <?php endif; ?>
    </div>
    <div class="imgslot" data-label="<?php esc_attr_e( 'Faculty of Law · UNILAG', 'unilaglaw' ); ?>" style="aspect-ratio:4/3;"></div>
  </div>
</section>

<?php if ( $page_content ) : ?>
<section class="ulr-editor-content" style="padding:64px 0;border-bottom:1px solid var(--rule);">
  <div class="wrap">
    <?php echo apply_filters( 'the_content', $page_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  </div>
</section>
<?php endif; ?>

<!-- =================== HISTORY TIMELINE =================== -->
<section style="padding:96px 0;border-bottom:1px solid var(--rule);">
  <div class="wrap">
    <div class="section-label" style="margin-bottom:36px;"><span class="num">01</span><span><?php esc_html_e( 'A short history', 'unilaglaw' ); ?></span></div>
    <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:1px;background:var(--rule);">
      <?php
      $timeline = array(
        array( '1968', __( 'Founded', 'unilaglaw' ),             __( 'Vol. 1 published under Founding Editor Dr. Jadesola Akande.', 'unilaglaw' ) ),
        array( '1979', __( 'Constitutional turn', 'unilaglaw' ), __( 'Vol. 4 special issue on the Second Republic Constitution.', 'unilaglaw' ) ),
        array( '1999', __( 'Return to democracy', 'unilaglaw' ), __( 'Resumption of biannual publication after the 1990s hiatus.', 'unilaglaw' ) ),
        array( '2018', __( 'Open access', 'unilaglaw' ),         __( 'All issues from Vol. 24 onwards made freely available online.', 'unilaglaw' ) ),
        array( gmdate( 'Y' ), __( 'Today', 'unilaglaw' ),        __( 'Launch of the Forum for rapid online commentary.', 'unilaglaw' ) ),
      );
      foreach ( $timeline as list( $year, $heading, $desc ) ) : ?>
        <div style="background:var(--paper);padding:24px;">
          <div style="font-family:var(--mono);font-size:11px;letter-spacing:.18em;color:var(--accent);"><?php echo esc_html( $year ); ?></div>
          <h4 style="font-family:var(--serif);font-size:19px;font-weight:500;margin:12px 0 8px;line-height:1.25;"><?php echo esc_html( $heading ); ?></h4>
          <p style="font-size:13px;color:var(--ink-3);margin:0;line-height:1.55;"><?php echo esc_html( $desc ); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =================== MISSION =================== -->
<section style="padding:120px 0;border-bottom:1px solid var(--rule);">
  <div class="wrap" style="display:grid;grid-template-columns:1fr 1.4fr;gap:80px;">
    <div>
      <div class="section-label" style="margin-bottom:28px;"><span class="num">02</span><span><?php esc_html_e( 'Mission', 'unilaglaw' ); ?></span></div>
      <p class="pullquote"><?php esc_html_e( 'A serious place for serious legal scholarship — and a training ground for the editors who will write it.', 'unilaglaw' ); ?></p>
    </div>
    <div style="display:flex;flex-direction:column;gap:28px;">
      <p style="font-family:var(--serif);font-size:19px;line-height:1.6;color:var(--ink);margin:0;"><?php esc_html_e( 'The Review exists to publish the most careful work on Nigerian law and on questions of comparative and international law of relevance to Nigeria. We are committed to peer review, open access, and the long view: a journal published twice a year is, by design, slower than the news cycle.', 'unilaglaw' ); ?></p>
      <p style="font-family:var(--serif);font-size:19px;line-height:1.6;color:var(--ink);margin:0;"><?php esc_html_e( 'Equally important to us is our role in legal education. Each volume is produced by an editorial board of students — LL.B. and LL.M. — working under faculty supervision. The training they receive in close reading, citation discipline, and editorial judgement is among the most valuable elements of their legal education.', 'unilaglaw' ); ?></p>
      <div style="margin-top:12px;display:grid;grid-template-columns:repeat(3,1fr);gap:24px;padding-top:24px;border-top:1px solid var(--rule);">
        <div><div style="font-family:var(--serif);font-size:36px;color:var(--ink);"><?php esc_html_e( '2× / yr', 'unilaglaw' ); ?></div><div style="font-family:var(--mono);font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-4);margin-top:6px;"><?php esc_html_e( 'Frequency', 'unilaglaw' ); ?></div></div>
        <div><div style="font-family:var(--serif);font-size:36px;color:var(--ink);"><?php esc_html_e( '42 days', 'unilaglaw' ); ?></div><div style="font-family:var(--mono);font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-4);margin-top:6px;"><?php esc_html_e( 'Median review time', 'unilaglaw' ); ?></div></div>
        <div><div style="font-family:var(--serif);font-size:36px;color:var(--ink);"><?php esc_html_e( '18 %', 'unilaglaw' ); ?></div><div style="font-family:var(--mono);font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-4);margin-top:6px;"><?php esc_html_e( 'Acceptance rate', 'unilaglaw' ); ?></div></div>
      </div>
    </div>
  </div>
</section>

<!-- =================== EDITORIAL BOARD =================== -->
<section id="editorial-board" style="padding:96px 0 32px;">
  <div class="wrap">
    <div class="section-label" style="margin-bottom:28px;"><span class="num">03</span><span><?php printf( esc_html__( 'Editorial Board · %s', 'unilaglaw' ), esc_html( $volume_label ) ); ?></span></div>
    <h2 class="h-serif" style="font-size:clamp(36px,5vw,64px);margin:0 0 48px;max-width:24ch;">
      <?php echo wp_kses( __( 'Twelve editors. <em style="color:var(--accent);">One year. One volume.</em>', 'unilaglaw' ), array( 'em' => array( 'style' => array() ) ) ); ?>
    </h2>

    <div style="margin-bottom:16px;font-family:var(--mono);font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-4);">— <?php esc_html_e( 'Senior editors', 'unilaglaw' ); ?> —</div>
    <div class="ed-grid" style="margin-bottom:56px;">
      <?php if ( ! empty( $senior_editors ) ) :
        foreach ( $senior_editors as $ed ) :
          $role   = function_exists( 'get_field' ) ? get_field( 'role', $ed->ID ) : '';
          $affil  = function_exists( 'get_field' ) ? get_field( 'affiliation', $ed->ID ) : '';
          $initials = implode( '', array_map( fn($w) => strtoupper( $w[0] ), explode( ' ', preg_replace('/\s+/', ' ', strip_tags( get_the_title($ed) ) ) ) ) );
          $initials = substr( $initials, 0, 2 );
          $thumb = get_the_post_thumbnail( $ed, 'thumbnail' );
        ?>
          <div class="ed-card">
            <div class="av"><?php echo $thumb ?: '<span>' . esc_html( $initials ) . '</span>'; ?></div>
            <?php if ( $role ) : ?><div class="role"><?php echo esc_html( $role ); ?></div><?php endif; ?>
            <h4><?php echo esc_html( get_the_title( $ed ) ); ?></h4>
            <?php if ( $affil ) : ?><p class="affil"><?php echo esc_html( $affil ); ?></p><?php endif; ?>
          </div>
        <?php endforeach;
      else :
        foreach ( $placeholder_senior as list( $initials, $role, $name, $affil ) ) : ?>
          <div class="ed-card">
            <div class="av"><span><?php echo esc_html( $initials ); ?></span></div>
            <div class="role"><?php echo esc_html( $role ); ?></div>
            <h4><?php echo esc_html( $name ); ?></h4>
            <p class="affil"><?php echo esc_html( $affil ); ?></p>
          </div>
        <?php endforeach;
      endif; ?>
    </div>

    <div style="margin-bottom:16px;font-family:var(--mono);font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-4);">— <?php esc_html_e( 'Editors', 'unilaglaw' ); ?> —</div>
    <div class="ed-grid">
      <?php if ( ! empty( $line_editors ) ) :
        foreach ( $line_editors as $ed ) :
          $role   = function_exists( 'get_field' ) ? get_field( 'role', $ed->ID ) : '';
          $affil  = function_exists( 'get_field' ) ? get_field( 'affiliation', $ed->ID ) : '';
          $words = array_filter( explode( ' ', preg_replace('/\s+/', ' ', strip_tags( get_the_title($ed) ) ) ) );
          $initials = substr( implode( '', array_map( fn($w) => strtoupper($w[0]), $words ) ), 0, 2 );
          $thumb = get_the_post_thumbnail( $ed, 'thumbnail' );
        ?>
          <div class="ed-card">
            <div class="av"><?php echo $thumb ?: '<span>' . esc_html( $initials ) . '</span>'; ?></div>
            <?php if ( $role ) : ?><div class="role"><?php echo esc_html( $role ); ?></div><?php endif; ?>
            <h4><?php echo esc_html( get_the_title( $ed ) ); ?></h4>
            <?php if ( $affil ) : ?><p class="affil"><?php echo esc_html( $affil ); ?></p><?php endif; ?>
          </div>
        <?php endforeach;
      else :
        foreach ( $placeholder_line as list( $initials, $role, $name, $affil ) ) : ?>
          <div class="ed-card">
            <div class="av"><span><?php echo esc_html( $initials ); ?></span></div>
            <div class="role"><?php echo esc_html( $role ); ?></div>
            <h4><?php echo esc_html( $name ); ?></h4>
            <p class="affil"><?php echo esc_html( $affil ); ?></p>
          </div>
        <?php endforeach;
      endif; ?>
    </div>
  </div>
</section>

<!-- =================== ADVISORY BOARD =================== -->
<section style="padding:80px 0;background:var(--paper-2);">
  <div class="wrap">
    <div class="section-label" style="margin-bottom:36px;"><span class="num">04</span><span><?php esc_html_e( 'International Advisory Board', 'unilaglaw' ); ?></span></div>
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:0;border-top:1px solid var(--rule);">
      <?php foreach ( $advisory_board as $i => list( $num, $name, $inst ) ) :
        $is_right = ( $i % 2 === 1 );
        $border_r = $is_right ? '' : 'border-right:1px solid var(--rule);';
      ?>
        <div style="padding:24px 28px;border-bottom:1px solid var(--rule);<?php echo $border_r; ?>display:flex;gap:24px;align-items:baseline;">
          <span style="font-family:var(--mono);font-size:11px;letter-spacing:.2em;color:var(--accent);flex-shrink:0;"><?php echo esc_html( $num ); ?></span>
          <div>
            <div style="font-family:var(--serif);font-size:22px;line-height:1.2;"><?php echo esc_html( $name ); ?></div>
            <div style="font-family:var(--mono);font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:var(--ink-4);margin-top:4px;"><?php echo esc_html( $inst ); ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php get_footer(); ?>
