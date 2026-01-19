<?php
// Get colors (passed from sliding-panel-plugin.php)
$c1 = esc_attr($color1);
$c2 = esc_attr($color2);
?>
<style type="text/css" id="sliding-panel-dynamic-css">
    .sliding-panel-button {
        /* Create a gradient twice as large, repeating the colors */
        background: linear-gradient(135deg, <?php echo $c1; ?> 0%, <?php echo $c2; ?> 50%, <?php echo $c1; ?> 100%);
        background-size: 200% auto;
        background-position: 0% 0%;
        /* This transition includes the original ones + our new background animation */
        transition: background-position 0.4s ease-in-out, 
                    box-shadow 0.3s ease, 
                    transform 0.3s ease;
    }
    .sliding-panel-button:hover {
        /* This slides the gradient to the other end, creating a smooth color-shift effect */
        background-position: 100% 0%;
    }
</style>
<div id="sliding-panel-trigger" class="sliding-panel-trigger">
    <button class="sliding-panel-button">
        <svg class="sliding-panel-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
        </svg>
        <span class="sliding-panel-text"><?php echo esc_html($custom_message); ?></span>
    </button>
</div>

<div id="sliding-panel-overlay" class="sliding-panel-overlay"></div>

<div id="sliding-panel" class="sliding-panel">
    <div class="sliding-panel-header">
        <h3 class="sliding-panel-title"><?php _e('Shop Categories', 'sliding-panel'); ?></h3>
        <button id="sliding-panel-close" class="sliding-panel-close">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>
    
    <div class="sliding-panel-content">
        <p class="sliding-panel-description">
            <?php echo esc_html($custom_message); ?>
        </p>
        
        <div class="sliding-panel-buttons">
            <?php if (!empty($buttons)): ?>
                <?php foreach ($buttons as $button): ?>
                    <a href="<?php echo esc_url(get_term_link($button['category_slug'], 'product_cat')); ?>" 
                       class="sliding-panel-category-button">
                        <div class="button-content">
                            <h4 class="button-name"><?php echo esc_html($button['name']); ?></h4>
                            <p class="button-description">
                                <?php printf(__('Browse %s', 'sliding-panel'), esc_html($button['category_name'])); ?>
                            </p>
                        </div>
                        <svg class="button-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="9,18 15,12 9,6"></polyline>
                        </svg>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-buttons-message">
                    <svg class="no-buttons-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <p><?php _e('No categories configured yet.', 'sliding-panel'); ?></p>
                    <p class="no-buttons-subtitle">
                        <?php _e('Configure buttons from the admin panel.', 'sliding-panel'); ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>