<?php
/**
 * Plugin Name: WooCommerce Sliding Panel
 * Plugin URI: https://yourwebsite.com
 * Description: A modern, customizable sliding panel with glassmorphism design that displays WooCommerce category buttons
 * Version: 2.0.0
 * Author: Your Name
 * License: GPL v2 or later
 * Text Domain: sliding-panel
 * Requires at least: 6.0
 * Tested up to: 6.7
 * Requires PHP: 8.0
 * WC requires at least: 7.0
 * WC tested up to: 9.0
 */

declare(strict_types=1);

namespace WooCommerce\SlidingPanel;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('SLIDING_PANEL_VERSION', '2.0.0');
define('SLIDING_PANEL_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SLIDING_PANEL_PLUGIN_PATH', plugin_dir_path(__FILE__));

/**
 * Main Sliding Panel Plugin Class
 *
 * Modern implementation with PHP 8.0+ features:
 * - Type declarations
 * - Constructor property promotion
 * - Null-safe operators
 * - Named arguments
 *
 * @since 2.0.0
 */
class SlidingPanelPlugin {

    /**
     * Plugin instance
     */
    private static ?self $instance = null;

    /**
     * Default color values
     */
    private const DEFAULT_COLOR_1 = '#da2e49';
    private const DEFAULT_COLOR_2 = '#1d4ed8';
    private const DEFAULT_MESSAGE = 'Shop by Category';

    /**
     * Option keys
     */
    private const OPTION_MESSAGE = 'sliding_panel_message';
    private const OPTION_BUTTONS = 'sliding_panel_buttons';
    private const OPTION_COLOR_1 = 'sliding_panel_color1';
    private const OPTION_COLOR_2 = 'sliding_panel_color2';

    /**
     * Constructor - Initialize plugin hooks
     */
    private function __construct() {
        $this->initHooks();
    }

