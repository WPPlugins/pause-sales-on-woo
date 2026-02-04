<?php
/**
 * Gestione dell'interfaccia di amministrazione
 *
 * @package Eraclito_Woo_Pause_Sales
 * @since   1.3.0
 */

// Evita l'accesso diretto
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Classe per la gestione dell'area amministrativa
 */
class Eraclito_Woo_Pause_Sales_Admin {

	/**
	 * Slug della pagina di impostazioni
	 *
	 * @var string
	 */
	private $page_slug = 'eraclito-wc-pause-sales';

	/**
	 * Gruppo di opzioni
	 *
	 * @var string
	 */
	private $option_group = 'eraclito_wc_pause_settings_group';

	/**
	 * Sezione delle impostazioni
	 *
	 * @var string
	 */
	private $settings_section = 'eraclito_wc_pause_settings_section';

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
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
	}

	/**
	 * Aggiunge il menu amministrativo sotto WooCommerce
	 */
	public function add_admin_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'Pause Sales', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ),
			__( 'Pause Sales', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ),
			'manage_options',
			$this->page_slug,
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Registra le impostazioni
	 */
	public function register_settings() {
		// Registra le opzioni
		register_setting( $this->option_group, 'eraclito_wc_pause_enabled', array(
			'type'              => 'boolean',
			'sanitize_callback' => array( $this, 'sanitize_checkbox' ),
			'default'           => false,
		) );

		register_setting( $this->option_group, 'eraclito_wc_pause_message', array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_textarea_field',
			'default'           => '',
		) );

		register_setting( $this->option_group, 'eraclito_wc_pause_message_position', array(
			'type'              => 'string',
			'sanitize_callback' => array( $this, 'sanitize_position' ),
			'default'           => 'top',
		) );

		register_setting( $this->option_group, 'eraclito_wc_pause_message_bg_color', array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_hex_color',
			'default'           => '#ff0000',
		) );

		register_setting( $this->option_group, 'eraclito_wc_pause_message_text_color', array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_hex_color',
			'default'           => '#ffffff',
		) );

		// Aggiungi sezione impostazioni
		add_settings_section(
			$this->settings_section,
			__( 'Impostazioni di Pausa Vendite', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ),
			array( $this, 'render_settings_section' ),
			$this->page_slug
		);

		// Aggiungi campi
		add_settings_field(
			'eraclito_wc_pause_enabled',
			__( 'Metti in Pausa le Vendite', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ),
			array( $this, 'render_enabled_field' ),
			$this->page_slug,
			$this->settings_section
		);

		add_settings_field(
			'eraclito_wc_pause_message',
			__( 'Messaggio di Pausa', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ),
			array( $this, 'render_message_field' ),
			$this->page_slug,
			$this->settings_section
		);

		add_settings_field(
			'eraclito_wc_pause_message_position',
			__( 'Posizione del Messaggio', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ),
			array( $this, 'render_position_field' ),
			$this->page_slug,
			$this->settings_section
		);

		add_settings_field(
			'eraclito_wc_pause_message_bg_color',
			__( 'Colore Sfondo del Messaggio', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ),
			array( $this, 'render_bg_color_field' ),
			$this->page_slug,
			$this->settings_section
		);

		add_settings_field(
			'eraclito_wc_pause_message_text_color',
			__( 'Colore Testo del Messaggio', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ),
			array( $this, 'render_text_color_field' ),
			$this->page_slug,
			$this->settings_section
		);
	}

	/**
	 * Sanitizza il valore checkbox
	 *
	 * @param mixed $value Valore da sanitizzare.
	 * @return bool
	 */
	public function sanitize_checkbox( $value ) {
		return ! empty( $value ) ? 1 : 0;
	}

	/**
	 * Sanitizza la posizione
	 *
	 * @param string $value Valore da sanitizzare.
	 * @return string
	 */
	public function sanitize_position( $value ) {
		$allowed_values = array( 'top', 'bottom' );
		return in_array( $value, $allowed_values, true ) ? $value : 'top';
	}

	/**
	 * Renderizza la pagina delle impostazioni
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// Mostra messaggio di salvataggio
		if ( isset( $_GET['settings-updated'] ) ) {
			add_settings_error(
				'eraclito_wc_pause_messages',
				'eraclito_wc_pause_message',
				__( 'Impostazioni salvate.', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ),
				'success'
			);
		}

		settings_errors( 'eraclito_wc_pause_messages' );
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( $this->option_group );
				do_settings_sections( $this->page_slug );
				submit_button( __( 'Salva Impostazioni', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ) );
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * Renderizza la descrizione della sezione
	 */
	public function render_settings_section() {
		echo '<p>' . esc_html__( 'Configura le impostazioni per mettere in pausa le vendite su WooCommerce e visualizzare un messaggio personalizzato ai clienti.', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ) . '</p>';
	}

	/**
	 * Renderizza il campo enabled
	 */
	public function render_enabled_field() {
		$value = get_option( 'eraclito_wc_pause_enabled', false );
		?>
		<label>
			<input type="checkbox" name="eraclito_wc_pause_enabled" value="1" <?php checked( 1, $value ); ?> />
			<?php esc_html_e( 'Attiva la pausa delle vendite', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ); ?>
		</label>
		<p class="description">
			<?php esc_html_e( 'Quando attivato, tutti i prodotti WooCommerce non saranno più acquistabili.', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ); ?>
		</p>
		<?php
	}

	/**
	 * Renderizza il campo messaggio
	 */
	public function render_message_field() {
		$value = get_option( 'eraclito_wc_pause_message', '' );
		?>
		<textarea
			name="eraclito_wc_pause_message"
			rows="5"
			cols="50"
			class="large-text"
			placeholder="<?php esc_attr_e( 'Inserisci il messaggio da mostrare ai clienti...', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ); ?>"
		><?php echo esc_textarea( $value ); ?></textarea>
		<p class="description">
			<?php esc_html_e( 'Il messaggio verrà visualizzato in un banner sulla parte superiore o inferiore del sito.', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ); ?>
		</p>
		<?php
	}

	/**
	 * Renderizza il campo posizione
	 */
	public function render_position_field() {
		$value = get_option( 'eraclito_wc_pause_message_position', 'top' );
		?>
		<select name="eraclito_wc_pause_message_position">
			<option value="top" <?php selected( $value, 'top' ); ?>>
				<?php esc_html_e( 'Alto', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ); ?>
			</option>
			<option value="bottom" <?php selected( $value, 'bottom' ); ?>>
				<?php esc_html_e( 'Basso', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ); ?>
			</option>
		</select>
		<p class="description">
			<?php esc_html_e( 'Scegli dove posizionare il messaggio sulla pagina.', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ); ?>
		</p>
		<?php
	}

	/**
	 * Renderizza il campo colore sfondo
	 */
	public function render_bg_color_field() {
		$value = get_option( 'eraclito_wc_pause_message_bg_color', '#ff0000' );
		?>
		<input
			type="text"
			name="eraclito_wc_pause_message_bg_color"
			value="<?php echo esc_attr( $value ); ?>"
			class="eraclito-color-picker"
		/>
		<p class="description">
			<?php esc_html_e( 'Scegli il colore di sfondo del banner.', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ); ?>
		</p>
		<?php
	}

	/**
	 * Renderizza il campo colore testo
	 */
	public function render_text_color_field() {
		$value = get_option( 'eraclito_wc_pause_message_text_color', '#ffffff' );
		?>
		<input
			type="text"
			name="eraclito_wc_pause_message_text_color"
			value="<?php echo esc_attr( $value ); ?>"
			class="eraclito-color-picker"
		/>
		<p class="description">
			<?php esc_html_e( 'Scegli il colore del testo del banner.', ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN ); ?>
		</p>
		<?php
	}

	/**
	 * Carica gli script amministrativi
	 *
	 * @param string $hook_suffix Hook suffix della pagina corrente.
	 */
	public function enqueue_admin_scripts( $hook_suffix ) {
		// Carica solo nella pagina delle impostazioni del plugin
		if ( 'woocommerce_page_' . $this->page_slug !== $hook_suffix ) {
			return;
		}

		// Carica il color picker di WordPress
		wp_enqueue_style( 'wp-color-picker' );

		// Carica lo script personalizzato
		wp_enqueue_script(
			'eraclito-wc-pause-admin',
			ERACLITO_WOO_PAUSE_SALES_PLUGIN_URL . 'assets/js/admin.js',
			array( 'wp-color-picker', 'jquery' ),
			ERACLITO_WOO_PAUSE_SALES_VERSION,
			true
		);
	}
}
