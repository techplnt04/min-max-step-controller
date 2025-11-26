<?php
/**
 * Helper Class
 * 
 * @package MMSCW
 */

if (!defined('ABSPATH')) {
    exit;
}

class MMSCW_Helper {
    
    /**
     * Get quantity values for a product
     * 
     * @param int $product_id
     * @return array
     */
    public static function get_quantity_values($product_id) {
        $min_qty = get_post_meta($product_id, '_mmscw_min_qty', true);
        $max_qty = get_post_meta($product_id, '_mmscw_max_qty', true);
        $step_qty = get_post_meta($product_id, '_mmscw_qty_step', true);
        
        // Apply global defaults if enabled and no product-specific values
        if (get_option('mmscw_apply_to_all')) {
            if (empty($min_qty)) {
                $min_qty = get_option('mmscw_global_min_qty', '');
            }
            if (empty($max_qty)) {
                $max_qty = get_option('mmscw_global_max_qty', '');
            }
            if (empty($step_qty)) {
                $step_qty = get_option('mmscw_global_step_qty', '');
            }
        }
        
        return array(
            'min' => $min_qty,
            'max' => $max_qty,
            'step' => $step_qty
        );
    }
    
    /**
     * Get custom error message
     * 
     * @param string $type (min|max|step)
     * @param mixed $value
     * @return string
     */
    public static function get_error_message($type, $value) {
        $messages = array(
            'min' => get_option('mmscw_min_error_msg', __('The minimum quantity for this product is %s.', 'min_max_step_control')),
            'max' => get_option('mmscw_max_error_msg', __('The maximum quantity for this product is %s.', 'min_max_step_control')),
            'step' => get_option('mmscw_step_error_msg', __('Please enter quantity in increments of %s.', 'min_max_step_control'))
        );
        
        return sprintf($messages[$type], $value);
    }
    
    /**
     * Validate quantity against rules
     * 
     * @param int $quantity
     * @param int $product_id
     * @return array [valid, error_type, error_value]
     */
    public static function validate_quantity($quantity, $product_id) {
        $values = self::get_quantity_values($product_id);
        
        // Validate minimum quantity
        if (!empty($values['min']) && $quantity < $values['min']) {
            return array(
                'valid' => false,
                'type' => 'min',
                'value' => $values['min']
            );
        }
        
        // Validate maximum quantity
        if (!empty($values['max']) && $values['max'] > 0 && $quantity > $values['max']) {
            return array(
                'valid' => false,
                'type' => 'max',
                'value' => $values['max']
            );
        }
        
        // Validate step quantity
        if (!empty($values['step']) && $values['step'] > 0) {
            $min_value = !empty($values['min']) ? $values['min'] : 1;
            if (($quantity - $min_value) % $values['step'] !== 0) {
                return array(
                    'valid' => false,
                    'type' => 'step',
                    'value' => $values['step']
                );
            }
        }
        
        return array('valid' => true);
    }
    
    /**
     * Get all products
     * 
     * @param array $args
     * @return array
     */
    public static function get_products($args = array()) {
        $defaults = array(
            'post_type' => 'product',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'fields' => 'ids'
        );
        
        $args = wp_parse_args($args, $defaults);
        
        return get_posts($args);
    }
    
    /**
     * Sanitize quantity input
     * 
     * @param mixed $value
     * @return int
     */
    public static function sanitize_quantity($value) {
        return absint($value);
    }
    
    /**
     * Check if debug mode is enabled
     * 
     * @return bool
     */
    public static function is_debug_enabled() {
        return (bool) get_option('mmscw_enable_debug', false);
    }
    
    /**
     * Log debug message
     * 
     * @param string $message
     * @param mixed $data
     */
    public static function log($message, $data = null) {
        if (!self::is_debug_enabled()) {
            return;
        }
        
        if (function_exists('wc_get_logger')) {
            $logger = wc_get_logger();
            $context = array('source' => 'mmscw');
            
            if ($data) {
                $message .= ' | Data: ' . print_r($data, true);
            }
            
            $logger->debug($message, $context);
        }
    }
}