/**
 * Product Admin JavaScript
 */
jQuery(document).ready(function($) {
    'use strict';

    /**
     * Validate product fields
     */
    function validateProductFields() {
        var $minQty = $('#_mmscw_min_qty');
        var $maxQty = $('#_mmscw_max_qty');
        var $stepQty = $('#_mmscw_qty_step');

        // Validation on change
        $minQty.add($maxQty).on('change', function() {
            var min = parseInt($minQty.val()) || 0;
            var max = parseInt($maxQty.val()) || 0;

            if (min > 0 && max > 0 && min > max) {
                alert(mmscwProduct.i18n.min_max_error);
                $minQty.focus();
            }
        });

        $stepQty.on('change', function() {
            var step = parseInt($(this).val()) || 0;
            
            if (step < 1 && step !== 0) {
                alert(mmscwProduct.i18n.step_error);
                $(this).val('');
            }
        });
    }

    /**
     * Handle variation fields
     */
    function handleVariationFields() {
        $('.woocommerce_variations').on('change', 'input[name^="_mmscw_"]', function() {
            var $container = $(this).closest('.woocommerce_variation');
            var nameAttr = $container.find('input[name^="_mmscw_min_qty_var"]').attr('name');
            
            if (!nameAttr) return;
            
            var match = nameAttr.match(/\[(\d+)\]/);
            if (!match) return;
            
            var loop = match[1];
            
            var min = parseInt($container.find('input[name="_mmscw_min_qty_var[' + loop + ']"]').val()) || 0;
            var max = parseInt($container.find('input[name="_mmscw_max_qty_var[' + loop + ']"]').val()) || 0;

            if (min > 0 && max > 0 && min > max) {
                alert(mmscwProduct.i18n.min_max_error);
            }
        });
    }

    /**
     * Add visual feedback
     */
    function addVisualFeedback() {
        $('#_mmscw_min_qty, #_mmscw_max_qty, #_mmscw_qty_step').on('focus', function() {
            $(this).parent().addClass('mmscw-field-focused');
        }).on('blur', function() {
            $(this).parent().removeClass('mmscw-field-focused');
        });
    }

    // Initialize
    validateProductFields();
    handleVariationFields();
    addVisualFeedback();
});