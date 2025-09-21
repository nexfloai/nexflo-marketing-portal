<?php
/**
 * Footer template for Nexflo theme
 * 
 * @package Nexflo
 * @since 1.0
 */
?>

</main><!-- #main -->

<footer class="site-footer">
    <div class="container">
        <!-- OpenAI-style Terminal Section -->
        <div class="footer-terminal-section">
            <div class="openai-terminal fade-in">
                <div class="terminal-header">
                    <div class="terminal-title">nexflo@terminal</div>
                </div>
                <div class="terminal-content" id="footer-terminal">
                    <div class="terminal-line">
                        <span class="terminal-prompt">nexflo@terminal:~$</span>
                        <span class="terminal-command">status</span>
                    </div>
                    <div class="terminal-output">
                        > System Status: ACTIVE<br>
                        > Agent Systems: DEPLOYED<br>
                        > Performance: OPTIMIZED<br>
                        > Ready for next install...
                    </div>
                    <div class="terminal-line">
                        <span class="terminal-prompt">nexflo@terminal:~$</span>
                        <span class="terminal-command">contact</span>
                    </div>
                    <div class="terminal-output">
                        > Ready to scale your installs?<br>
                        > Type 'demo' or visit /contact to get started.
                    </div>
                    <div class="terminal-line">
                        <span class="terminal-prompt">nexflo@terminal:~$</span>
                        <span class="terminal-cursor">_</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Content Grid -->
        <div class="footer-content">
            <!-- Company Info -->
            <div class="footer-section">
                <h4>Nexflo</h4>
                <p>The Agent Systems Company</p>
                <p>Replace headcount with agent systems. Lower ad spend, boost installs, and scale with data + automation.</p>
                <div class="footer-tagline">
                    <strong>AUTOMATE MORE • CLOSE FASTER • GROW SMARTER</strong>
                </div>
            </div>
            
            <!-- Services -->
            <div class="footer-section">
                <h4>Agent Systems</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo home_url('/solutions#data-agents'); ?>">Data Agents</a></li>
                    <li><a href="<?php echo home_url('/solutions#automation-agents'); ?>">Automation Agents</a></li>
                    <li><a href="<?php echo home_url('/solutions#field-agents'); ?>">Field Agents</a></li>
                    <li><a href="<?php echo home_url('/solutions#command-briefs'); ?>">Command Briefs</a></li>
                    <li><a href="<?php echo home_url('/solutions#fractional-cmo'); ?>">Fractional CMO</a></li>
                </ul>
            </div>
            
            <!-- Resources -->
            <div class="footer-section">
                <h4>Resources</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo home_url('/case-studies'); ?>">Case Studies</a></li>
                    <li><a href="<?php echo home_url('/blog'); ?>">Blog</a></li>
                    <li><a href="<?php echo home_url('/about'); ?>">About</a></li>
                    <li><a href="<?php echo home_url('/contact'); ?>">Contact</a></li>
                    <li><a href="<?php echo home_url('/demo'); ?>">Request Demo</a></li>
                </ul>
            </div>
            
            <!-- Contact & Performance -->
            <div class="footer-section">
                <h4>Performance Track Record</h4>
                <div class="footer-metrics">
                    <div class="footer-metric">
                        <span class="metric-value">61%+</span>
                        <span class="metric-label">Close Rate</span>
                    </div>
                    <div class="footer-metric">
                        <span class="metric-value">82%</span>
                        <span class="metric-label">Retention</span>
                    </div>
                    <div class="footer-metric">
                        <span class="metric-value">&lt;60s</span>
                        <span class="metric-label">Speed-to-Lead</span>
                    </div>
                </div>
                <p><strong>Ready to scale?</strong></p>
                <a href="<?php echo home_url('/contact'); ?>" class="btn btn-primary">Get Started</a>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <div class="footer-bottom-left">
                    <p>&copy; <?php echo date('Y'); ?> Nexflo. All rights reserved.</p>
                </div>
                <div class="footer-bottom-right">
                    <div class="footer-links-inline">
                        <a href="<?php echo home_url('/privacy'); ?>">Privacy Policy</a>
                        <a href="<?php echo home_url('/terms'); ?>">Terms of Service</a>
                        <a href="mailto:hello@nexflo.ai">hello@nexflo.ai</a>
                    </div>
                </div>
            </div>
            
            <!-- Hidden SEO Content -->
            <div class="sr-only">
                <h3>AI Agent Systems for Contractors ($500K-$7.5M Revenue)</h3>
                <p>Nexflo specializes in AI-powered agent systems for contractors and service providers in the $500K to $7.5M annual revenue range. Our systems include data agents for lead enrichment and scoring, automation agents for email/SMS/CRM workflows, field agents for door-to-door teams, command briefs for C-suite alignment, and fractional CMO services for strategic growth architecture.</p>
                
                <h4>Target Verticals</h4>
                <ul>
                    <li>Artificial Turf and Landscaping</li>
                    <li>Roofing, Solar, and HVAC</li>
                    <li>Kitchen and Bath Remodelers</li>
                    <li>Flooring and Hardscape Contractors</li>
                    <li>Garage, Door, and Window Installers</li>
                    <li>Pool and Outdoor Living</li>
                    <li>Medspas and High-ticket Local Services</li>
                </ul>
                
                <h4>Performance Metrics</h4>
                <ul>
                    <li>61%+ Close Rate (track record)</li>
                    <li>82% Retention Rate</li>
                    <li>Speed-to-Lead under 60 seconds (SLA)</li>
                    <li>40-50% Ad Spend Reduction</li>
                    <li>115-165 Installs per Month</li>
                    <li>40% Net Margin (vs 30% baseline)</li>
                    <li>20-35% No-Show Reduction</li>
                    <li>12 reps × 50-70 doors/day D2D Throughput</li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

<!-- Additional CSS for footer styling -->
<style>
.footer-terminal-section {
    margin-bottom: 60px;
    text-align: center;
}

.footer-links {
    list-style: none;
    padding: 0;
}

.footer-links li {
    margin-bottom: 8px;
}

.footer-links a {
    color: #8b949e;
    text-decoration: none;
    transition: color 0.2s;
}

.footer-links a:hover {
    color: #e6edf3;
    text-decoration: underline;
}

.footer-metrics {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin: 16px 0;
}

.footer-metric {
    text-align: center;
    padding: 12px;
    background-color: rgba(255, 255, 255, 0.05);
    border-radius: 6px;
}

.footer-metric .metric-value {
    display: block;
    font-size: 1.25rem;
    font-weight: 700;
    color: #7ee787;
    margin-bottom: 4px;
}

.footer-metric .metric-label {
    font-size: 12px;
    color: #8b949e;
}

.footer-bottom-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}

.footer-links-inline {
    display: flex;
    gap: 24px;
    flex-wrap: wrap;
}

.footer-links-inline a {
    color: #8b949e;
    text-decoration: none;
    font-size: 14px;
}

.footer-links-inline a:hover {
    color: #e6edf3;
    text-decoration: underline;
}

.footer-tagline {
    margin-top: 16px;
    padding: 12px;
    background-color: rgba(255, 255, 255, 0.05);
    border-radius: 6px;
    font-size: 14px;
    color: #7ee787;
}

@media (max-width: 768px) {
    .footer-content {
        grid-template-columns: 1fr;
        gap: 32px;
    }
    
    .footer-bottom-content {
        flex-direction: column;
        text-align: center;
    }
    
    .footer-links-inline {
        justify-content: center;
    }
    
    .footer-metrics {
        grid-template-columns: 1fr;
    }
}
</style>

</body>
</html>
