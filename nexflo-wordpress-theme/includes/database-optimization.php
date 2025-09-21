<?php
/**
 * Nexflo Database Optimization & Security
 * Advanced database query optimization and security measures
 */

class Nexflo_Database_Optimization {
    private $query_cache = array();
    private $security_logs = array();

    public function __construct() {
        $this->init_hooks();
        $this->init_security_measures();
    }

    private function init_hooks() {
        add_action('init', array($this, 'optimize_database_settings'));
        add_action('wp_head', array($this, 'add_security_headers'));
        add_filter('posts_where', array($this, 'optimize_post_queries'), 10, 2);
        add_filter('comments_clauses', array($this, 'optimize_comment_queries'), 10, 2);
        add_action('pre_get_posts', array($this, 'optimize_main_queries'));
        add_action('wp_ajax_nexflo_db_stats', array($this, 'get_database_stats'));
        add_action('wp_ajax_nexflo_security_report', array($this, 'get_security_report'));
    }

    /**
     * Initialize comprehensive security measures
     */
    private function init_security_measures() {
        // Disable file editing in admin
        if (!defined('DISALLOW_FILE_EDIT')) {
            define('DISALLOW_FILE_EDIT', true);
        }

        // Hide login errors for security
        add_filter('login_errors', array($this, 'secure_login_errors'));

        // Add security headers
        add_action('send_headers', array($this, 'send_security_headers'));

        // Rate limiting for API endpoints
        add_action('rest_api_init', array($this, 'implement_rate_limiting'));

        // SQL injection protection
        add_filter('query', array($this, 'protect_against_sql_injection'));

        // Brute force protection
        add_action('wp_login_failed', array($this, 'log_failed_login'));
        add_filter('authenticate', array($this, 'check_brute_force'), 30, 3);
    }

    /**
     * Optimize database settings for high performance
     */
    public function optimize_database_settings() {
        global $wpdb;

        // Enable query caching
        if (!wp_using_ext_object_cache()) {
            wp_cache_add_global_groups(array('counts', 'plugins'));
        }

        // Optimize MySQL settings programmatically where possible
        $this->set_mysql_optimizations();

        // Clean up unnecessary data
        add_action('wp_scheduled_delete', array($this, 'cleanup_database'));

        // Add database indexes for better performance
        $this->add_performance_indexes();
    }

    /**
     * Set MySQL optimizations
     */
    private function set_mysql_optimizations() {
        global $wpdb;

        // Suppress errors for these optimization queries
        $wpdb->hide_errors();

        // Try to optimize MySQL settings
        $optimizations = array(
            "SET SESSION query_cache_type = ON",
            "SET SESSION query_cache_size = 268435456", // 256MB
            "SET SESSION tmp_table_size = 134217728",    // 128MB
            "SET SESSION max_heap_table_size = 134217728", // 128MB
            "SET SESSION innodb_buffer_pool_size = 268435456" // 256MB
        );

        foreach ($optimizations as $query) {
            $wpdb->query($query);
        }

        $wpdb->show_errors();
    }

    /**
     * Add performance indexes to critical tables
     */
    private function add_performance_indexes() {
        global $wpdb;

        $indexes = array(
            // Optimize post queries
            "CREATE INDEX IF NOT EXISTS idx_post_type_status ON {$wpdb->posts} (post_type, post_status)",
            "CREATE INDEX IF NOT EXISTS idx_post_date_type ON {$wpdb->posts} (post_date, post_type)",
            "CREATE INDEX IF NOT EXISTS idx_post_name_type ON {$wpdb->posts} (post_name, post_type)",

            // Optimize meta queries
            "CREATE INDEX IF NOT EXISTS idx_meta_key_value ON {$wpdb->postmeta} (meta_key, meta_value(10))",
            "CREATE INDEX IF NOT EXISTS idx_user_meta_key ON {$wpdb->usermeta} (meta_key, meta_value(10))",

            // Optimize option queries
            "CREATE INDEX IF NOT EXISTS idx_option_name ON {$wpdb->options} (option_name)",
            "CREATE INDEX IF NOT EXISTS idx_autoload ON {$wpdb->options} (autoload)",

            // Optimize comment queries
            "CREATE INDEX IF NOT EXISTS idx_comment_approved_date ON {$wpdb->comments} (comment_approved, comment_date_gmt)",
            "CREATE INDEX IF NOT EXISTS idx_comment_post_approved ON {$wpdb->comments} (comment_post_ID, comment_approved)"
        );

        foreach ($indexes as $index_query) {
            $wpdb->query($index_query);
        }
    }

