<?php 

class MMSCW_Product {
    
    /**
     * Constructor
     */
    public function __construct() {
        // Add custom tab
        add_filter('woocommerce_product_data_tabs', array($this, 'add_product_tab'), 10, 1);
        
        // Add tab content
        add_action('woocommerce_product_data_panels', array($this, 'add_product_tab_content'));
        
        // Save custom fields
        add_action('woocommerce_process_product_meta', array($this, 'save_product_fields'), 10, 1);
        
        // Add variation fields
        add_action('woocommerce_product_after_variable_attributes', array($this, 'add_variation_fields'), 10, 3);
        
        // Save variation fields
        add_action('woocommerce_save_product_variation', array($this, 'save_variation_fields'), 10, 2);
    }
    
    /**
     * Add custom product tab
     * 
     * @param array $tabs
     * @return array
     */
    public function add_product_tab($tabs) {
        $tabs['mmscw_tab'] = array(
            'label'    => __('Min Max Step', 'min_max_step_control'),
            'target'   => 'mmscw_product_data',
            'class'    => array('show_if_simple', 'show_if_variable'),
            'priority' => 25,
        );
        return $tabs;
    }
    
    /**
     * Add product tab content
     */
    public function add_product_tab_content() {
        global $post;
        ?>
        <div id="mmscw_product_data" class="panel woocommerce_options_panel">
            <div class="options_group">
                <p class="form-field">
                    <strong><?php _e('Quantity Control Settings', 'min_max_step_control'); ?></strong>
                </p>
                
                <?php
                woocommerce_wp_text_input(array(
                    'id'                => '_mmscw_min_qty',
                    'label'             => __('Minimum Quantity', 'min_max_step_control'),
                    'desc_tip'          => true,
                    'description'       => __('Set the minimum quantity for this product', 'min_max_step_control'),
                    'type'              => 'number',
                    'custom_attributes' => array(
                        'step' => '1',
                        'min'  => '0',
                    ),
                    'value'             => get_post_meta($post->ID, '_mmscw_min_qty', true)
                ));

                woocommerce_wp_text_input(array(
                    'id'                => '_mmscw_max_qty',
                    'label'             => __('Maximum Quantity', 'min_max_step_control'),
                    'desc_tip'          => true,
                    'description'       => __('Set the maximum quantity for this product (0 = unlimited)', 'min_max_step_control'),
                    'type'              => 'number',
                    'custom_attributes' => array(
                        'step' => '1',
                        'min'  => '0',
                    ),
                    'value'             => get_post_meta($post->ID, '_mmscw_max_qty', true)
                ));

                woocommerce_wp_text_input(array(
                    'id'                => '_mmscw_qty_step',
                    'label'             => __('Quantity Step', 'min_max_step_control'),
                    'desc_tip'          => true,
                    'description'       => __('Set the quantity step/increment for this product', 'min_max_step_control'),
                    'type'              => 'number',
                    'custom_attributes' => array(
                        'step' => '1',
                        'min'  => '1',
                    ),
                    'value'             => get_post_meta($post->ID, '_mmscw_qty_step', true)
                ));
                ?>
                
                <p class="form-field">
                    <label>&nbsp;</label>
                    <span class="description">
                        <?php _e('Leave fields empty to use global defaults (if enabled in settings)', 'min_max_step_control'); ?>
                    </span>
                </p>
            </div>
        </div>
        <?php
    }
    
    /**
     * Save product custom fields
     * 
     * @param int $post_id
     */
    public function save_product_fields($post_id) {
        // Save minimum quantity
        $min_qty = isset($_POST['_mmscw_min_qty']) ? MMSCW_Helper::sanitize_quantity($_POST['_mmscw_min_qty']) : '';
        update_post_meta($post_id, '_mmscw_min_qty', $min_qty);
        
        // Save maximum quantity
        $max_qty = isset($_POST['_mmscw_max_qty']) ? MMSCW_Helper::sanitize_quantity($_POST['_mmscw_max_qty']) : '';
        update_post_meta($post_id, '_mmscw_max_qty', $max_qty);
        
        // Save quantity step
        $step_qty = isset($_POST['_mmscw_qty_step']) ? MMSCW_Helper::sanitize_quantity($_POST['_mmscw_qty_step']) : '';
        update_post_meta($post_id, '_mmscw_qty_step', $step_qty);
        
        MMSCW_Helper::log('Product fields saved', array(
            'product_id' => $post_id,
            'min' => $min_qty,
            'max' => $max_qty,
            'step' => $step_qty
        ));
    }
    
