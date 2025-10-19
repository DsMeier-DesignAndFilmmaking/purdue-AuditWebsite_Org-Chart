<?php
/**
 * WordPress Org Chart Shortcode
 * 
 * Registers a shortcode [org_chart] to output the org chart container
 * Supports both static HTML and dynamic JSON rendering modes
 * 
 * @package OrgChart
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register the org_chart shortcode
 * 
 * Usage: [org_chart mode="html|json" data_url="/path/to/data.json"]
 * 
 * @param array $atts Shortcode attributes
 * @return string HTML output
 */
function org_chart_shortcode($atts) {
    // Parse shortcode attributes
    $atts = shortcode_atts(array(
        'mode' => 'html',
        'data_url' => '',
        'title' => 'Organization Chart',
        'class' => ''
    ), $atts);
    
    // Sanitize attributes
    $mode = sanitize_text_field($atts['mode']);
    $data_url = esc_url_raw($atts['data_url']);
    $title = sanitize_text_field($atts['title']);
    $class = sanitize_html_class($atts['class']);
    
    // Start output buffering
    ob_start();
    ?>
    
    <div class="wp-org-chart <?php echo esc_attr($class); ?>" 
         data-mode="<?php echo esc_attr($mode); ?>"
         data-url="<?php echo esc_attr($data_url); ?>">
        
        <?php if (!empty($title)): ?>
            <h2 class="org-chart-title"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>
        
        <div id="org-chart" class="org-chart <?php echo esc_attr($mode); ?>-mode">
            <?php if ($mode === 'html'): ?>
                <!-- Static HTML version -->
                <div class="level level-1">
                    <div class="node">President</div>
                </div>
                <div class="level level-2">
                    <div class="node">Finance Office</div>
                    <div class="node">Academic Affairs</div>
                    <div class="node">Student Services</div>
                </div>
                <div class="level level-3">
                    <div class="node">Accounts Payable</div>
                    <div class="node">Payroll</div>
                    <div class="node">Admissions</div>
                </div>
            <?php else: ?>
                <!-- JSON mode - will be populated by JavaScript -->
                <div class="loading-message">
                    Loading organization chart...
                </div>
            <?php endif; ?>
        </div>
        
        <?php if ($mode === 'json' && !empty($data_url)): ?>
            <script>
                // Enable JSON rendering mode
                window.renderFromJSON = true;
                window.orgChartDataUrl = '<?php echo esc_js($data_url); ?>';
            </script>
        <?php endif; ?>
        
    </div>
    
    <?php
    
    // Return the buffered content
    return ob_get_clean();
}

/**
 * Register the shortcode with WordPress
 */
add_shortcode('org_chart', 'org_chart_shortcode');

/**
 * Alternative shortcode for backwards compatibility
 */
add_shortcode('organization_chart', 'org_chart_shortcode');

/**
 * Admin notice for missing dependencies
 */
function org_chart_admin_notices() {
    if (!function_exists('wp_enqueue_style')) {
        echo '<div class="notice notice-error"><p>';
        echo '<strong>Org Chart Plugin:</strong> WordPress functions not available. ';
        echo 'Please ensure this file is loaded within a WordPress context.';
        echo '</p></div>';
    }
}

// Only show admin notices in admin area
if (is_admin()) {
    add_action('admin_notices', 'org_chart_admin_notices');
}

/**
 * Helper function to get the plugin directory URL
 * 
 * @return string Plugin directory URL
 */
function org_chart_get_plugin_url() {
    // Try to get from WordPress constants first
    if (defined('ORG_CHART_PLUGIN_URL')) {
        return ORG_CHART_PLUGIN_URL;
    }
    
    // Fallback to theme directory
    if (function_exists('get_template_directory_uri')) {
        return get_template_directory_uri() . '/org-chart/';
    }
    
    // Last resort - relative path
    return plugin_dir_url(__FILE__);
}

/**
 * Helper function to check if we're in a WordPress context
 * 
 * @return bool True if WordPress is loaded
 */
function org_chart_is_wordpress() {
    return function_exists('add_shortcode') && 
           function_exists('shortcode_atts') && 
           defined('ABSPATH');
}

// Only register shortcode if WordPress is available
if (org_chart_is_wordpress()) {
    // Shortcode is registered above
} else {
    // If not in WordPress, provide a simple PHP function for manual inclusion
    if (!function_exists('org_chart_output')) {
        function org_chart_output($mode = 'html', $title = 'Organization Chart') {
            echo '<div class="org-chart ' . esc_attr($mode) . '-mode">';
            echo '<h2>' . esc_html($title) . '</h2>';
            echo '<div id="org-chart">';
            
            if ($mode === 'html') {
                echo '<div class="level level-1"><div class="node">President</div></div>';
                echo '<div class="level level-2">';
                echo '<div class="node">Finance Office</div>';
                echo '<div class="node">Academic Affairs</div>';
                echo '<div class="node">Student Services</div>';
                echo '</div>';
            }
            
            echo '</div></div>';
        }
    }
}
?>
