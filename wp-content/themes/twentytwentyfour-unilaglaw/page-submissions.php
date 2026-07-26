<?php
/**
 * Template Name: Submissions
 * Template Post Type: page
 *
 * Matches slug "submissions" automatically via page-submissions.php.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<!-- =================== PAGEHEAD =================== -->
<section class="pagehead">
  <div class="wrap" style="display:grid;grid-template-columns:1.4fr 1fr;gap:56px;align-items:end;">
    <div>
      <div class="eyebrow" style="margin-bottom:22px;"><span class="dot"></span><?php esc_html_e( 'Call for papers · Next volume', 'unilaglaw' ); ?></div>
      <h1><?php echo wp_kses( __( 'Submit your<br>manuscript <em>today.</em>', 'unilaglaw' ), array( 'br' => array(), 'em' => array() ) ); ?></h1>
      <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <?php if ( has_excerpt() ) : ?>
          <p class="lead" style="margin-top:22px;max-width:60ch;"><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
        <?php else : ?>
          <p class="lead" style="margin-top:22px;max-width:60ch;"><?php esc_html_e( 'We accept articles, case notes and book reviews on a rolling basis. See the guidelines below for word limits, citation style (OSCOLA-NG), and our double-blind review process.', 'unilaglaw' ); ?></p>
        <?php endif; ?>
      <?php endwhile; endif; ?>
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
<section style="padding:80px 0;background:var(--paper-2);">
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

    <?php
    // Use a form plugin shortcode if registered, else render the native HTML form.
    $shortcode_output = '';
    if ( function_exists( 'do_shortcode' ) ) {
      $shortcode_output = do_shortcode( '[contact-form-7 id="submission" title="Manuscript Submission"]' );
      // Strip empty shortcode result.
      if ( strpos( $shortcode_output, '<form' ) === false ) {
        $shortcode_output = '';
      }
    }
    if ( $shortcode_output ) :
      echo $shortcode_output;
    else : ?>
    <form method="post" enctype="multipart/form-data" style="display:grid;grid-template-columns:1.4fr 1fr;gap:80px;align-items:start;">
      <?php wp_nonce_field( 'ulr_submission', 'ulr_nonce' ); ?>
      <div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
          <div class="form-field">
            <label for="ulr_department"><?php esc_html_e( 'Department', 'unilaglaw' ); ?></label>
            <select id="ulr_department" name="department">
              <option><?php esc_html_e( 'Article', 'unilaglaw' ); ?></option>
              <option><?php esc_html_e( 'Case Note', 'unilaglaw' ); ?></option>
              <option><?php esc_html_e( 'Book Review', 'unilaglaw' ); ?></option>
              <option><?php esc_html_e( 'Legislative Review', 'unilaglaw' ); ?></option>
              <option><?php esc_html_e( 'Forum (online commentary)', 'unilaglaw' ); ?></option>
            </select>
          </div>
          <div class="form-field">
            <label for="ulr_subject"><?php esc_html_e( 'Subject area', 'unilaglaw' ); ?></label>
            <select id="ulr_subject" name="subject">
              <?php
              foreach ( array(
                __( 'Constitutional Law', 'unilaglaw' ),
                __( 'Human Rights', 'unilaglaw' ),
                __( 'Commercial & Corporate', 'unilaglaw' ),
                __( 'Criminal Law', 'unilaglaw' ),
                __( 'Energy & Natural Resources', 'unilaglaw' ),
                __( 'Comparative', 'unilaglaw' ),
                __( 'Public International', 'unilaglaw' ),
                __( 'Other', 'unilaglaw' ),
              ) as $subj ) :
              ?><option><?php echo esc_html( $subj ); ?></option><?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-field">
          <label for="ulr_title"><?php esc_html_e( 'Manuscript title', 'unilaglaw' ); ?></label>
          <input type="text" id="ulr_title" name="ms_title" placeholder="<?php esc_attr_e( 'e.g. On the Limits of Legislative Competence…', 'unilaglaw' ); ?>">
        </div>

        <div class="form-field">
          <label for="ulr_abstract"><?php esc_html_e( 'Abstract (≤ 250 words)', 'unilaglaw' ); ?></label>
          <textarea id="ulr_abstract" name="abstract" placeholder="<?php esc_attr_e( 'State your argument in the first sentence.', 'unilaglaw' ); ?>"></textarea>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
          <div class="form-field">
            <label for="ulr_wordcount"><?php esc_html_e( 'Word count', 'unilaglaw' ); ?></label>
            <input type="number" id="ulr_wordcount" name="word_count" placeholder="14200">
          </div>
          <div class="form-field">
            <label for="ulr_footnotes"><?php esc_html_e( 'Number of footnotes', 'unilaglaw' ); ?></label>
            <input type="number" id="ulr_footnotes" name="footnote_count" placeholder="186">
          </div>
        </div>

        <div class="form-field">
          <label for="ulr_author"><?php esc_html_e( 'Corresponding author · full name', 'unilaglaw' ); ?></label>
          <input type="text" id="ulr_author" name="author_name" placeholder="<?php esc_attr_e( 'Title, given names, family name', 'unilaglaw' ); ?>">
        </div>
        <div class="form-field">
          <label for="ulr_affil"><?php esc_html_e( 'Affiliation', 'unilaglaw' ); ?></label>
          <input type="text" id="ulr_affil" name="affiliation" placeholder="<?php esc_attr_e( 'Institution, rank, department', 'unilaglaw' ); ?>">
        </div>
        <div class="form-field">
          <label for="ulr_email"><?php esc_html_e( 'Email', 'unilaglaw' ); ?></label>
          <input type="email" id="ulr_email" name="email" placeholder="you@example.com">
        </div>

        <div class="form-field">
          <label for="ulr_file"><?php esc_html_e( 'Manuscript (anonymised, .docx)', 'unilaglaw' ); ?></label>
          <input type="file" id="ulr_file" name="manuscript" accept=".docx,.doc,.pdf">
        </div>

        <div style="margin-top:12px;display:flex;gap:16px;align-items:center;">
          <button class="btn accent" type="submit"><?php esc_html_e( 'Submit manuscript →', 'unilaglaw' ); ?></button>
        </div>
      </div>

      <aside>
        <div style="border-left:2px solid var(--accent);padding:4px 0 4px 24px;">
          <div style="font-family:var(--mono);font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:var(--accent);margin-bottom:12px;"><?php esc_html_e( 'If accepted', 'unilaglaw' ); ?></div>
          <p style="font-family:var(--serif);font-size:18px;line-height:1.55;color:var(--ink);margin:0 0 14px;"><?php esc_html_e( 'You retain copyright in your work. The Review is granted a non-exclusive licence to publish in print and online, and to include the article in indexing services. We publish under a CC BY-NC 4.0 licence from Volume 24 onwards.', 'unilaglaw' ); ?></p>
        </div>
        <div style="margin-top:32px;border:1px solid var(--rule);padding:24px;background:var(--paper-2);">
          <div style="font-family:var(--mono);font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink-4);margin-bottom:14px;"><?php esc_html_e( 'Questions?', 'unilaglaw' ); ?></div>
          <p style="font-family:var(--serif);font-size:17px;line-height:1.55;color:var(--ink);margin:0;">
            <?php esc_html_e( 'Email the editors at', 'unilaglaw' ); ?>
            <a href="mailto:lawreview@unilag.edu.ng" style="border-bottom:1px solid var(--accent);color:inherit;text-decoration:none;">lawreview@unilag.edu.ng</a>.
            <?php esc_html_e( 'We answer all queries within five working days.', 'unilaglaw' ); ?>
          </p>
        </div>
      </aside>
    </form>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
