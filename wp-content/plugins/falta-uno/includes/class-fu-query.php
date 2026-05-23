<?php
/**
 * Modificaciones de query del frontend.
 *
 * Por ahora solo enchufa el filtro `?tipo=` del archive de canchas a
 * `fu_cancha_tipo` vía `meta_query`. Las queries para FullCalendar y AJAX
 * llegan en Día 6 en su propia clase.
 *
 * @package FaltaUno
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class FU_Query {

	/**
	 * Engancha los hooks.
	 */
	public static function init() {
		add_action( 'pre_get_posts', array( __CLASS__, 'filtrar_archive_canchas' ) );
	}

	/**
	 * Filtra el archive de `canchas` por tipo (`?tipo=futbol5|futbol7|futbol11`).
	 *
	 * También filtra por `fu_cancha_activa = 1` para no mostrar canchas marcadas
	 * como ocultas. En admin se ven todas.
	 *
	 * @param WP_Query $query Query principal.
	 */
	public static function filtrar_archive_canchas( $query ) {

		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}

		if ( ! $query->is_post_type_archive( 'canchas' ) ) {
			return;
		}

		$meta_query = array( 'relation' => 'AND' );

		// Solo canchas marcadas como activas en el meta box.
		// Acepta "1" o ausencia del meta (canchas creadas antes del Día 3).
		$meta_query[] = array(
			'relation' => 'OR',
			array(
				'key'     => 'fu_cancha_activa',
				'value'   => '1',
				'compare' => '=',
			),
			array(
				'key'     => 'fu_cancha_activa',
				'compare' => 'NOT EXISTS',
			),
		);

		// Filtro por tipo.
		$tipo_validos = array( 'futbol5', 'futbol7', 'futbol11' );
		$tipo_raw     = isset( $_GET['tipo'] ) ? sanitize_text_field( wp_unslash( $_GET['tipo'] ) ) : '';

		if ( in_array( $tipo_raw, $tipo_validos, true ) ) {
			$meta_query[] = array(
				'key'     => 'fu_cancha_tipo',
				'value'   => $tipo_raw,
				'compare' => '=',
			);
		}

		$query->set( 'meta_query', $meta_query );
	}
}
