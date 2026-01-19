jQuery(document).ready(function($) {
    'use strict';
    
    // Initialize Color Pickers
    $('.sliding-panel-color-picker').wpColorPicker();
    
    let buttonIndex = $('.button-row').length;
    
    // Add new button
    $('#add-button').on('click', function() {
        const buttonHtml = `
            <div class="button-row" data-index="${buttonIndex}">
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label>Button Name</label>
                        </th>
                        <td>
                            <input type="text" 
                                   name="buttons[${buttonIndex}][name]" 
                                   value="" 
                                   class="regular-text button-name" 
                                   placeholder="Enter button name" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label>WooCommerce Category</label>
                        </th>
                        <td>
                            <select name="buttons[${buttonIndex}][category_slug]" class="category-select">
                                <option value="">Select a category</option>
                            </select>
                            <input type="hidden" 
                                   name="buttons[${buttonIndex}][category_name]" 
                                   value="" 
                                   class="category-name" />
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <button type="button" class="button button-secondary remove-button">
                                Remove Button
                            </button>
                        </td>
                    </tr>
                </table>
                <hr>
            </div>
        `;
        
        $('#buttons-container').append(buttonHtml);
        loadCategories($(`[data-index="${buttonIndex}"] .category-select`));
        buttonIndex++;
        
        // Scroll to new button
        $('html, body').animate({
            scrollTop: $(`[data-index="${buttonIndex-1}"]`).offset().top - 100
        }, 500);
    });
    
    // Remove button
    $(document).on('click', '.remove-button', function() {
        if (confirm('Are you sure you want to remove this button?')) {
            $(this).closest('.button-row').fadeOut(300, function() {
                $(this).remove();
                updateButtonIndices();
            });
        }
    });
    
    // Update button indices after removal
    function updateButtonIndices() {
        $('.button-row').each(function(index) {
            $(this).attr('data-index', index);
            $(this).find('input, select').each(function() {
                const name = $(this).attr('name');
                if (name) {
                    const newName = name.replace(/\[\d+\]/, `[${index}]`);
                    $(this).attr('name', newName);
                }
            });
        });
        buttonIndex = $('.button-row').length;
    }
    
    // Load WooCommerce categories
    function loadCategories($select) {
        $select.html('<option value="">Loading categories...</option>');
        
        $.ajax({
            url: slidingPanelAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'get_woocommerce_categories',
                nonce: slidingPanelAjax.nonce
            },
            success: function(response) {
                if (response.success) {
                    let options = '<option value="">Select a category</option>';
                    $.each(response.data, function(index, category) {
                        options += `<option value="${category.slug}">${category.name} (${category.count})</option>`;
                    });
                    $select.html(options);
                } else {
                    $select.html('<option value="">Error loading categories</option>');
                    console.error('Error loading categories:', response.data);
                }
            },
            error: function(xhr, status, error) {
                $select.html('<option value="">Error loading categories</option>');
                console.error('AJAX error:', error);
            }
        });
    }
    
    // Handle category selection
    $(document).on('change', '.category-select', function() {
        const selectedText = $(this).find('option:selected').text();
        const categoryName = selectedText.replace(/\s*\(\d+\)$/, ''); // Remove count
        $(this).siblings('.category-name').val(categoryName);
    });
    
    // Load categories for existing selects
    $('.category-select').each(function() {
        if ($(this).find('option').length <= 1) {
            loadCategories($(this));
        }
    });
    
    // Form submission
    $('#sliding-panel-form').on('submit', function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const $submitBtn = $form.find('#submit');
        const $status = $('#save-status');
        
        // Validate form
        let isValid = true;
        $('.error-field').removeClass('error-field');
        $('.error-message').remove();
        
        // Check custom message
        const customMessage = $('#custom_message').val().trim();
        if (!customMessage) {
            $('#custom_message').addClass('error-field');
            $('#custom_message').after('<span class="error-message">Custom message is required</span>');
            isValid = false;
        }
        
        // Check buttons
        $('.button-row').each(function() {
            const $row = $(this);
            const buttonName = $row.find('.button-name').val().trim();
            const categorySlug = $row.find('.category-select').val();
            
            if (!buttonName) {
                $row.find('.button-name').addClass('error-field');
                $row.find('.button-name').after('<span class="error-message">Button name is required</span>');
                isValid = false;
            }
            
            if (!categorySlug) {
                $row.find('.category-select').addClass('error-field');
                $row.find('.category-select').after('<span class="error-message">Please select a category</span>');
                isValid = false;
            }
        });
        
        if (!isValid) {
            $status.removeClass('success').addClass('error').text('Please fix the errors above');
            // Scroll to first error
            $('html, body').animate({
                scrollTop: $('.error-field').first().offset().top - 100
            }, 500);
            return;
        }
        
        // Show loading state
        $submitBtn.prop('disabled', true).val('Saving...');
        $status.removeClass('success error').html('<span class="spinner"></span> Saving...');
        
        // Prepare data
        const formData = {
            action: 'save_sliding_panel_settings',
            nonce: slidingPanelAjax.nonce,
            custom_message: customMessage,
            // ADD NEW COLOR FIELDS
            color1: $('#sliding_panel_color1').val(),
            color2: $('#sliding_panel_color2').val(),
            buttons: []
        };
        
        $('.button-row').each(function() {
            const $row = $(this);
            formData.buttons.push({
                name: $row.find('.button-name').val().trim(),
                category_slug: $row.find('.category-select').val(),
                category_name: $row.find('.category-name').val()
            });
        });
        
        // Submit form
        $.ajax({
            url: slidingPanelAjax.ajaxurl,
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $status.removeClass('error').addClass('success').text(response.data);
                    
                    // Show success animation
                    $form.addClass('success-animation');
                    setTimeout(function() {
                        $form.removeClass('success-animation');
                    }, 2000);
                } else {
                    $status.removeClass('success').addClass('error').text(response.data || 'An error occurred');
                }
            },
            error: function(xhr, status, error) {
                $status.removeClass('success').addClass('error').text('Network error: ' + error);
                console.error('Save error:', error);
            },
            complete: function() {
                $submitBtn.prop('disabled', false).val('Save Settings');
                
                // Clear status after 5 seconds
                setTimeout(function() {
                    $status.text('');
                }, 5000);
            }
        });
    });
    
    // Auto-save draft (optional feature)
    let autoSaveTimer;
    $('input, select, textarea').on('input change', function() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(function() {
            // Could implement auto-save functionality here
            console.log('Auto-save triggered');
        }, 5000);
    });
    
    // Sortable buttons (if you want drag-and-drop reordering)
    if (typeof $.fn.sortable !== 'undefined') {
        $('#buttons-container').sortable({
            handle: '.button-row',
            placeholder: 'button-row-placeholder',
            update: function() {
                updateButtonIndices();
            }
        });
    }
    
    // Success animation CSS
    $('<style>')
        .prop('type', 'text/css')
        .html(`
            .success-animation {
                animation: successPulse 0.6s ease-in-out;
            }
            @keyframes successPulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.02); }
                100% { transform: scale(1); }
            }
        `)
        .appendTo('head');
});