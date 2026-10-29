<?php
/**
 * Plugin Name: Pause Sales for WooCommerce
 * Plugin URI: https://www.eraclito.it
 * Description: Plugin per mettere in pausa le vendite su WooCommerce e visualizzare un messaggio personalizzato ai clienti.
 * Version: 2.0.4
 * Author: Eraclito - Alessio Rosi
 * Author URI: https://www.eraclito.it
 * License: GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: eraclito-woo-pause-sales
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Tested up to: 7.1.4
 * WC requires at least: 5.0
 * WC tested up to: 11.2.1
 *
 * @package Eraclito_Woo_Pause_Sales
 */

// Evita l'accesso diretto
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Verifica la compatibilità con WooCommerce HPOS
add_action( 'before_woocommerce_init', function() {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
} );

/**
 * Restituisce l'istanza principale del plugin
 *
 * @return Eraclito_Woo_Pause_Sales
 */
function eraclito_woo_pause_sales() {
	require_once plugin_dir_path( __FILE__ ) . 'classes/class-eraclito-woo-pause-sales.php';
	return Eraclito_Woo_Pause_Sales::get_instance();
}

// Inizializza il plugin
eraclito_woo_pause_sales();
