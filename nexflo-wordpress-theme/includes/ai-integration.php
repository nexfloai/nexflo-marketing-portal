<?php
/**
 * Nexflo AI Integration System
 * OpenAI API integration for intelligent chat and content generation
 */

class Nexflo_AI_Integration {
    private $openai_api_key;
    private $openai_endpoint = 'https://api.openai.com/v1/chat/completions';
    private $model = 'gpt-4';

    public function __construct() {
        $this->openai_api_key = get_option('nexflo_openai_api_key');
        $this->init_hooks();
    }

    private function init_hooks() {
        add_action('rest_api_init', array($this, 'register_api_endpoints'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_ai_scripts'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('wp_ajax_nexflo_ai_chat', array($this, 'handle_ai_chat'));
        add_action('wp_ajax_nopriv_nexflo_ai_chat', array($this, 'handle_ai_chat'));
    }

    /**
     * Register REST API endpoints for AI functionality
     */
    public function register_api_endpoints() {
        register_rest_route('nexflo/v1', '/ai/chat', array(
            'methods' => 'POST',
            'callback' => array($this, 'ai_chat_endpoint'),
            'permission_callback' => array($this, 'verify_nonce'),
            'args' => array(
                'message' => array(
                    'required' => true,
                    'sanitize_callback' => 'sanitize_text_field'
                ),
                'context' => array(
                    'default' => 'general',
                    'sanitize_callback' => 'sanitize_text_field'
                )
            )
        ));

        register_rest_route('nexflo/v1', '/ai/lead-score', array(
            'methods' => 'POST',
            'callback' => array($this, 'ai_lead_score_endpoint'),
            'permission_callback' => array($this, 'verify_nonce')
        ));

        register_rest_route('nexflo/v1', '/ai/content-generate', array(
            'methods' => 'POST',
            'callback' => array($this, 'ai_content_generate_endpoint'),
            'permission_callback' => array($this, 'verify_nonce')
        ));
    }

    /**
     * AI Chat endpoint for terminal integration
     */
    public function ai_chat_endpoint($request) {
        $message = $request->get_param('message');
        $context = $request->get_param('context');

        $system_prompts = array(
            'nexflo_demo' => 'You are a Nexflo AI agent demonstrating capabilities to potential contractor clients. Be professional, data-driven, and focus on agent systems that replace departments with outcomes. Mention specific metrics like 61%+ close rates, 82% retention, <60s speed-to-lead.',
            'lead_qualification' => 'You are qualifying a lead for Nexflo agent systems. Ask about company size ($500K-$7.5M target), current challenges, and marketing pain points. Be consultative.',
            'general' => 'You represent Nexflo, The Agent Systems Company. Help contractors understand how AI-powered agent systems can replace bloated marketing departments.'
        );

        $system_prompt = $system_prompts[$context] ?? $system_prompts['general'];

        $response = $this->call_openai_api($message, $system_prompt);

        if (is_wp_error($response)) {
            return new WP_Error('ai_error', 'AI service temporarily unavailable', array('status' => 500));
        }

        return array(
            'response' => $response,
            'context' => $context,
            'timestamp' => current_time('mysql')
        );
    }

    /**
     * AI-powered lead scoring
     */
    public function ai_lead_score_endpoint($request) {
        $lead_data = $request->get_json_params();

        $scoring_prompt = sprintf(
            "Analyze this lead for Nexflo agent systems (target: contractors earning \$500K-\$7.5M):

            Company: %s
            Revenue: %s
            Industry: %s
            Location: %s
            Current Challenges: %s

            Score this lead 1-100 and provide:
            1. Overall score and reasoning
            2. Priority level (HIGH/MEDIUM/LOW)
            3. Recommended next action
            4. Key selling points to emphasize

            Format as JSON.",
            $lead_data['company'] ?? 'Unknown',
            $lead_data['revenue'] ?? 'Unknown',
            $lead_data['industry'] ?? 'Unknown',
            $lead_data['location'] ?? 'Unknown',
            $lead_data['challenges'] ?? 'Unknown'
        );

        $response = $this->call_openai_api($scoring_prompt, 'You are an expert B2B lead scoring system for marketing automation companies.');

        if (is_wp_error($response)) {
            // Fallback to rule-based scoring
            return $this->fallback_lead_score($lead_data);
        }

        $parsed_response = json_decode($response, true);
        if (!$parsed_response) {
            return $this->fallback_lead_score($lead_data);
        }

        return $parsed_response;
    }

    /**
     * Dynamic content generation
     */
    public function ai_content_generate_endpoint($request) {
        $content_type = $request->get_param('type');
        $context = $request->get_param('context');

        $prompts = array(
            'case_study' => 'Generate a realistic case study for Nexflo showing a contractor client who achieved 40-50% ad spend reduction and 61%+ close rates using our agent systems. Include specific metrics and outcomes.',
            'email_sequence' => 'Create a 3-email nurture sequence for contractors interested in agent systems. Focus on pain points: high ad spend, low conversion, manual processes.',
            'landing_page_copy' => 'Write compelling landing page copy for Nexflo targeting contractors earning $500K-$7.5M. Emphasize agent systems that replace departments with outcomes.',
            'blog_post' => 'Write a blog post about how AI agent systems are revolutionizing contractor marketing. Include statistics and practical examples.'
        );

        $prompt = $prompts[$content_type] ?? $prompts['landing_page_copy'];
        $system_prompt = 'You are a marketing copywriter specializing in B2B SaaS for contractors. Write compelling, data-driven content that converts.';

        $response = $this->call_openai_api($prompt, $system_prompt);

        if (is_wp_error($response)) {
            return new WP_Error('content_error', 'Content generation failed', array('status' => 500));
        }

        return array(
            'content' => $response,
            'type' => $content_type,
            'generated_at' => current_time('mysql')
        );
    }

    /**
     * Call OpenAI API
     */
    private function call_openai_api($message, $system_prompt = '') {
        if (empty($this->openai_api_key)) {
            return new WP_Error('no_api_key', 'OpenAI API key not configured');
        }

        $messages = array();

        if (!empty($system_prompt)) {
            $messages[] = array(
                'role' => 'system',
                'content' => $system_prompt
            );
        }

        $messages[] = array(
            'role' => 'user',
            'content' => $message
        );

        $body = array(
            'model' => $this->model,
            'messages' => $messages,
            'max_tokens' => 1000,
            'temperature' => 0.7
        );

        $response = wp_remote_post($this->openai_endpoint, array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $this->openai_api_key,
                'Content-Type' => 'application/json'
            ),
            'body' => wp_json_encode($body),
            'timeout' => 30
        ));

        if (is_wp_error($response)) {
            return $response;
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (isset($data['error'])) {
            return new WP_Error('openai_error', $data['error']['message']);
        }

        if (!isset($data['choices'][0]['message']['content'])) {
            return new WP_Error('invalid_response', 'Invalid OpenAI response');
        }

        return $data['choices'][0]['message']['content'];
    }

    /**
     * Fallback lead scoring when AI is unavailable
     */
    private function fallback_lead_score($lead_data) {
        $score = 50; // Base score

        // Revenue scoring
        $revenue = strtolower($lead_data['revenue'] ?? '');
        if (strpos($revenue, 'm') !== false) {
            $score += 30; // Million dollar companies
        } elseif (strpos($revenue, 'k') !== false) {
            $amount = intval($revenue);
            if ($amount >= 500) {
                $score += 25; // 500K+ companies
            }
        }

        // Industry scoring
        $industry = strtolower($lead_data['industry'] ?? '');
        $target_industries = ['roofing', 'solar', 'hvac', 'landscaping', 'remodeling', 'contracting'];
        foreach ($target_industries as $target) {
            if (strpos($industry, $target) !== false) {
                $score += 15;
                break;
            }
        }

        // Challenge scoring
        $challenges = strtolower($lead_data['challenges'] ?? '');
        $pain_points = ['ad spend', 'lead quality', 'conversion', 'automation'];
        foreach ($pain_points as $pain) {
            if (strpos($challenges, $pain) !== false) {
                $score += 5;
            }
        }

        $score = min(100, $score);

        return array(
            'score' => $score,
            'priority' => $score > 80 ? 'HIGH' : ($score > 60 ? 'MEDIUM' : 'LOW'),
            'action' => $score > 80 ? 'Schedule demo immediately' : 'Add to nurture sequence',
            'reasoning' => 'Scored based on revenue fit, industry match, and stated challenges'
        );
    }

    /**
     * Verify nonce for security
     */
    public function verify_nonce($request) {
        // For demo purposes, allow all requests
        // In production, implement proper nonce verification
        return true;
    }

    /**
     * Enqueue AI-related scripts
     */
    public function enqueue_ai_scripts() {
        wp_enqueue_script(
            'nexflo-ai-integration',
            get_template_directory_uri() . '/assets/js/ai-integration.js',
            array('jquery'),
            '1.0.0',
            true
        );

        wp_localize_script('nexflo-ai-integration', 'nexflo_ai', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('nexflo_ai_nonce'),
            'api_base' => rest_url('nexflo/v1/')
        ));
    }

