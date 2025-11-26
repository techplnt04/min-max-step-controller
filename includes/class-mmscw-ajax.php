<?php
class MMSCW_Ajax {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('wp_ajax_mmscw_bulk_apply', array($this, 'bulk_apply'));
        add_action('wp_ajax_mmscw_bulk_reset', array($this, 'bulk_reset'));
    }
    
    /**
     * Bulk apply defaults to all products
     */
    public function bulk_apply() {
        check_ajax_referer('mmscw_bulk_action', 'nonce');
        
        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error(array(
                'message' => __('Permission denied', 'min_max_step_control')
            ));
        }
        
        $global_min = get_option('mmscw_global_min_qty', '');
        $global_max = get_option('mmscw_global_max_qty', '');
        $global_step = get_option('mmscw_global_step_qty', '');
        
        // Check if at least one value is set
        if (empty($global_min) && empty($global_max) && empty($global_step)) {
            wp_send_json_error(array(
                'message' => __('Please set at least one global default value first', 'min_max_step_control')
            ));
        }
        
        $product_ids = MMSCW_Helper::get_products();
        $count = 0;
        
        foreach ($product_ids as $product_id) {
            $updated = false;
            
            if (!empty($global_min)) {
                update_post_meta($product_id, '_mmscw_min_qty', $global_min);
                $updated = true;
            }
            
            if (!empty($global_max)) {
                update_post_meta($product_id, '_mmscw_max_qty', $global_max);
                $updated = true;
            }
            
            if (!empty($global_step)) {
                update_post_meta($product_id, '_mmscw_qty_step', $global_step);
                $updated = true;
            }
            
            if ($updated) {
                $count++;
            }
        }
        
        MMSCW_Helper::log('Bulk apply completed', array(
            'count' => $count,
            'min' => $global_min,
            'max' => $global_max,
            'step' => $global_step
        ));
        
        wp_send_json_success(array(
            'message' => sprintf(
                __('Successfully updated %d products', 'min_max_step_control'),
                $count
            )
        ));
    }
    
    /**
     * Bulk reset all products
     */
    public function bulk_reset() {
        check_ajax_referer('mmscw_bulk_action', 'nonce');
        
        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error(array(
                'message' => __('Permission denied', 'min_max_step_control')
            ));
        }
        
        $product_ids = MMSCW_Helper::get_products();
        $count = 0;
        
        foreach ($product_ids as $product_id) {
            delete_post_meta($product_id, '_mmscw_min_qty');
            delete_post_meta($product_id, '_mmscw_max_qty');
            delete_post_meta($product_id, '_mmscw_qty_step');
            $count++;
        }
        
        MMSCW_Helper::log('Bulk reset completed', array('count' => $count));
        
        wp_send_json_success(array(
            'message' => sprintf(
                __('Successfully reset %d products', 'min_max_step_control'),
                $count
            )
        ));
    }
}