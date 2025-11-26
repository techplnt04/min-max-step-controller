<?php 

class MMSCW_Frontend {
    
    /**
     * Constructor
     */
    public function __construct() {
        // Modify quantity input args
        add_filter('woocommerce_quantity_input_args', array($this, 'quantity_input_args'), 10, 2);
        
        // Show notice on product page
        add_action('woocommerce_before_add_to_cart_button', array($this, 'show_product_notice'));
        
        // Validate add to cart
        add_filter('woocommerce_add_to_cart_validation', array($this, 'validate_add_to_cart'), 10, 3);
        
        // Validate cart update
        add_filter('woocommerce_update_cart_validation', array($this, 'validate_cart_update'), 10, 4);
        
        // Modify cart item quantity
        add_filter('woocommerce_cart_item_quantity', array($this, 'cart_item_quantity'), 10, 3);
    }
    
    /**
     * Modify quantity input arguments
     * 
     * @param array $args
     * @param WC_Product $product
     * @return array
     */
    public function quantity_input_args($args, $product) {
        $product_id = $product->get_id();
        $values = MMSCW_Helper::get_quantity_values($product_id);
        
        // Apply minimum quantity
        if (!empty($values['min']) && $values['min'] > 0) {
            $args['min_value'] = $values['min'];
            
            // Set input value to minimum if not already set
            if (!isset($args['input_value']) || $args['input_value'] < $values['min']) {
                $args['input_value'] = $values['min'];
            }
        }
        
        // Apply maximum quantity (0 means unlimited)
        if (!empty($values['max']) && $values['max'] > 0) {
            $args['max_value'] = $values['max'];
        }
        
        // Apply quantity step
        if (!empty($values['step']) && $values['step'] > 0) {
            $args['step'] = $values['step'];
        }
        
        return $args;
    }
    
    /**
     * Show notice on product page
     */
    public function show_product_notice() {
        if (!get_option('mmscw_show_notice')) {
            return;
        }
        
        global $product;
        
        if (!$product) {
            return;
        }
        
        $values = MMSCW_Helper::get_quantity_values($product->get_id());
        $notices = array();
        
        if (!empty($values['min']) && $values['min'] > 0) {
            $notices[] = sprintf(
                __('Minimum: %s', 'min_max_step_control'),
                '<strong>' . $values['min'] . '</strong>'
            );
        }
        
        if (!empty($values['max']) && $values['max'] > 0) {
            $notices[] = sprintf(
                __('Maximum: %s', 'min_max_step_control'),
                '<strong>' . $values['max'] . '</strong>'
            );
        }
        
        if (!empty($values['step']) && $values['step'] > 0) {
            $notices[] = sprintf(
                __('Increments: %s', 'min_max_step_control'),
                '<strong>' . $values['step'] . '</strong>'
            );
        }
        
        if (empty($notices)) {
            return;
        }
        
        ?>
        <div class="mmscw-notice">
            <strong><?php _e('Quantity Requirements:', 'min_max_step_control'); ?></strong>
            <?php echo implode(' | ', $notices); ?>
        </div>
        <?php
    }
    
    /**
     * Validate add to cart
     * 
     * @param bool $passed
     * @param int $product_id
     * @param int $quantity
     * @return bool
     */
    public function validate_add_to_cart($passed, $product_id, $quantity) {
        // Get variation ID if exists
        if (isset($_POST['variation_id']) && $_POST['variation_id'] > 0) {
            $product_id = absint($_POST['variation_id']);
        }
        
        $validation = MMSCW_Helper::validate_quantity($quantity, $product_id);
        
        if (!$validation['valid']) {
            wc_add_notice(
                MMSCW_Helper::get_error_message($validation['type'], $validation['value']),
                'error'
            );
            
            MMSCW_Helper::log('Add to cart validation failed', $validation);
            
            return false;
        }
        
        return $passed;
    }
    
    /**
     * Validate cart update
     * 
     * @param bool $passed
     * @param string $cart_item_key
     * @param array $values
     * @param int $quantity
     * @return bool
     */
    public function validate_cart_update($passed, $cart_item_key, $values, $quantity) {
        $product_id = isset($values['variation_id']) && $values['variation_id'] > 0 
            ? $values['variation_id'] 
            : $values['product_id'];
        
        $validation = MMSCW_Helper::validate_quantity($quantity, $product_id);
        
        if (!$validation['valid']) {
            wc_add_notice(
                MMSCW_Helper::get_error_message($validation['type'], $validation['value']),
                'error'
            );
            
            MMSCW_Helper::log('Cart update validation failed', $validation);
            
            return false;
        }
        
        return $passed;
    }
    
    /**
     * Modify cart item quantity input
     * 
     * @param string $product_quantity
     * @param string $cart_item_key
     * @param array $cart_item
     * @return string
     */
    public function cart_item_quantity($product_quantity, $cart_item_key, $cart_item) {
        $product_id = isset($cart_item['variation_id']) && $cart_item['variation_id'] > 0 
            ? $cart_item['variation_id'] 
            : $cart_item['product_id'];
        
        $values = MMSCW_Helper::get_quantity_values($product_id);
        
        // If product has restrictions, modify the quantity input
        if (!empty($values['min']) || !empty($values['max']) || !empty($values['step'])) {
            $_product = $cart_item['data'];
            
            $args = array(
                'input_name'   => "cart[{$cart_item_key}][qty]",
                'input_value'  => $cart_item['quantity'],
                'max_value'    => !empty($values['max']) && $values['max'] > 0 ? $values['max'] : '',
                'min_value'    => !empty($values['min']) && $values['min'] > 0 ? $values['min'] : 1,
                'step'         => !empty($values['step']) && $values['step'] > 0 ? $values['step'] : 1,
            );
            
            ob_start();
            woocommerce_quantity_input($args, $_product, false);
            return ob_get_clean();
        }
        
        return $product_quantity;
    }
}