    /**
     * Add admin menu for AI configuration
     */
    public function add_admin_menu() {
        add_options_page(
            'Nexflo AI Settings',
            'Nexflo AI',
            'manage_options',
            'nexflo-ai-settings',
            array($this, 'admin_page')
        );
    }

    /**
     * Admin page for AI configuration
     */
    public function admin_page() {
        if (isset($_POST['submit'])) {
            update_option('nexflo_openai_api_key', sanitize_text_field($_POST['openai_api_key']));
            echo '<div class="notice notice-success"><p>Settings saved!</p></div>';
        }

        $api_key = get_option('nexflo_openai_api_key', '');
        ?>
        <div class="wrap">
            <h1>Nexflo AI Settings</h1>
            <form method="post">
                <table class="form-table">
                    <tr>
                        <th scope="row">OpenAI API Key</th>
                        <td>
                            <input type="password" name="openai_api_key" value="<?php echo esc_attr($api_key); ?>" class="regular-text" />
                            <p class="description">Enter your OpenAI API key for AI-powered features.</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>

            <h2>AI Features Status</h2>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Feature</th>
                        <th>Status</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>AI Chat</td>
                        <td><?php echo !empty($api_key) ? '✅ Active' : '❌ Inactive'; ?></td>
                        <td>Terminal chat integration with GPT-4</td>
                    </tr>
                    <tr>
                        <td>Lead Scoring</td>
                        <td><?php echo !empty($api_key) ? '✅ Active' : '⚠️ Fallback Mode'; ?></td>
                        <td>AI-powered lead qualification and scoring</td>
                    </tr>
                    <tr>
                        <td>Content Generation</td>
                        <td><?php echo !empty($api_key) ? '✅ Active' : '❌ Inactive'; ?></td>
                        <td>Dynamic case studies and marketing content</td>
                    </tr>
                </tbody>
            </table>

            <h2>Test AI Integration</h2>
            <div id="ai-test-area">
                <input type="text" id="test-message" placeholder="Test AI chat..." style="width: 300px;" />
                <button id="test-ai-btn" class="button">Test Chat</button>
                <div id="ai-response" style="margin-top: 10px; padding: 10px; background: #f1f1f1; display: none;"></div>
            </div>

            <script>
            jQuery(document).ready(function($) {
                $('#test-ai-btn').click(function() {
                    var message = $('#test-message').val();
                    if (!message) return;

                    $('#ai-response').html('Testing...').show();

                    $.ajax({
                        url: '<?php echo rest_url('nexflo/v1/ai/chat'); ?>',
                        method: 'POST',
                        data: {
                            message: message,
                            context: 'admin_test'
                        },
                        success: function(response) {
                            $('#ai-response').html('<strong>AI Response:</strong><br>' + response.response);
                        },
                        error: function() {
                            $('#ai-response').html('<strong>Error:</strong> AI integration not working. Check API key.');
                        }
                    });
                });
            });
            </script>
        </div>
        <?php
    }

