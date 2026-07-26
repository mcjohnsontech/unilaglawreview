<?php
/**
 * Template part for archive issue items.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = get_the_ID();
$volume = unilaglaw_get_acf_post_object( 'related_volume', $post_id );
$issue_articles = unilaglaw_get_issue_articles( $post_id );
$article_count = count( $issue_articles );
$publication_date = get_the_date( 'F j, Y', $post_id );
$excerpt = get_the_excerpt();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'archive-entry archive-issue-entry' ); ?>>
	<header class="archive-item-header">
		<h2 class="archive-item-title">
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( unilaglaw_format_journal_label( get_the_title(), 'issue' ) ); ?></a>
		</h2>

		<p class="archive-item-meta">
			<?php if ( $volume ) : ?>
				<span class="archive-item-context">
					<?php echo wp_kses_post( unilaglaw_get_journal_post_link( $volume, 'volume', 'short' ) ); ?>
				</span>
			<?php endif; ?>
			<span class="archive-item-context">
				<?php echo esc_html( $publication_date ); ?>
			</span>
			<span class="archive-item-context">
				<?php printf( esc_html( _n( '%s article', '%s articles', $article_count, 'unilaglaw' ) ), esc_html( number_format_i18n( $article_count ) ) ); ?>
			</span>
		</p>
	</header>

	<div class="archive-item-body">
		<?php if ( $excerpt ) : ?>
			<div class="archive-item-excerpt">
				<?php echo wp_kses_post( wpautop( $excerpt ) ); ?>
			</div>
		<?php endif; ?>
	</div>

	<a class="archive-item-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View issue', 'unilaglaw' ); ?></a>
</article>
