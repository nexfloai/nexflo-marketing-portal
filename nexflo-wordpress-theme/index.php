<?php
/**
 * Homepage template for Nexflo theme
 * 
 * @package Nexflo
 * @since 1.0
 */

get_header();
?>

<!-- Hero Section with OpenAI Design -->
<section class="hero">
    <div class="container">
        <div class="hero-content fade-in">
            <h1>Replace headcount with agent systems</h1>
            <p class="lead">Nexflo designs AI-powered systems of agents that replace bloated marketing departments. Lower ad spend, boost installs, and scale with data + automation.</p>

            <!-- MCP-OpenAI style Terminal Demo -->
            <div class="nexflo-terminal slide-up">
                <div class="terminal-header">
                    <div class="terminal-title">nexflo@demo</div>
                </div>
                <div class="terminal-content" id="hero-terminal">
                    <div class="terminal-line">
                        <span class="terminal-prompt">nexflo@terminal:~$</span>
                        <span class="terminal-command typing-text" data-text="whoami"></span>
                    </div>
                    <div class="terminal-output typing-text" data-text="Alexander LaPlante — Fractional CMO & Agent Systems Architect" data-delay="2000"></div>

                    <div class="terminal-line typing-text" data-delay="4000">
                        <span class="terminal-prompt">nexflo@terminal:~$</span>
                        <span class="terminal-command typing-text" data-text="business" data-delay="4500"></span>
                    </div>
                    <div class="terminal-output typing-text" data-text="Nexflo delivers AI-powered automation + behavioral data pipelines (DaaS + SaaS)." data-delay="6500"></div>
                    <div class="terminal-output typing-text" data-text="Focus: lowering ad spend, boosting installs, and deploying agent systems that scale like a 35-person team overnight." data-delay="8000"></div>

                    <div class="terminal-line typing-text" data-delay="10000">
                        <span class="terminal-prompt">nexflo@terminal:~$</span>
                        <span class="terminal-cursor">_</span>
                    </div>
                </div>
            </div>

            <div class="hero-cta">
                <a href="<?php echo home_url('/contact'); ?>" class="btn btn-primary btn-large">Get Started</a>
                <a href="<?php echo home_url('/demo'); ?>" class="btn btn-secondary btn-large">Request Demo</a>
            </div>
        </div>
    </div>
</section>

<!-- Performance Dashboard Section -->
<section class="section">
    <div class="container">
        <div class="text-center mb-4">
            <h2>Proven Performance Track Record</h2>
            <p class="lead">Our agent systems deliver measurable results for contractors and service providers.</p>
        </div>
        
        <div class="performance-dashboard fade-in">
            <div class="performance-grid">
                <?php 
                $metrics = nexflo_get_performance_metrics();
                foreach ($metrics as $key => $metric): 
                ?>
                <div class="performance-metric slide-up">
                    <div class="metric-value"><?php echo $metric['value']; ?></div>
                    <div class="metric-label"><?php echo $metric['label']; ?></div>
                    <div class="metric-description"><?php echo $metric['description']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- MCP-OpenAI style Terminal Stats Display -->
        <div class="nexflo-terminal mt-4 fade-in">
            <div class="terminal-header">
                <div class="terminal-title">performance@stats</div>
            </div>
            <div class="terminal-content">
                <div class="terminal-line">
                    <span class="terminal-prompt">nexflo@terminal:~$</span>
                    <span class="terminal-command">stats</span>
                </div>
                <div class="terminal-output">
                    > Ad Spend ↓ 40–50% (target with data agents)<br>
                    > Installs/Month: 115–165 (projection by market)<br>
                    > Net Margin: ~40% (vs ~30% baseline)<br>
                    > Close Rate: 61%+ (track record)<br>
                    > Retention: 82% (track record)<br>
                    > Speed-to-Lead: &lt;60s (SLA)<br>
                    > No-Show Reduction: 20–35% (with automation)<br>
                    > D2D Throughput: 12 reps × 50–70 doors/day
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Overview Section -->
<section class="section content-section" style="background-color: #f6f8fa;">
    <div class="container">
        <div class="text-center mb-4">
            <h2>Agent Systems for Contractors ($500K–$7.5M)</h2>
            <p class="lead">We partner with contractors and service providers who can't afford to waste time chasing junk leads or burning out D2D teams.</p>
        </div>
        
        <div class="content-grid">
            <div class="content-card fade-in">
                <h3>Data Agents</h3>
                <p>Enrichment and scoring systems that identify high-value prospects and eliminate junk leads before they waste your team's time.</p>
                <ul>
                    <li>Lead enrichment and scoring</li>
                    <li>Behavioral data pipelines</li>
                    <li>Prospect qualification</li>
                    <li>Data-driven insights</li>
                </ul>
                <a href="<?php echo home_url('/solutions#data-agents'); ?>" class="btn btn-secondary">Learn More</a>
            </div>
            
            <div class="content-card fade-in">
                <h3>Automation Agents</h3>
                <p>Email, SMS, CRM, and D2D routing systems that scale your outreach without scaling your headcount.</p>
                <ul>
                    <li>Email automation workflows</li>
                    <li>SMS campaign management</li>
                    <li>CRM integration and sync</li>
                    <li>D2D routing optimization</li>
                </ul>
                <a href="<?php echo home_url('/solutions#automation-agents'); ?>" class="btn btn-secondary">Learn More</a>
            </div>
            
            <div class="content-card fade-in">
                <h3>Field Agents</h3>
                <p>Door-to-door teams wired into your CRM and AI stack for maximum throughput and conversion rates.</p>
                <ul>
                    <li>D2D team optimization</li>
                    <li>Real-time CRM integration</li>
                    <li>Performance tracking</li>
                    <li>Territory management</li>
                </ul>
                <a href="<?php echo home_url('/solutions#field-agents'); ?>" class="btn btn-secondary">Learn More</a>
            </div>
            
            <div class="content-card fade-in">
                <h3>Command Briefs</h3>
                <p>C-suite alignment and growth forecasting that keeps leadership informed and strategic decisions data-driven.</p>
                <ul>
                    <li>Executive dashboards</li>
                    <li>Growth forecasting</li>
                    <li>KPI tracking and reporting</li>
                    <li>Strategic insights</li>
                </ul>
                <a href="<?php echo home_url('/solutions#command-briefs'); ?>" class="btn btn-secondary">Learn More</a>
            </div>
            
            <div class="content-card fade-in">
                <h3>Fractional CMO</h3>
                <p>Strategic field architect role for vision and KPIs. Your dedicated systems architect who designs and deploys agent systems.</p>
                <ul>
                    <li>Strategic planning</li>
                    <li>System architecture</li>
                    <li>Performance optimization</li>
                    <li>Growth strategy</li>
                </ul>
                <a href="<?php echo home_url('/solutions#fractional-cmo'); ?>" class="btn btn-secondary">Learn More</a>
            </div>
            
            <div class="content-card fade-in" style="background: linear-gradient(135deg, #2da44e 0%, #7ee787 100%); color: white;">
                <h3 style="color: white;">Ready to Scale?</h3>
                <p style="color: rgba(255,255,255,0.9);">Replace bloated departments with agent systems that scale installs without scaling payroll.</p>
                <div class="mt-3">
                    <p><strong>Perfect for businesses earning $500K–$7.5M annually</strong></p>
                    <p>Big enough to feel the pain, small enough to pivot fast.</p>
                </div>
                <a href="<?php echo home_url('/contact'); ?>" class="btn" style="background: white; color: #2da44e; border: none;">Get Started Today</a>
            </div>
        </div>
    </div>
