jQuery(document).ready(function($) {
    'use strict';
    
    // Cache DOM elements
    const $trigger = $('#sliding-panel-trigger');
    const $panel = $('#sliding-panel');
    const $overlay = $('#sliding-panel-overlay');
    const $closeBtn = $('#sliding-panel-close');
    const $body = $('body');
    
    // Check if elements exist
    if (!$trigger.length || !$panel.length || !$overlay.length) {
        return;
    }
    
    // Open panel
    function openPanel() {
        $panel.addClass('active');
        $overlay.addClass('active');
        $body.addClass('sliding-panel-open');
        
        // Prevent body scroll
        $body.css('overflow', 'hidden');
        
        // Focus management for accessibility
        $closeBtn.focus();
        
        // Trigger custom event
        $(document).trigger('slidingPanelOpened');
    }
    
    // Close panel
    function closePanel() {
        $panel.removeClass('active');
        $overlay.removeClass('active');
        $body.removeClass('sliding-panel-open');
        
        // Restore body scroll
        $body.css('overflow', '');
        
        // Return focus to trigger button
        $trigger.find('.sliding-panel-button').focus();
        
        // Trigger custom event
        $(document).trigger('slidingPanelClosed');
    }
    
    // Event handlers
    $trigger.on('click', '.sliding-panel-button', function(e) {
        e.preventDefault();
        openPanel();
    });
    
    $closeBtn.on('click', function(e) {
        e.preventDefault();
        closePanel();
    });
    
    $overlay.on('click', function(e) {
        if (e.target === this) {
            closePanel();
        }
    });
    
    // Keyboard navigation
    $(document).on('keydown', function(e) {
        if (!$panel.hasClass('active')) {
            return;
        }
        
        // Close on Escape key
        if (e.keyCode === 27) {
            e.preventDefault();
            closePanel();
        }
        
        // Trap focus within panel
        if (e.keyCode === 9) { // Tab key
            const focusableElements = $panel.find('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
            const firstElement = focusableElements.first();
            const lastElement = focusableElements.last();
            
            if (e.shiftKey) {
                // Shift + Tab
                if ($(document.activeElement).is(firstElement)) {
                    e.preventDefault();
                    lastElement.focus();
                }
            } else {
                // Tab
                if ($(document.activeElement).is(lastElement)) {
                    e.preventDefault();
                    firstElement.focus();
                }
            }
        }
    });
    
    // Handle window resize
    let resizeTimer;
    $(window).on('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            // Adjust panel position if needed
            if ($panel.hasClass('active')) {
                // Force repaint to handle any layout issues
                $panel.hide().show();
            }
        }, 250);
    });
    
    // Smooth scrolling for category links (if they're on the same page)
    $panel.on('click', '.sliding-panel-category-button', function(e) {
        const href = $(this).attr('href');
        
        // If it's an anchor link on the same page
        if (href && href.indexOf('#') === 0) {
            e.preventDefault();
            const target = $(href);
            
            if (target.length) {
                closePanel();
                
                // Smooth scroll to target
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 500);
            }
        }
        
        // For external links, close panel after a short delay
        setTimeout(function() {
            closePanel();
        }, 100);
    });
    
    // Add loading state to buttons
    $panel.on('click', '.sliding-panel-category-button', function() {
        const $button = $(this);
        const originalText = $button.find('.button-name').text();
        
        $button.addClass('loading');
        $button.find('.button-name').text('Loading...');
        
        // Reset after navigation (in case of same-page links)
        setTimeout(function() {
            $button.removeClass('loading');
            $button.find('.button-name').text(originalText);
        }, 2000);
    });
    
    // Initialize panel state
    $panel.removeClass('active');
    $overlay.removeClass('active');
    $body.removeClass('sliding-panel-open');
    
    // Add CSS class to body for styling hooks
    $body.addClass('has-sliding-panel');
    
    // Custom events for developers
    $(document).on('slidingPanelOpened', function() {
        console.log('Sliding panel opened');
    });
    
    $(document).on('slidingPanelClosed', function() {
        console.log('Sliding panel closed');
    });
    
    // Touch/swipe support for mobile
    let startX = 0;
    let currentX = 0;
    let isDragging = false;
    
    $panel.on('touchstart', function(e) {
        startX = e.originalEvent.touches[0].clientX;
        isDragging = true;
    });
    
    $panel.on('touchmove', function(e) {
        if (!isDragging) return;
        
        currentX = e.originalEvent.touches[0].clientX;
        const diffX = currentX - startX;
        
        // Only allow swiping to the right (closing)
        if (diffX > 0) {
            const translateX = Math.min(diffX, $panel.width());
            $panel.css('transform', `translateX(${translateX}px)`);
            
            // Adjust overlay opacity
            const opacity = Math.max(0, 0.5 - (diffX / $panel.width() * 0.5));
            $overlay.css('opacity', opacity);
        }
    });
    
    $panel.on('touchend', function(e) {
        if (!isDragging) return;
        
        const diffX = currentX - startX;
        const threshold = $panel.width() * 0.3; // 30% of panel width
        
        if (diffX > threshold) {
            // Close panel
            closePanel();
        } else {
            // Snap back
            $panel.css('transform', '');
            $overlay.css('opacity', '');
        }
        
        isDragging = false;
        startX = 0;
        currentX = 0;
    });
});