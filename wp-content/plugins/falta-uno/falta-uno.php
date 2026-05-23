<?php
/**
 * Plugin Name: Falta Uno
 * Plugin URI:  https://github.com/manugalaxia/falta-uno
 * Description: Plataforma de reservas de canchas de fútbol en Argentina. Registra CPTs, roles, meta boxes nativos, tabla de slots e integración con MercadoPago.
 * Version:     0.2.0
 * Author:      Falta Uno
 * Text Domain: falta-uno
 * Requires PHP: 8.0
 * Requires at least: 6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FU_VERSION', '0.2.0' );
define( 'FU_PATH', plugin_dir_path( __FILE__ ) );
define( 'FU_URL', plugin_dir_url( __FILE__ ) );
define( 'FU_FILE', __FILE__ );

require_once FU_PATH . 'includes/class-fu-roles.php';
require_once FU_PATH . 'includes/class-fu-meta-canchas.php';
require_once FU_PATH . 'includes/class-fu-meta-reservas.php';
require_once FU_PATH . 'includes/class-fu-query.php';
require_once FU_PATH . 'includes/class-fu-plugin.php';

FU_Plugin::get_instance();

register_activation_hook( __FILE__, array( 'FU_Plugin', 'activar' ) );
register_deactivation_hook( __FILE__, array( 'FU_Plugin', 'desactivar' ) );
