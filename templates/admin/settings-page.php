<?php
/**
 * Settings Page Template
 * 
 * @package MMSCW
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap mmscw-settings-wrap">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    
    <?php settings_errors(); ?>
    
    <h2 class="nav-tab-wrapper">
        <a href="#general" class="nav-tab nav-tab-active" id="general-tab">
            <?php _e('General Settings', 'min_max_step_control'); ?>
        </a>
        <a href="#messages" class="nav-tab" id="messages-tab">
            <?php _e('Error Messages', 'min_max_step_control'); ?>
        </a>
        <a href="#bulk" class="nav-tab" id="bulk-tab">
            <?php _e('Bulk Actions', 'min_max_step_control'); ?>
        </a>
    </h2>

    <form method="post" action="options.php">
        <?php settings_fields('mmscw_settings_group'); ?>
        
        <!-- General Settings Tab -->
        <div id="general-content" class="tab-content">
            <table class="form-table">
                <tr>
                    <th colspan="2">
                        <h2><?php _e('Global Default Values', 'min_max_step_control'); ?></h2>
                    </th>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="mmscw_global_min_qty">
                            <?php _e('Default Minimum Quantity', 'min_max_step_control'); ?>
                        </label>
                    </th>
                    <td>
                        <input type="number" 
                               id="mmscw_global_min_qty" 
                               name="mmscw_global_min_qty" 
                               value="<?php echo esc_attr(get_option('mmscw_global_min_qty', '')); ?>" 
                               min="0" 
                               step="1" 
                               class="regular-text" />
                        <p class="description">
                            <?php _e('Set a default minimum quantity for all products (leave empty for no default)', 'min_max_step_control'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="mmscw_global_max_qty">
                            <?php _e('Default Maximum Quantity', 'min_max_step_control'); ?>
                        </label>
                    </th>
                    <td>
                        <input type="number" 
                               id="mmscw_global_max_qty" 
                               name="mmscw_global_max_qty" 
                               value="<?php echo esc_attr(get_option('mmscw_global_max_qty', '')); ?>" 
                               min="0" 
                               step="1" 
                               class="regular-text" />
                        <p class="description">
                            <?php _e('Set a default maximum quantity for all products (0 or empty = unlimited)', 'min_max_step_control'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="mmscw_global_step_qty">
                            <?php _e('Default Quantity Step', 'min_max_step_control'); ?>
                        </label>
                    </th>
                    <td>
                        <input type="number" 
                               id="mmscw_global_step_qty" 
                               name="mmscw_global_step_qty" 
                               value="<?php echo esc_attr(get_option('mmscw_global_step_qty', '')); ?>" 
                               min="1" 
                               step="1" 
                               class="regular-text" />
                        <p class="description">
                            <?php _e('Set a default quantity increment for all products (leave empty for no default)', 'min_max_step_control'); ?>
                        </p>
                    </td>
                </tr>
                
                <tr>
                    <th colspan="2">
                        <h2><?php _e('Plugin Options', 'min_max_step_control'); ?></h2>
                    </th>
                </tr>
                <tr>
                    <th scope="row">
                        <?php _e('Apply Defaults to All Products', 'min_max_step_control'); ?>
                    </th>
                    <td>
                        <label>
                            <input type="checkbox" 
                                   name="mmscw_apply_to_all" 
                                   value="1" 
                                   <?php checked(get_option('mmscw_apply_to_all'), 1); ?> />
                            <?php _e('Use global defaults for products without individual settings', 'min_max_step_control'); ?>
                        </label>
                        <p class="description">
                            <?php _e('When enabled, products without custom min/max/step values will use the global defaults above', 'min_max_step_control'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <?php _e('Show Product Page Notice', 'min_max_step_control'); ?>
                    </th>
                    <td>
                        <label>
                            <input type="checkbox" 
                                   name="mmscw_show_notice" 
                                   value="1" 
                                   <?php checked(get_option('mmscw_show_notice'), 1); ?> />
                            <?php _e('Display quantity restrictions on product pages', 'min_max_step_control'); ?>
                        </label>
                        <p class="description">
                            <?php _e('Show a notice to customers about min/max/step requirements', 'min_max_step_control'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <?php _e('Enable Debug Mode', 'min_max_step_control'); ?>
                    </th>
                    <td>
                        <label>
                            <input type="checkbox" 
                                   name="mmscw_enable_debug" 
                                   value="1" 
                                   <?php checked(get_option('mmscw_enable_debug'), 1); ?> />
                            <?php _e('Show debug information on product edit pages', 'min_max_step_control'); ?>
                        </label>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Error Messages Tab -->
        <div id="messages-content" class="tab-content" style="display:none;">
            <table class="form-table">
                <tr>
                    <th colspan="2">
                        <h2><?php _e('Customize Error Messages', 'min_max_step_control'); ?></h2>
                        <p class="description">
                            <?php _e('Use %s as placeholder for the quantity value', 'min_max_step_control'); ?>
                        </p>
                    </th>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="mmscw_min_error_msg">
                            <?php _e('Minimum Quantity Error', 'min_max_step_control'); ?>
                        </label>
                    </th>
                    <td>
                        <input type="text" 
                               id="mmscw_min_error_msg" 
                               name="mmscw_min_error_msg" 
                               value="<?php echo esc_attr(get_option('mmscw_min_error_msg', __('The minimum quantity for this product is %s.', 'min_max_step_control'))); ?>" 
                               class="large-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="mmscw_max_error_msg">
                            <?php _e('Maximum Quantity Error', 'min_max_step_control'); ?>
                        </label>
                    </th>
                    <td>
                        <input type="text" 
                               id="mmscw_max_error_msg" 
                               name="mmscw_max_error_msg" 
                               value="<?php echo esc_attr(get_option('mmscw_max_error_msg', __('The maximum quantity for this product is %s.', 'min_max_step_control'))); ?>" 
                               class="large-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="mmscw_step_error_msg">
                            <?php _e('Step Quantity Error', 'min_max_step_control'); ?>
                        </label>
                    </th>
                    <td>
                        <input type="text" 
                               id="mmscw_step_error_msg" 
                               name="mmscw_step_error_msg" 
                               value="<?php echo esc_attr(get_option('mmscw_step_error_msg', __('Please enter quantity in increments of %s.', 'min_max_step_control'))); ?>" 
                               class="large-text" />
                    </td>
                </tr>
            </table>
        </div>

        <!-- Bulk Actions Tab -->
        <div id="bulk-content" class="tab-content" style="display:none;">
            <table class="form-table">
                <tr>
                    <th colspan="2">
                        <h2><?php _e('Bulk Update Products', 'min_max_step_control'); ?></h2>
                        <p class="description">
                            <?php _e('Apply settings to all products at once', 'min_max_step_control'); ?>
                        </p>
                    </th>
                </tr>
            </table>
            
            <div class="mmscw-bulk-action-box">
                <h3><?php _e('Apply to All Products', 'min_max_step_control'); ?></h3>
                <p>
                    <?php _e('This will apply the global default values to ALL products, overwriting existing individual settings.', 'min_max_step_control'); ?>
                </p>
                <button type="button" class="button button-secondary" id="mmscw-bulk-apply">
                    <?php _e('Apply Defaults to All Products', 'min_max_step_control'); ?>
                </button>
                <span class="spinner"></span>
                <span id="mmscw-bulk-result"></span>
            </div>
            
            <div class="mmscw-bulk-action-box">
                <h3><?php _e('Reset All Products', 'min_max_step_control'); ?></h3>
                <p>
                    <?php _e('Remove all min/max/step settings from all products.', 'min_max_step_control'); ?>
                </p>
                <button type="button" class="button button-secondary" id="mmscw-bulk-reset">
                    <?php _e('Reset All Products', 'min_max_step_control'); ?>
                </button>
                <span class="spinner"></span>
                <span id="mmscw-reset-result"></span>
            </div>
        </div>

        <?php submit_button(); ?>
    </form>
</div>