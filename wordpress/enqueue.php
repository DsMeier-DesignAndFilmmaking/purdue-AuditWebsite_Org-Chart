<?php
/**
 * WordPress Asset Enqueuing for Org Chart
 * 
 * Handles enqueuing of CSS and JavaScript files for the org chart
 * Supports both theme and plugin integration
 * 
 * @package OrgChart
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue org chart assets when shortcode is used
 * 
 * This function automatically detects when the org_chart shortcode is used
 * and enqueues the necessary CSS and JavaScript files
 */
function enqueue_org_chart_assets() {
    global $post;
    
    // Check if we're on a page/post that contains the shortcode
    if (is_a($post, 'WP_Post') && has_shortcode($post->post_content, 'org_chart')) {
        enqueue_org_chart_files();
    }
}

/**
 * Enqueue org chart assets on specific pages
 * 
 * Use this function if you want to enqueue assets on specific pages
 * regardless of shortcode usage
 */
function enqueue_org_chart_files() {
    // Get the plugin/theme directory URL
    $org_chart_url = org_chart_get_plugin_url();
    
    // Enqueue CSS
    wp_enqueue_style(
        'org-chart-style',
        $org_chart_url . 'style.css',
        array(), // No dependencies
        org_chart_get_version() // Version for cache busting
    );
    
    // Enqueue JavaScript
    wp_enqueue_script(
        'org-chart-script',
        $org_chart_url . 'script.js',
        array(), // No dependencies
        org_chart_get_version(), // Version for cache busting
        true // Load in footer
    );
    
    // Add inline script for WordPress-specific functionality
    add_wordpress_org_chart_script();
}

/**
 * Add WordPress-specific JavaScript functionality
 */
function add_wordpress_org_chart_script() {
    $script = "
    (function() {
        // WordPress-specific org chart enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Add WordPress body class
            document.body.classList.add('has-org-chart');
            
            // Handle JSON mode with WordPress AJAX if needed
            if (window.renderFromJSON && window.orgChartDataUrl) {
                // Check if we need to use WordPress AJAX for data loading
                if (window.orgChartDataUrl.indexOf('wp-admin/admin-ajax.php') !== -1) {
                    loadOrgChartWithWordPressAjax();
                }
            }
        });
        
        function loadOrgChartWithWordPressAjax() {
            // WordPress AJAX implementation for secure data loading
            var data = {
                action: 'get_org_chart_data',
                nonce: '" . wp_create_nonce('org_chart_nonce') . "'
            };
            
            fetch('" . admin_url('admin-ajax.php') . "', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data) {
                    renderOrgChart(data.data);
                } else {
                    console.error('Failed to load org chart data:', data.data);
                }
            })
            .catch(error => {
                console.error('Error loading org chart:', error);
            });
        }
    })();
    ";
    
    wp_add_inline_script('org-chart-script', $script);
}

/**
 * Get the version number for cache busting
 * 
 * @return string Version number
 */
function org_chart_get_version() {
    // Try to get version from WordPress theme/plugin
    if (function_exists('wp_get_theme')) {
        $theme = wp_get_theme();
        if ($theme->exists()) {
            return $theme->get('Version') ?: '1.0.0';
        }
    }
    
    // Default version
    return '1.0.0';
}

/**
 * Hook into WordPress to enqueue assets
 */
add_action('wp_enqueue_scripts', 'enqueue_org_chart_assets');

/**
 * Alternative: Enqueue assets on all pages (uncomment if needed)
 * add_action('wp_enqueue_scripts', 'enqueue_org_chart_files');
 */

/**
 * Admin AJAX handler for org chart data
 * 
 * This allows secure loading of org chart data through WordPress AJAX
 */
function handle_org_chart_ajax_request() {
    // Verify nonce for security
    if (!wp_verify_nonce($_POST['nonce'], 'org_chart_nonce')) {
        wp_die('Security check failed');
    }
    
    // Get org chart data (this could come from database, custom fields, etc.)
    $org_chart_data = get_org_chart_data_from_source();
    
    if ($org_chart_data) {
        wp_send_json_success($org_chart_data);
    } else {
        wp_send_json_error('No org chart data available');
    }
}

/**
 * Get org chart data from various sources
 * 
 * @return array|false Org chart data or false if not found
 */
function get_org_chart_data_from_source() {
    // Option 1: Get from custom post meta
    $post_id = get_the_ID();
    $meta_data = get_post_meta($post_id, 'org_chart_data', true);
    
    if (!empty($meta_data)) {
        return json_decode($meta_data, true);
    }
    
    // Option 2: Get from theme options
    if (function_exists('get_theme_mod')) {
        $theme_data = get_theme_mod('org_chart_data');
        if (!empty($theme_data)) {
            return json_decode($theme_data, true);
        }
    }
    
    // Option 3: Get from customizer
    if (function_exists('get_option')) {
        $option_data = get_option('org_chart_data');
        if (!empty($option_data)) {
            return json_decode($option_data, true);
        }
    }
    
    // Option 4: Load from file
    $file_path = get_template_directory() . '/org-chart/data.json';
    if (file_exists($file_path)) {
        $file_content = file_get_contents($file_path);
        return json_decode($file_content, true);
    }
    
    return false;
}

// Register AJAX handlers for both logged-in and non-logged-in users
add_action('wp_ajax_get_org_chart_data', 'handle_org_chart_ajax_request');
add_action('wp_ajax_nopriv_get_org_chart_data', 'handle_org_chart_ajax_request');

/**
 * Add admin menu for org chart settings (optional)
 */
function org_chart_admin_menu() {
    add_options_page(
        'Org Chart Settings',
        'Org Chart',
        'manage_options',
        'org-chart-settings',
        'org_chart_admin_page'
    );
}

/**
 * Admin page for org chart settings
 */
function org_chart_admin_page() {
    if (!current_user_can('manage_options')) {
        wp_die('You do not have sufficient permissions to access this page.');
    }
    
    ?>
    <div class="wrap">
        <h1>Org Chart Settings</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('org_chart_settings');
            do_settings_sections('org_chart_settings');
            ?>
            <table class="form-table">
                <tr>
                    <th scope="row">Default Mode</th>
                    <td>
                        <select name="org_chart_default_mode">
                            <option value="html" <?php selected(get_option('org_chart_default_mode'), 'html'); ?>>HTML Mode</option>
                            <option value="json" <?php selected(get_option('org_chart_default_mode'), 'json'); ?>>JSON Mode</option>
                        </select>
                        <p class="description">Choose the default rendering mode for org charts.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Data Source</th>
                    <td>
                        <textarea name="org_chart_data" rows="10" cols="50" class="large-text"><?php echo esc_textarea(get_option('org_chart_data')); ?></textarea>
                        <p class="description">Enter JSON data for the organization chart (JSON mode only).</p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

/**
 * Register settings for org chart
 */
function org_chart_register_settings() {
    register_setting('org_chart_settings', 'org_chart_default_mode');
    register_setting('org_chart_settings', 'org_chart_data');
}
add_action('admin_init', 'org_chart_register_settings');

// Only add admin menu if in admin area
if (is_admin()) {
    add_action('admin_menu', 'org_chart_admin_menu');
}
?>
