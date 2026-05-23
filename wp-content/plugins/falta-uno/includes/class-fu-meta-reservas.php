<?php
/**
 * Meta box nativa del CPT `reservas`.
 *
 * Registra los meta fields definidos en `00-MAESTRO.md §2.2` con prefijo `fu_`.
 * Los campos `fu_reserva_mp_*` no se editan a mano — se llenan vía webhook de
 * MercadoPago (Día 9+), por eso quedan fuera del meta box.
 *
 * @package FaltaUno
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class FU_Meta_Reservas {

	const NONCE_ACTION = 'fu_guardar_meta_reservas';
	const NONCE_NAME   = 'fu_meta_reservas_nonce';

	/**
	 * Estados posibles de una reserva.
	 *
	 * @return array<string,string>
	 */
	public static function estados() {
		return array(
			'pendiente'   => 'Pendiente',
			'confirmado'  => 'Confirmada',
			'cancelado'   => 'Cancelada',
			'reembolsado' => 'Reembolsada',
		);
	}

	/**
	 * Engancha los hooks.
	 */
	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'registrar' ) );
		add_action( 'save_post_reservas', array( __CLASS__, 'guardar' ), 10, 2 );
	}

	/**
	 * Registra el meta box.
	 */
	public static function registrar() {
		add_meta_box(
			'fu_meta_reservas',
			'Datos de la reserva',
			array( __CLASS__, 'render' ),
			'reservas',
			'normal',
			'high'
		);
	}

	/**
	 * Renderiza el meta box.
	 *
	 * @param WP_Post $post Post actual.
	 */
	public static function render( $post ) {

		wp_nonce_field( self::NONCE_ACTION, self::NONCE_NAME );

		$cancha_id   = (int) get_post_meta( $post->ID, 'fu_reserva_cancha_id', true );
		$jugador_id  = (int) get_post_meta( $post->ID, 'fu_reserva_jugador_id', true );
		$fecha       = get_post_meta( $post->ID, 'fu_reserva_fecha', true );
		$hora_inicio = get_post_meta( $post->ID, 'fu_reserva_hora_inicio', true );
		$hora_fin    = get_post_meta( $post->ID, 'fu_reserva_hora_fin', true );
		$monto       = get_post_meta( $post->ID, 'fu_reserva_monto', true );
		$estado      = get_post_meta( $post->ID, 'fu_reserva_estado', true );
		$estado      = $estado ? $estado : 'pendiente';

		// Listado de canchas publicadas (solo para el select).
		$canchas = get_posts(
			array(
				'post_type'      => 'canchas',
				'post_status'    => array( 'publish', 'draft' ),
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);

		?>
		<style>
			.fu-meta-grid { display:grid; grid-template-columns: 200px 1fr; gap:12px 16px; align-items:center; }
			.fu-meta-grid label { font-weight:600; }
			.fu-meta-grid input,
			.fu-meta-grid select { width:100%; max-width:420px; }
			.fu-meta-grid .fu-help { color:#646970; font-size:12px; font-weight:normal; }
		</style>

		<div class="fu-meta-grid">

			<label for="fu_reserva_cancha_id">Cancha</label>
			<select id="fu_reserva_cancha_id" name="fu_reserva_cancha_id">
				<option value="">— Elegir cancha —</option>
				<?php foreach ( $canchas as $cancha ) : ?>
					<option value="<?php echo esc_attr( $cancha->ID ); ?>" <?php selected( $cancha_id, $cancha->ID ); ?>>
						<?php echo esc_html( $cancha->post_title ); ?>
					</option>
				<?php endforeach; ?>
			</select>

			<label for="fu_reserva_jugador_id">Jugador</label>
			<?php
			wp_dropdown_users(
				array(
					'id'               => 'fu_reserva_jugador_id',
					'name'             => 'fu_reserva_jugador_id',
					'selected'         => $jugador_id,
					'show_option_none' => '— Sin asignar —',
					'role__in'         => array( FU_Roles::ROL_JUGADOR, 'administrator' ),
				)
			);
			?>

			<label for="fu_reserva_fecha">Fecha</label>
			<input type="date" id="fu_reserva_fecha" name="fu_reserva_fecha"
				value="<?php echo esc_attr( $fecha ); ?>">

			<label for="fu_reserva_hora_inicio">Hora inicio <span class="fu-help">(HH:MM)</span></label>
			<input type="time" id="fu_reserva_hora_inicio" name="fu_reserva_hora_inicio"
				value="<?php echo esc_attr( $hora_inicio ); ?>">

			<label for="fu_reserva_hora_fin">Hora fin <span class="fu-help">(HH:MM)</span></label>
			<input type="time" id="fu_reserva_hora_fin" name="fu_reserva_hora_fin"
				value="<?php echo esc_attr( $hora_fin ); ?>">

			<label for="fu_reserva_monto">Monto total (ARS)</label>
			<input type="number" step="100" min="0" id="fu_reserva_monto" name="fu_reserva_monto"
				value="<?php echo esc_attr( $monto ); ?>" placeholder="15000">

			<label for="fu_reserva_estado">Estado</label>
			<select id="fu_reserva_estado" name="fu_reserva_estado">
				<?php foreach ( self::estados() as $slug => $label ) : ?>
					<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $estado, $slug ); ?>>
						<?php echo esc_html( $label ); ?>
					</option>
				<?php endforeach; ?>
			</select>

		</div>

		<p class="description" style="margin-top:12px;">
			Los IDs de MercadoPago (<code>fu_reserva_mp_preference_id</code>, <code>fu_reserva_mp_payment_id</code>)
			se completan automáticamente cuando llega el webhook de pago (Día 9+).
		</p>
		<?php
	}

	/**
	 * Guarda los metas. Valida nonce, permisos, autosave.
	 *
	 * @param int     $post_id ID del post.
	 * @param WP_Post $post    Objeto del post.
	 */
	public static function guardar( $post_id, $post ) {

		if ( ! isset( $_POST[ self::NONCE_NAME ] ) ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE_NAME ] ) ), self::NONCE_ACTION ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Cancha — post existente del CPT canchas.
		$cancha_raw = isset( $_POST['fu_reserva_cancha_id'] ) ? absint( $_POST['fu_reserva_cancha_id'] ) : 0;
		if ( $cancha_raw && 'canchas' === get_post_type( $cancha_raw ) ) {
			update_post_meta( $post_id, 'fu_reserva_cancha_id', $cancha_raw );
		} else {
			delete_post_meta( $post_id, 'fu_reserva_cancha_id' );
		}

		// Jugador — usuario existente.
		$jugador_raw = isset( $_POST['fu_reserva_jugador_id'] ) ? absint( $_POST['fu_reserva_jugador_id'] ) : 0;
		if ( $jugador_raw && get_userdata( $jugador_raw ) ) {
			update_post_meta( $post_id, 'fu_reserva_jugador_id', $jugador_raw );
		} else {
			delete_post_meta( $post_id, 'fu_reserva_jugador_id' );
		}

		// Fecha — YYYY-MM-DD.
		$fecha_raw = isset( $_POST['fu_reserva_fecha'] ) ? sanitize_text_field( wp_unslash( $_POST['fu_reserva_fecha'] ) ) : '';
		if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $fecha_raw ) ) {
			update_post_meta( $post_id, 'fu_reserva_fecha', $fecha_raw );
		} else {
			delete_post_meta( $post_id, 'fu_reserva_fecha' );
		}

		// Horas — HH:MM.
		foreach ( array( 'fu_reserva_hora_inicio', 'fu_reserva_hora_fin' ) as $clave ) {
			$valor = isset( $_POST[ $clave ] ) ? sanitize_text_field( wp_unslash( $_POST[ $clave ] ) ) : '';
			if ( preg_match( '/^\d{2}:\d{2}$/', $valor ) ) {
				update_post_meta( $post_id, $clave, $valor );
			} else {
				delete_post_meta( $post_id, $clave );
			}
		}

		// Monto — entero >= 0.
		$monto_raw = isset( $_POST['fu_reserva_monto'] ) ? sanitize_text_field( wp_unslash( $_POST['fu_reserva_monto'] ) ) : '';
		if ( '' === $monto_raw ) {
			delete_post_meta( $post_id, 'fu_reserva_monto' );
		} else {
			update_post_meta( $post_id, 'fu_reserva_monto', max( 0, (int) $monto_raw ) );
		}

		// Estado — solo valores válidos.
		$estado_raw = isset( $_POST['fu_reserva_estado'] ) ? sanitize_text_field( wp_unslash( $_POST['fu_reserva_estado'] ) ) : '';
		if ( isset( self::estados()[ $estado_raw ] ) ) {
			update_post_meta( $post_id, 'fu_reserva_estado', $estado_raw );
		} else {
			update_post_meta( $post_id, 'fu_reserva_estado', 'pendiente' );
		}
	}
}