</section>

<!-- Target Verticals Section -->
<section class="section">
    <div class="container">
        <div class="text-center mb-4">
            <h2>Built for High-Growth Contractors</h2>
            <p class="lead">Specialized agent systems designed for contractors and service providers who are ready to scale.</p>
        </div>
        
        <div class="content-grid">
            <div class="content-card fade-in">
                <h4>🌱 Artificial Turf & Landscaping</h4>
                <p>Seasonal optimization, lead nurturing, and territory management for landscape contractors.</p>
            </div>
            
            <div class="content-card fade-in">
                <h4>🏠 Roofing, Solar & HVAC</h4>
                <p>Weather-triggered campaigns, insurance claim routing, and high-ticket sales optimization.</p>
            </div>
            
            <div class="content-card fade-in">
                <h4>🚿 Kitchen & Bath Remodelers</h4>
                <p>Project pipeline management, showroom booking, and design consultation scheduling.</p>
            </div>
            
            <div class="content-card fade-in">
                <h4>🪨 Flooring & Hardscape</h4>
                <p>Material availability sync, installation scheduling, and warranty management systems.</p>
            </div>
            
            <div class="content-card fade-in">
                <h4>🚪 Garage, Door & Window</h4>
                <p>Emergency service routing, installation crew optimization, and maintenance scheduling.</p>
            </div>
            
            <div class="content-card fade-in">
                <h4>🏊 Pool & Outdoor Living</h4>
                <p>Seasonal campaign management, permit tracking, and construction phase coordination.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="section" style="background-color: #24292f; color: #e6edf3;">
    <div class="container text-center">
        <h2 style="color: #e6edf3;">Ready to Replace Headcount with Agent Systems?</h2>
        <p class="lead" style="color: #8b949e;">Join contractors who've already scaled their installs without scaling their payroll.</p>
        
        <!-- MCP-OpenAI style Interactive Terminal CTA -->
        <div class="nexflo-terminal mt-4 mb-4 fade-in">
            <div class="terminal-header">
                <div class="terminal-title">ready@scale</div>
            </div>
            <div class="terminal-content">
                <div class="terminal-line">
                    <span class="terminal-prompt">nexflo@terminal:~$</span>
                    <span class="terminal-command">demo</span>
                </div>
                <div class="terminal-output">
                    > Ready to see how agent systems can scale your installs?<br>
                    > Book a demo or start with a free consultation.<br>
                    > Perfect for contractors earning $500K–$7.5M annually.
                </div>
                <div class="terminal-line">
                    <span class="terminal-prompt">nexflo@terminal:~$</span>
                    <span class="terminal-command">contact --ready</span>
                </div>
                <div class="terminal-output">
                    > Connecting you to our team...<br>
                    > Click below to get started.
                </div>
            </div>
        </div>
        
        <div class="hero-cta">
            <a href="<?php echo home_url('/contact'); ?>" class="btn btn-primary btn-large">Get Started Today</a>
            <a href="<?php echo home_url('/case-studies'); ?>" class="btn btn-secondary btn-large">View Case Studies</a>
        </div>
        
        <p class="mt-3" style="color: #8b949e; font-size: 14px;">
            <strong>The Agent Systems Company</strong> • Automate More • Close Faster • Grow Smarter
        </p>
    </div>
</section>

<?php get_footer(); ?>
