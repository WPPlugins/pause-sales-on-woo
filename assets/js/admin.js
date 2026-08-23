/**
 * Admin JavaScript - Pause Sales for WooCommerce
 *
 * @package Eraclito_Woo_Pause_Sales
 * @since   1.3.0
 */

(function($) {
	'use strict';

	/**
	 * Inizializza il plugin al caricamento del documento
	 */
	$(document).ready(function() {
		initColorPickers();
	});

	/**
	 * Inizializza i color pickers
	 */
	function initColorPickers() {
		if (typeof $.fn.wpColorPicker !== 'undefined') {
			$('.eraclito-color-picker').wpColorPicker({
				change: function(event, ui) {
					// Callback opzionale quando il colore cambia
				},
				clear: function() {
					// Callback opzionale quando il colore viene cancellato
				}
			});
		}
	}

})(jQuery);
