<?php
/**
 * Matches slug "submissions" automatically via page-submissions.php.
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
?>

<!-- =================== PAGEHEAD =================== -->
<section class="pagehead">
  <div class="wrap" style="display:grid;grid-template-columns:1.4fr 1fr;gap:56px;align-items:end;">
    <div>
      <div class="eyebrow" style="margin-bottom:22px;"><span class="dot"></span><?php esc_html_e( 'Call for papers · Next volume', 'unilaglaw' ); ?></div>
      <h1><?php echo wp_kses( __( 'Submit your<br>manuscript <em>today.</em>', 'unilaglaw' ), array( 'br' => array(), 'em' => array() ) ); ?></h1>
      <?php if ( $page_excerpt ) : ?>
        <p class="lead" style="margin-top:22px;max-width:60ch;"><?php echo wp_kses_post( $page_excerpt ); ?></p>
      <?php else : ?>
        <p class="lead" style="margin-top:22px;max-width:60ch;"><?php esc_html_e( 'We accept articles, case notes and book reviews on a rolling basis. See the guidelines below for word limits, citation style (OSCOLA-NG), and our double-blind review process.', 'unilaglaw' ); ?></p>
      <?php endif; ?>
      <div style="display:flex;gap:14px;margin-top:28px;flex-wrap:wrap;">
        <a class="btn accent" href="#form"><?php esc_html_e( 'Begin submission →', 'unilaglaw' ); ?></a>
        <a class="btn ghost" href="#guidelines"><?php esc_html_e( 'Read guidelines first', 'unilaglaw' ); ?></a>
      </div>
    </div>

    <!-- At-a-glance summary panel -->
    <div style="border:1px solid var(--rule);padding:32px;background:var(--paper);">
      <div style="font-family:var(--mono);font-size:11px;letter-spacing:.18em;text-transform:uppercase;color:var(--accent);margin-bottom:14px;"><?php esc_html_e( 'At a glance', 'unilaglaw' ); ?></div>
      <?php
      $glance = array(
        array( __( 'Word limit · Article', 'unilaglaw' ), '10,000 – 18,000' ),
        array( __( 'Word limit · Note',    'unilaglaw' ), '3,000 – 6,000'   ),
        array( __( 'Style',                'unilaglaw' ), 'OSCOLA-NG'        ),
        array( __( 'Review',               'unilaglaw' ), __( 'Double-blind', 'unilaglaw' ) ),
        array( __( 'Decision in',          'unilaglaw' ), __( '~ 42 days',    'unilaglaw' ) ),
      );
      ?>
      <dl style="display:grid;grid-template-columns:1fr;gap:14px;margin:0;font-family:var(--mono);font-size:12px;letter-spacing:.12em;text-transform:uppercase;">
        <?php foreach ( $glance as list( $label, $value ) ) : ?>
          <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--rule);">
            <dt style="color:var(--ink-4);"><?php echo esc_html( $label ); ?></dt>
            <dd style="margin:0;color:var(--ink);"><?php echo esc_html( $value ); ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    </div>
  </div>
</section>

<?php if ( $page_content ) : ?>
<section class="ulr-editor-content" style="padding:64px 0;border-bottom:1px solid var(--rule);">
  <div class="wrap">
    <?php echo apply_filters( 'the_content', $page_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  </div>
</section>
<?php endif; ?>

<!-- =================== PROCESS STEPS =================== -->
<section id="guidelines" style="padding:80px 0;">
  <div class="wrap" style="display:grid;grid-template-columns:1fr 1.6fr;gap:80px;">
    <div>
      <div class="section-label" style="margin-bottom:22px;"><span class="num">01</span><span><?php esc_html_e( 'How it works', 'unilaglaw' ); ?></span></div>
      <h2 class="h-serif" style="font-size:clamp(32px,4vw,52px);margin:0;">
        <?php echo wp_kses( __( 'Five steps. <em style="color:var(--accent);">Forty-two days.</em>', 'unilaglaw' ), array( 'em' => array( 'style' => array() ) ) ); ?>
      </h2>
      <p style="font-family:var(--serif);font-size:18px;color:var(--ink-2);margin-top:22px;"><?php esc_html_e( 'From submission to first decision, our median turnaround is six weeks. This is the path your manuscript will take.', 'unilaglaw' ); ?></p>
    </div>
    <div>
      <?php
      $steps = array(
        array(
          '01', __( 'Submission', 'unilaglaw' ),
          __( 'Submit through the form below as a Microsoft Word file. Include an anonymised version for peer review and a separate cover sheet with author details.', 'unilaglaw' ),
          __( 'Day 0', 'unilaglaw' ),
        ),
        array(
          '02', __( 'Editorial screen', 'unilaglaw' ),
          __( 'The senior editorial team conducts an initial screen for scope, originality and fit. Approximately one in three submissions clears this stage and advances to peer review.', 'unilaglaw' ),
          __( 'Days 1 – 7', 'unilaglaw' ),
        ),
        array(
          '03', __( 'Double-blind peer review', 'unilaglaw' ),
          __( 'Two independent reviewers — at least one external to UNILAG — assess the manuscript against the Review\'s published criteria. Reviewers are asked for a substantive report within four weeks.', 'unilaglaw' ),
          __( 'Days 8 – 35', 'unilaglaw' ),
        ),
        array(
          '04', __( 'Editorial decision', 'unilaglaw' ),
          __( 'The Editor-in-Chief, on advice from the articles editor and the peer reviewers, returns one of four decisions: accept, accept with minor revisions, revise and resubmit, or decline.', 'unilaglaw' ),
          __( 'Days 36 – 42', 'unilaglaw' ),
        ),
        array(
          '05', __( 'Production & publication', 'unilaglaw' ),
          __( 'Accepted manuscripts enter copy-editing, where they are passed through citations editing (OSCOLA-NG), substantive editing, and proofs. Publication in the next available volume.', 'unilaglaw' ),
          __( '~ 8 – 14 weeks', 'unilaglaw' ),
        ),
      );
      foreach ( $steps as $i => list( $num, $title, $desc, $meta ) ) : ?>
        <div class="step"<?php echo $i === array_key_last( $steps ) ? ' style="border-bottom:0;"' : ''; ?>>
          <div class="step-num"><?php echo esc_html( $num ); ?></div>
          <div>
            <h3><?php echo esc_html( $title ); ?></h3>
            <p><?php echo esc_html( $desc ); ?></p>
            <div class="meta"><?php echo esc_html( $meta ); ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =================== PREFLIGHT CHECKLIST =================== -->
<section id="process" style="padding:80px 0;background:var(--paper-2);">
  <div class="wrap" style="display:grid;grid-template-columns:1fr 1.6fr;gap:80px;">
    <div>
      <div class="section-label" style="margin-bottom:22px;"><span class="num">02</span><span><?php esc_html_e( 'Before you submit', 'unilaglaw' ); ?></span></div>
      <h2 class="h-serif" style="font-size:clamp(32px,4vw,52px);margin:0;">
        <?php echo wp_kses( __( 'A short <em style="color:var(--accent);">pre-flight</em> checklist.', 'unilaglaw' ), array( 'em' => array( 'style' => array() ) ) ); ?>
      </h2>
      <p style="font-family:var(--serif);font-size:18px;color:var(--ink-2);margin-top:22px;"><?php esc_html_e( 'Most desk rejections fail on one of these eight points. Run through them before clicking submit and you will save yourself, and us, considerable time.', 'unilaglaw' ); ?></p>
    </div>
    <div style="border-top:1px solid var(--rule);">
      <?php
      $checks = array(
        __( 'The manuscript is original, unpublished, and not under simultaneous review elsewhere.', 'unilaglaw' ),
        __( 'The argument is stated clearly in the abstract (250 words) and in the first paragraph.', 'unilaglaw' ),
        __( 'Citations follow OSCOLA-NG; Nigerian cases are cited to the NWLR or other authoritative report.', 'unilaglaw' ),
        __( 'Footnotes (not endnotes) are used; quotations of more than three lines are indented.', 'unilaglaw' ),
        __( 'Author identifying information appears only on the separate cover sheet.', 'unilaglaw' ),
        __( 'Headings follow the four-level scheme set out in the style sheet (I., A., 1., a.).', 'unilaglaw' ),
        __( 'Word count, inclusive of footnotes, is within the range for the relevant department.', 'unilaglaw' ),
        __( 'A 250-word abstract and five keywords are provided.', 'unilaglaw' ),
      );
      foreach ( $checks as $check ) : ?>
        <div class="checkrow"><?php echo esc_html( $check ); ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =================== SUBMISSION FORM =================== -->
<section id="form" style="padding:96px 0;">
  <div class="wrap">
    <div class="section-label" style="margin-bottom:24px;"><span class="num">03</span><span><?php esc_html_e( 'Submit your manuscript', 'unilaglaw' ); ?></span></div>
    <h2 class="h-serif" style="font-size:clamp(36px,5vw,64px);margin:0 0 48px;max-width:22ch;">
      <?php echo wp_kses( __( 'Tell us about <em style="color:var(--accent);">your paper.</em>', 'unilaglaw' ), array( 'em' => array( 'style' => array() ) ) ); ?>
    </h2>

    <?php unilaglaw_render_submission_form(); ?>
  </div>
</section>

<?php get_footer(); ?>
