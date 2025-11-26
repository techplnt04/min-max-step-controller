<?php
/*
 * Plugin Name: Min Max Step Controller  
 * Plugin URI: https://github.com/techplnt04
 * Description: Easily Control min max quantity of woocommerce products.
 * Author: Hannan
 * Author URI: https://techplnt.com/
 * License: GPLv2 or later
 * Version: 1.0.0
 * Text Domain: min_max_step_control
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 6.0
 * WC tested up to: 10.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('MMSCW_VERSION', '1.0.0');
define('MMSCW_PLUGIN_FILE', __FILE__);
define('MMSCW_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MMSCW_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MMSCW_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main Plugin Class
 */
final class MMSCW_Min_Max_Step_Controller {
    
    /**
     * Plugin instance
     * 
     * @var MMSCW_Min_Max_Step_Controller
     */
    private static $instance = null;
    
    /**
     * Admin instance
     * 
     * @var MMSCW_Admin
     */
    public $admin;
    
    /**
     * Frontend instance
     * 
     * @var MMSCW_Frontend
     */
    public $frontend;
    
    /**
     * Product instance
     * 
     * @var MMSCW_Product
     */
    public $product;
    
    /**
     * Assets instance
     * 
     * @var MMSCW_Assets
     */
    public $assets;
    
    /**
     * Get plugin instance
     * 
     * @return MMSCW_Min_Max_Step_Controller
     */
    public static function instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->includes();
        $this->init_hooks();
    }
    
    /**
     * Include required files
     */
    private function includes() {
        // Core classes
        require_once MMSCW_PLUGIN_DIR . 'includes/class-mmscw-helper.php';
        require_once MMSCW_PLUGIN_DIR . 'includes/class-mmscw-assets.php';
        require_once MMSCW_PLUGIN_DIR . 'includes/class-mmscw-admin.php';
        require_once MMSCW_PLUGIN_DIR . 'includes/class-mmscw-product.php';
        require_once MMSCW_PLUGIN_DIR . 'includes/class-mmscw-frontend.php';
        require_once MMSCW_PLUGIN_DIR . 'includes/class-mmscw-ajax.php';
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Initialize plugin
        add_action('plugins_loaded', array($this, 'init'), 0);
        
        // Declare HPOS compatibility
        add_action('before_woocommerce_init', array($this, 'declare_hpos_compatibility'));
        
        // Activation and deactivation hooks
        register_activation_hook(MMSCW_PLUGIN_FILE, array($this, 'activate'));
        register_deactivation_hook(MMSCW_PLUGIN_FILE, array($this, 'deactivate'));
    }
    
    /**
     * Initialize plugin
     */
    public function init() {
        // Check if WooCommerce is active
        if (!$this->is_woocommerce_active()) {
            add_action('admin_notices', array($this, 'woocommerce_missing_notice'));
            return;
        }
        
        // Load text domain
        load_plugin_textdomain('min_max_step_control', false, dirname(MMSCW_PLUGIN_BASENAME) . '/languages');
        
        // Initialize classes
        $this->assets = new MMSCW_Assets();
        $this->admin = new MMSCW_Admin();
        $this->product = new MMSCW_Product();
        $this->frontend = new MMSCW_Frontend();
        new MMSCW_Ajax();
        
        // Plugin loaded action
        do_action('mmscw_loaded');
    }
    
    /**
     * Declare HPOS compatibility
     */
    public function declare_hpos_compatibility() {
        if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
                'custom_order_tables',
                MMSCW_PLUGIN_FILE,
                true
            );
        }
    }
    
    /**
     * Check if WooCommerce is active
     * 
     * @return bool
     */
    private function is_woocommerce_active() {
        return class_exists('WooCommerce');
    }
    
    /**
     * WooCommerce missing notice
     */
    public function woocommerce_missing_notice() {
        ?>
        <div class="notice notice-error">
            <p>
                <?php 
                echo sprintf(
                    __('<strong>Min Max Step Controller</strong> requires WooCommerce to be installed and activated. Please install %s.', 'min_max_step_control'),
                    '<a href="' . admin_url('plugin-install.php?s=woocommerce&tab=search&type=term') . '">WooCommerce</a>'
                );
                ?>
            </p>
        </div>
        <?php
    }
    
    /**
     * Plugin activation
     */
    public function activate() {
        // Set default options on first activation
        if (!get_option('mmscw_version')) {
            $defaults = array(
                'mmscw_global_min_qty' => '',
                'mmscw_global_max_qty' => '',
                'mmscw_global_step_qty' => '',
                'mmscw_apply_to_all' => 0,
                'mmscw_show_notice' => 1,
                'mmscw_enable_debug' => 0,
                'mmscw_min_error_msg' => __('The minimum quantity for this product is %s.', 'min_max_step_control'),
                'mmscw_max_error_msg' => __('The maximum quantity for this product is %s.', 'min_max_step_control'),
                'mmscw_step_error_msg' => __('Please enter quantity in increments of %s.', 'min_max_step_control'),
            );
            
            foreach ($defaults as $key => $value) {
                add_option($key, $value);
            }
            
            add_option('mmscw_version', MMSCW_VERSION);
        }
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Plugin deactivation
     */
    public function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Prevent cloning
     */
    private function __clone() {}
    
    /**
     * Prevent unserializing
     */
    public function __wakeup() {
        throw new Exception('Cannot unserialize singleton');
    }
}

/**
 * Initialize plugin
 * 
 * @return MMSCW_Min_Max_Step_Controller
 */
function MMSCW() {
    return MMSCW_Min_Max_Step_Controller::instance();
}

// Start the plugin
MMSCW();