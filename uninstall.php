<?php
/**
 * Uninstall Plugin
 *
 * Pulisce tutte le opzioni del plugin quando viene disinstallato
 *
 * @package Eraclito_Woo_Pause_Sales
 * @since   1.3.0
 */

// Se il file non è chiamato da WordPress, esci
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Rimuove tutte le opzioni del plugin
 */
function eraclito_woo_pause_sales_uninstall() {
	// Lista delle opzioni da rimuovere
	$options = array(
		'eraclito_wc_pause_enabled',
		'eraclito_wc_pause_message',
		'eraclito_wc_pause_message_position',
		'eraclito_wc_pause_message_bg_color',
		'eraclito_wc_pause_message_bg_gradient',
		'eraclito_wc_pause_message_bg_color_end',
		'eraclito_wc_pause_message_bg_direction',
		'eraclito_wc_pause_message_text_color',
	);

	// Rimuovi ogni opzione
	foreach ( $options as $option ) {
		delete_option( $option );
	}

	// Per siti multisite, rimuovi le opzioni da tutti i siti
	if ( is_multisite() ) {
		global $wpdb;

		// Ottieni tutti i blog IDs
		$blog_ids = $wpdb->get_col( "SELECT blog_id FROM {$wpdb->blogs}" );

		foreach ( $blog_ids as $blog_id ) {
			switch_to_blog( $blog_id );

			foreach ( $options as $option ) {
				delete_option( $option );
			}

			restore_current_blog();
		}
	}
}

// Esegui la disinstallazione
eraclito_woo_pause_sales_uninstall();
