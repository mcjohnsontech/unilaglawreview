<?php
/**
 * Archive template for the article custom post type.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$volumes_url = get_post_type_archive_link( 'volume' ) ?: home_url( '/volumes/' );
$article_ids = wp_list_pluck( $GLOBALS['wp_query']->posts, 'ID' );
unilaglaw_prime_related_post_caches( $article_ids, array( 'issue', 'volume', 'authors' ) );
?>

<section class="pagehead">
  <div class="wrap" style="display:grid;grid-template-columns:1.4fr 1fr;gap:56px;align-items:end;">
    <div>
      <div class="eyebrow" style="margin-bottom:22px;"><span class="dot"></span><?php esc_html_e( 'Article archive', 'unilaglaw' ); ?></div>
      <h1><?php post_type_archive_title(); ?></h1>
      <?php if ( function_exists( 'the_archive_description' ) ) : ?>
        <div class="lead" style="margin-top:22px;max-width:60ch;"><?php the_archive_description(); ?></div>
      <?php endif; ?>
    </div>
    <div>
      <a class="read-more" href="<?php echo esc_url( $volumes_url ); ?>"><?php esc_html_e( '← Browse by volume →', 'unilaglaw' ); ?></a>
    </div>
  </div>
</section>

<main id="site-content" role="main" style="padding:64px 0 88px;">
  <div class="wrap">
    <?php if ( have_posts() ) : ?>
      <div class="toc" style="border-top:0;">
        <?php $i = 0; while ( have_posts() ) : the_post(); $i++;
          $a_authors = unilaglaw_get_article_authors( get_the_ID() );
          $a_author1 = ! empty( $a_authors ) ? $a_authors[0] : null;
          $a_affil   = ( $a_author1 && function_exists( 'get_field' ) ) ? get_field( 'institution', $a_author1->ID ) : '';
          $a_cat     = unilaglaw_get_article_type( get_the_ID() );
          $a_label   = $a_cat ?: __( 'Article', 'unilaglaw' );
          $a_citation= function_exists( 'get_field' ) ? get_field( 'citation', get_the_ID() ) : '';
        ?>
          <a class="toc-row" href="<?php the_permalink(); ?>">
            <div class="toc-num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></div>
            <div>
              <div class="toc-cat"><?php echo esc_html( $a_label ); ?></div>
              <div class="toc-title"><?php the_title(); ?></div>
            </div>
            <div class="toc-author">
              <?php if ( $a_author1 ) :
                echo esc_html( get_the_title( $a_author1 ) );
                if ( $a_affil ) : ?><small><?php echo esc_html( $a_affil ); ?></small><?php endif;
              else : esc_html_e( 'Editorial Board', 'unilaglaw' ); endif; ?>
            </div>
            <div class="toc-meta"><?php echo $a_citation ? esc_html( $a_citation ) : ''; ?></div>
            <div class="toc-meta"><?php esc_html_e( 'Read', 'unilaglaw' ); ?> &rarr;<span class="arrow"></span></div>
          </a>
        <?php endwhile; ?>
      </div>

      <?php the_posts_pagination( array(
        'mid_size'  => 1,
        'prev_text' => esc_html__( 'Previous', 'unilaglaw' ),
        'next_text' => esc_html__( 'Next', 'unilaglaw' ),
      ) ); ?>

    <?php else : ?>
      <p style="color:var(--ink-4);font-family:var(--serif);font-size:19px;"><?php esc_html_e( 'No articles published yet.', 'unilaglaw' ); ?></p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
