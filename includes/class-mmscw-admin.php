<?php

class MMSCW_Admin {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_notices', array($this, 'admin_notices'));
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            __('Min Max Step Control', 'min_max_step_control'),
            __('Min Max Step Control', 'min_max_step_control'),
            'manage_woocommerce',
            'mmscw-settings',
            array($this, 'settings_page'),
            'dashicons-sort',
            56
        );
    }
    
    /**
     * Register settings
     */
    public function register_settings() {
        // Global defaults
        register_setting('mmscw_settings_group', 'mmscw_global_min_qty', array(
            'type' => 'integer',
            'sanitize_callback' => array($this, 'sanitize_quantity')
        ));
        
        register_setting('mmscw_settings_group', 'mmscw_global_max_qty', array(
            'type' => 'integer',
            'sanitize_callback' => array($this, 'sanitize_quantity')
        ));
        
        register_setting('mmscw_settings_group', 'mmscw_global_step_qty', array(
            'type' => 'integer',
            'sanitize_callback' => array($this, 'sanitize_quantity')
        ));
        
        // Feature toggles
        register_setting('mmscw_settings_group', 'mmscw_enable_debug', array(
            'type' => 'boolean',
            'default' => false
        ));
        
        register_setting('mmscw_settings_group', 'mmscw_apply_to_all', array(
            'type' => 'boolean',
            'default' => false
        ));
        
        register_setting('mmscw_settings_group', 'mmscw_show_notice', array(
            'type' => 'boolean',
            'default' => true
        ));
        
        // Message customization
        register_setting('mmscw_settings_group', 'mmscw_min_error_msg', array(
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => __('The minimum quantity for this product is %s.', 'min_max_step_control')
        ));
        
        register_setting('mmscw_settings_group', 'mmscw_max_error_msg', array(
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => __('The maximum quantity for this product is %s.', 'min_max_step_control')
        ));
        
        register_setting('mmscw_settings_group', 'mmscw_step_error_msg', array(
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => __('Please enter quantity in increments of %s.', 'min_max_step_control')
        ));
    }
    
    /**
     * Sanitize quantity
     * 
     * @param mixed $value
     * @return int
     */
    public function sanitize_quantity($value) {
        return absint($value);
    }
    
    /**
     * Settings page HTML
     */
    public function settings_page() {
        if (!current_user_can('manage_woocommerce')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'min_max_step_control'));
        }
        
        include MMSCW_PLUGIN_DIR . 'templates/admin/settings-page.php';
    }
    
    /**
     * Display admin notices
     */
    public function admin_notices() {
        // Debug notice on product edit page
        if (!MMSCW_Helper::is_debug_enabled()) {
            return;
        }
        
        global $post;
        
        if (!isset($post) || $post->post_type !== 'product' || !isset($_GET['post'])) {
            return;
        }
        
        $values = MMSCW_Helper::get_quantity_values($post->ID);
        
        if (empty($values['min']) && empty($values['max']) && empty($values['step'])) {
            return;
        }
        
        ?>
        <div class="notice notice-info">
            <p>
                <strong><?php _e('MMSCW Debug Info:', 'min_max_step_control'); ?></strong>
                <?php 
                printf(
                    __('Min: %s | Max: %s | Step: %s', 'min_max_step_control'),
                    esc_html($values['min'] ?: 'Not set'),
                    esc_html($values['max'] ?: 'Not set'),
                    esc_html($values['step'] ?: 'Not set')
                );
                ?>
            </p>
        </div>
        <?php
    }
}