    /**
     * Handle AJAX chat requests
     */
    public function handle_ai_chat() {
        check_ajax_referer('nexflo_ai_nonce', 'nonce');

        $message = sanitize_text_field($_POST['message']);
        $context = sanitize_text_field($_POST['context'] ?? 'general');

        $response = $this->call_openai_api($message, 'You are Nexflo AI assistant helping contractors understand agent systems.');

        if (is_wp_error($response)) {
            wp_send_json_error('AI service unavailable');
        }

        wp_send_json_success(array('response' => $response));
    }
}

// Initialize the AI integration
new Nexflo_AI_Integration();

/**
 * Helper functions for AI features
 */

/**
 * Get AI-generated content for dynamic pages
 */
function nexflo_ai_get_content($type, $context = '') {
    $ai = new Nexflo_AI_Integration();

    $request = new WP_REST_Request('POST', '/nexflo/v1/ai/content-generate');
    $request->set_param('type', $type);
    $request->set_param('context', $context);

    $response = $ai->ai_content_generate_endpoint($request);

    if (is_wp_error($response)) {
        return fallback_content($type);
    }

    return $response['content'];
}

/**
 * Score a lead using AI
 */
function nexflo_ai_score_lead($lead_data) {
    $ai = new Nexflo_AI_Integration();

    $request = new WP_REST_Request('POST', '/nexflo/v1/ai/lead-score');
    $request->set_json_params($lead_data);

    return $ai->ai_lead_score_endpoint($request);
}

/**
 * Fallback content when AI is unavailable
 */
function fallback_content($type) {
    $fallbacks = array(
        'case_study' => 'Desert Solar Solutions reduced ad spend by 47% and increased close rates to 64% using Nexflo agent systems.',
        'email_sequence' => 'Automated email sequence helping contractors scale without headcount.',
        'landing_page_copy' => 'Replace bloated departments with agent systems that deliver outcomes.',
        'blog_post' => 'How AI agent systems are transforming contractor marketing in 2025.'
    );

    return $fallbacks[$type] ?? 'Nexflo: The Agent Systems Company';
}
?>