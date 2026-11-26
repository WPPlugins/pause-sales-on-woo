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

		// Blocco add-to-cart e checkout se la pausa è attiva
		add_filter( 'woocommerce_add_to_cart_validation', array( $this, 'block_add_to_cart' ), 10, 2 );
		add_action( 'woocommerce_check_cart_items', array( $this, 'block_checkout' ) );
		add_action( 'woocommerce_checkout_process', array( $this, 'block_checkout' ) );

		// Hook per visualizzare il messaggio
		add_action( 'wp_footer', array( $this, 'display_pause_message' ) );

		// Carica gli stili frontend
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_styles' ) );

		// Redirect dal checkout alla home se la pausa è attiva
		add_action( 'template_redirect', array( $this, 'redirect_from_checkout' ) );

		// Aggiunge classe al body per gestire padding
		add_filter( 'body_class', array( $this, 'add_pause_body_class' ) );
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
	 * Blocca l'aggiunta al carrello quando la pausa è attiva
	 *
	 * @param bool $passed  Valore di validazione.
	 * @param int  $product_id ID prodotto.
	 * @return bool
	 */
	public function block_add_to_cart( $passed, $product_id ) {
		if ( ! $this->is_pause_enabled() ) {
			return $passed;
		}

		$message = apply_filters(
			'eraclito_wc_pause_add_to_cart_message',
			__( 'Sales are temporarily suspended. We apologize for the inconvenience.', 'eraclito-woo-pause-sales' )
		);

		wc_add_notice(
			$message,
			'error'
		);
		return false;
	}

	/**
	 * Blocca il checkout se la pausa è attiva
	 */
	public function block_checkout() {
		if ( ! $this->is_pause_enabled() ) {
			return;
		}

		$message = apply_filters(
			'eraclito_wc_pause_checkout_message',
			__( 'Checkout is temporarily disabled because sales are paused.', 'eraclito-woo-pause-sales' )
		);

		wc_add_notice(
			$message,
			'error'
		);
	}

	/**
	 * Redirect dalla pagina checkout alla home quando la pausa è attiva
	 */
	public function redirect_from_checkout() {
		if ( ! $this->is_pause_enabled() ) {
			return;
		}

		if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return;
		}

		if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_order_received_page() ) {
			$message = apply_filters(
				'eraclito_wc_pause_checkout_message',
				__( 'Checkout is temporarily disabled because sales are paused.', 'eraclito-woo-pause-sales' )
			);
			wc_add_notice( $message, 'error' );

			wp_safe_redirect( home_url( '/' ) );
			exit;
		}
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
	 * @param string $bg_color   Dichiarazioni CSS dello sfondo.
	 * @param string $text_color Colore del testo.
	 * @param string $position   Posizione (top/bottom).
	 */
	private function render_pause_message( $message, $bg_color, $text_color, $position ) {
		$position_class = 'top' === $position ? 'eraclito-pause-message-top' : 'eraclito-pause-message-bottom';
		?>
		<div class="eraclito-pause-message <?php echo esc_attr( $position_class ); ?>" style="<?php echo esc_attr( $bg_color ); ?> color: <?php echo esc_attr( $text_color ); ?>;">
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
	 * Aggiunge classi al body per evitare sovrapposizioni del banner
	 *
	 * @param array $classes Classi body esistenti.
	 * @return array
	 */
	public function add_pause_body_class( $classes ) {
		if ( ! $this->is_pause_enabled() ) {
			return $classes;
		}

		$position = $this->get_position();
		if ( 'bottom' === $position ) {
			$classes[] = 'eraclito-pause-active-bottom';
		} else {
			$classes[] = 'eraclito-pause-active-top';
		}

		return $classes;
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
	 * Ottiene le dichiarazioni CSS dello sfondo (colore o gradiente)
	 *
	 * @return string
	 */
	private function get_bg_color() {
		$start = get_option( 'eraclito_wc_pause_message_bg_color', '#ff0000' );

		if ( get_option( 'eraclito_wc_pause_message_bg_gradient', false ) ) {
			$end = get_option( 'eraclito_wc_pause_message_bg_color_end', '#990000' );
			$angles    = array(
				'horizontal' => '90deg',
				'vertical'   => '180deg',
				'diagonal'   => '135deg',
			);
			$direction = get_option( 'eraclito_wc_pause_message_bg_direction', 'horizontal' );
			$angle     = isset( $angles[ $direction ] ) ? $angles[ $direction ] : $angles['horizontal'];
			return sprintf( 'background-color: %1$s; background-image: linear-gradient(%3$s, %1$s, %2$s);', $start, $end, $angle );
		}

		return sprintf( 'background-color: %s;', $start );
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
