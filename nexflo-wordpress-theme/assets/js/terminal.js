/**
 * Terminal Animation JavaScript for Nexflo Theme
 * 
 * @package Nexflo
 * @since 1.0
 */

(function($) {
    'use strict';
    
    // Terminal typing animation class
    class TerminalTyper {
        constructor(element, options = {}) {
            this.element = element;
            this.options = {
                speed: 50,
                delay: 1000,
                cursor: true,
                loop: false,
                ...options
            };
            this.isTyping = false;
            this.currentIndex = 0;
        }
        
        type(text, callback) {
            if (this.isTyping) return;
            
            this.isTyping = true;
            this.element.textContent = '';
            
            const typeChar = () => {
                if (this.currentIndex < text.length) {
                    this.element.textContent += text.charAt(this.currentIndex);
                    this.currentIndex++;
                    setTimeout(typeChar, this.options.speed);
                } else {
                    this.isTyping = false;
                    this.currentIndex = 0;
                    if (callback) callback();
                }
            };
            
            setTimeout(typeChar, this.options.delay);
        }
        
        typeHTML(text, callback) {
            if (this.isTyping) return;
            
            this.isTyping = true;
            this.element.innerHTML = '';
            
            // Strip HTML for character counting but preserve structure
            const textContent = text.replace(/<[^>]*>/g, '');
            let htmlIndex = 0;
            let textIndex = 0;
            
            const typeChar = () => {
                if (textIndex < textContent.length) {
                    // Find the next character in the HTML string
                    while (htmlIndex < text.length && text.charAt(htmlIndex) === '<') {
                        // Skip HTML tags
                        const tagEnd = text.indexOf('>', htmlIndex);
                        if (tagEnd !== -1) {
                            htmlIndex = tagEnd + 1;
                        } else {
                            htmlIndex++;
                        }
                    }
                    
                    if (htmlIndex < text.length) {
                        this.element.innerHTML = text.substring(0, htmlIndex + 1);
                        htmlIndex++;
                        textIndex++;
                    }
                    
                    setTimeout(typeChar, this.options.speed);
                } else {
                    this.isTyping = false;
                    if (callback) callback();
                }
            };
            
            setTimeout(typeChar, this.options.delay);
        }
    }
    
    // Terminal sequence manager
    class TerminalSequence {
        constructor(container) {
            this.container = container;
            this.steps = [];
            this.currentStep = 0;
        }
        
        addStep(type, selector, content, delay = 1000) {
            this.steps.push({ type, selector, content, delay });
            return this;
        }
        
        start() {
            this.executeStep();
        }
        
        executeStep() {
            if (this.currentStep >= this.steps.length) {
                return; // Sequence complete
            }
            
            const step = this.steps[this.currentStep];
            const element = this.container.querySelector(step.selector);
            
            if (!element) {
                this.currentStep++;
                this.executeStep();
                return;
            }
            
            switch (step.type) {
                case 'type':
                    const typer = new TerminalTyper(element, { delay: step.delay });
                    typer.type(step.content, () => {
                        this.currentStep++;
                        this.executeStep();
                    });
                    break;
                    
                case 'show':
                    setTimeout(() => {
                        element.style.display = 'block';
                        element.classList.add('fade-in');
                        this.currentStep++;
                        this.executeStep();
                    }, step.delay);
                    break;
                    
                case 'html':
                    setTimeout(() => {
                        element.innerHTML = step.content;
                        this.currentStep++;
                        this.executeStep();
                    }, step.delay);
                    break;
            }
        }
        
        reset() {
            this.currentStep = 0;
        }
    }
    
    // Initialize terminal animations when document is ready
    $(document).ready(function() {
        
        // Hero terminal animation
        const heroTerminal = document.getElementById('hero-terminal');
        if (heroTerminal) {
            const heroSequence = new TerminalSequence(heroTerminal);
            
            // Hide all output initially
            heroTerminal.querySelectorAll('.terminal-output, .terminal-line:not(:first-child)').forEach(el => {
                el.style.display = 'none';
            });
            
            heroSequence
                .addStep('type', '.terminal-command', 'whoami', 1000)
                .addStep('show', '.terminal-output:first-of-type', '', 1500)
                .addStep('show', '.terminal-line:nth-of-type(2)', '', 2000)
                .addStep('type', '.terminal-line:nth-of-type(2) .terminal-command', 'business', 500)
                .addStep('show', '.terminal-output:nth-of-type(2)', '', 1500)
                .addStep('show', '.terminal-output:nth-of-type(3)', '', 2000)
                .addStep('show', '.terminal-line:last-of-type', '', 1000);
            
            // Start animation when hero comes into view
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        heroSequence.start();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(heroTerminal);
        }
        
        // Interactive terminal commands
        $('.terminal').on('click', '.terminal-content', function() {
            const terminal = $(this).closest('.terminal');
            const prompt = terminal.find('.terminal-line:last-child .terminal-prompt').last();
            
            if (prompt.length) {
                // Simulate typing a command
                const commands = ['help', 'status', 'demo', 'contact'];
                const randomCommand = commands[Math.floor(Math.random() * commands.length)];
                
                const commandSpan = $('<span class="terminal-command"></span>');
                prompt.after(commandSpan);
                
                const typer = new TerminalTyper(commandSpan[0]);
                typer.type(randomCommand, () => {
                    // Add output based on command
                    let output = '';
                    switch (randomCommand) {
                        case 'help':
                            output = '> Available commands: whoami, business, stats, demo, contact';
                            break;
                        case 'status':
                            output = '> System Status: ACTIVE<br>> Agent Systems: DEPLOYED<br>> Ready for scale...';
                            break;
                        case 'demo':
                            output = '> Ready to see agent systems in action?<br>> Visit /contact to get started.';
                            break;
                        case 'contact':
                            output = '> Connect with our team today.<br>> Perfect for contractors earning $500K-$7.5M annually.';
                            break;
                    }
                    
                    const outputDiv = $('<div class="terminal-output"></div>').html(output);
                    commandSpan.parent().after(outputDiv);
                    
                    // Add new prompt line
                    const newLine = $('<div class="terminal-line"><span class="terminal-prompt">nexflo@terminal:~$</span> <span class="terminal-cursor">_</span></div>');
                    outputDiv.after(newLine);
                });
            }
        });
        
        // Typing text animation for elements with data-text attribute
        $('.typing-text[data-text]').each(function() {
            const element = this;
            const text = $(element).data('text');
            const delay = $(element).data('delay') || 0;
            
            // Clear initial content
            element.textContent = '';
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const typer = new TerminalTyper(element, { delay: delay });
                        typer.type(text);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(element);
        });
        
        // Performance metrics counter animation
        $('.metric-value').each(function() {
            const element = this;
            const finalValue = $(element).text();
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Animate number if it contains digits
                        if (/\d/.test(finalValue)) {
                            animateNumber(element, finalValue);
                        }
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(element);
        });
        
        // Scroll animations for fade-in and slide-up elements
        const animateOnScroll = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationDelay = Math.random() * 0.3 + 's';
                    entry.target.classList.add('animate');
                }
            });
        }, { threshold: 0.1 });
        
        $('.fade-in, .slide-up').each(function() {
            animateOnScroll.observe(this);
        });
        
        // Footer terminal interaction
        const footerTerminal = document.getElementById('footer-terminal');
        if (footerTerminal) {
            $(footerTerminal).on('click', function() {
                // Add interactive commands to footer terminal
                const newLine = $('<div class="terminal-line"><span class="terminal-prompt">nexflo@terminal:~$</span> <span class="terminal-command">ready</span></div>');
                const output = $('<div class="terminal-output">> System ready for deployment.<br>> Contact us to get started: /contact</div>');
                
                $(this).append(newLine).append(output);
                
                // Scroll to show new content
                footerTerminal.scrollTop = footerTerminal.scrollHeight;
            });
        }
    });
    
    // Number animation helper function
    function animateNumber(element, finalValue) {
        const isPercentage = finalValue.includes('%');
        const hasPlus = finalValue.includes('+');
        const hasLessThan = finalValue.includes('<');
        const hasDash = finalValue.includes('-');
        
        // Extract numeric part
        let numericPart = finalValue.replace(/[^0-9]/g, '');
        if (numericPart === '') return;
        
        const finalNumber = parseInt(numericPart);
        const duration = 2000;
        const startTime = Date.now();
        
        function updateNumber() {
            const elapsed = Date.now() - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // Easing function (ease-out)
            const easedProgress = 1 - Math.pow(1 - progress, 3);
            const currentNumber = Math.floor(finalNumber * easedProgress);
            
            // Reconstruct the value with original formatting
            let displayValue = currentNumber.toString();
            
            if (hasLessThan) displayValue = '<' + displayValue;
            if (hasPlus) displayValue += '+';
            if (isPercentage) displayValue += '%';
            if (hasDash && finalValue.includes('-')) {
                displayValue = finalValue.replace(/\d+/, currentNumber);
            }
            
            element.textContent = displayValue;
            
            if (progress < 1) {
                requestAnimationFrame(updateNumber);
            } else {
                element.textContent = finalValue; // Ensure final value is exact
            }
        }
        
        updateNumber();
    }
    
    // Add CSS animation classes with OpenAI-style enhancements
    const style = document.createElement('style');
    style.textContent = `
        .fade-in.animate {
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .slide-up.animate {
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .terminal-cursor {
            animation: blink 1.2s ease-in-out infinite;
        }

        @keyframes blink {
            0%, 45% { opacity: 1; }
            50%, 100% { opacity: 0; }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .typing-text {
            overflow: hidden;
            white-space: nowrap;
        }

        /* OpenAI-style staggered animations */
        .terminal-line {
            opacity: 0;
            animation: fadeInStagger 0.6s ease-out forwards;
        }

        .terminal-line:nth-child(1) { animation-delay: 0.1s; }
        .terminal-line:nth-child(2) { animation-delay: 0.2s; }
        .terminal-line:nth-child(3) { animation-delay: 0.3s; }
        .terminal-line:nth-child(4) { animation-delay: 0.4s; }
        .terminal-line:nth-child(5) { animation-delay: 0.5s; }

        @keyframes fadeInStagger {
            from {
                opacity: 0;
                transform: translateX(-8px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Enhanced hover effects for OpenAI style */
        .openai-terminal:hover {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transform: translateY(-1px);
        }

        .performance-metric:hover {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 1px var(--color-primary);
        }

        .content-card:hover {
            border-color: var(--color-primary);
        }
    `;
    document.head.appendChild(style);
    
})(jQuery);
