<?php
/**
 * Template part for archive volume items.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = get_the_ID();
$volume_issues = unilaglaw_get_volume_issues( $post_id );
$issue_count = count( $volume_issues );
$excerpt = get_the_excerpt();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'archive-entry archive-volume-entry' ); ?>>
	<header class="archive-item-header">
		<h2 class="archive-item-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<p class="archive-item-meta">
			<span class="archive-item-context">
				<?php printf( esc_html( _n( '%s Issue', '%s Issues', $issue_count, 'unilaglaw' ) ), esc_html( number_format_i18n( $issue_count ) ) ); ?>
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

	<a class="archive-item-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View volume', 'unilaglaw' ); ?></a>
</article>
