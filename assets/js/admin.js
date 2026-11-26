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
		initTabs();
		initGradientToggle();
	});

	/**
	 * Mostra il colore finale solo se il gradiente è attivo
	 */
	function initGradientToggle() {
		var $toggle = $('#eraclito-pause-bg-gradient');
		var $end = $('.epw-gradient-end');
		$toggle.on('change', function() {
			$end.toggle(this.checked);
		});
	}

	/**
	 * Inizializza le tab
	 */
	function initTabs() {
		var $nav = $('.epw-tabs');
		if (!$nav.length) {
			return;
		}

		var $links = $nav.find('.epw-tab');
		var $root = $nav.closest('.epw-wrap');
		var key = 'epwTab';

		function show(name) {
			if (!$links.filter('[data-tab="' + name + '"]').length) {
				name = $links.first().data('tab');
			}
			$root.find('.epw-tab-pane').hide().filter('[data-pane="' + name + '"]').show();
			$links.removeClass('is-active').attr('aria-selected', 'false')
				.filter('[data-tab="' + name + '"]').addClass('is-active').attr('aria-selected', 'true');
			try { window.sessionStorage.setItem(key, name); } catch (e) {}
		}

		$links.on('click', function(e) {
			e.preventDefault();
			show($(this).data('tab'));
			if (window.history && window.history.replaceState) {
				window.history.replaceState(null, '', '#' + $(this).data('tab'));
			}
		});

		var start = (window.location.hash || '').replace('#', '');
		if (!start) {
			try { start = window.sessionStorage.getItem(key) || ''; } catch (e) {}
		}
		show(start);
	}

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
