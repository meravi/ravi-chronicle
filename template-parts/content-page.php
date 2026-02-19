<?php
/**
 * Template part for displaying page content.
 *
 * @package Ravi_Chronicle
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
	</header>

	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'ravi-chronicle' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>

	<footer class="entry-footer">
		<?php
		edit_post_link(
			sprintf(
				/* translators: %s: Name of current post. */
				esc_html__( 'Edit %s', 'ravi-chronicle' ),
				'<span class="screen-reader-text">' . esc_html( get_the_title() ) . '</span>'
			),
			'<span class="edit-link">',
			'</span>'
		);
		?>
	</footer>
</article>
