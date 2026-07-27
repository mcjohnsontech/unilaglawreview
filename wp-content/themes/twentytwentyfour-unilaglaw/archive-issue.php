<?php
/**
 * Archive template for the issue custom post type.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$volumes_url = get_post_type_archive_link( 'volume' ) ?: home_url( '/volumes/' );
$issue_ids   = wp_list_pluck( $GLOBALS['wp_query']->posts, 'ID' );
$article_counts = unilaglaw_get_article_counts_by_issue( $issue_ids );
unilaglaw_prime_related_post_caches( $issue_ids, array( 'related_volume' ) );
?>

<section class="pagehead">
  <div class="wrap" style="display:grid;grid-template-columns:1.4fr 1fr;gap:56px;align-items:end;">
    <div>
      <div class="eyebrow" style="margin-bottom:22px;"><span class="dot"></span><?php esc_html_e( 'Issue archive', 'unilaglaw' ); ?></div>
      <h1><?php post_type_archive_title(); ?></h1>
      <?php if ( function_exists( 'the_archive_description' ) ) : ?>
        <div class="lead" style="margin-top:22px;max-width:60ch;"><?php the_archive_description(); ?></div>
      <?php endif; ?>
    </div>
    <div>
      <a class="read-more" href="<?php echo esc_url( $volumes_url ); ?>"><?php esc_html_e( 'Browse by volume →', 'unilaglaw' ); ?></a>
    </div>
  </div>
</section>

<main id="site-content" role="main" style="padding:64px 0 88px;">
  <div class="wrap">
    <?php if ( have_posts() ) : ?>
      <div style="display:grid;gap:1.5rem;">
        <?php while ( have_posts() ) : the_post();
          $vol     = unilaglaw_get_acf_post_object( 'related_volume', get_the_ID() );
          $art_cnt = $article_counts[ get_the_ID() ] ?? 0;
        ?>
          <a href="<?php the_permalink(); ?>" style="display:grid;grid-template-columns:1fr auto;gap:32px;align-items:center;padding:24px 28px;background:var(--card);border:1px solid var(--rule);text-decoration:none;color:inherit;">
            <div>
              <?php if ( $vol ) : ?>
                <div style="font-family:var(--mono);font-size:11px;letter-spacing:.18em;text-transform:uppercase;color:var(--accent);margin-bottom:8px;"><?php echo esc_html( unilaglaw_format_journal_label( get_the_title( $vol ), 'volume', 'short' ) ); ?></div>
              <?php endif; ?>
              <h2 style="font-family:var(--serif);font-size:24px;font-weight:500;margin:0 0 6px;line-height:1.2;"><?php the_title(); ?></h2>
              <p style="font-family:var(--mono);font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:var(--ink-4);margin:0;">
                <?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
                <?php if ( $art_cnt ) : ?> &middot; <?php printf( esc_html( _n( '%d article', '%d articles', $art_cnt, 'unilaglaw' ) ), $art_cnt ); endif; ?>
              </p>
            </div>
            <span class="read-more"><?php esc_html_e( 'View →', 'unilaglaw' ); ?></span>
          </a>
        <?php endwhile; ?>
      </div>

      <?php the_posts_pagination( array(
        'mid_size'  => 1,
        'prev_text' => esc_html__( 'Previous', 'unilaglaw' ),
        'next_text' => esc_html__( 'Next', 'unilaglaw' ),
      ) ); ?>

    <?php else : ?>
      <p style="color:var(--ink-4);font-family:var(--serif);font-size:19px;"><?php esc_html_e( 'No issues published yet.', 'unilaglaw' ); ?></p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
