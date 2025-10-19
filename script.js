/**
 * Org Chart Dynamic Renderer
 * Handles optional JSON rendering for org chart visualization
 */

// Check if JSON rendering is enabled
let renderFromJSON = typeof renderFromJSON !== 'undefined' && renderFromJSON;

// Initialize the org chart
document.addEventListener('DOMContentLoaded', function() {
    if (renderFromJSON) {
        loadOrgChartFromJSON();
    }
});

/**
 * Load and render org chart from JSON data
 */
function loadOrgChartFromJSON() {
    fetch('data.json')
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            renderOrgChart(data);
            console.log('Org chart loaded from JSON successfully');
        })
        .catch(error => {
            console.error('Error loading org chart data:', error);
            // Fallback to showing error message
            showErrorMessage('Failed to load organization data. Please check your data.json file.');
        });
}

/**
 * Render org chart from JSON data structure
 * @param {Object} data - The organization data object
 */
function renderOrgChart(data) {
    const container = document.getElementById('org-chart');
    if (!container) {
        console.error('Org chart container not found');
        return;
    }
    
    // Clear existing content
    container.innerHTML = '';
    container.className = 'org-chart json-mode';
    
    // Build the chart structure
    buildOrgChart(container, data, 1);
    
    // Add connection lines for better visual hierarchy
    addConnectionLines();
}

/**
 * Recursively build org chart levels
 * @param {HTMLElement} container - The container element
 * @param {Object} node - Current node data
 * @param {number} level - Current hierarchy level
 */
function buildOrgChart(container, node, level) {
    if (!node || !node.name) {
        console.warn('Invalid node data:', node);
        return;
    }
    
    // Create level container if it doesn't exist
    let levelContainer = container.querySelector(`.level-${level}`);
    if (!levelContainer) {
        levelContainer = document.createElement('div');
        levelContainer.className = `level level-${level}`;
        container.appendChild(levelContainer);
    }
    
    // Create node element
    const nodeElement = createNodeElement(node, level);
    levelContainer.appendChild(nodeElement);
    
    // Process children recursively
    if (node.children && Array.isArray(node.children) && node.children.length > 0) {
        node.children.forEach(child => {
            buildOrgChart(container, child, level + 1);
        });
    }
}

/**
 * Create a node element with proper styling and attributes
 * @param {Object} node - Node data
 * @param {number} level - Hierarchy level
 * @returns {HTMLElement} Node element
 */
function createNodeElement(node, level) {
    const nodeDiv = document.createElement('div');
    nodeDiv.className = 'node';
    nodeDiv.textContent = node.name;
    
    // Add data attributes for extensibility
    nodeDiv.setAttribute('data-level', level);
    nodeDiv.setAttribute('data-name', node.name);
    
    // Add click handler for potential future functionality
    nodeDiv.addEventListener('click', function() {
        handleNodeClick(node, level);
    });
    
    // Add hover effect
    nodeDiv.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.05)';
    });
    
    nodeDiv.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
    });
    
    return nodeDiv;
}

/**
 * Handle node click events
 * @param {Object} node - Clicked node data
 * @param {number} level - Node level
 */
function handleNodeClick(node, level) {
    console.log(`Clicked: ${node.name} (Level ${level})`);
    
    // Add visual feedback
    const nodeElement = document.querySelector(`[data-name="${node.name}"]`);
    if (nodeElement) {
        nodeElement.style.backgroundColor = '#e3f2fd';
        setTimeout(() => {
            nodeElement.style.backgroundColor = '';
        }, 200);
    }
    
    // Future: Could trigger modal, expand details, etc.
}

/**
 * Add visual connection lines between levels
 */
function addConnectionLines() {
    const levels = document.querySelectorAll('.level');
    levels.forEach((level, index) => {
        if (index > 0) {
            const nodes = level.querySelectorAll('.node');
            nodes.forEach(node => {
                const line = document.createElement('div');
                line.className = 'connection-line';
                line.style.cssText = `
                    position: absolute;
                    top: -10px;
                    left: 50%;
                    transform: translateX(-50%);
                    width: 2px;
                    height: 10px;
                    background: #ccc;
                    z-index: -1;
                `;
                node.style.position = 'relative';
                node.appendChild(line);
            });
        }
    });
}

/**
 * Show error message when JSON loading fails
 * @param {string} message - Error message to display
 */
function showErrorMessage(message) {
    const container = document.getElementById('org-chart');
    if (container) {
        container.innerHTML = `
            <div class="error-message" style="
                text-align: center;
                padding: 2rem;
                background: #ffebee;
                border: 1px solid #f44336;
                border-radius: 8px;
                color: #c62828;
                margin: 1rem 0;
            ">
                <h3>⚠️ Error</h3>
                <p>${message}</p>
            </div>
        `;
    }
}

/**
 * Utility function to validate JSON data structure
 * @param {Object} data - Data to validate
 * @returns {boolean} Whether data is valid
 */
function validateOrgData(data) {
    if (!data || typeof data !== 'object') {
        return false;
    }
    
    if (!data.name || typeof data.name !== 'string') {
        return false;
    }
    
    if (data.children && !Array.isArray(data.children)) {
        return false;
    }
    
    // Recursively validate children
    if (data.children) {
        return data.children.every(child => validateOrgData(child));
    }
    
    return true;
}

// Export functions for potential WordPress integration
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        renderOrgChart,
        validateOrgData,
        loadOrgChartFromJSON
    };
}
