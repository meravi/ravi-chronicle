<?php
/**
 * The template for displaying archive pages.
 *
 * @package Ravi_Chronicle
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php if ( have_posts() ) : ?>

		<header class="page-header">
			<?php
			the_archive_title( '<h1 class="page-title">', '</h1>' );
			the_archive_description( '<div class="archive-description">', '</div>' );
			?>
		</header>

		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content', get_post_type() );
		endwhile;

		the_posts_navigation(
			array(
				'prev_text' => esc_html__( 'Older posts', 'ravi-chronicle' ),
				'next_text' => esc_html__( 'Newer posts', 'ravi-chronicle' ),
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
