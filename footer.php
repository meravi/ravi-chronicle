<?php
/**
 * The template for displaying the footer.
 *
 * @package Ravi_Chronicle
 */
?>
	</div><!-- #content -->

	<footer id="colophon" class="site-footer" role="contentinfo">
		<?php
		if ( has_nav_menu( 'menu-2' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'menu-2',
					'menu_id'        => 'footer-menu',
					'container'      => false,
				)
			);
		}
		?>

		<div class="site-info">
			<span><?php esc_html_e( 'Proudly powered by WordPress', 'ravi-chronicle' ); ?></span>
			<span><?php esc_html_e( 'Theme: Ravi Chronicle by Developer Ravi.', 'ravi-chronicle' ); ?></span>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