    /**
     * Get singleton instance
     *
     * @return self
     */
    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Initialize WordPress hooks
     *
     * @return void
     */
    private function initHooks(): void {
        add_action('init', [$this, 'init']);
        add_action('admin_menu', [$this, 'addAdminMenu']);
        add_action('wp_enqueue_scripts', [$this, 'enqueueFrontendAssets']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAdminAssets']);
        add_action('wp_footer', [$this, 'renderSlidingPanel']);
        add_action('admin_notices', [$this, 'checkWooCommerce']);

        // AJAX endpoints
        add_action('wp_ajax_save_sliding_panel_settings', [$this, 'saveSettings']);
        add_action('wp_ajax_get_woocommerce_categories', [$this, 'getWooCommerceCategories']);

        // REST API endpoints
        add_action('rest_api_init', [$this, 'registerRestRoutes']);
    }

    /**
     * Initialize plugin text domain
     *
     * @return void
     */
    public function init(): void {
        load_plugin_textdomain(
            'sliding-panel',
            false,
            dirname(plugin_basename(__FILE__)) . '/languages'
        );
    }

    /**
     * Check if WooCommerce is active and display notice if not
     *
     * @return void
     */
    public function checkWooCommerce(): void {
        if (!$this->isWooCommerceActive()) {
            $this->displayAdminNotice(
                __('WooCommerce Sliding Panel requires WooCommerce to be installed and active.', 'sliding-panel'),
                'error'
            );
        }
    }

    /**
     * Check if WooCommerce is active
     *
     * @return bool
     */
    private function isWooCommerceActive(): bool {
        return class_exists('WooCommerce');
    }

    /**
     * Display admin notice
     *
     * @param string $message
     * @param string $type (error|warning|success|info)
     * @return void
     */
    private function displayAdminNotice(string $message, string $type = 'info'): void {
        echo sprintf(
            '<div class="notice notice-%s"><p>%s</p></div>',
            esc_attr($type),
            esc_html($message)
        );
    }

    /**
     * Add admin menu page
     *
     * @return void
     */
    public function addAdminMenu(): void {
        add_options_page(
            title: __('Sliding Panel Settings', 'sliding-panel'),
            menu_title: __('Sliding Panel', 'sliding-panel'),
            capability: 'manage_options',
            menu_slug: 'sliding-panel-settings',
            callback: [$this, 'renderAdminPage']
        );
    }

    /**
     * Enqueue frontend assets (CSS & JS)
     *
     * @return void
     */
    public function enqueueFrontendAssets(): void {
        // CSS
        wp_enqueue_style(
            handle: 'sliding-panel-frontend',
            src: SLIDING_PANEL_PLUGIN_URL . 'assets/css/frontend.css',
            deps: [],
            ver: SLIDING_PANEL_VERSION,
            media: 'all'
        );

        // JavaScript - No jQuery dependency
        wp_enqueue_script(
            handle: 'sliding-panel-frontend',
            src: SLIDING_PANEL_PLUGIN_URL . 'assets/js/frontend.js',
            deps: [], // Removed jQuery dependency
            ver: SLIDING_PANEL_VERSION,
            args: ['in_footer' => true, 'strategy' => 'defer']
        );
    }

    /**
     * Enqueue admin assets (CSS & JS)
     *
     * @param string $hook Current admin page hook
     * @return void
     */
    public function enqueueAdminAssets(string $hook): void {
        // Only load on our settings page
        if ($hook !== 'settings_page_sliding-panel-settings') {
            return;
        }

        // WP Color Picker
        wp_enqueue_style('wp-color-picker');

        // Admin CSS
        wp_enqueue_style(
            handle: 'sliding-panel-admin',
            src: SLIDING_PANEL_PLUGIN_URL . 'assets/css/admin.css',
            deps: [],
            ver: SLIDING_PANEL_VERSION
        );

        // Admin JS
        wp_enqueue_script(
            handle: 'sliding-panel-admin',
            src: SLIDING_PANEL_PLUGIN_URL . 'assets/js/admin.js',
            deps: ['jquery', 'wp-color-picker'],
            ver: SLIDING_PANEL_VERSION,
            args: true
        );

        // Localize script with AJAX data
        wp_localize_script(
            handle: 'sliding-panel-admin',
            object_name: 'slidingPanelAjax',
            l10n: [
                'ajaxurl' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('sliding_panel_nonce'),
                'i18n' => [
                    'confirmDelete' => __('Are you sure you want to remove this button?', 'sliding-panel'),
                    'saveSuccess' => __('Settings saved successfully!', 'sliding-panel'),
                    'saveError' => __('Error saving settings. Please try again.', 'sliding-panel'),
                ]
            ]
        );
    }

    /**
     * Render admin settings page
     *
     * @return void
     */
    public function renderAdminPage(): void {
        $customMessage = $this->getOption(self::OPTION_MESSAGE, __(self::DEFAULT_MESSAGE, 'sliding-panel'));
        $buttons = $this->getOption(self::OPTION_BUTTONS, []);
        $color1 = $this->getOption(self::OPTION_COLOR_1, self::DEFAULT_COLOR_1);
        $color2 = $this->getOption(self::OPTION_COLOR_2, self::DEFAULT_COLOR_2);

        require_once SLIDING_PANEL_PLUGIN_PATH . 'templates/admin-page.php';
    }

    /**
     * Render sliding panel on frontend
     *
     * @return void
     */
    public function renderSlidingPanel(): void {
        // Don't render in admin
        if (is_admin()) {
            return;
        }

        $customMessage = $this->getOption(self::OPTION_MESSAGE, __(self::DEFAULT_MESSAGE, 'sliding-panel'));
        $buttons = $this->getOption(self::OPTION_BUTTONS, []);
        $color1 = $this->getOption(self::OPTION_COLOR_1, self::DEFAULT_COLOR_1);
        $color2 = $this->getOption(self::OPTION_COLOR_2, self::DEFAULT_COLOR_2);

        require_once SLIDING_PANEL_PLUGIN_PATH . 'templates/frontend-panel.php';
    }

    /**
     * Save panel settings via AJAX
     *
     * @return void
     */
    public function saveSettings(): void {
        // Verify nonce
        check_ajax_referer('sliding_panel_nonce', 'nonce');

        // Check permissions
        if (!current_user_can('manage_options')) {
            wp_send_json_error([
                'message' => __('You do not have sufficient permissions to access this page.', 'sliding-panel')
            ], 403);
        }

        // Sanitize and validate inputs
        $customMessage = sanitize_text_field($_POST['custom_message'] ?? '');
        $color1 = sanitize_hex_color($_POST['color1'] ?? self::DEFAULT_COLOR_1) ?: self::DEFAULT_COLOR_1;
        $color2 = sanitize_hex_color($_POST['color2'] ?? self::DEFAULT_COLOR_2) ?: self::DEFAULT_COLOR_2;

        $buttons = $this->sanitizeButtons($_POST['buttons'] ?? []);

        // Update options
        update_option(self::OPTION_MESSAGE, $customMessage);
        update_option(self::OPTION_BUTTONS, $buttons);
        update_option(self::OPTION_COLOR_1, $color1);
        update_option(self::OPTION_COLOR_2, $color2);

        wp_send_json_success([
            'message' => __('Settings saved successfully!', 'sliding-panel')
        ]);
    }

    /**
     * Sanitize buttons array
     *
     * @param array $buttons
     * @return array
     */
    private function sanitizeButtons(array $buttons): array {
        if (!is_array($buttons)) {
            return [];
        }

        return array_map(function($button) {
            return [
                'name' => sanitize_text_field($button['name'] ?? ''),
                'category_slug' => sanitize_text_field($button['category_slug'] ?? ''),
                'category_name' => sanitize_text_field($button['category_name'] ?? '')
            ];
        }, $buttons);
    }

    /**
     * Get WooCommerce categories via AJAX
     *
     * @return void
     */
    public function getWooCommerceCategories(): void {
        check_ajax_referer('sliding_panel_nonce', 'nonce');

        if (!$this->isWooCommerceActive()) {
            wp_send_json_error([
                'message' => __('WooCommerce is not active', 'sliding-panel')
            ], 400);
        }

        $categories = get_terms([
            'taxonomy' => 'product_cat',
            'hide_empty' => false,
        ]);

        if (is_wp_error($categories)) {
            wp_send_json_error([
                'message' => $categories->get_error_message()
            ], 500);
        }

        $formattedCategories = array_map(function($category) {
            return [
                'slug' => $category->slug,
                'name' => $category->name,
                'count' => $category->count
            ];
        }, $categories);

        wp_send_json_success($formattedCategories);
    }

    /**
     * Register REST API routes
     *
     * @return void
     */
    public function registerRestRoutes(): void {
        register_rest_route('sliding-panel/v1', '/categories', [
            'methods' => 'GET',
            'callback' => [$this, 'restGetCategories'],
            'permission_callback' => '__return_true'
        ]);

        register_rest_route('sliding-panel/v1', '/settings', [
            'methods' => 'GET',
            'callback' => [$this, 'restGetSettings'],
            'permission_callback' => '__return_true'
        ]);
    }

    /**
     * REST API: Get categories
     *
     * @param \WP_REST_Request $request
     * @return \WP_REST_Response
     */
    public function restGetCategories(\WP_REST_Request $request): \WP_REST_Response {
        if (!$this->isWooCommerceActive()) {
            return new \WP_REST_Response([
                'error' => __('WooCommerce is not active', 'sliding-panel')
            ], 400);
        }

        $categories = get_terms([
            'taxonomy' => 'product_cat',
            'hide_empty' => false,
        ]);

        if (is_wp_error($categories)) {
            return new \WP_REST_Response([
                'error' => $categories->get_error_message()
            ], 500);
        }

        $data = array_map(fn($cat) => [
            'slug' => $cat->slug,
            'name' => $cat->name,
            'count' => $cat->count,
            'url' => get_term_link($cat)
        ], $categories);

        return new \WP_REST_Response($data, 200);
    }

    /**
     * REST API: Get current settings
     *
     * @param \WP_REST_Request $request
     * @return \WP_REST_Response
     */
    public function restGetSettings(\WP_REST_Request $request): \WP_REST_Response {
        $settings = [
            'message' => $this->getOption(self::OPTION_MESSAGE, self::DEFAULT_MESSAGE),
            'buttons' => $this->getOption(self::OPTION_BUTTONS, []),
            'colors' => [
                'primary' => $this->getOption(self::OPTION_COLOR_1, self::DEFAULT_COLOR_1),
                'secondary' => $this->getOption(self::OPTION_COLOR_2, self::DEFAULT_COLOR_2),
            ]
        ];

        return new \WP_REST_Response($settings, 200);
    }

    /**
     * Get option with type safety
     *
     * @param string $option
     * @param mixed $default
     * @return mixed
     */
    private function getOption(string $option, mixed $default = ''): mixed {
        return get_option($option, $default);
    }
}

// Initialize the plugin using singleton pattern
add_action('plugins_loaded', function() {
    \WooCommerce\SlidingPanel\SlidingPanelPlugin::getInstance();
});

/**
 * Activation hook - Set default options
 *
 * @return void
 */
function activateSlidingPanel(): void {
    add_option('sliding_panel_message', __('Shop by Category', 'sliding-panel'));
    add_option('sliding_panel_buttons', []);
    add_option('sliding_panel_color1', '#da2e49');
    add_option('sliding_panel_color2', '#1d4ed8');

    // Flush rewrite rules for REST API
    flush_rewrite_rules();
}

register_activation_hook(__FILE__, __NAMESPACE__ . '\\activateSlidingPanel');

/**
 * Deactivation hook - Clean up
 *
 * @return void
 */
function deactivateSlidingPanel(): void {
    // Clean up if needed
    flush_rewrite_rules();
}

register_deactivation_hook(__FILE__, __NAMESPACE__ . '\\deactivateSlidingPanel');
