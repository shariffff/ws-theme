<?php
/**
 * Ws-theme Theme functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package ws-theme
 */

add_action( 'wp_enqueue_scripts', 'ws_theme_parent_theme_enqueue_styles' );

/**
 * Enqueue scripts and styles.
 */
function ws_theme_parent_theme_enqueue_styles() {
	wp_enqueue_style( 'twentig-one-style', get_template_directory_uri() . '/style.css', array(), '0.1.0' );
	wp_enqueue_style(
		'ws-theme-style',
		get_stylesheet_directory_uri() . '/style.css',
		array( 'twentig-one-style' ),
		'0.1.0'
	);
}
