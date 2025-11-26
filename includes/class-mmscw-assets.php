<?php
/**
 * Assets Manager Class
 * 
 * @package MMSCW
 */

if (!defined('ABSPATH')) {
    exit;
}

class MMSCW_Assets {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('admin_enqueue_scripts', array($this, 'admin_assets'));
        add_action('wp_enqueue_scripts', array($this, 'frontend_assets'));
        add_action('enqueue_block_editor_assets', array($this, 'block_editor_assets'));
    }
    
    /**
     * Enqueue admin assets
     * 
     * @param string $hook
     */
    public function admin_assets($hook) {
        // Settings page assets
        if ($hook === 'toplevel_page_mmscw-settings') {
            $this->enqueue_settings_assets();
        }
        
        // Product edit page assets
        if (in_array($hook, array('post.php', 'post-new.php'))) {
            $this->enqueue_product_assets();
        }
    }
    
    /**
     * Enqueue settings page assets
     */
    private function enqueue_settings_assets() {
        // Admin CSS
        wp_enqueue_style(
            'mmscw-admin-style',
            MMSCW_PLUGIN_URL . 'assets/css/admin-style.css',
            array(),
            MMSCW_VERSION
        );
        
        // Admin JS
        wp_enqueue_script(
            'mmscw-admin-script',
            MMSCW_PLUGIN_URL . 'assets/js/admin-script.js',
            array('jquery'),
            MMSCW_VERSION,
            true
        );
        
        // Localize script
        wp_localize_script('mmscw-admin-script', 'mmscwAdmin', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('mmscw_bulk_action'),
            'i18n' => array(
                'confirm_apply' => __('Are you sure? This will overwrite existing product settings.', 'min_max_step_control'),
                'confirm_reset' => __('Are you sure? This will remove all min/max/step settings from all products.', 'min_max_step_control'),
                'permission_denied' => __('Permission denied', 'min_max_step_control'),
                'processing' => __('Processing...', 'min_max_step_control'),
                'success' => __('Operation completed successfully', 'min_max_step_control'),
                'error' => __('An error occurred', 'min_max_step_control')
            )
        ));
    }
    
    /**
     * Enqueue product edit assets
     */
    private function enqueue_product_assets() {
        $screen = get_current_screen();
        if (!$screen || $screen->post_type !== 'product') {
            return;
        }
        
        wp_enqueue_style(
            'mmscw-product-admin',
            MMSCW_PLUGIN_URL . 'assets/css/product-admin.css',
            array(),
            MMSCW_VERSION
        );
        
        wp_enqueue_script(
            'mmscw-product-admin',
            MMSCW_PLUGIN_URL . 'assets/js/product-admin.js',
            array('jquery'),
            MMSCW_VERSION,
            true
        );
        
        wp_localize_script('mmscw-product-admin', 'mmscwProduct', array(
            'i18n' => array(
                'min_max_error' => __('Minimum quantity cannot be greater than maximum quantity', 'min_max_step_control'),
                'step_error' => __('Step must be a positive number', 'min_max_step_control')
            )
        ));
    }
    
    /**
     * Enqueue frontend assets
     */
    public function frontend_assets() {
        // Only load on WooCommerce pages
        if (!is_product() && !is_cart() && !is_checkout()) {
            return;
        }
        
        // Frontend CSS
        wp_enqueue_style(
            'mmscw-frontend-style',
            MMSCW_PLUGIN_URL . 'assets/css/frontend-style.css',
            array(),
            MMSCW_VERSION
        );
        
        // Frontend JS
        wp_enqueue_script(
            'mmscw-frontend-script',
            MMSCW_PLUGIN_URL . 'assets/js/frontend-script.js',
            array('jquery'),
            MMSCW_VERSION,
            true
        );
        
        // Localize script
        wp_localize_script('mmscw-frontend-script', 'mmscwFrontend', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'i18n' => array(
                'min_error' => get_option('mmscw_min_error_msg', __('The minimum quantity for this product is %s.', 'min_max_step_control')),
                'max_error' => get_option('mmscw_max_error_msg', __('The maximum quantity for this product is %s.', 'min_max_step_control')),
                'step_error' => get_option('mmscw_step_error_msg', __('Please enter quantity in increments of %s.', 'min_max_step_control'))
            )
        ));
    }
    
    /**
     * Enqueue block editor assets
     */
    public function block_editor_assets() {
        $screen = get_current_screen();
        if (!$screen || $screen->post_type !== 'product') {
            return;
        }
        
        wp_enqueue_style(
            'mmscw-block-editor',
            MMSCW_PLUGIN_URL . 'assets/css/block-editor.css',
            array(),
            MMSCW_VERSION
        );
    }
}