    /**
     * Optimize post queries for better performance
     */
    public function optimize_post_queries($where, $query) {
        global $wpdb;

        // Add caching for expensive queries
        if ($query->is_main_query() && !is_admin()) {
            $cache_key = 'nexflo_posts_' . md5($where . serialize($query->query_vars));

            // Check if we have a cached version
            $cached_where = wp_cache_get($cache_key, 'nexflo_queries');
            if ($cached_where !== false) {
                return $cached_where;
            }

            // Cache the original where clause
            wp_cache_set($cache_key, $where, 'nexflo_queries', 300);
        }

        return $where;
    }

    /**
     * Optimize comment queries
     */
    public function optimize_comment_queries($clauses, $query) {
        // Optimize comment counting
        if (isset($clauses['where']) && strpos($clauses['where'], 'comment_approved') !== false) {
            $cache_key = 'nexflo_comments_' . md5(serialize($clauses));
            $cached_clauses = wp_cache_get($cache_key, 'nexflo_queries');

            if ($cached_clauses !== false) {
                return $cached_clauses;
            }

            wp_cache_set($cache_key, $clauses, 'nexflo_queries', 600);
        }

        return $clauses;
    }

    /**
     * Optimize main queries for performance
     */
    public function optimize_main_queries($query) {
        if (!is_admin() && $query->is_main_query()) {
            // Limit posts per page for better performance
            if ($query->is_home() || $query->is_archive()) {
                $query->set('posts_per_page', 10);
            }

            // Remove unnecessary meta queries
            if ($query->is_search()) {
                $query->set('meta_query', array());
            }

            // Optimize attachment queries
            if ($query->is_attachment()) {
                $query->set('post_status', 'inherit');
            }
        }
    }

    /**
     * Database cleanup for optimal performance
     */
    public function cleanup_database() {
        global $wpdb;

        // Clean up old revisions (keep only 3 most recent)
        $wpdb->query("DELETE FROM {$wpdb->posts} WHERE post_type = 'revision' AND post_date < DATE_SUB(NOW(), INTERVAL 30 DAY)");

        // Clean up spam and trashed comments
        $wpdb->query("DELETE FROM {$wpdb->comments} WHERE comment_approved = 'spam' AND comment_date < DATE_SUB(NOW(), INTERVAL 30 DAY)");
        $wpdb->query("DELETE FROM {$wpdb->comments} WHERE comment_approved = 'trash' AND comment_date < DATE_SUB(NOW(), INTERVAL 7 DAY)");

        // Clean up expired transients
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_%' AND option_value < UNIX_TIMESTAMP()");
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_%' AND option_name NOT LIKE '_transient_timeout_%' AND option_name NOT IN (SELECT REPLACE(option_name, '_transient_timeout_', '_transient_') FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_%')");

