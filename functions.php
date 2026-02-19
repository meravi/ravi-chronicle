<?php
/**
 * Ravi Chronicle functions and definitions.
 *
 * @package Ravi_Chronicle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'ravi_chronicle_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for WordPress features.
	 */
	function ravi_chronicle_setup() {
		load_theme_textdomain( 'ravi-chronicle', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );

		register_nav_menus(
			array(
				'menu-1' => esc_html__( 'Primary Menu', 'ravi-chronicle' ),
				'menu-2' => esc_html__( 'Footer Menu', 'ravi-chronicle' ),
			)
		);

		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		add_theme_support(
			'custom-logo',
			array(
				'height'      => 120,
				'width'       => 120,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		add_theme_support(
			'custom-background',
			array(
				'default-color' => 'f8f5ef',
				'default-image' => '',
			)
		);

		add_theme_support(
			'custom-header',
			array(
				'default-image' => '',
				'width'         => 1600,
				'height'        => 420,
				'flex-height'   => true,
				'flex-width'    => true,
				'header-text'   => false,
			)
		);

		add_theme_support( 'customize-selective-refresh-widgets' );

		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'custom-line-height' );
		add_theme_support( 'custom-units' );
		add_theme_support( 'custom-spacing' );

		add_editor_style( 'assets/css/editor-style.css' );
	}
endif;
add_action( 'after_setup_theme', 'ravi_chronicle_setup' );

/**
 * Registers optional block styles and patterns.
 */
function ravi_chronicle_register_block_features() {
	if ( function_exists( 'register_block_style' ) ) {
		register_block_style(
			'core/group',
			array(
				'name'         => 'ravi-chronicle-framed',
				'label'        => __( 'Ravi Framed', 'ravi-chronicle' ),
				'inline_style' => '.is-style-ravi-chronicle-framed{border:1px solid #d8cec1;border-radius:10px;padding:1rem;background:#ffffff;}',
			)
		);
	}

	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'ravi-chronicle',
			array(
				'label' => __( 'Ravi Chronicle', 'ravi-chronicle' ),
			)
		);
	}

	if ( function_exists( 'register_block_pattern' ) ) {
		register_block_pattern(
			'ravi-chronicle/intro-panel',
			array(
				'title'       => __( 'Intro Panel', 'ravi-chronicle' ),
				'description' => __( 'A simple introductory content panel.', 'ravi-chronicle' ),
				'categories'  => array( 'ravi-chronicle' ),
				'content'     => '<!-- wp:group {"className":"is-style-ravi-chronicle-framed"} --><div class="wp-block-group is-style-ravi-chronicle-framed"><!-- wp:heading --><h2>' . esc_html__( 'Share your story clearly', 'ravi-chronicle' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Use this section to introduce your content with a strong title and short description.', 'ravi-chronicle' ) . '</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
			)
		);
	}
}
add_action( 'init', 'ravi_chronicle_register_block_features' );

/**
 * Sets the content width.
 */
function ravi_chronicle_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'ravi_chronicle_content_width', 760 );
}
add_action( 'after_setup_theme', 'ravi_chronicle_content_width', 0 );

/**
 * Registers widget areas.
 */
function ravi_chronicle_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'ravi-chronicle' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'ravi-chronicle' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'ravi_chronicle_widgets_init' );

/**
 * Enqueues scripts and styles.
 */
function ravi_chronicle_scripts() {
	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'ravi-chronicle-style', get_stylesheet_uri(), array(), $theme_version );
	wp_style_add_data( 'ravi-chronicle-style', 'rtl', 'replace' );

	wp_enqueue_script(
		'ravi-chronicle-navigation',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		$theme_version,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ravi_chronicle_scripts' );

/**
 * Adds a pingback url auto-discovery header for singularly identifiable articles.
 */
function ravi_chronicle_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'ravi_chronicle_pingback_header' );

/**
 * Fallback callback for the primary menu.
 */
function ravi_chronicle_fallback_menu() {
	echo '<ul id="primary-menu" class="menu">';
	wp_list_pages(
		array(
			'title_li' => '',
		)
	);
	echo '</ul>';
}

require get_template_directory() . '/inc/template-tags.php';
