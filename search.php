<?php
/**
 * The template for displaying search results pages.
 *
 * @package Ravi_Chronicle
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php if ( have_posts() ) : ?>

		<header class="page-header">
			<h1 class="page-title">
				<?php
				printf(
					/* translators: %s: Search query. */
					esc_html__( 'Search results for: %s', 'ravi-chronicle' ),
					'<span>' . esc_html( get_search_query() ) . '</span>'
				);
				?>
			</h1>
		</header>

		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content', 'search' );
		endwhile;

		the_posts_navigation(
			array(
				'prev_text' => esc_html__( 'Older results', 'ravi-chronicle' ),
				'next_text' => esc_html__( 'Newer results', 'ravi-chronicle' ),
			)
		);
		?>

	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</main>

<?php
get_sidebar();
get_footer();
