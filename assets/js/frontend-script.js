/**
 * Frontend JavaScript for Min Max Step Controller
 */
jQuery(document).ready(function($) {
    'use strict';

    /**
     * Real-time quantity validation on product page
     */
    function validateQuantityInput() {
        var $quantityInput = $('.quantity input.qty');
        
        if ($quantityInput.length === 0) {
            return;
        }

        $quantityInput.each(function() {
            var $input = $(this);
            var min = parseInt($input.attr('min')) || 1;
            var max = parseInt($input.attr('max')) || Infinity;
            var step = parseInt($input.attr('step')) || 1;

            // Validate on change
            $input.on('change', function() {
                var value = parseInt($(this).val()) || min;

                // Clamp to min/max
                if (value < min) {
                    $(this).val(min);
                    showValidationMessage('min', min);
                } else if (max !== Infinity && value > max) {
                    $(this).val(max);
                    showValidationMessage('max', max);
                } else if ((value - min) % step !== 0) {
                    // Adjust to nearest valid step
                    var adjustedValue = Math.round((value - min) / step) * step + min;
                    $(this).val(adjustedValue);
                    showValidationMessage('step', step);
                }
            });

            // Validate on input (keyup)
            $input.on('input', function() {
                var value = parseInt($(this).val());
                
                if (isNaN(value)) {
                    return;
                }

                // Visual feedback for invalid values
                if (value < min || (max !== Infinity && value > max) || (value - min) % step !== 0) {
                    $(this).addClass('mmscw-invalid');
                } else {
                    $(this).removeClass('mmscw-invalid');
                }
            });
        });
    }

    /**
     * Show validation message
     */
    function showValidationMessage(type, value) {
        var message = '';
        
        switch(type) {
            case 'min':
                message = mmscwFrontend.i18n.min_error.replace('%s', value);
                break;
            case 'max':
                message = mmscwFrontend.i18n.max_error.replace('%s', value);
                break;
            case 'step':
                message = mmscwFrontend.i18n.step_error.replace('%s', value);
                break;
        }

        // Remove existing validation messages
        $('.mmscw-validation-message').remove();

        // Add new message
        var $message = $('<div class="mmscw-validation-message">' + message + '</div>');
        $('.quantity').after($message);

        // Auto-hide after 3 seconds
        setTimeout(function() {
            $message.fadeOut(function() {
                $(this).remove();
            });
        }, 3000);
    }

    /**
     * Cart page quantity validation
     */
    function validateCartQuantities() {
        $('.cart_item .qty').each(function() {
            var $input = $(this);
            var min = parseInt($input.attr('min')) || 1;
            var max = parseInt($input.attr('max')) || Infinity;
            var step = parseInt($input.attr('step')) || 1;

            $input.on('change', function() {
                var value = parseInt($(this).val()) || min;

                // Validate and adjust
                if (value < min) {
                    $(this).val(min);
                } else if (max !== Infinity && value > max) {
                    $(this).val(max);
                } else if ((value - min) % step !== 0) {
                    var adjustedValue = Math.round((value - min) / step) * step + min;
                    $(this).val(adjustedValue);
                }
            });
        });
    }

    /**
     * Initialize validation
     */
    function init() {
        validateQuantityInput();
        validateCartQuantities();

        // Re-initialize on AJAX cart updates
        $(document.body).on('updated_cart_totals', function() {
            validateCartQuantities();
        });

        // Re-initialize for variable products
        $('.variations_form').on('found_variation', function() {
            setTimeout(validateQuantityInput, 100);
        });
    }

    // Initialize when DOM is ready
    init();

    // Re-initialize on AJAX complete
    $(document).ajaxComplete(function() {
        init();
    });
});