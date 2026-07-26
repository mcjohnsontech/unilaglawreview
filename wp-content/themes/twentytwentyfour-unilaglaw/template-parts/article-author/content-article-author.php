<?php
/**
 * Template part for displaying a single article_author (contributor) profile.
 *
 * Shows the author's profile (name, institution, bio, photo, email) plus
 * every published Article whose "authors" field points back at them —
 * resolved via unilaglaw_get_articles_by_author(), a numeric meta_query
 * against the `authors` postmeta key (see that function's docblock for why
 * '=' / NUMERIC is correct rather than LIKE/serialized matching).
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id     = get_the_ID();
$author_name = get_the_title();
$institution = function_exists( 'get_field' ) ? get_field( 'institution', $post_id ) : '';
$email       = function_exists( 'get_field' ) ? get_field( 'email', $post_id ) : '';
$bio         = function_exists( 'get_field' ) ? get_field( 'author_bio', $post_id ) : '';
$photo       = function_exists( 'get_field' ) ? get_field( 'profile_picture', $post_id ) : '';
$photo_url   = is_array( $photo ) && ! empty( $photo['sizes']['medium_large'] ) ? $photo['sizes']['medium_large'] : ( is_array( $photo ) ? ( $photo['url'] ?? '' ) : '' );
$photo_alt   = is_array( $photo ) && ! empty( $photo['alt'] ) ? $photo['alt'] : $author_name;

$author_articles = unilaglaw_get_articles_by_author( $post_id );
$article_count   = count( $author_articles );
?>

<!-- =================== CONTRIBUTOR PAGEHEAD =================== -->
<section class="pagehead">
  <div class="wrap" style="display:grid;grid-template-columns:1fr 1.6fr;gap:64px;align-items:start;">
    <div>
      <?php if ( $photo_url ) : ?>
        <div class="imgslot" style="aspect-ratio:1/1;border-radius:50%;overflow:hidden;">
          <img src="<?php echo esc_url( $photo_url ); ?>" alt="<?php echo esc_attr( $photo_alt ); ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
        </div>
      <?php endif; ?>
    </div>
    <div>
      <div class="eyebrow" style="margin-bottom:24px;">
        <span class="dot"></span>
        <?php echo esc_html( sprintf( _n( 'Contributor · %d article', 'Contributor · %d articles', $article_count, 'unilaglaw' ), $article_count ) ); ?>
      </div>
      <h1><?php echo esc_html( $author_name ); ?></h1>
      <?php if ( $institution ) : ?>
        <p style="font-family:var(--mono);font-size:12px;letter-spacing:.16em;text-transform:uppercase;color:var(--ink-4);margin:14px 0 0;">
          <?php echo esc_html( $institution ); ?>
        </p>
      <?php endif; ?>
      <?php if ( $bio ) : ?>
        <p class="lead" style="margin-top:24px;max-width:65ch;"><?php echo esc_html( $bio ); ?></p>
      <?php endif; ?>
      <?php if ( $email ) : ?>
        <p style="margin-top:20px;">
          <a class="read-more" href="<?php echo esc_url( 'mailto:' . antispambot( sanitize_email( $email ) ) ); ?>">
            <?php esc_html_e( 'Contact →', 'unilaglaw' ); ?>
          </a>
        </p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- =================== ARTICLES BY THIS AUTHOR =================== -->
<section id="articles" style="padding:72px 0 88px;">
  <div class="wrap">
    <div class="section-label" style="margin-bottom:36px;">
      <span class="num">01</span>
      <span><?php esc_html_e( 'Published articles', 'unilaglaw' ); ?></span>
    </div>

    <?php if ( $author_articles ) : ?>
      <div class="toc" style="border-top:0;">
        <?php foreach ( $author_articles as $i => $article ) :
          $a_relationships = unilaglaw_get_article_relationships( $article->ID );
          $a_issue    = $a_relationships['issue'];
          $a_volume   = $a_relationships['volume'];
          $a_cat      = unilaglaw_get_article_type( $article->ID );
          $a_label    = $a_cat ?: __( 'Article', 'unilaglaw' );
          $a_citation = function_exists( 'get_field' ) ? get_field( 'citation', $article->ID ) : '';

          $a_context = array();
          if ( $a_volume ) $a_context[] = sprintf( __( 'Vol. %s', 'unilaglaw' ), get_the_title( $a_volume ) );
          if ( $a_issue )  $a_context[] = sprintf( __( 'Iss. %s', 'unilaglaw' ), get_the_title( $a_issue ) );
        ?>
          <a class="toc-row" href="<?php echo esc_url( get_permalink( $article ) ); ?>">
            <div class="toc-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></div>
            <div>
              <div class="toc-cat"><?php echo esc_html( $a_label ); ?></div>
              <div class="toc-title"><?php echo wp_kses_post( get_the_title( $article ) ); ?></div>
            </div>
            <div class="toc-author">
              <?php echo $a_context ? esc_html( implode( ' · ', $a_context ) ) : esc_html( get_the_date( 'F j, Y', $article ) ); ?>
            </div>
            <div class="toc-meta"><?php echo $a_citation ? esc_html( wp_trim_words( $a_citation, 12, '&hellip;' ) ) : ''; ?></div>
            <div class="toc-meta"><?php esc_html_e( 'Read', 'unilaglaw' ); ?> &rarr;<span class="arrow"></span></div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <p style="color:var(--ink-4);font-family:var(--serif);font-size:19px;">
        <?php esc_html_e( 'No published articles are attributed to this contributor yet.', 'unilaglaw' ); ?>
      </p>
    <?php endif; ?>
  </div>
</section>
