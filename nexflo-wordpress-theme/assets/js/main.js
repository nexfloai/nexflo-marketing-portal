/**
 * Main JavaScript for Nexflo Theme
 * 
 * @package Nexflo
 * @since 1.0
 */

(function($) {
    'use strict';
    
    $(document).ready(function() {
        
        // Mobile menu toggle (for future implementation)
        $('.mobile-menu-toggle').on('click', function() {
            $(this).toggleClass('active');
            $('.main-nav').toggleClass('active');
        });
        
        // Smooth scrolling for anchor links
        $('a[href^="#"]').on('click', function(e) {
            e.preventDefault();
            const target = $(this.getAttribute('href'));
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 500);
            }
        });
        
        // Contact form handling
        $('#nexflo-contact-form').on('submit', function(e) {
            e.preventDefault();
            
            const form = $(this);
            const submitBtn = form.find('button[type="submit"]');
            const originalText = submitBtn.text();
            
            // Show loading state
            submitBtn.text('Sending...').prop('disabled', true);
            
            // Collect form data
            const formData = {
                action: 'nexflo_contact_form',
                nexflo_nonce: form.find('[name="nexflo_nonce"]').val(),
                name: form.find('[name="name"]').val(),
                email: form.find('[name="email"]').val(),
                company: form.find('[name="company"]').val(),
                revenue: form.find('[name="revenue"]').val(),
                message: form.find('[name="message"]').val()
            };
            
            // Submit via AJAX
            $.ajax({
                url: nexflo_ajax.ajax_url,
                type: 'POST',
                data: formData,
                success: function(response) {
                    // Show success message
                    showFormMessage('success', 'Thank you! Your message has been sent. We\'ll get back to you within 24 hours.');
                    form[0].reset();
                },
                error: function() {
                    // Show error message
                    showFormMessage('error', 'There was an error sending your message. Please try again or email us directly.');
                },
                complete: function() {
                    // Reset button
                    submitBtn.text(originalText).prop('disabled', false);
                }
            });
        });
        
        // Performance metrics hover effects
        $('.performance-metric').on('mouseenter', function() {
            $(this).find('.metric-value').addClass('pulse');
        }).on('mouseleave', function() {
            $(this).find('.metric-value').removeClass('pulse');
        });
        
        // Content card hover effects
        $('.content-card').on('mouseenter', function() {
            $(this).addClass('hover-effect');
        }).on('mouseleave', function() {
            $(this).removeClass('hover-effect');
        });
        
        // Terminal command suggestions
        const terminalCommands = [
            { cmd: 'whoami', desc: 'Learn about our founder and team' },
            { cmd: 'business', desc: 'Understand our business model' },
            { cmd: 'stats', desc: 'View our performance metrics' },
            { cmd: 'demo', desc: 'Request a personalized demo' },
            { cmd: 'contact', desc: 'Get in touch with our team' },
            { cmd: 'help', desc: 'Show available commands' }
        ];
        
        // Add command suggestions to terminals
        $('.terminal-content').on('dblclick', function() {
            const terminal = $(this);
            if (!terminal.find('.command-suggestions').length) {
                const suggestions = $('<div class="command-suggestions"></div>');
                
                terminalCommands.forEach(function(cmd) {
                    const suggestion = $(`<div class="command-suggestion" data-command="${cmd.cmd}"><span class="cmd">${cmd.cmd}</span> - ${cmd.desc}</div>`);
                    suggestions.append(suggestion);
                });
                
                terminal.append(suggestions);
                
                // Handle suggestion clicks
                suggestions.on('click', '.command-suggestion', function() {
                    const command = $(this).data('command');
                    executeTerminalCommand(terminal, command);
                    suggestions.remove();
                });
                
                // Remove suggestions after 5 seconds
                setTimeout(function() {
                    suggestions.fadeOut();
                }, 5000);
            }
        });
        
        // Lazy loading for images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            document.querySelectorAll('img[data-src]').forEach(function(img) {
                imageObserver.observe(img);
            });
        }
        
        // Check for contact form success/error messages in URL
        const urlParams = new URLSearchParams(window.location.search);
        const contactStatus = urlParams.get('contact');
        
        if (contactStatus === 'success') {
            showFormMessage('success', 'Thank you! Your message has been sent successfully.');
        } else if (contactStatus === 'error') {
            showFormMessage('error', 'There was an error sending your message. Please try again.');
        }
        
    });
    
    // Helper function to show form messages
    function showFormMessage(type, message) {
        const messageDiv = $(`<div class="form-message form-message-${type}">${message}</div>`);
        
        // Insert message at top of form or page
        const form = $('#nexflo-contact-form');
        if (form.length) {
            form.prepend(messageDiv);
        } else {
            $('body').prepend(messageDiv);
        }
        
        // Auto-hide after 5 seconds
        setTimeout(function() {
            messageDiv.fadeOut(function() {
                $(this).remove();
            });
        }, 5000);
        
        // Allow manual dismissal
        messageDiv.on('click', function() {
            $(this).fadeOut(function() {
                $(this).remove();
            });
        });
    }
    
    // Helper function to execute terminal commands
    function executeTerminalCommand(terminal, command) {
        const responses = {
            whoami: 'Alexander LaPlante — Fractional CMO & Agent Systems Architect',
            business: 'Nexflo delivers AI-powered automation + behavioral data pipelines (DaaS + SaaS).<br>Focus: lowering ad spend, boosting installs, and deploying agent systems.',
            stats: 'Close Rate: 61%+ | Retention: 82% | Speed-to-Lead: <60s<br>Ad Spend ↓ 40-50% | Installs: 115-165/month',
            demo: 'Ready to see agent systems in action?<br>Visit <a href="/contact" style="color: #79c0ff;">/contact</a> to get started.',
            contact: 'Connect with our team today.<br>Perfect for contractors earning $500K-$7.5M annually.',
            help: 'Available commands: whoami, business, stats, demo, contact'
        };
        
        const newLine = $(`<div class="terminal-line"><span class="terminal-prompt">nexflo@terminal:~$</span> <span class="terminal-command">${command}</span></div>`);
        const output = $(`<div class="terminal-output">${responses[command] || 'Command not found. Type "help" for available commands.'}</div>`);
        
        terminal.append(newLine).append(output);
        
        // Scroll to bottom
        terminal.scrollTop(terminal[0].scrollHeight);
    }
    
    // Add CSS for additional effects
    const additionalStyles = `
        <style>
        .pulse {
            animation: pulse 0.6s ease-in-out;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .hover-effect {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(140, 149, 159, 0.3) !important;
        }
        
        .form-message {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
            cursor: pointer;
            transition: opacity 0.3s;
        }
        
        .form-message-success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        
        .form-message-error {
            background-color: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        .command-suggestions {
            background-color: #30363d;
            border: 1px solid #8b949e;
            border-radius: 6px;
            margin-top: 16px;
            padding: 8px;
            font-size: 12px;
        }
        
        .command-suggestion {
            padding: 4px 8px;
            cursor: pointer;
            border-radius: 3px;
            transition: background-color 0.2s;
        }
        
        .command-suggestion:hover {
            background-color: #484f58;
        }
        
        .command-suggestion .cmd {
            color: #79c0ff;
            font-weight: bold;
        }
        
        .lazy {
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .lazy.loaded {
            opacity: 1;
        }
        
        @media (max-width: 768px) {
            .main-nav {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background-color: #ffffff;
                border: 1px solid #d0d7de;
                border-radius: 6px;
                padding: 16px;
                flex-direction: column;
                gap: 16px;
            }
            
            .main-nav.active {
                display: flex;
            }
            
            .mobile-menu-toggle {
                display: flex !important;
                flex-direction: column;
                gap: 4px;
                background: none;
                border: none;
                cursor: pointer;
                padding: 8px;
            }
            
            .mobile-menu-toggle span {
                width: 20px;
                height: 2px;
                background-color: #24292f;
                transition: all 0.3s;
            }
            
            .mobile-menu-toggle.active span:nth-child(1) {
                transform: rotate(45deg) translate(5px, 5px);
            }
            
            .mobile-menu-toggle.active span:nth-child(2) {
                opacity: 0;
            }
            
            .mobile-menu-toggle.active span:nth-child(3) {
                transform: rotate(-45deg) translate(7px, -6px);
            }
        }
        </style>
    `;
    
    $('head').append(additionalStyles);
    
})(jQuery);
