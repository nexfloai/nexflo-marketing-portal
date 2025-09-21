<?php
/**
 * Contact Page Template for Nexflo theme
 * 
 * @package Nexflo
 * @since 1.0
 */

get_header();
?>

<!-- Contact Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content fade-in">
            <h1>Ready to Scale with Agent Systems?</h1>
            <p class="lead">Perfect for contractors and service providers earning $500K–$7.5M annually. Let's design agent systems that replace your marketing department with measurable outcomes.</p>
            
            <!-- Contact Terminal Demo -->
            <div class="terminal slide-up">
                <div class="terminal-header">
                    <div class="terminal-controls">
                        <span class="terminal-btn close"></span>
                        <span class="terminal-btn minimize"></span>
                        <span class="terminal-btn maximize"></span>
                    </div>
                    <div class="terminal-title">contact@nexflo</div>
                </div>
                <div class="terminal-content">
                    <div class="terminal-line">
                        <span class="terminal-prompt">nexflo@terminal:~$</span>
                        <span class="terminal-command">contact --ready</span>
                    </div>
                    <div class="terminal-output">
                        > Perfect for businesses earning $500K–$7.5M annually<br>
                        > Big enough to feel the pain, small enough to pivot fast<br>
                        > Ready to replace headcount with agent systems?
                    </div>
                    <div class="terminal-line">
                        <span class="terminal-prompt">nexflo@terminal:~$</span>
                        <span class="terminal-command">consultation --book</span>
                    </div>
                    <div class="terminal-output">
                        > Connecting you to our Fractional CMO team...<br>
                        > Complete the form below to get started.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="section">
    <div class="container">
        <div class="content-grid">
            <!-- Contact Form -->
            <div class="content-card fade-in">
                <h2>Schedule Your Consultation</h2>
                <p>Tell us about your business and we'll design a custom agent system strategy for your specific needs.</p>
                
                <form id="nexflo-contact-form" method="post" action="<?php echo admin_url('admin-ajax.php'); ?>">
                    <?php wp_nonce_field('nexflo_contact_form', 'nexflo_nonce'); ?>
                    <input type="hidden" name="action" value="nexflo_contact_form">
                    
                    <div class="form-group">
                        <label for="name" class="form-label">Name *</label>
                        <input type="text" id="name" name="name" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" id="email" name="email" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="company" class="form-label">Company *</label>
                        <input type="text" id="company" name="company" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="revenue" class="form-label">Annual Revenue *</label>
                        <select id="revenue" name="revenue" class="form-select" required>
                            <option value="">Select revenue range</option>
                            <option value="under-500k">Under $500K</option>
                            <option value="500k-1m">$500K - $1M</option>
                            <option value="1m-2.5m">$1M - $2.5M</option>
                            <option value="2.5m-5m">$2.5M - $5M</option>
                            <option value="5m-7.5m">$5M - $7.5M</option>
                            <option value="over-7.5m">Over $7.5M</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="business-type" class="form-label">Business Type</label>
                        <select id="business-type" name="business_type" class="form-select">
                            <option value="">Select your industry</option>
                            <option value="roofing-solar">Roofing / Solar / HVAC</option>
                            <option value="landscaping">Artificial Turf / Landscaping</option>
                            <option value="remodeling">Kitchen & Bath Remodelers</option>
                            <option value="flooring">Flooring / Hardscape Contractors</option>
                            <option value="doors-windows">Garage / Door & Window Installers</option>
                            <option value="pool-outdoor">Pool & Outdoor Living</option>
                            <option value="medspa">Medspas & High-ticket Local Services</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="current-challenges" class="form-label">Current Challenges</label>
                        <div class="checkbox-group">
                            <label><input type="checkbox" name="challenges[]" value="high-ad-spend"> High ad spend with poor ROI</label>
                            <label><input type="checkbox" name="challenges[]" value="junk-leads"> Too many junk leads</label>
                            <label><input type="checkbox" name="challenges[]" value="slow-follow-up"> Slow lead follow-up</label>
                            <label><input type="checkbox" name="challenges[]" value="d2d-inefficient"> Inefficient D2D operations</label>
                            <label><input type="checkbox" name="challenges[]" value="no-show-issues"> High no-show rates</label>
                            <label><input type="checkbox" name="challenges[]" value="scaling-problems"> Problems scaling team</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="message" class="form-label">Tell us about your goals *</label>
                        <textarea id="message" name="message" class="form-textarea" rows="4" placeholder="What are your main growth goals? What challenges are you facing with your current marketing and sales processes?" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large">Schedule Consultation</button>
                    
                    <p class="form-note mt-2" style="font-size: 14px; color: #656d76;">
                        * We typically respond within 24 hours. Perfect for businesses in the $500K–$7.5M revenue range.
                    </p>
                </form>
            </div>
            
            <!-- Contact Information -->
            <div class="content-card fade-in">
                <h2>Why Choose Nexflo?</h2>
                
                <div class="performance-dashboard">
                    <div class="performance-grid">
                        <div class="performance-metric">
                            <div class="metric-value">61%+</div>
                            <div class="metric-label">Close Rate</div>
                            <div class="metric-description">Track record</div>
                        </div>
                        <div class="performance-metric">
                            <div class="metric-value">82%</div>
                            <div class="metric-label">Retention</div>
                            <div class="metric-description">Client satisfaction</div>
                        </div>
                        <div class="performance-metric">
                            <div class="metric-value">&lt;60s</div>
                            <div class="metric-label">Speed-to-Lead</div>
                            <div class="metric-description">SLA guarantee</div>
                        </div>
                    </div>
                </div>
                
                <h3>What to Expect</h3>
                <ul>
                    <li><strong>Discovery Call:</strong> We'll analyze your current systems and identify opportunities for agent system implementation</li>
                    <li><strong>Custom Strategy:</strong> Receive a tailored plan for your specific industry and revenue range</li>
                    <li><strong>ROI Projection:</strong> Clear metrics on expected performance improvements and cost savings</li>
                    <li><strong>Implementation Timeline:</strong> Step-by-step roadmap for deploying your agent systems</li>
                </ul>
                
                <div class="terminal mt-4">
                    <div class="terminal-header">
                        <div class="terminal-controls">
                            <span class="terminal-btn close"></span>
                            <span class="terminal-btn minimize"></span>
                            <span class="terminal-btn maximize"></span>
                        </div>
                        <div class="terminal-title">consultation@preview</div>
                    </div>
                    <div class="terminal-content">
                        <div class="terminal-line">
                            <span class="terminal-prompt">nexflo@terminal:~$</span>
                            <span class="terminal-command">consultation --what-to-expect</span>
                        </div>
                        <div class="terminal-output">
                            > 1. Current system audit & pain point analysis<br>
                            > 2. Agent system strategy design<br>
                            > 3. ROI projections & performance targets<br>
                            > 4. Implementation roadmap & timeline<br>
                            > 5. Investment discussion & next steps
                        </div>
                        <div class="terminal-line">
                            <span class="terminal-prompt">nexflo@terminal:~$</span>
                            <span class="terminal-command">timeline --typical</span>
                        </div>
                        <div class="terminal-output">
                            > Discovery: 1-2 weeks<br>
                            > System design: 2-3 weeks<br>
                            > Development: 4-6 weeks<br>
                            > Deployment: 1-2 weeks<br>
                            > Optimization: Ongoing
                        </div>
                    </div>
                </div>
                
                <h3>Direct Contact</h3>
                <p><strong>Email:</strong> <a href="mailto:hello@nexflo.ai">hello@nexflo.ai</a></p>
                <p><strong>Response Time:</strong> Within 24 hours</p>
                <p><strong>Best Fit:</strong> Contractors & service providers ($500K–$7.5M revenue)</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section" style="background-color: #f6f8fa;">
    <div class="container">
        <div class="text-center mb-4">
            <h2>Frequently Asked Questions</h2>
            <p class="lead">Common questions about our agent systems and implementation process.</p>
        </div>
        
        <div class="content-grid">
            <div class="content-card fade-in">
                <h3>What's the typical ROI timeline?</h3>
                <p>Most clients see initial improvements within 30-60 days of deployment. Full ROI is typically achieved within 3-6 months, with ongoing performance improvements thereafter.</p>
                
                <h3>Do you work with businesses outside the $500K–$7.5M range?</h3>
                <p>Our systems are optimized for this revenue range because it's the sweet spot for transformation. Below $500K, businesses are often still founder-driven. Above $7.5M, they typically need enterprise-level solutions.</p>
            </div>
            
            <div class="content-card fade-in">
                <h3>How is this different from hiring a marketing agency?</h3>
                <p>Agencies add overhead and ongoing costs. We build and deploy agent systems that replace departments with outcomes. Instead of paying monthly agency fees, you own systems that work 24/7.</p>
                
                <h3>What if our current CRM can't integrate?</h3>
                <p>We design agent systems to work with virtually any CRM or business system. If integration isn't possible, we can recommend and implement better solutions as part of your system upgrade.</p>
            </div>
            
            <div class="content-card fade-in">
                <h3>Is there ongoing support after deployment?</h3>
                <p>Yes. Our Fractional CMO service includes ongoing optimization, performance monitoring, and strategic consultation to ensure your agent systems continue delivering results.</p>
                
                <h3>How quickly can we get started?</h3>
                <p>After your consultation, we typically begin the discovery phase within 1-2 weeks. Full system deployment usually takes 6-10 weeks depending on complexity and integration requirements.</p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA Section -->