    /**
     * Add variation fields
     * 
     * @param int $loop
     * @param array $variation_data
     * @param WP_Post $variation
     */
    public function add_variation_fields($loop, $variation_data, $variation) {
        ?>
        <div class="form-row form-row-full mmscw-variation-fields">
            <h4><?php _e('Min Max Step Settings', 'min_max_step_control'); ?></h4>
            
            <?php
            woocommerce_wp_text_input(array(
                'id'                => '_mmscw_min_qty_var[' . $loop . ']',
                'name'              => '_mmscw_min_qty_var[' . $loop . ']',
                'label'             => __('Minimum Quantity', 'min_max_step_control'),
                'desc_tip'          => true,
                'description'       => __('Minimum quantity for this variation', 'min_max_step_control'),
                'type'              => 'number',
                'custom_attributes' => array(
                    'step' => '1',
                    'min'  => '0',
                ),
                'value'             => get_post_meta($variation->ID, '_mmscw_min_qty', true),
                'wrapper_class'     => 'form-row form-row-first'
            ));

            woocommerce_wp_text_input(array(
                'id'                => '_mmscw_max_qty_var[' . $loop . ']',
                'name'              => '_mmscw_max_qty_var[' . $loop . ']',
                'label'             => __('Maximum Quantity', 'min_max_step_control'),
                'desc_tip'          => true,
                'description'       => __('Maximum quantity (0 = unlimited)', 'min_max_step_control'),
                'type'              => 'number',
                'custom_attributes' => array(
                    'step' => '1',
                    'min'  => '0',
                ),
                'value'             => get_post_meta($variation->ID, '_mmscw_max_qty', true),
                'wrapper_class'     => 'form-row form-row-last'
            ));

            woocommerce_wp_text_input(array(
                'id'                => '_mmscw_qty_step_var[' . $loop . ']',
                'name'              => '_mmscw_qty_step_var[' . $loop . ']',
                'label'             => __('Quantity Step', 'min_max_step_control'),
                'desc_tip'          => true,
                'description'       => __('Quantity increment for this variation', 'min_max_step_control'),
                'type'              => 'number',
                'custom_attributes' => array(
                    'step' => '1',
                    'min'  => '1',
                ),
                'value'             => get_post_meta($variation->ID, '_mmscw_qty_step', true),
                'wrapper_class'     => 'form-row form-row-full'
            ));
            ?>
        </div>
        <?php
    }
    
    /**
     * Save variation fields
     * 
     * @param int $variation_id
     * @param int $loop
     */
    public function save_variation_fields($variation_id, $loop) {
        // Save minimum quantity
        if (isset($_POST['_mmscw_min_qty_var'][$loop])) {
            $min_qty = MMSCW_Helper::sanitize_quantity($_POST['_mmscw_min_qty_var'][$loop]);
            update_post_meta($variation_id, '_mmscw_min_qty', $min_qty);
        }
        
        // Save maximum quantity
        if (isset($_POST['_mmscw_max_qty_var'][$loop])) {
            $max_qty = MMSCW_Helper::sanitize_quantity($_POST['_mmscw_max_qty_var'][$loop]);
            update_post_meta($variation_id, '_mmscw_max_qty', $max_qty);
        }
        
        // Save quantity step
        if (isset($_POST['_mmscw_qty_step_var'][$loop])) {
            $step_qty = MMSCW_Helper::sanitize_quantity($_POST['_mmscw_qty_step_var'][$loop]);
            update_post_meta($variation_id, '_mmscw_qty_step', $step_qty);
        }
        
        MMSCW_Helper::log('Variation fields saved', array(
            'variation_id' => $variation_id,
            'loop' => $loop
        ));
    }
}