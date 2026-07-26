<?php
/**
 * Template part for issue listing page.
 *
 * @package unilaglaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$issues_by_volume = unilaglaw_get_issues_grouped_by_volume();
?>

<article <?php post_class( 'entry page-entry page-issues-entry' ); ?> id="post-<?php the_ID(); ?>">
	<header class="page-issues-header">
		<h1 class="page-title"><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?>
			<div class="page-description"><?php echo wp_kses_post( get_the_excerpt() ); ?></div>
		<?php endif; ?>
	</header>

	<div class="page-issues-body">
		<?php if ( $issues_by_volume ) : ?>
			<?php foreach ( $issues_by_volume as $group ) : ?>
				<section class="issue-group">
					<header class="issue-group-header">
						<?php if ( $group['volume'] ) : ?>
							<h2 class="issue-group-title">
								<a href="<?php echo esc_url( get_permalink( $group['volume'] ) ); ?>">
									<?php echo esc_html( get_the_title( $group['volume'] ) ); ?>
								</a>
							</h2>
						<?php else : ?>
							<h2 class="issue-group-title"><?php esc_html_e( 'Unassigned issues', 'unilaglaw' ); ?></h2>
						<?php endif; ?>
					</header>

					<ul class="issue-group-list">
						<?php foreach ( $group['issues'] as $issue ) : ?>
							<li class="issue-group-item">
								<a class="issue-group-link" href="<?php echo esc_url( get_permalink( $issue ) ); ?>">
									<span class="issue-group-name"><?php echo esc_html( get_the_title( $issue ) ); ?></span>
									<span class="issue-group-date"><?php echo esc_html( get_the_date( 'F j, Y', $issue ) ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endforeach; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No issues are published yet.', 'unilaglaw' ); ?></p>
		<?php endif; ?>
	</div>
</article>
