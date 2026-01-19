<?php
/**
 * Frontend Sliding Panel Template
 *
 * Modern template with:
 * - CSS Variables for dynamic colors
 * - ARIA labels for accessibility
 * - Semantic HTML5
 *
 * @package WooCommerce\SlidingPanel
 * @since 2.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Sanitize colors
$primaryColor = esc_attr($color1);
$secondaryColor = esc_attr($color2);
?>

<!-- Dynamic CSS Variables -->
<style id="sliding-panel-dynamic-css">
    :root {
        --sp-primary-gradient-start: <?php echo $primaryColor; ?>;
        --sp-primary-gradient-end: <?php echo $secondaryColor; ?>;
    }
</style>

<!-- Trigger Button -->
<div id="sliding-panel-trigger" class="sliding-panel-trigger" role="region" aria-label="<?php esc_attr_e('Shopping panel trigger', 'sliding-panel'); ?>">
    <button
        class="sliding-panel-button"
        aria-label="<?php esc_attr_e('Open shopping categories panel', 'sliding-panel'); ?>"
        aria-expanded="false"
        aria-controls="sliding-panel"
        type="button">
        <svg
            class="sliding-panel-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
            focusable="false">
            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
        </svg>
        <span class="sliding-panel-text"><?php echo esc_html($customMessage); ?></span>
    </button>
</div>

<!-- Overlay -->
<div
    id="sliding-panel-overlay"
    class="sliding-panel-overlay"
    aria-hidden="true"
    role="presentation"></div>

<!-- Main Panel -->
<aside
    id="sliding-panel"
    class="sliding-panel"
    role="dialog"
    aria-modal="true"
    aria-labelledby="sliding-panel-title"
    aria-hidden="true">

    <!-- Panel Header -->
    <header class="sliding-panel-header">
        <h2 id="sliding-panel-title" class="sliding-panel-title">
            <?php esc_html_e('Shop Categories', 'sliding-panel'); ?>
        </h2>
        <button
            id="sliding-panel-close"
            class="sliding-panel-close"
            type="button"
            aria-label="<?php esc_attr_e('Close categories panel', 'sliding-panel'); ?>">
            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                aria-hidden="true"
                focusable="false">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </header>

    <!-- Panel Content -->
    <div class="sliding-panel-content">
        <p class="sliding-panel-description">
            <?php echo esc_html($customMessage); ?>
        </p>

        <nav
            class="sliding-panel-buttons"
            role="navigation"
            aria-label="<?php esc_attr_e('Product categories', 'sliding-panel'); ?>">
            <?php if (!empty($buttons) && is_array($buttons)): ?>
                <?php foreach ($buttons as $index => $button): ?>
                    <?php
                    // Validate button data
                    if (empty($button['category_slug']) || empty($button['name'])) {
                        continue;
                    }

                    $categoryUrl = get_term_link($button['category_slug'], 'product_cat');

                    // Skip if term link is invalid
                    if (is_wp_error($categoryUrl)) {
                        continue;
                    }

                    $categoryName = !empty($button['category_name']) ? $button['category_name'] : $button['name'];
                    ?>

                    <a
                        href="<?php echo esc_url($categoryUrl); ?>"
                        class="sliding-panel-category-button"
                        role="link"
                        aria-label="<?php
                            /* translators: %s: Category name */
                            echo esc_attr(sprintf(__('Browse %s category', 'sliding-panel'), $categoryName));
                        ?>">
                        <div class="button-content">
                            <h3 class="button-name">
                                <?php echo esc_html($button['name']); ?>
                            </h3>
                            <p class="button-description">
                                <?php
                                    /* translators: %s: Category name */
                                    echo esc_html(sprintf(__('Browse %s', 'sliding-panel'), $categoryName));
                                ?>
                            </p>
                        </div>
                        <svg
                            class="button-arrow"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                            focusable="false">
                            <polyline points="9,18 15,12 9,6"></polyline>
                        </svg>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- No Buttons Message -->
                <div class="no-buttons-message" role="status">
                    <svg
                        class="no-buttons-icon"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        aria-hidden="true"
                        focusable="false">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <p><?php esc_html_e('No categories configured yet.', 'sliding-panel'); ?></p>
                    <p class="no-buttons-subtitle">
                        <?php esc_html_e('Configure buttons from the admin panel.', 'sliding-panel'); ?>
                    </p>
                </div>
            <?php endif; ?>
        </nav>
    </div>
</aside>
