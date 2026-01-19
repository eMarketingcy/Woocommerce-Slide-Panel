<?php
/**
 * Plugin Name: WooCommerce Sliding Panel
 * Plugin URI: https://yourwebsite.com
 * Description: A customizable sliding panel that displays WooCommerce category buttons on the frontend
 * Version: 1.0.1
 * Author: Your Name
 * License: GPL v2 or later
 * Text Domain: sliding-panel
 * Requires at least: 5.0
 * Tested up to: 6.4
 * Requires PHP: 7.4
 * WC requires at least: 5.0
 * WC tested up to: 8.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('SLIDING_PANEL_VERSION', '1.0.1'); // Updated version
define('SLIDING_PANEL_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SLIDING_PANEL_PLUGIN_PATH', plugin_dir_path(__FILE__));

class SlidingPanelPlugin {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('wp_footer', array($this, 'render_sliding_panel'));
        add_action('wp_ajax_save_sliding_panel_settings', array($this, 'save_settings'));
        add_action('wp_ajax_get_woocommerce_categories', array($this, 'get_woocommerce_categories'));
        
        // Check if WooCommerce is active
        add_action('admin_notices', array($this, 'check_woocommerce'));
    }
    
    public function init() {
        load_plugin_textdomain('sliding-panel', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    public function check_woocommerce() {
        if (!class_exists('WooCommerce')) {
            echo '<div class="notice notice-error"><p>';
            echo __('WooCommerce Sliding Panel requires WooCommerce to be installed and active.', 'sliding-panel');
            echo '</p></div>';
        }
    }
    
    public function add_admin_menu() {
        add_options_page(
            __('Sliding Panel Settings', 'sliding-panel'),
            __('Sliding Panel', 'sliding-panel'),
            'manage_options',
            'sliding-panel-settings',
            array($this, 'admin_page')
        );
    }
    
    public function enqueue_frontend_scripts() {
        wp_enqueue_style(
            'sliding-panel-frontend',
            SLIDING_PANEL_PLUGIN_URL . 'assets/css/frontend.css',
            array(),
            SLIDING_PANEL_VERSION
        );
        
        wp_enqueue_script(
            'sliding-panel-frontend',
            SLIDING_PANEL_PLUGIN_URL . 'assets/js/frontend.js',
            array('jquery'),
            SLIDING_PANEL_VERSION,
            true
        );
    }
    
    public function enqueue_admin_scripts($hook) {
        if ($hook !== 'settings_page_sliding-panel-settings') {
            return;
        }
        
        // Enqueue WP Color Picker styles
        wp_enqueue_style('wp-color-picker');
        
        wp_enqueue_style(
            'sliding-panel-admin',
            SLIDING_PANEL_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            SLIDING_PANEL_VERSION
        );
        
        wp_enqueue_script(
            'sliding-panel-admin',
            SLIDING_PANEL_PLUGIN_URL . 'assets/js/admin.js',
            // Add 'wp-color-picker' as a dependency
            array('jquery', 'wp-color-picker'),
            SLIDING_PANEL_VERSION,
            true
        );
        
        wp_localize_script('sliding-panel-admin', 'slidingPanelAjax', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('sliding_panel_nonce')
        ));
    }
    
    public function admin_page() {
        $custom_message = get_option('sliding_panel_message', __('Shop by Category', 'sliding-panel'));
        $buttons = get_option('sliding_panel_buttons', array());
        
        // Get saved colors with defaults
        $color1 = get_option('sliding_panel_color1', '#da2e49');
        $color2 = get_option('sliding_panel_color2', '#1d4ed8');
        
        include SLIDING_PANEL_PLUGIN_PATH . 'templates/admin-page.php';
    }
    
    public function render_sliding_panel() {
        if (is_admin()) {
            return;
        }
        
        $custom_message = get_option('sliding_panel_message', __('Shop by Category', 'sliding-panel'));
        $buttons = get_option('sliding_panel_buttons', array());
        
        // Get saved colors with defaults
        $color1 = get_option('sliding_panel_color1', '#da2e49');
        $color2 = get_option('sliding_panel_color2', '#1d4ed8');
        
        include SLIDING_PANEL_PLUGIN_PATH . 'templates/frontend-panel.php';
    }
    
    public function save_settings() {
        check_ajax_referer('sliding_panel_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.'));
        }
        
        $custom_message = sanitize_text_field($_POST['custom_message']);
        
        // Sanitize and save the new color fields
        $color1 = sanitize_hex_color($_POST['color1']);
        $color2 = sanitize_hex_color($_POST['color2']);
        
        $buttons = array();
        
        if (isset($_POST['buttons']) && is_array($_POST['buttons'])) {
            foreach ($_POST['buttons'] as $button) {
                $buttons[] = array(
                    'name' => sanitize_text_field($button['name']),
                    'category_slug' => sanitize_text_field($button['category_slug']),
                    'category_name' => sanitize_text_field($button['category_name'])
                );
            }
        }
        
        update_option('sliding_panel_message', $custom_message);
        update_option('sliding_panel_buttons', $buttons);
        update_option('sliding_panel_color1', $color1);
        update_option('sliding_panel_color2', $color2);
        
        wp_send_json_success(__('Settings saved successfully!', 'sliding-panel'));
    }
    
    public function get_woocommerce_categories() {
        check_ajax_referer('sliding_panel_nonce', 'nonce');
        
        if (!class_exists('WooCommerce')) {
            wp_send_json_error(__('WooCommerce is not active', 'sliding-panel'));
        }
        
        $categories = get_terms(array(
            'taxonomy' => 'product_cat',
            'hide_empty' => false,
        ));
        
        $formatted_categories = array();
        foreach ($categories as $category) {
            $formatted_categories[] = array(
                'slug' => $category->slug,
                'name' => $category->name,
                'count' => $category->count
            );
        }
        
        wp_send_json_success($formatted_categories);
    }
}

// Initialize the plugin
new SlidingPanelPlugin();

// Activation hook
register_activation_hook(__FILE__, 'sliding_panel_activate');
function sliding_panel_activate() {
    // Set default options
    add_option('sliding_panel_message', __('Shop by Category', 'sliding-panel'));
    add_option('sliding_panel_buttons', array());
    // Add default color options
    add_option('sliding_panel_color1', '#da2e49');
    add_option('sliding_panel_color2', '#1d4ed8');
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'sliding_panel_deactivate');
function sliding_panel_deactivate() {
    // Clean up if needed
}