/**
 * Admin JavaScript for Min Max Step Controller
 */
jQuery(document).ready(function($) {
    'use strict';

    // Tab switching functionality
    $('.nav-tab').on('click', function(e) {
        e.preventDefault();
        $('.nav-tab').removeClass('nav-tab-active');
        $(this).addClass('nav-tab-active');
        $('.tab-content').hide();
        $($(this).attr('href') + '-content').show();
    });

    // Bulk apply functionality
    $('#mmscw-bulk-apply').on('click', function() {
        if (!confirm(mmscwAdmin.i18n.confirm_apply)) {
            return;
        }
        
        var $btn = $(this);
        var $spinner = $btn.next('.spinner');
        var $result = $('#mmscw-bulk-result');
        
        $btn.prop('disabled', true);
        $spinner.addClass('is-active');
        $result.text(mmscwAdmin.i18n.processing);
        
        $.ajax({
            url: mmscwAdmin.ajaxurl,
            type: 'POST',
            data: {
                action: 'mmscw_bulk_apply',
                nonce: mmscwAdmin.nonce
            },
            success: function(response) {
                $spinner.removeClass('is-active');
                $btn.prop('disabled', false);
                if (response.success) {
                    $result.html('<span style="color: green;">✓ ' + response.data.message + '</span>');
                } else {
                    $result.html('<span style="color: red;">✗ ' + response.data.message + '</span>');
                }
            },
            error: function(xhr, status, error) {
                $spinner.removeClass('is-active');
                $btn.prop('disabled', false);
                $result.html('<span style="color: red;">✗ Error: ' + error + '</span>');
            }
        });
    });

    // Bulk reset functionality
    $('#mmscw-bulk-reset').on('click', function() {
        if (!confirm(mmscwAdmin.i18n.confirm_reset)) {
            return;
        }
        
        var $btn = $(this);
        var $spinner = $btn.next('.spinner');
        var $result = $('#mmscw-reset-result');
        
        $btn.prop('disabled', true);
        $spinner.addClass('is-active');
        $result.text(mmscwAdmin.i18n.processing);
        
        $.ajax({
            url: mmscwAdmin.ajaxurl,
            type: 'POST',
            data: {
                action: 'mmscw_bulk_reset',
                nonce: mmscwAdmin.nonce
            },
            success: function(response) {
                $spinner.removeClass('is-active');
                $btn.prop('disabled', false);
                if (response.success) {
                    $result.html('<span style="color: green;">✓ ' + response.data.message + '</span>');
                } else {
                    $result.html('<span style="color: red;">✗ ' + response.data.message + '</span>');
                }
            },
            error: function(xhr, status, error) {
                $spinner.removeClass('is-active');
                $btn.prop('disabled', false);
                $result.html('<span style="color: red;">✗ Error: ' + error + '</span>');
            }
        });
    });

    // Form validation
    $('form').on('submit', function(e) {
        var globalMin = parseInt($('#mmscw_global_min_qty').val()) || 0;
        var globalMax = parseInt($('#mmscw_global_max_qty').val()) || 0;
        var globalStep = parseInt($('#mmscw_global_step_qty').val()) || 1;

        // Validate min is not greater than max
        if (globalMax > 0 && globalMin > globalMax) {
            e.preventDefault();
            alert('Minimum quantity cannot be greater than maximum quantity.');
            return false;
        }

        // Validate step is positive
        if (globalStep < 1) {
            e.preventDefault();
            alert('Step quantity must be at least 1.');
            return false;
        }
    });
});