<?php
/**
 * Classe principale del plugin
 *
 * @package Eraclito_Woo_Pause_Sales
 * @since   1.3.0
 */

// Evita l'accesso diretto
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Classe principale che coordina il plugin
 */
class Eraclito_Woo_Pause_Sales {

	/**
	 * L'unica istanza della classe
	 *
	 * @var Eraclito_Woo_Pause_Sales
	 */
	protected static $instance = null;

	/**
	 * Versione del plugin
	 *
	 * @var string
	 */
	const VERSION = '2.0.4';

	/**
	 * Text domain del plugin
	 *
	 * @var string
	 */
	const TEXT_DOMAIN = 'eraclito-woo-pause-sales';

	/**
	 * Istanza della classe Admin
	 *
	 * @var Eraclito_Woo_Pause_Sales_Admin
	 */
	public $admin;

	/**
	 * Istanza della classe Frontend
	 *
	 * @var Eraclito_Woo_Pause_Sales_Frontend
	 */
	public $frontend;

	/**
	 * Restituisce l'istanza singleton della classe
	 *
	 * @return Eraclito_Woo_Pause_Sales
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Costruttore privato per impedire instanziazione diretta
	 */
	private function __construct() {
		$this->define_constants();
		$this->load_dependencies();
		$this->init_hooks();
	}

	/**
	 * Definisce le costanti del plugin
	 */
	private function define_constants() {
		if ( ! defined( 'ERACLITO_WOO_PAUSE_SALES_VERSION' ) ) {
			define( 'ERACLITO_WOO_PAUSE_SALES_VERSION', self::VERSION );
		}
		if ( ! defined( 'ERACLITO_WOO_PAUSE_SALES_PLUGIN_DIR' ) ) {
			define( 'ERACLITO_WOO_PAUSE_SALES_PLUGIN_DIR', plugin_dir_path( dirname( __FILE__ ) ) );
		}
		if ( ! defined( 'ERACLITO_WOO_PAUSE_SALES_PLUGIN_URL' ) ) {
			define( 'ERACLITO_WOO_PAUSE_SALES_PLUGIN_URL', plugin_dir_url( dirname( __FILE__ ) ) );
		}
		if ( ! defined( 'ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN' ) ) {
			define( 'ERACLITO_WOO_PAUSE_SALES_TEXT_DOMAIN', 'eraclito-woo-pause-sales' );
		}
	}

	/**
	 * Carica le dipendenze del plugin
	 */
	private function load_dependencies() {
		require_once ERACLITO_WOO_PAUSE_SALES_PLUGIN_DIR . 'classes/class-eraclito-woo-pause-sales-admin.php';
		require_once ERACLITO_WOO_PAUSE_SALES_PLUGIN_DIR . 'classes/class-eraclito-woo-pause-sales-frontend.php';
	}

	/**
	 * Inizializza gli hook del plugin
	 */
	private function init_hooks() {
		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
		add_action( 'plugins_loaded', array( $this, 'check_woocommerce' ) );
		add_action( 'init', array( $this, 'init' ) );
	}

	/**
	 * Carica i file di traduzione
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			self::TEXT_DOMAIN,
			false,
			dirname( plugin_basename( dirname( __FILE__ ) ) ) . '/languages'
		);
	}

	/**
	 * Verifica se WooCommerce è attivo
	 */
	public function check_woocommerce() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', array( $this, 'woocommerce_missing_notice' ) );
			return;
		}
	}

	/**
	 * Mostra avviso se WooCommerce non è attivo
	 */
	public function woocommerce_missing_notice() {
		?>
		<div class="notice notice-error">
			<p>
				<?php
				echo wp_kses_post(
					sprintf(
						/* translators: %s: Nome del plugin */
						__( '<strong>%s</strong> richiede che WooCommerce sia installato e attivo.', 'eraclito-woo-pause-sales' ),
						'Pause Sales for WooCommerce'
					)
				);
				?>
			</p>
		</div>
		<?php
	}

	/**
	 * Inizializza le componenti del plugin
	 */
	public function init() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		// Inizializza Admin
		if ( is_admin() ) {
			$this->admin = new Eraclito_Woo_Pause_Sales_Admin();
		}

		// Inizializza Frontend
		$this->frontend = new Eraclito_Woo_Pause_Sales_Frontend();
	}

	/**
	 * Restituisce il path del plugin
	 *
	 * @return string
	 */
	public function get_plugin_path() {
		return ERACLITO_WOO_PAUSE_SALES_PLUGIN_DIR;
	}

	/**
	 * Restituisce l'URL del plugin
	 *
	 * @return string
	 */
	public function get_plugin_url() {
		return ERACLITO_WOO_PAUSE_SALES_PLUGIN_URL;
	}

	/**
	 * Previeni la clonazione dell'istanza
	 */
	private function __clone() {}

	/**
	 * Previeni l'unserialize dell'istanza
	 */
	public function __wakeup() {
		throw new Exception( __( 'Non è possibile deserializzare l\'istanza singleton.', 'eraclito-woo-pause-sales' ) );
	}
}
