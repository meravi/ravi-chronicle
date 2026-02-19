<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package Ravi_Chronicle
 */

get_header();
?>

<main id="primary" class="site-main">
	<section class="error-404 not-found">
		<header class="page-header">
			<h1 class="page-title"><?php esc_html_e( 'Page not found', 'ravi-chronicle' ); ?></h1>
		</header>

		<div class="page-content">
			<p><?php esc_html_e( 'It looks like nothing was found here. Try a search or visit the homepage.', 'ravi-chronicle' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	</section>
</main>

<?php
get_sidebar();
get_footer();
