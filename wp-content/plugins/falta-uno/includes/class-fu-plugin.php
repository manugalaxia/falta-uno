<?php
/**
 * Clase principal del plugin Falta Uno.
 *
 * Bootstrap del plugin. Por ahora registra los CPTs `canchas` y `reservas` vacíos
 * (sin meta boxes ni tabla custom). Los meta boxes (Día 3) y la tabla
 * `wp_falta_uno_slots` (Día 4) llegan en releases siguientes.
 *
 * @package FaltaUno
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class FU_Plugin {

	/**
	 * Instancia singleton.
	 *
	 * @var FU_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Devuelve la única instancia del plugin.
	 *
	 * @return FU_Plugin
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor privado. Engancha los hooks de WordPress.
	 */
	private function __construct() {
		add_action( 'init', array( $this, 'registrar_cpts' ) );
	}

	/**
	 * Registra los Custom Post Types del proyecto.
	 *
	 * - `canchas`: público, con archive en /canchas/, para el frontend.
	 * - `reservas`: uso interno (admin), sin archive público.
	 */
	public function registrar_cpts() {

		// CPT canchas — visible en frontend.
		register_post_type(
			'canchas',
			array(
				'labels'        => array(
					'name'               => 'Canchas',
					'singular_name'      => 'Cancha',
					'add_new'            => 'Agregar nueva',
					'add_new_item'       => 'Agregar nueva cancha',
					'edit_item'          => 'Editar cancha',
					'new_item'           => 'Nueva cancha',
					'view_item'          => 'Ver cancha',
					'view_items'         => 'Ver canchas',
					'search_items'       => 'Buscar canchas',
					'not_found'          => 'No se encontraron canchas',
					'not_found_in_trash' => 'No hay canchas en la papelera',
					'menu_name'          => 'Canchas',
				),
				'public'        => true,
				'has_archive'   => true,
				'menu_position' => 5,
				'menu_icon'     => 'dashicons-location-alt',
				'supports'      => array( 'title', 'editor', 'thumbnail' ),
				'rewrite'       => array( 'slug' => 'canchas' ),
				'show_in_rest'  => true,
			)
		);

		// CPT reservas — uso interno, sin frontend.
		register_post_type(
			'reservas',
			array(
				'labels'        => array(
					'name'               => 'Reservas',
					'singular_name'      => 'Reserva',
					'add_new'            => 'Agregar nueva',
					'add_new_item'       => 'Agregar nueva reserva',
					'edit_item'          => 'Editar reserva',
					'new_item'           => 'Nueva reserva',
					'view_item'          => 'Ver reserva',
					'search_items'       => 'Buscar reservas',
					'not_found'          => 'No se encontraron reservas',
					'not_found_in_trash' => 'No hay reservas en la papelera',
					'menu_name'          => 'Reservas',
				),
				'public'        => false,
				'show_ui'       => true,
				'show_in_menu'  => true,
				'menu_position' => 6,
				'menu_icon'     => 'dashicons-calendar-alt',
				'supports'      => array( 'title' ),
			)
		);
	}

	/**
	 * Callback de activación del plugin.
	 *
	 * Registra los CPTs antes de flushear las rewrite rules para que el slug
	 * `/canchas/` quede disponible inmediatamente.
	 */
	public static function activar() {
		$instance = self::get_instance();
		$instance->registrar_cpts();
		flush_rewrite_rules();
	}

	/**
	 * Callback de desactivación del plugin.
	 */
	public static function desactivar() {
		flush_rewrite_rules();
	}
}
