<?php
/**
 * Roles y capabilities de Falta Uno.
 *
 * Define los roles `jugador` y `dueno_cancha` con sus capabilities propias y
 * suma esas mismas capabilities al rol `administrator` para que los admins
 * puedan operar sin restricciones.
 *
 * Las decisiones están en `00-MAESTRO.md §2.4` y la convención de nombres en
 * español con prefijo `fu_` en `02-GUIAS-TECNICAS.md §5` (§22.6).
 *
 * @package FaltaUno
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class FU_Roles {

	/**
	 * Slug del rol jugador.
	 */
	const ROL_JUGADOR = 'jugador';

	/**
	 * Slug del rol dueño de cancha.
	 */
	const ROL_DUENO = 'dueno_cancha';

	/**
	 * Capabilities propias de Falta Uno.
	 *
	 * @return array<string,string>
	 */
	public static function capabilities() {
		return array(
			'fu_crear_reservas'             => 'Crear reservas en el frontend',
			'fu_gestionar_canchas_propias'  => 'Gestionar las canchas propias',
			'fu_ver_reservas_propias'       => 'Ver las reservas recibidas en sus canchas',
		);
	}

	/**
	 * Registra los roles y suma las capabilities al administrator.
	 *
	 * Se llama desde el hook de activación del plugin (`FU_Plugin::activar`).
	 * `add_role()` es idempotente: si el rol ya existe, retorna null sin error.
	 * Para forzar update de capabilities sobre un rol ya existente se hace
	 * un `remove_role()` + `add_role()`.
	 */
	public static function registrar() {

		// Rol jugador. Reservas de canchas en el frontend.
		remove_role( self::ROL_JUGADOR );
		add_role(
			self::ROL_JUGADOR,
			'Jugador',
			array(
				'read'              => true,
				'fu_crear_reservas' => true,
			)
		);

		// Rol dueño de cancha. Publica y administra sus canchas y reservas.
		remove_role( self::ROL_DUENO );
		add_role(
			self::ROL_DUENO,
			'Dueño de cancha',
			array(
				'read'                          => true,
				'fu_gestionar_canchas_propias'  => true,
				'fu_ver_reservas_propias'       => true,
			)
		);

		// Administrator hereda todas las capabilities custom.
		$admin = get_role( 'administrator' );
		if ( $admin ) {
			foreach ( array_keys( self::capabilities() ) as $cap ) {
				$admin->add_cap( $cap );
			}
		}
	}

	/**
	 * Limpieza opcional al desactivar el plugin.
	 *
	 * Por ahora no se borran los roles para no perder asignaciones de usuarios
	 * existentes. Si en algún momento se necesita un cleanup completo, llamar
	 * a este método desde `FU_Plugin::desactivar`.
	 */
	public static function limpiar() {
		remove_role( self::ROL_JUGADOR );
		remove_role( self::ROL_DUENO );

		$admin = get_role( 'administrator' );
		if ( $admin ) {
			foreach ( array_keys( self::capabilities() ) as $cap ) {
				$admin->remove_cap( $cap );
			}
		}
	}
}
