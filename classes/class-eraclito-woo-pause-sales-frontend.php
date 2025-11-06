<?php
/**
 * Gestione del frontend del plugin
 *
 * @package Eraclito_Woo_Pause_Sales
 * @since   1.3.0
 */

// Evita l'accesso diretto
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Classe per la gestione del frontend
 */
class Eraclito_Woo_Pause_Sales_Frontend {

	/**
	 * Costruttore
	 */
	public function __construct() {
		$this->init_hooks();
	}

	/**
	 * Inizializza gli hook
	 */
	private function init_hooks() {
		// Filtro per disabilitare l'acquisto dei prodotti
		add_filter( 'woocommerce_is_purchasable', array( $this, 'pause_sales' ), 10, 2 );
		add_filter( 'woocommerce_variation_is_purchasable', array( $this, 'pause_sales' ), 10, 2 );

		// Hook per visualizzare il messaggio
		add_action( 'wp_footer', array( $this, 'display_pause_message' ) );

		// Carica gli stili frontend
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_styles' ) );
	}

	/**
	 * Mette in pausa le vendite disabilitando l'acquisto
	 *
	 * @param bool       $is_purchasable Se il prodotto è acquistabile.
	 * @param WC_Product $product       Oggetto prodotto.
	 * @return bool
	 */
	public function pause_sales( $is_purchasable, $product ) {
		if ( $this->is_pause_enabled() ) {
			return false;
		}
		return $is_purchasable;
	}

	/**
	 * Visualizza il messaggio di pausa
	 */
	public function display_pause_message() {
		if ( ! $this->is_pause_enabled() ) {
			return;
		}

		$message = $this->get_pause_message();

		// Non mostrare se il messaggio è vuoto
		if ( empty( $message ) ) {
			return;
		}

		$bg_color   = $this->get_bg_color();
		$text_color = $this->get_text_color();
		$position   = $this->get_position();

		$this->render_pause_message( $message, $bg_color, $text_color, $position );
	}

	/**
	 * Renderizza il messaggio di pausa
	 *
	 * @param string $message    Messaggio da visualizzare.
	 * @param string $bg_color   Colore di sfondo.
	 * @param string $text_color Colore del testo.
	 * @param string $position   Posizione (top/bottom).
	 */
	private function render_pause_message( $message, $bg_color, $text_color, $position ) {
		$position_class = 'top' === $position ? 'eraclito-pause-message-top' : 'eraclito-pause-message-bottom';
		?>
		<div class="eraclito-pause-message <?php echo esc_attr( $position_class ); ?>" style="background-color: <?php echo esc_attr( $bg_color ); ?>; color: <?php echo esc_attr( $text_color ); ?>;">
			<div class="eraclito-pause-message-content">
				<?php echo wp_kses_post( wpautop( $message ) ); ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Carica gli stili frontend
	 */
	public function enqueue_frontend_styles() {
		if ( ! $this->is_pause_enabled() ) {
			return;
		}

		wp_enqueue_style(
			'eraclito-wc-pause-frontend',
			ERACLITO_WOO_PAUSE_SALES_PLUGIN_URL . 'assets/css/frontend.css',
			array(),
			ERACLITO_WOO_PAUSE_SALES_VERSION
		);
	}

	/**
	 * Verifica se la pausa è abilitata
	 *
	 * @return bool
	 */
	private function is_pause_enabled() {
		return (bool) get_option( 'eraclito_wc_pause_enabled', false );
	}

	/**
	 * Ottiene il messaggio di pausa
	 *
	 * @return string
	 */
	private function get_pause_message() {
		return get_option( 'eraclito_wc_pause_message', '' );
	}

	/**
	 * Ottiene il colore di sfondo
	 *
	 * @return string
	 */
	private function get_bg_color() {
		return get_option( 'eraclito_wc_pause_message_bg_color', '#ff0000' );
	}

	/**
	 * Ottiene il colore del testo
	 *
	 * @return string
	 */
	private function get_text_color() {
		return get_option( 'eraclito_wc_pause_message_text_color', '#ffffff' );
	}

	/**
	 * Ottiene la posizione del messaggio
	 *
	 * @return string
	 */
	private function get_position() {
		return get_option( 'eraclito_wc_pause_message_position', 'top' );
	}
}
