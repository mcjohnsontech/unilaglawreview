<?php
/**
 * Template part for archive article items.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = get_the_ID();
$relationships = unilaglaw_get_article_relationships( $post_id );
$volume = $relationships['volume'];
$issue = $relationships['issue'];
$authors = unilaglaw_get_article_authors( $post_id );
$citation = get_field( 'citation', $post_id );
$excerpt = get_the_excerpt();
$missing_relationships = array();
if ( ! $issue ) {
	$missing_relationships[] = __( 'Issue', 'unilaglaw' );
}
if ( ! $volume ) {
	$missing_relationships[] = __( 'Volume', 'unilaglaw' );
}
if ( ! $relationships['author'] ) {
	$missing_relationships[] = __( 'Author', 'unilaglaw' );
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'archive-entry archive-article-entry' ); ?>>
	<header class="archive-item-header">
		<h2 class="archive-item-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<p class="archive-item-meta">
			<?php if ( $volume ) : ?>
				<span class="archive-item-context">
					<?php esc_html_e( 'Volume', 'unilaglaw' ); ?> <?php echo wp_kses_post( unilaglaw_get_related_post_link( $volume ) ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $issue ) : ?>
				<span class="archive-item-context">
					<?php esc_html_e( 'Issue', 'unilaglaw' ); ?> <?php echo wp_kses_post( unilaglaw_get_related_post_link( $issue ) ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $authors ) : ?>
				<span class="archive-item-authors"><?php echo wp_kses_post( unilaglaw_get_article_author_list( $authors ) ); ?></span>
			<?php endif; ?>

			<?php if ( $missing_relationships ) : ?>
				<span class="archive-item-context">
					<?php
					printf(
						esc_html__( 'Details pending: %s', 'unilaglaw' ),
						esc_html( implode( ', ', $missing_relationships ) )
					);
					?>
				</span>
			<?php endif; ?>
		</p>
	</header>

	<div class="archive-item-body">
		<?php if ( $citation ) : ?>
			<p class="archive-item-citation"><?php echo esc_html( $citation ); ?></p>
		<?php endif; ?>

		<?php if ( $excerpt ) : ?>
			<div class="archive-item-excerpt">
				<?php echo wp_kses_post( wpautop( $excerpt ) ); ?>
			</div>
		<?php endif; ?>
	</div>

	<a class="archive-item-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read full article', 'unilaglaw' ); ?></a>
</article>
