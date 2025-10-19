# Responsive Org Structure Chart

A flexible, responsive organization chart component that can render from static HTML or dynamic JSON data. Designed for easy WordPress integration with shortcode support.

## 🚀 Features

- **Dual Rendering Modes**: Static HTML or dynamic JSON data loading
- **Responsive Design**: CSS Grid/Flexbox layout that works on all devices
- **WordPress Ready**: Complete shortcode integration with asset management
- **Modern Styling**: Clean, professional appearance with hover effects
- **Extensible**: Easy to customize colors, fonts, and layout
- **Accessible**: Semantic HTML structure with proper ARIA attributes

## 📁 Project Structure

```
org-chart/
├── index.html          # Standalone browser preview
├── style.css           # Responsive styling with CSS variables
├── script.js           # Dynamic JSON rendering functionality
├── data.json           # Sample organization data
├── wordpress/
│   ├── org-chart.php   # WordPress shortcode implementation
│   └── enqueue.php     # Asset management for WordPress
└── README.md           # This documentation
```

## 🎯 Usage Modes

### 1. HTML Mode (Default)
Static HTML structure rendered directly in the browser. Perfect for simple, unchanging org charts.

### 2. JSON Mode
Dynamic rendering from JSON data source. Ideal for data-driven org charts that may change over time.

## 🖥️ Local Preview

1. **Clone or download** the project files
2. **Open `index.html`** in your web browser
3. **For JSON mode**: Uncomment the script line in `index.html`:
   ```html
   <script>renderFromJSON = true;</script>
   ```

## 🎨 Customization

### CSS Variables
The styling uses CSS custom properties for easy theming:

```css
:root {
  --node-bg: #ffffff;           /* Node background color */
  --node-border: #ccc;          /* Node border color */
  --node-radius: 10px;          /* Border radius */
  --node-shadow: 0 2px 6px rgba(0,0,0,0.1); /* Box shadow */
  --primary-color: #ce1126;     /* Primary brand color */
  --secondary-color: #f8f9fb;   /* Background color */
  --text-color: #333;           /* Text color */
}
```

### Responsive Breakpoints
- **Desktop**: Full horizontal layout
- **Tablet** (≤768px): Stacked vertical layout
- **Mobile** (≤480px): Compact vertical layout

## 🔧 WordPress Integration

### Quick Setup

1. **Upload Files**: Copy the entire `org-chart/` folder to your WordPress theme directory
2. **Include PHP Files**: Add to your theme's `functions.php`:
   ```php
   // Include org chart functionality
   require_once get_template_directory() . '/org-chart/wordpress/org-chart.php';
   require_once get_template_directory() . '/org-chart/wordpress/enqueue.php';
   ```

### Shortcode Usage

#### Basic Usage
```php
[org_chart]
```

#### Advanced Usage
```php
[org_chart mode="json" data_url="/path/to/data.json" title="Our Team Structure" class="custom-class"]
```

#### Shortcode Parameters
- `mode`: `"html"` or `"json"` (default: `"html"`)
- `data_url`: URL to JSON data file (JSON mode only)
- `title`: Chart title (optional)
- `class`: Additional CSS class (optional)

### Plugin Integration

For plugin development, include the files in your plugin directory:

```php
// In your main plugin file
require_once plugin_dir_path(__FILE__) . 'org-chart/wordpress/org-chart.php';
require_once plugin_dir_path(__FILE__) . 'org-chart/wordpress/enqueue.php';

// Set the plugin URL constant
define('ORG_CHART_PLUGIN_URL', plugin_dir_url(__FILE__) . 'org-chart/');
```

## 📊 JSON Data Structure

The JSON data should follow this hierarchical structure:

```json
{
  "name": "President",
  "children": [
    {
      "name": "Finance Office",
      "children": [
        {
          "name": "Accounts Payable",
          "children": []
        },
        {
          "name": "Payroll",
          "children": []
        }
      ]
    },
    {
      "name": "Academic Affairs",
      "children": [
        {
          "name": "Registrar",
          "children": []
        }
      ]
    }
  ]
}
```

### Data Structure Rules
- Each node must have a `name` property
- Children are optional and should be an array
- Empty children arrays are allowed for leaf nodes
- The structure can be as deep as needed

## 🔧 Advanced Configuration

### WordPress Admin Settings

The WordPress integration includes an admin settings page at:
**Settings > Org Chart**

Available settings:
- Default rendering mode (HTML/JSON)
- JSON data source
- Custom styling options

### Custom Data Sources

The system supports multiple data sources:
1. **File-based**: Direct JSON file loading
2. **Database**: WordPress custom fields or options
3. **API**: External data sources via AJAX
4. **Theme Options**: WordPress Customizer integration

### AJAX Integration

For dynamic data loading, the system includes WordPress AJAX support:

```php
// Custom AJAX handler example
function custom_org_chart_data() {
    $data = get_organization_data_from_database();
    wp_send_json_success($data);
}
add_action('wp_ajax_get_org_chart_data', 'custom_org_chart_data');
```

## 🎨 Styling Guidelines

### Level-Specific Styling
- **Level 1**: Primary color with white text
- **Level 2**: Gradient background with enhanced styling
- **Level 3+**: Standard styling with subtle variations

### Responsive Behavior
- **Desktop**: Horizontal layout with hover effects
- **Mobile**: Vertical stack with touch-friendly sizing
- **Print**: Clean black and white layout

### Browser Support
- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+
- Mobile browsers (iOS Safari, Chrome Mobile)

## 🐛 Troubleshooting

### Common Issues

1. **JSON not loading**
   - Check file path and permissions
   - Verify JSON syntax validity
   - Check browser console for errors

2. **WordPress shortcode not working**
   - Ensure PHP files are properly included
   - Check for PHP errors in debug log
   - Verify shortcode syntax

3. **Styling issues**
   - Check CSS file path in WordPress
   - Verify CSS variables are supported
   - Clear any caching plugins

### Debug Mode

Enable debug mode by adding to `script.js`:
```javascript
window.orgChartDebug = true;
```

This will log additional information to the browser console.

## 📈 Performance Considerations

- **CSS**: Optimized with modern properties, minimal repaints
- **JavaScript**: Event delegation, efficient DOM manipulation
- **WordPress**: Conditional asset loading, proper caching headers
- **Mobile**: Touch-optimized interactions, reduced animations

## 🔒 Security Features

- **WordPress**: Nonce verification for AJAX requests
- **Data Sanitization**: All user inputs are properly sanitized
- **File Access**: Protected against direct file access
- **XSS Prevention**: Proper escaping of all output

## 📝 License

This project is provided as-is for educational and commercial use. Feel free to modify and distribute according to your needs.

## 🤝 Contributing

To contribute improvements:
1. Test changes in both HTML and JSON modes
2. Verify WordPress integration works correctly
3. Ensure responsive design remains intact
4. Update documentation as needed

## 📞 Support

For issues or questions:
1. Check the troubleshooting section above
2. Review browser console for JavaScript errors
3. Verify WordPress debug logs for PHP issues
4. Test with default configuration first

---

**Version**: 1.0.0  
**Last Updated**: 2024  
**Compatibility**: WordPress 5.0+, Modern Browsers
