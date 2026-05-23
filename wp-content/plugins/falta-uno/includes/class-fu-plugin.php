<?php
/**
 * Clase principal del plugin Falta Uno.
 *
 * Bootstrap del plugin: registra los CPTs `canchas` y `reservas`, inicializa
 * los meta boxes nativos, conecta el filtro de archive por tipo, y en la
 * activación da de alta los roles `jugador` y `dueno_cancha`.
 *
 * Lo que queda para más adelante: tabla `wp_falta_uno_slots` con `dbDelta()`
 * (Día 4), FullCalendar + AJAX (Día 6), Google Maps + alta frontend (Día 7),
 * login/registro custom (Día 8), flujo de reserva (Día 9), MercadoPago (Día 9+).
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
	 * Constructor privado. Engancha los hooks de WordPress y delega en las
	 * sub-clases que se cargan desde el archivo principal del plugin.
	 */
	private function __construct() {
		add_action( 'init', array( $this, 'registrar_cpts' ) );

		// Meta boxes y queries.
		FU_Meta_Canchas::init();
		FU_Meta_Reservas::init();
		FU_Query::init();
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
	 * 1. Registra los CPTs (necesario antes de flushear rewrite rules).
	 * 2. Registra los roles `jugador` y `dueno_cancha` con sus capabilities y
	 *    suma las capabilities al administrator.
	 * 3. Flushea rewrite rules para que el slug `/canchas/` quede disponible
	 *    inmediatamente.
	 */
	public static function activar() {
		$instance = self::get_instance();
		$instance->registrar_cpts();
		FU_Roles::registrar();
		flush_rewrite_rules();
	}

	/**
	 * Callback de desactivación del plugin.
	 *
	 * No remueve los roles para no perder asignaciones de usuarios existentes.
	 * Si en algún momento se necesita un cleanup completo, llamar a
	 * `FU_Roles::limpiar()` desde acá.
	 */
	public static function desactivar() {
		flush_rewrite_rules();
	}
}
