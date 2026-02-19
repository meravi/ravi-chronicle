<?php
/**
 * Template part for displaying a message that posts cannot be found.
 *
 * @package Ravi_Chronicle
 */
?>

<section class="no-results not-found">
	<header class="page-header">
		<h1 class="page-title"><?php esc_html_e( 'Nothing here yet', 'ravi-chronicle' ); ?></h1>
	</header>

	<div class="page-content">
		<?php
		if ( is_home() && current_user_can( 'publish_posts' ) ) {
			printf(
				'<p>' .
				/* translators: %s: Link to create a new post. */
				wp_kses(
					__( 'Ready to publish your first post? <a href="%s">Get started here</a>.', 'ravi-chronicle' ),
					array(
						'a' => array(
							'href' => array(),
						),
					)
				) .
				'</p>',
				esc_url( admin_url( 'post-new.php' ) )
			);
		} elseif ( is_search() ) {
			?>
			<p><?php esc_html_e( 'Sorry, no matches were found. Try a different keyword.', 'ravi-chronicle' ); ?></p>
			<?php
			get_search_form();
		} else {
			?>
			<p><?php esc_html_e( 'No content matched your request. Try searching again.', 'ravi-chronicle' ); ?></p>
			<?php
			get_search_form();
		}
		?>
	</div>
</section>
