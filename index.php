<?php
/**
 * The main template file.
 *
 * @package Ravi_Chronicle
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php if ( have_posts() ) : ?>

		<?php if ( is_home() && ! is_front_page() ) : ?>
			<header>
				<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
			</header>
		<?php endif; ?>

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
