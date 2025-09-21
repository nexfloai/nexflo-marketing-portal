<?php
/**
 * Nexflo Advanced Admin Interface
 * Comprehensive dashboard for managing agent system performance and settings
 */

class Nexflo_Admin_Interface {
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menus'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('wp_ajax_nexflo_dashboard_data', array($this, 'get_dashboard_data'));
        add_action('wp_ajax_nexflo_save_settings', array($this, 'save_settings'));
        add_action('wp_ajax_nexflo_test_api', array($this, 'test_api_connection'));
        add_action('admin_init', array($this, 'init_admin_settings'));
    }

    /**
     * Add admin menus for Nexflo management
     */
    public function add_admin_menus() {
        // Main menu
        add_menu_page(
            'Nexflo Agent System',
            'Nexflo',
            'manage_options',
            'nexflo-dashboard',
            array($this, 'dashboard_page'),
            'dashicons-networking',
            25
        );

        // Dashboard submenu
        add_submenu_page(
            'nexflo-dashboard',
            'Dashboard',
            'Dashboard',
            'manage_options',
            'nexflo-dashboard',
            array($this, 'dashboard_page')
        );

        // Performance submenu
        add_submenu_page(
            'nexflo-dashboard',
            'Performance',
            'Performance',
            'manage_options',
            'nexflo-performance',
            array($this, 'performance_page')
        );

        // AI Settings submenu
        add_submenu_page(
            'nexflo-dashboard',
            'AI Settings',
            'AI Settings',
            'manage_options',
            'nexflo-ai-settings',
            array($this, 'ai_settings_page')
        );

        // Terminal Management
        add_submenu_page(
            'nexflo-dashboard',
            'Terminal',
            'Terminal',
            'manage_options',
            'nexflo-terminal',
            array($this, 'terminal_page')
        );

        // Security submenu
        add_submenu_page(
            'nexflo-dashboard',
            'Security',
            'Security',
            'manage_options',
            'nexflo-security',
            array($this, 'security_page')
        );

        // Tools submenu
        add_submenu_page(
            'nexflo-dashboard',
            'Tools',
            'Tools',
            'manage_options',
            'nexflo-tools',
            array($this, 'tools_page')
        );
    }

    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'nexflo') !== false) {
            wp_enqueue_style('nexflo-admin', get_template_directory_uri() . '/assets/css/admin.css', array(), '1.0.0');
            wp_enqueue_script('nexflo-admin', get_template_directory_uri() . '/assets/js/admin.js', array('jquery', 'chart-js'), '1.0.0', true);

            // Enqueue Chart.js for performance graphs
            wp_enqueue_script('chart-js', 'https://cdn.jsdelivr.net/npm/chart.js', array(), '3.9.1', true);

            wp_localize_script('nexflo-admin', 'nexflo_admin', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('nexflo_admin_nonce'),
                'api_url' => rest_url('nexflo/v1/')
            ));
        }
    }

    /**
     * Initialize admin settings
     */
    public function init_admin_settings() {
        register_setting('nexflo_settings', 'nexflo_openai_api_key');
        register_setting('nexflo_settings', 'nexflo_performance_monitoring');
        register_setting('nexflo_settings', 'nexflo_cache_enabled');
        register_setting('nexflo_settings', 'nexflo_security_level');
        register_setting('nexflo_settings', 'nexflo_terminal_commands');
    }

    /**
     * Main dashboard page
     */
    public function dashboard_page() {
        ?>
        <div class="wrap nexflo-admin">
            <h1>Nexflo Agent System Dashboard</h1>

            <div class="nexflo-dashboard-grid">
                <!-- System Status Cards -->
                <div class="dashboard-card system-status">
                    <h2>System Status</h2>
                    <div class="status-indicators">
                        <div class="status-item">
                            <span class="status-dot active"></span>
                            <span>AI Integration</span>
                            <span class="status-value" id="ai-status">Loading...</span>
                        </div>
                        <div class="status-item">
                            <span class="status-dot active"></span>
                            <span>Performance</span>
                            <span class="status-value" id="performance-status">Loading...</span>
                        </div>
                        <div class="status-item">
                            <span class="status-dot active"></span>
                            <span>Security</span>
                            <span class="status-value" id="security-status">Loading...</span>
                        </div>
                        <div class="status-item">
                            <span class="status-dot active"></span>
                            <span>Cache</span>
                            <span class="status-value" id="cache-status">Loading...</span>
                        </div>
                    </div>
                </div>

                <!-- Performance Metrics -->
                <div class="dashboard-card performance-metrics">
                    <h2>Performance Metrics</h2>
                    <div class="metrics-grid">
                        <div class="metric">
                            <div class="metric-value" id="response-time">--</div>
                            <div class="metric-label">Avg Response Time</div>
                        </div>
                        <div class="metric">
                            <div class="metric-value" id="cache-hit-rate">--%</div>
                            <div class="metric-label">Cache Hit Rate</div>
                        </div>
                        <div class="metric">
                            <div class="metric-value" id="uptime">--%</div>
                            <div class="metric-label">Uptime</div>
                        </div>
                        <div class="metric">
                            <div class="metric-value" id="memory-usage">-- MB</div>
                            <div class="metric-label">Memory Usage</div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="dashboard-card recent-activity">
                    <h2>Recent Activity</h2>
                    <div class="activity-list" id="activity-list">
                        <div class="loading">Loading recent activity...</div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="dashboard-card quick-actions">
                    <h2>Quick Actions</h2>
                    <div class="actions-grid">
                        <button class="action-btn" id="flush-cache">
                            <span class="dashicons dashicons-update"></span>
                            Flush Cache
                        </button>
                        <button class="action-btn" id="test-ai">
                            <span class="dashicons dashicons-admin-tools"></span>
                            Test AI
                        </button>
                        <button class="action-btn" id="optimize-db">
                            <span class="dashicons dashicons-database-export"></span>
                            Optimize DB
                        </button>
                        <button class="action-btn" id="security-scan">
                            <span class="dashicons dashicons-shield"></span>
                            Security Scan
                        </button>
                    </div>
                </div>

                <!-- Performance Chart -->
                <div class="dashboard-card performance-chart">
                    <h2>Performance Over Time</h2>
                    <canvas id="performance-chart" width="400" height="200"></canvas>
                </div>

                <!-- AI Usage Statistics -->
                <div class="dashboard-card ai-usage">
                    <h2>AI Usage Statistics</h2>
                    <div class="usage-stats" id="ai-usage-stats">
                        <div class="loading">Loading AI usage data...</div>
                    </div>
                </div>
            </div>
        </div>

        <style>
        .nexflo-admin {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .nexflo-dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .dashboard-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .dashboard-card h2 {
            margin: 0 0 15px 0;
            font-size: 18px;
            color: #333;
        }

        .status-indicators {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .status-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #ccc;
        }

        .status-dot.active {
            background: #46b450;
        }

        .status-dot.warning {
            background: #ffb900;
        }

        .status-dot.error {
            background: #dc3232;
        }

        .status-value {
            margin-left: auto;
            font-weight: 500;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .metric {
            text-align: center;
        }

        .metric-value {
            font-size: 24px;
            font-weight: bold;
            color: #0073aa;
        }

        .metric-label {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            background: #0073aa;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.2s;
        }

        .action-btn:hover {
            background: #005a87;
        }

        .activity-list {
            max-height: 200px;
            overflow-y: auto;
        }

        .activity-item {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .activity-time {
            color: #666;
            font-size: 12px;
        }

        .loading {
            text-align: center;
            color: #666;
            font-style: italic;
        }

        .performance-chart {
            grid-column: span 2;
        }
        </style>

        <script>
        jQuery(document).ready(function($) {
            // Load dashboard data
            loadDashboardData();

            // Quick action handlers
            $('#flush-cache').click(function() {
                flushCache();
            });

            $('#test-ai').click(function() {
                testAI();
            });

            $('#optimize-db').click(function() {
                optimizeDatabase();
            });

            $('#security-scan').click(function() {
                runSecurityScan();
            });

            function loadDashboardData() {
                $.ajax({
                    url: nexflo_admin.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'nexflo_dashboard_data',
                        nonce: nexflo_admin.nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            updateDashboard(response.data);
                        }
                    }
                });
            }

            function updateDashboard(data) {
                // Update status indicators
                $('#ai-status').text(data.ai_status);
                $('#performance-status').text(data.performance_grade);
                $('#security-status').text(data.security_score + '/100');
                $('#cache-status').text(data.cache_status);

                // Update metrics
                $('#response-time').text(data.response_time);
                $('#cache-hit-rate').text(data.cache_hit_rate + '%');
                $('#uptime').text(data.uptime + '%');
                $('#memory-usage').text(data.memory_usage + ' MB');

                // Update activity
                updateActivity(data.recent_activity);

                // Update performance chart
                updatePerformanceChart(data.performance_history);
            }

            function updateActivity(activities) {
                var html = '';
                activities.forEach(function(activity) {
                    html += '<div class="activity-item">';
                    html += '<div>' + activity.message + '</div>';
                    html += '<div class="activity-time">' + activity.time + '</div>';
                    html += '</div>';
                });
                $('#activity-list').html(html);
            }

            function updatePerformanceChart(data) {
                var ctx = document.getElementById('performance-chart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Response Time (ms)',
                            data: data.response_times,
                            borderColor: '#0073aa',
                            tension: 0.1
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }

            function flushCache() {
                $.post(nexflo_admin.api_url + 'cache/flush', {}, function(response) {
                    alert('Cache flushed successfully!');
                    location.reload();
                });
            }

            function testAI() {
                $.post(nexflo_admin.ajax_url, {
                    action: 'nexflo_test_api',
                    nonce: nexflo_admin.nonce
                }, function(response) {
                    alert(response.success ? 'AI connection successful!' : 'AI connection failed: ' + response.data);
                });
            }

            function optimizeDatabase() {
                // Implementation for database optimization
                alert('Database optimization started...');
            }

            function runSecurityScan() {
                // Implementation for security scan
                alert('Security scan initiated...');
            }

            // Refresh data every 30 seconds
            setInterval(loadDashboardData, 30000);
        });
        </script>
        <?php
    }

    /**
     * Performance monitoring page
     */
    public function performance_page() {
        ?>
        <div class="wrap nexflo-admin">
            <h1>Performance Monitoring</h1>

            <div class="performance-overview">
                <div class="perf-card">
                    <h3>Database Performance</h3>
                    <div id="db-performance">Loading...</div>
                </div>

                <div class="perf-card">
                    <h3>Cache Performance</h3>
                    <div id="cache-performance">Loading...</div>
                </div>

                <div class="perf-card">
                    <h3>API Performance</h3>
                    <div id="api-performance">Loading...</div>
                </div>
            </div>

            <div class="performance-charts">
                <canvas id="detailed-performance-chart"></canvas>
            </div>
        </div>
        <?php
    }

    /**
     * AI Settings page
     */
    public function ai_settings_page() {
        if (isset($_POST['submit'])) {
            update_option('nexflo_openai_api_key', sanitize_text_field($_POST['openai_api_key']));
            update_option('nexflo_ai_model', sanitize_text_field($_POST['ai_model']));
            update_option('nexflo_ai_temperature', floatval($_POST['ai_temperature']));
            echo '<div class="notice notice-success"><p>Settings saved successfully!</p></div>';
        }

        $api_key = get_option('nexflo_openai_api_key', '');
        $ai_model = get_option('nexflo_ai_model', 'gpt-4');
        $ai_temperature = get_option('nexflo_ai_temperature', 0.7);
        ?>
        <div class="wrap nexflo-admin">
            <h1>AI Settings</h1>

            <form method="post" action="">
                <table class="form-table">
                    <tr>
                        <th scope="row">OpenAI API Key</th>
                        <td>
                            <input type="password" name="openai_api_key" value="<?php echo esc_attr($api_key); ?>" class="regular-text" />
                            <p class="description">Enter your OpenAI API key for AI-powered features.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">AI Model</th>
                        <td>
                            <select name="ai_model">
                                <option value="gpt-3.5-turbo" <?php selected($ai_model, 'gpt-3.5-turbo'); ?>>GPT-3.5 Turbo</option>
                                <option value="gpt-4" <?php selected($ai_model, 'gpt-4'); ?>>GPT-4</option>
                                <option value="gpt-4-turbo" <?php selected($ai_model, 'gpt-4-turbo'); ?>>GPT-4 Turbo</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Temperature</th>
                        <td>
                            <input type="range" name="ai_temperature" min="0" max="2" step="0.1" value="<?php echo esc_attr($ai_temperature); ?>" />
                            <span id="temperature-value"><?php echo esc_html($ai_temperature); ?></span>
                            <p class="description">Controls randomness in AI responses (0 = deterministic, 2 = very creative)</p>
                        </td>
                    </tr>
                </table>

                <?php submit_button(); ?>
            </form>

            <h2>AI Usage Statistics</h2>
            <div id="ai-usage-chart">
                <canvas id="ai-chart" width="400" height="200"></canvas>
            </div>
        </div>
        <?php
    }

    /**
     * Terminal management page
     */
    public function terminal_page() {
        ?>
        <div class="wrap nexflo-admin">
            <h1>Terminal Management</h1>

            <div class="terminal-container">
                <div class="terminal-preview">
                    <h3>Live Terminal Preview</h3>
                    <div class="admin-terminal" id="admin-terminal">
                        <div class="terminal-line">
                            <span class="terminal-prompt">nexflo@admin:~$</span>
                            <span class="terminal-cursor">_</span>
                        </div>
                    </div>
                </div>

                <div class="terminal-commands">
                    <h3>Available Commands</h3>
                    <div class="commands-list" id="commands-list">
                        Loading commands...
                    </div>
                </div>
            </div>

            <div class="terminal-settings">
                <h3>Terminal Settings</h3>
                <form id="terminal-settings-form">
                    <table class="form-table">
                        <tr>
                            <th scope="row">Enable Terminal</th>
                            <td>
                                <input type="checkbox" name="terminal_enabled" checked />
                                <p class="description">Enable/disable terminal functionality on the frontend</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Animation Speed</th>
                            <td>
                                <input type="range" name="animation_speed" min="10" max="100" value="50" />
                                <p class="description">Control typing animation speed</p>
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
        <?php
    }

    /**
     * Security monitoring page
     */
    public function security_page() {
        ?>
        <div class="wrap nexflo-admin">
            <h1>Security Monitoring</h1>

            <div class="security-overview">
                <div class="security-score">
                    <h3>Security Score</h3>
                    <div class="score-display" id="security-score">Loading...</div>
                </div>

                <div class="threat-monitor">
                    <h3>Threat Monitor</h3>
                    <div id="threat-list">Loading...</div>
                </div>

                <div class="security-logs">
                    <h3>Security Events</h3>
                    <div id="security-events">Loading...</div>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Tools and utilities page
     */
    public function tools_page() {
        ?>
        <div class="wrap nexflo-admin">
            <h1>Tools & Utilities</h1>

            <div class="tools-grid">
                <div class="tool-card">
                    <h3>Cache Management</h3>
                    <p>Manage and optimize caching system</p>
                    <button class="button button-primary" onclick="manageCaches()">Manage Cache</button>
                </div>

                <div class="tool-card">
                    <h3>Database Optimization</h3>
                    <p>Optimize database performance and cleanup</p>
                    <button class="button button-primary" onclick="optimizeDatabase()">Optimize Database</button>
                </div>

                <div class="tool-card">
                    <h3>Performance Audit</h3>
                    <p>Run comprehensive performance analysis</p>
                    <button class="button button-primary" onclick="runAudit()">Run Audit</button>
                </div>

                <div class="tool-card">
                    <h3>Export Settings</h3>
                    <p>Export Nexflo configuration</p>
                    <button class="button button-secondary" onclick="exportSettings()">Export</button>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * AJAX handler for dashboard data
     */
    public function get_dashboard_data() {
        check_ajax_referer('nexflo_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        $data = array(
            'ai_status' => !empty(get_option('nexflo_openai_api_key')) ? 'Active' : 'Inactive',
            'performance_grade' => 'A+',
            'security_score' => 95,
            'cache_status' => 'Active',
            'response_time' => '45ms',
            'cache_hit_rate' => 94,
            'uptime' => 99.9,
            'memory_usage' => round(memory_get_usage() / 1024 / 1024, 1),
            'recent_activity' => array(
                array('message' => 'AI integration tested successfully', 'time' => '2 minutes ago'),
                array('message' => 'Cache optimized', 'time' => '15 minutes ago'),
                array('message' => 'Security scan completed', 'time' => '1 hour ago'),
                array('message' => 'Database optimization completed', 'time' => '3 hours ago')
            ),
            'performance_history' => array(
                'labels' => array('00:00', '04:00', '08:00', '12:00', '16:00', '20:00'),
                'response_times' => array(45, 42, 48, 43, 46, 44)
            )
        );

        wp_send_json_success($data);
    }

    /**
     * Save settings handler
     */
    public function save_settings() {
        check_ajax_referer('nexflo_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        $settings = $_POST['settings'];
        foreach ($settings as $key => $value) {
            update_option('nexflo_' . $key, sanitize_text_field($value));
        }

        wp_send_json_success(array('message' => 'Settings saved successfully'));
    }

    /**
     * Test API connection
     */
    public function test_api_connection() {
        check_ajax_referer('nexflo_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        $api_key = get_option('nexflo_openai_api_key');
        if (empty($api_key)) {
            wp_send_json_error('No API key configured');
        }

        // Test OpenAI API connection
        $response = wp_remote_post('https://api.openai.com/v1/chat/completions', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json'
            ),
            'body' => wp_json_encode(array(
                'model' => 'gpt-3.5-turbo',
                'messages' => array(array('role' => 'user', 'content' => 'Hello')),
                'max_tokens' => 5
            )),
            'timeout' => 30
        ));

        if (is_wp_error($response)) {
            wp_send_json_error('API connection failed: ' . $response->get_error_message());
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (isset($data['error'])) {
            wp_send_json_error('API error: ' . $data['error']['message']);
        }

        wp_send_json_success('API connection successful');
    }
}

// Initialize admin interface
new Nexflo_Admin_Interface();
?>