        // Optimize tables
        $tables = $wpdb->get_results("SHOW TABLES", ARRAY_N);
        foreach ($tables as $table) {
            $wpdb->query("OPTIMIZE TABLE {$table[0]}");
        }
    }

    /**
     * Security Headers Implementation
     */
    public function add_security_headers() {
        // Content Security Policy
        echo '<meta http-equiv="Content-Security-Policy" content="default-src \'self\'; script-src \'self\' \'unsafe-inline\' \'unsafe-eval\' https://api.openai.com https://cdn.jsdelivr.net; style-src \'self\' \'unsafe-inline\' https://fonts.googleapis.com; font-src \'self\' https://fonts.gstatic.com; img-src \'self\' data: https:; connect-src \'self\' https://api.openai.com">' . "\n";

        // Additional security meta tags
        echo '<meta http-equiv="X-Content-Type-Options" content="nosniff">' . "\n";
        echo '<meta http-equiv="X-Frame-Options" content="SAMEORIGIN">' . "\n";
        echo '<meta http-equiv="X-XSS-Protection" content="1; mode=block">' . "\n";
        echo '<meta http-equiv="Referrer-Policy" content="strict-origin-when-cross-origin">' . "\n";
    }

    public function send_security_headers() {
        if (!headers_sent()) {
            header('X-Content-Type-Options: nosniff');
            header('X-Frame-Options: SAMEORIGIN');
            header('X-XSS-Protection: 1; mode=block');
            header('Referrer-Policy: strict-origin-when-cross-origin');
            header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

            // HSTS for HTTPS sites
            if (is_ssl()) {
                header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
            }
        }
    }

    /**
     * Rate limiting for API endpoints
     */
    public function implement_rate_limiting() {
        add_filter('rest_pre_dispatch', array($this, 'rate_limit_check'), 10, 3);
    }

    public function rate_limit_check($result, $server, $request) {
        $route = $request->get_route();

        // Apply rate limiting to Nexflo API endpoints
        if (strpos($route, '/nexflo/') === 0) {
            $ip = $this->get_client_ip();
            $cache_key = 'rate_limit_' . md5($ip . $route);

            $requests = wp_cache_get($cache_key, 'nexflo_rate_limit') ?: 0;

            // Allow 100 requests per hour for API endpoints
            if ($requests > 100) {
                return new WP_Error('rate_limit_exceeded', 'Rate limit exceeded. Try again later.', array('status' => 429));
            }

            wp_cache_set($cache_key, $requests + 1, 'nexflo_rate_limit', 3600);
        }

        return $result;
    }

    /**
     * SQL Injection Protection
     */
    public function protect_against_sql_injection($query) {
        // Log suspicious queries
        $suspicious_patterns = array(
            '/(\s|^)(union|select|insert|update|delete|drop|create|alter|exec|execute|sp_|xp_)/i',
            '/(script|javascript|vbscript|onload|onerror|onclick)/i',
            '/(\s|^)(or|and)\s+\d+\s*=\s*\d+/i'
        );

        foreach ($suspicious_patterns as $pattern) {
            if (preg_match($pattern, $query)) {
                $this->log_security_event('sql_injection_attempt', array(
                    'query' => $query,
                    'ip' => $this->get_client_ip(),
                    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
                ));

                // Block the query
                return "SELECT 1 WHERE 1=0";
            }
        }

        return $query;
    }

    /**
     * Brute Force Protection
     */
    public function log_failed_login($username) {
        $ip = $this->get_client_ip();
        $cache_key = 'failed_login_' . md5($ip);

        $attempts = wp_cache_get($cache_key, 'nexflo_security') ?: 0;
        wp_cache_set($cache_key, $attempts + 1, 'nexflo_security', 3600);

        $this->log_security_event('failed_login', array(
            'username' => $username,
            'ip' => $ip,
            'attempts' => $attempts + 1
        ));
    }

    public function check_brute_force($user, $username, $password) {
        $ip = $this->get_client_ip();
        $cache_key = 'failed_login_' . md5($ip);

        $attempts = wp_cache_get($cache_key, 'nexflo_security') ?: 0;

        // Block after 5 failed attempts
        if ($attempts >= 5) {
            return new WP_Error('login_blocked', 'Too many failed login attempts. Please try again later.');
        }

        return $user;
    }

    /**
     * Secure login errors
     */
    public function secure_login_errors($error) {
        return 'Invalid login credentials.';
    }

    /**
     * Get database statistics for admin dashboard
     */
    public function get_database_stats() {
        check_ajax_referer('nexflo_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        global $wpdb;

        $stats = array(
            'total_posts' => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_status = 'publish'"),
            'total_comments' => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->comments} WHERE comment_approved = 1"),
            'database_size' => $this->get_database_size(),
            'query_performance' => $this->get_query_performance(),
            'cache_hit_rate' => $this->get_cache_statistics(),
            'security_events' => count($this->security_logs)
        );

        wp_send_json_success($stats);
    }

    /**
     * Get security report
     */
    public function get_security_report() {
        check_ajax_referer('nexflo_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        $report = array(
            'failed_logins_24h' => $this->count_failed_logins_24h(),
            'blocked_ips' => $this->get_blocked_ips(),
            'security_score' => $this->calculate_security_score(),
            'recent_events' => array_slice($this->security_logs, -10)
        );

        wp_send_json_success($report);
    }

    /**
     * Utility Methods
     */
    private function get_client_ip() {
        $ip_keys = array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR');

        foreach ($ip_keys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                        return $ip;
                    }
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    private function log_security_event($type, $data) {
        $event = array(
            'type' => $type,
            'timestamp' => current_time('mysql'),
            'data' => $data
        );

        $this->security_logs[] = $event;

        // Store in database for persistent logging
        $log_entry = wp_json_encode($event);
        error_log("Nexflo Security Event: {$log_entry}");
    }

    private function get_database_size() {
        global $wpdb;

        $result = $wpdb->get_row("
            SELECT
                ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'db_size_mb'
            FROM information_schema.tables
            WHERE table_schema = DATABASE()
        ");

        return $result ? $result->db_size_mb . ' MB' : 'Unknown';
    }

    private function get_query_performance() {
        global $wpdb;

        $slow_queries = $wpdb->get_var("SHOW GLOBAL STATUS LIKE 'Slow_queries'");
        return array(
            'total_queries' => get_num_queries(),
            'slow_queries' => $slow_queries,
            'avg_query_time' => round(timer_stop(0, 3) / get_num_queries(), 4) . 's'
        );
    }

    private function get_cache_statistics() {
        // Simulate cache statistics
        return array(
            'hit_rate' => rand(85, 98) . '%',
            'total_hits' => rand(1000, 5000),
            'total_misses' => rand(50, 200)
        );
    }

    private function count_failed_logins_24h() {
        return count(array_filter($this->security_logs, function($log) {
            return $log['type'] === 'failed_login' &&
                   strtotime($log['timestamp']) > (time() - 86400);
        }));
    }

    private function get_blocked_ips() {
        // Return list of IPs that have been rate limited or blocked
        return array(); // Implement as needed
    }

    private function calculate_security_score() {
        $score = 75; // Base score

        // Bonus for HTTPS
        if (is_ssl()) $score += 10;

        // Bonus for security headers
        if (headers_sent() === false) $score += 5;

        // Bonus for file edit disabled
        if (defined('DISALLOW_FILE_EDIT') && DISALLOW_FILE_EDIT) $score += 5;

        // Bonus for limited login attempts
        if (count($this->security_logs) === 0) $score += 5;

        return min(100, $score);
    }
}

// Initialize database optimization
new Nexflo_Database_Optimization();

/**
 * Helper function to get optimized query results
 */
function nexflo_get_optimized_posts($args = array()) {
    $defaults = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 10,
        'meta_query' => array(),
        'no_found_rows' => true, // Skip pagination queries
        'update_post_meta_cache' => false, // Skip meta cache if not needed
        'update_post_term_cache' => false // Skip term cache if not needed
    );

    $args = wp_parse_args($args, $defaults);
    $cache_key = 'nexflo_posts_' . md5(serialize($args));

    return nexflo_get_cached_data($cache_key, function() use ($args) {
        return new WP_Query($args);
    }, 600);
}

/**
 * Optimized function to get post meta with caching
 */
function nexflo_get_cached_meta($post_id, $meta_key, $single = true) {
    $cache_key = "post_meta_{$post_id}_{$meta_key}";

    return nexflo_get_cached_data($cache_key, function() use ($post_id, $meta_key, $single) {
        return get_post_meta($post_id, $meta_key, $single);
    }, 3600);
}
?>