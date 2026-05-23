<?php
/**
 * Funciones del tema Falta Uno.
 *
 * - Soportes WP (title-tag, post-thumbnails, html5, custom-logo).
 * - Encolado de Bootstrap 5 CDN + style.css local con cache-bust por filemtime.
 * - Registro de menús (principal + footer).
 * - Admin bar oculta en el frontend para todos los usuarios.
 *
 * @package FaltaUno
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Soportes del tema.
 */
function fu_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'principal' => 'Menú principal',
			'footer'    => 'Menú del footer',
		)
	);

	load_theme_textdomain( 'falta-uno', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'fu_theme_setup' );

/**
 * Encolado de estilos y scripts.
 *
 * Bootstrap 5 vía CDN (CSS + JS bundle con Popper) + Bootstrap Icons.
 * style.css del tema cargado al final para que el override del primario
 * verde sobrescriba a Bootstrap. Cache-bust con filemtime.
 */
function fu_theme_enqueue() {
	// Bootstrap 5 CSS.
	wp_enqueue_style(
		'bootstrap-css',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
		array(),
		'5.3.3'
	);

	// Bootstrap Icons (sirve para iconografía sin imágenes propias).
	wp_enqueue_style(
		'bootstrap-icons',
		'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
		array(),
		'1.11.3'
	);

	// Hoja del tema (override del primario verde). Va después de bootstrap-css.
	$style_path = get_stylesheet_directory() . '/style.css';
	wp_enqueue_style(
		'falta-uno-style',
		get_stylesheet_uri(),
		array( 'bootstrap-css' ),
		file_exists( $style_path ) ? filemtime( $style_path ) : false
	);

	// Bootstrap 5 JS bundle (incluye Popper).
	wp_enqueue_script(
		'bootstrap-js',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
		array(),
		'5.3.3',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'fu_theme_enqueue' );

/**
 * Oculta la admin bar de WP en el frontend para todos los usuarios.
 *
 * Decisión 2026-05-23 (Manu): el sitio público no muestra la barra negra
 * de WordPress ni para administradores. El acceso al panel se hace yendo
 * directamente a /wp-admin/. No afecta al backend.
 */
add_filter( 'show_admin_bar', '__return_false' );
