<?php
/**
 * Meta box nativa del CPT `canchas`.
 *
 * Registra los meta fields definidos en `00-MAESTRO.md §2.2` con prefijo `fu_`.
 * Sin ACF — meta fields nativos según decisión `§22.4`.
 *
 * @package FaltaUno
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class FU_Meta_Canchas {

	/**
	 * Slug del nonce.
	 */
	const NONCE_ACTION = 'fu_guardar_meta_canchas';
	const NONCE_NAME   = 'fu_meta_canchas_nonce';

	/**
	 * Tipos de cancha disponibles.
	 *
	 * @return array<string,string>
	 */
	public static function tipos() {
		return array(
			'futbol5'  => 'Fútbol 5',
			'futbol7'  => 'Fútbol 7',
			'futbol11' => 'Fútbol 11',
		);
	}

	/**
	 * Engancha los hooks. Lo llama `FU_Plugin` en `__construct`.
	 */
	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'registrar' ) );
		add_action( 'save_post_canchas', array( __CLASS__, 'guardar' ), 10, 2 );
	}

	/**
	 * Registra el meta box principal.
	 */
	public static function registrar() {
		add_meta_box(
			'fu_meta_canchas',
			'Datos de la cancha',
			array( __CLASS__, 'render' ),
			'canchas',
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

		$direccion   = get_post_meta( $post->ID, 'fu_cancha_direccion', true );
		$lat         = get_post_meta( $post->ID, 'fu_cancha_lat', true );
		$lng         = get_post_meta( $post->ID, 'fu_cancha_lng', true );
		$tipo        = get_post_meta( $post->ID, 'fu_cancha_tipo', true );
		$precio_hora = get_post_meta( $post->ID, 'fu_cancha_precio_hora', true );
		$telefono    = get_post_meta( $post->ID, 'fu_cancha_telefono', true );
		$dueno_id    = (int) get_post_meta( $post->ID, 'fu_cancha_dueno_id', true );
		$activa      = get_post_meta( $post->ID, 'fu_cancha_activa', true );
		$activa      = ( '' === $activa ) ? '1' : $activa; // Por defecto visible.

		?>
		<style>
			.fu-meta-grid { display:grid; grid-template-columns: 200px 1fr; gap:12px 16px; align-items:center; }
			.fu-meta-grid label { font-weight:600; }
			.fu-meta-grid input[type="text"],
			.fu-meta-grid input[type="number"],
			.fu-meta-grid select { width:100%; max-width:420px; }
			.fu-meta-grid .fu-help { color:#646970; font-size:12px; font-weight:normal; }
		</style>

		<div class="fu-meta-grid">

			<label for="fu_cancha_direccion">Dirección completa</label>
			<input type="text" id="fu_cancha_direccion" name="fu_cancha_direccion"
				value="<?php echo esc_attr( $direccion ); ?>"
				placeholder="Av. Corrientes 1234, CABA">

			<label for="fu_cancha_lat">Latitud <span class="fu-help">(opcional, autocompleta Día 7)</span></label>
			<input type="number" step="0.0000001" id="fu_cancha_lat" name="fu_cancha_lat"
				value="<?php echo esc_attr( $lat ); ?>" placeholder="-34.6037">

			<label for="fu_cancha_lng">Longitud <span class="fu-help">(opcional)</span></label>
			<input type="number" step="0.0000001" id="fu_cancha_lng" name="fu_cancha_lng"
				value="<?php echo esc_attr( $lng ); ?>" placeholder="-58.3816">

			<label for="fu_cancha_tipo">Tipo de cancha</label>
			<select id="fu_cancha_tipo" name="fu_cancha_tipo">
				<option value="">— Elegir —</option>
				<?php foreach ( self::tipos() as $slug => $label ) : ?>
					<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $tipo, $slug ); ?>>
						<?php echo esc_html( $label ); ?>
					</option>
				<?php endforeach; ?>
			</select>

			<label for="fu_cancha_precio_hora">Precio por hora (ARS)</label>
			<input type="number" step="100" min="0" id="fu_cancha_precio_hora" name="fu_cancha_precio_hora"
				value="<?php echo esc_attr( $precio_hora ); ?>" placeholder="15000">

			<label for="fu_cancha_telefono">Teléfono de contacto</label>
			<input type="text" id="fu_cancha_telefono" name="fu_cancha_telefono"
				value="<?php echo esc_attr( $telefono ); ?>" placeholder="+54 11 5555-1234">

			<label for="fu_cancha_dueno_id">Dueño de la cancha</label>
			<?php
			wp_dropdown_users(
				array(
					'id'               => 'fu_cancha_dueno_id',
					'name'             => 'fu_cancha_dueno_id',
					'selected'         => $dueno_id,
					'show_option_none' => '— Sin asignar —',
					'role__in'         => array( FU_Roles::ROL_DUENO, 'administrator' ),
				)
			);
			?>

			<label for="fu_cancha_activa">Visible en el listado</label>
			<label style="font-weight:normal;">
				<input type="checkbox" id="fu_cancha_activa" name="fu_cancha_activa" value="1"
					<?php checked( $activa, '1' ); ?>>
				Mostrar esta cancha en /canchas/ y en el buscador
			</label>

		</div>
		<?php
	}

	/**
	 * Guarda los metas. Valida nonce, permisos, autosave.
	 *
	 * @param int     $post_id ID del post.
	 * @param WP_Post $post    Objeto del post.
	 */
	public static function guardar( $post_id, $post ) {

		// Nonce.
		if ( ! isset( $_POST[ self::NONCE_NAME ] ) ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE_NAME ] ) ), self::NONCE_ACTION ) ) {
			return;
		}

		// Autosave / revisiones.
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}

		// Permisos.
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Dirección, teléfono — texto plano.
		$direccion = isset( $_POST['fu_cancha_direccion'] ) ? sanitize_text_field( wp_unslash( $_POST['fu_cancha_direccion'] ) ) : '';
		update_post_meta( $post_id, 'fu_cancha_direccion', $direccion );

		$telefono = isset( $_POST['fu_cancha_telefono'] ) ? sanitize_text_field( wp_unslash( $_POST['fu_cancha_telefono'] ) ) : '';
		update_post_meta( $post_id, 'fu_cancha_telefono', $telefono );

		// Lat / lng — float, normalizado.
		$lat_raw = isset( $_POST['fu_cancha_lat'] ) ? sanitize_text_field( wp_unslash( $_POST['fu_cancha_lat'] ) ) : '';
		if ( '' === $lat_raw ) {
			delete_post_meta( $post_id, 'fu_cancha_lat' );
		} else {
			update_post_meta( $post_id, 'fu_cancha_lat', (float) str_replace( ',', '.', $lat_raw ) );
		}

		$lng_raw = isset( $_POST['fu_cancha_lng'] ) ? sanitize_text_field( wp_unslash( $_POST['fu_cancha_lng'] ) ) : '';
		if ( '' === $lng_raw ) {
			delete_post_meta( $post_id, 'fu_cancha_lng' );
		} else {
			update_post_meta( $post_id, 'fu_cancha_lng', (float) str_replace( ',', '.', $lng_raw ) );
		}

		// Tipo — solo valores válidos.
		$tipo_raw = isset( $_POST['fu_cancha_tipo'] ) ? sanitize_text_field( wp_unslash( $_POST['fu_cancha_tipo'] ) ) : '';
		if ( isset( self::tipos()[ $tipo_raw ] ) ) {
			update_post_meta( $post_id, 'fu_cancha_tipo', $tipo_raw );
		} else {
			delete_post_meta( $post_id, 'fu_cancha_tipo' );
		}

		// Precio — entero >= 0.
		$precio_raw = isset( $_POST['fu_cancha_precio_hora'] ) ? sanitize_text_field( wp_unslash( $_POST['fu_cancha_precio_hora'] ) ) : '';
		if ( '' === $precio_raw ) {
			delete_post_meta( $post_id, 'fu_cancha_precio_hora' );
		} else {
			update_post_meta( $post_id, 'fu_cancha_precio_hora', max( 0, (int) $precio_raw ) );
		}

		// Dueño — ID de usuario válido.
		$dueno_raw = isset( $_POST['fu_cancha_dueno_id'] ) ? absint( $_POST['fu_cancha_dueno_id'] ) : 0;
		if ( $dueno_raw && get_userdata( $dueno_raw ) ) {
			update_post_meta( $post_id, 'fu_cancha_dueno_id', $dueno_raw );
		} else {
			delete_post_meta( $post_id, 'fu_cancha_dueno_id' );
		}

		// Activa — checkbox.
		$activa = isset( $_POST['fu_cancha_activa'] ) ? '1' : '0';
		update_post_meta( $post_id, 'fu_cancha_activa', $activa );
	}
}
