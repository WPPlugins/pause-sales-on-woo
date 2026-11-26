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
	 * Sezione del messaggio
	 *
	 * @var string
	 */
	private $message_section = 'eraclito_wc_pause_message_section';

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
			__( 'Pause Sales', 'eraclito-woo-pause-sales' ),
			__( 'Pause Sales', 'eraclito-woo-pause-sales' ),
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

		register_setting( $this->option_group, 'eraclito_wc_pause_message_bg_gradient', array(
			'type'              => 'boolean',
			'sanitize_callback' => array( $this, 'sanitize_checkbox' ),
			'default'           => false,
		) );

		register_setting( $this->option_group, 'eraclito_wc_pause_message_bg_color_end', array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_hex_color',
			'default'           => '#990000',
		) );

		register_setting( $this->option_group, 'eraclito_wc_pause_message_bg_direction', array(
			'type'              => 'string',
			'sanitize_callback' => array( $this, 'sanitize_direction' ),
			'default'           => 'horizontal',
		) );

		register_setting( $this->option_group, 'eraclito_wc_pause_message_text_color', array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_hex_color',
			'default'           => '#ffffff',
		) );

		// Aggiungi sezione impostazioni
		add_settings_section(
			$this->settings_section,
			__( 'Sales Pause Settings', 'eraclito-woo-pause-sales' ),
			array( $this, 'render_settings_section' ),
			$this->page_slug
		);

		add_settings_section(
			$this->message_section,
			'',
			'__return_false',
			$this->page_slug
		);

		// Aggiungi campi
		add_settings_field(
			'eraclito_wc_pause_enabled',
			__( 'Pause sales', 'eraclito-woo-pause-sales' ),
			array( $this, 'render_enabled_field' ),
			$this->page_slug,
			$this->settings_section
		);

		add_settings_field(
			'eraclito_wc_pause_message',
			__( 'Pause Message', 'eraclito-woo-pause-sales' ),
			array( $this, 'render_message_field' ),
			$this->page_slug,
			$this->message_section
		);

		add_settings_field(
			'eraclito_wc_pause_message_position',
			__( 'Message Position', 'eraclito-woo-pause-sales' ),
			array( $this, 'render_position_field' ),
			$this->page_slug,
			$this->message_section
		);

		add_settings_field(
			'eraclito_wc_pause_message_bg_color',
			__( 'Message Background Color', 'eraclito-woo-pause-sales' ),
			array( $this, 'render_bg_color_field' ),
			$this->page_slug,
			$this->message_section
		);

		add_settings_field(
			'eraclito_wc_pause_message_text_color',
			__( 'Message Text Color', 'eraclito-woo-pause-sales' ),
			array( $this, 'render_text_color_field' ),
			$this->page_slug,
			$this->message_section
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
	 * Sanitizza la direzione del gradiente
	 *
	 * @param string $value Valore da sanitizzare.
	 * @return string
	 */
	public function sanitize_direction( $value ) {
		$allowed_values = array( 'horizontal', 'vertical', 'diagonal' );
		return in_array( $value, $allowed_values, true ) ? $value : 'horizontal';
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
				__( 'Settings saved.', 'eraclito-woo-pause-sales' ),
				'success'
			);
		}

		?>
		<div class="wrap epw-wrap">
			<div class="epw-header">
				<div class="epw-header-text">
					<h1><span class="dashicons dashicons-controls-pause" aria-hidden="true"></span><?php esc_html_e( 'Pause Sales', 'eraclito-woo-pause-sales' ); ?></h1>
					<p><?php esc_html_e( 'Pause WooCommerce sales and show a custom message to your customers.', 'eraclito-woo-pause-sales' ); ?></p>
				</div>
				<div class="epw-header-logo"><img src="<?php echo esc_url( ERACLITO_WOO_PAUSE_SALES_PLUGIN_URL . 'assets/img/logo-eraclito.png' ); ?>" alt="Eraclito" /></div>
				<span class="epw-ribbon"><span>V.<?php echo esc_html( ERACLITO_WOO_PAUSE_SALES_VERSION ); ?></span></span>
			</div>
			<hr class="wp-header-end" />
			<?php settings_errors( 'eraclito_wc_pause_messages' ); ?>

			<nav class="epw-tabs" role="tablist">
				<a href="#pausa" class="epw-tab is-active" data-tab="pausa"><?php esc_html_e( 'Pause', 'eraclito-woo-pause-sales' ); ?></a>
				<a href="#messaggio" class="epw-tab" data-tab="messaggio"><?php esc_html_e( 'Message', 'eraclito-woo-pause-sales' ); ?></a>
			</nav>

			<form method="post" action="options.php">
				<?php settings_fields( $this->option_group ); ?>

				<div class="epw-tab-pane" data-pane="pausa">
					<div class="epw-panel">
						<h2 class="epw-panel-title"><?php esc_html_e( 'Sales Pause Settings', 'eraclito-woo-pause-sales' ); ?></h2>
						<p class="epw-panel-sub"><?php esc_html_e( 'Configure the settings to pause sales on WooCommerce.', 'eraclito-woo-pause-sales' ); ?></p>
						<table class="form-table" role="presentation">
							<?php do_settings_fields( $this->page_slug, $this->settings_section ); ?>
						</table>
					</div>
				</div>

				<div class="epw-tab-pane" data-pane="messaggio" style="display:none;">
					<div class="epw-panel">
						<h2 class="epw-panel-title"><?php esc_html_e( 'Customer message', 'eraclito-woo-pause-sales' ); ?></h2>
						<p class="epw-panel-sub"><?php esc_html_e( 'Text, position and colors of the banner shown on the site.', 'eraclito-woo-pause-sales' ); ?></p>
						<table class="form-table" role="presentation">
							<?php do_settings_fields( $this->page_slug, $this->message_section ); ?>
						</table>
					</div>
				</div>

				<div class="epw-actions"><?php submit_button( __( 'Save Settings', 'eraclito-woo-pause-sales' ) ); ?></div>
			</form>
		</div>
		<?php
	}

	/**
	 * Renderizza la descrizione della sezione
	 */
	public function render_settings_section() {
		echo '<p>' . esc_html__( 'Configure the settings to pause sales on WooCommerce and show a custom message to customers.', 'eraclito-woo-pause-sales' ) . '</p>';
	}

	/**
	 * Renderizza il campo enabled
	 */
	public function render_enabled_field() {
		$value = get_option( 'eraclito_wc_pause_enabled', false );
		?>
		<label>
			<input type="checkbox" name="eraclito_wc_pause_enabled" value="1" <?php checked( 1, $value ); ?> />
			<?php esc_html_e( 'Enable sales pause', 'eraclito-woo-pause-sales' ); ?>
		</label>
		<p class="description">
			<?php esc_html_e( 'When enabled, all WooCommerce products can no longer be purchased.', 'eraclito-woo-pause-sales' ); ?>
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
			placeholder="<?php esc_attr_e( 'Enter the message to show to customers...', 'eraclito-woo-pause-sales' ); ?>"
		><?php echo esc_textarea( $value ); ?></textarea>
		<p class="description">
			<?php esc_html_e( 'The message will be shown in a banner at the top or bottom of the site.', 'eraclito-woo-pause-sales' ); ?>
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
				<?php esc_html_e( 'Top', 'eraclito-woo-pause-sales' ); ?>
			</option>
			<option value="bottom" <?php selected( $value, 'bottom' ); ?>>
				<?php esc_html_e( 'Bottom', 'eraclito-woo-pause-sales' ); ?>
			</option>
		</select>
		<p class="description">
			<?php esc_html_e( 'Choose where to place the message on the page.', 'eraclito-woo-pause-sales' ); ?>
		</p>
		<?php
	}

	/**
	 * Renderizza il campo colore sfondo
	 */
	public function render_bg_color_field() {
		$value    = get_option( 'eraclito_wc_pause_message_bg_color', '#ff0000' );
		$gradient = get_option( 'eraclito_wc_pause_message_bg_gradient', false );
		$end      = get_option( 'eraclito_wc_pause_message_bg_color_end', '#990000' );
		$dir      = get_option( 'eraclito_wc_pause_message_bg_direction', 'horizontal' );
		?>
		<p class="epw-color-label"><strong><?php esc_html_e( 'Start color', 'eraclito-woo-pause-sales' ); ?></strong></p>
		<input
			type="text"
			name="eraclito_wc_pause_message_bg_color"
			value="<?php echo esc_attr( $value ); ?>"
			class="eraclito-color-picker"
		/>
		<p>
			<label>
				<input type="checkbox" id="eraclito-pause-bg-gradient" name="eraclito_wc_pause_message_bg_gradient" value="1" <?php checked( 1, $gradient ); ?> />
				<?php esc_html_e( 'Use a gradient background', 'eraclito-woo-pause-sales' ); ?>
			</label>
		</p>
		<div class="epw-gradient-end" <?php echo $gradient ? '' : 'style="display:none;"'; ?>>
			<p class="epw-color-label"><strong><?php esc_html_e( 'End color', 'eraclito-woo-pause-sales' ); ?></strong></p>
			<input
				type="text"
				name="eraclito_wc_pause_message_bg_color_end"
				value="<?php echo esc_attr( $end ); ?>"
				class="eraclito-color-picker"
			/>
			<p class="epw-color-label"><strong><?php esc_html_e( 'Direction', 'eraclito-woo-pause-sales' ); ?></strong></p>
			<select name="eraclito_wc_pause_message_bg_direction">
				<option value="horizontal" <?php selected( $dir, 'horizontal' ); ?>><?php esc_html_e( 'Horizontal (left to right)', 'eraclito-woo-pause-sales' ); ?></option>
				<option value="vertical" <?php selected( $dir, 'vertical' ); ?>><?php esc_html_e( 'Vertical (top to bottom)', 'eraclito-woo-pause-sales' ); ?></option>
				<option value="diagonal" <?php selected( $dir, 'diagonal' ); ?>><?php esc_html_e( 'Diagonal (top left to bottom right)', 'eraclito-woo-pause-sales' ); ?></option>
			</select>
		</div>
		<p class="description">
			<?php esc_html_e( 'Choose the banner background color. With the gradient enabled it goes from the start color to the end color in the chosen direction.', 'eraclito-woo-pause-sales' ); ?>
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
			<?php esc_html_e( 'Choose the banner text color.', 'eraclito-woo-pause-sales' ); ?>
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

		wp_enqueue_style(
			'eraclito-wc-pause-admin',
			ERACLITO_WOO_PAUSE_SALES_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			ERACLITO_WOO_PAUSE_SALES_VERSION
		);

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