<section class="section" style="background-color: #24292f; color: #e6edf3;">
    <div class="container text-center">
        <h2 style="color: #e6edf3;">Ready to Replace Headcount with Agent Systems?</h2>
        <p class="lead" style="color: #8b949e;">Join contractors who've already scaled their installs without scaling their payroll.</p>
        
        <div class="terminal mt-4 mb-4 fade-in">
            <div class="terminal-header">
                <div class="terminal-controls">
                    <span class="terminal-btn close"></span>
                    <span class="terminal-btn minimize"></span>
                    <span class="terminal-btn maximize"></span>
                </div>
                <div class="terminal-title">ready@deploy</div>
            </div>
            <div class="terminal-content">
                <div class="terminal-line">
                    <span class="terminal-prompt">nexflo@terminal:~$</span>
                    <span class="terminal-command">deploy --agent-systems</span>
                </div>
                <div class="terminal-output">
                    > Initiating agent system deployment...<br>
                    > Target: Contractors ($500K–$7.5M revenue)<br>
                    > Objective: Replace headcount with outcomes<br>
                    > Expected impact: 40-50% ad spend reduction, 61%+ close rate<br>
                    > Status: Ready for consultation
                </div>
                <div class="terminal-line">
                    <span class="terminal-prompt">nexflo@terminal:~$</span>
                    <span class="terminal-command">contact --now</span>
                </div>
                <div class="terminal-output">
                    > Scroll up to complete the consultation form<br>
                    > Or email us directly: hello@nexflo.ai
                </div>
            </div>
        </div>
        
        <div class="hero-cta">
            <a href="#nexflo-contact-form" class="btn btn-primary btn-large">Schedule Consultation</a>
            <a href="<?php echo home_url('/solutions'); ?>" class="btn btn-secondary btn-large">View Solutions</a>
        </div>
        
        <p class="mt-3" style="color: #8b949e; font-size: 14px;">
            <strong>The Agent Systems Company</strong> • Automate More • Close Faster • Grow Smarter
        </p>
    </div>
</section>

<style>
.checkbox-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.checkbox-group label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: normal;
    cursor: pointer;
    padding: 8px;
    border-radius: 4px;
    transition: background-color 0.2s;
}

.checkbox-group label:hover {
    background-color: #f6f8fa;
}

.checkbox-group input[type="checkbox"] {
    margin: 0;
    width: 16px;
    height: 16px;
}

.form-note {
    margin-top: 16px;
    padding: 12px;
    background-color: #f6f8fa;
    border-radius: 6px;
    border-left: 4px solid #2da44e;
}

#nexflo-contact-form .btn {
    width: 100%;
    justify-content: center;
}

@media (max-width: 768px) {
    .checkbox-group {
        gap: 12px;
    }
    
    .checkbox-group label {
        padding: 12px;
    }
}
</style>

<?php get_footer(); ?>
