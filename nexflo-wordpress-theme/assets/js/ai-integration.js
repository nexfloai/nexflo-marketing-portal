/**
 * Nexflo AI Integration JavaScript
 * Enhanced terminal interactions with OpenAI-level performance
 */

(function($) {
    'use strict';

    class NexfloAI {
        constructor() {
            this.apiUrl = nexflo_ai.api_base;
            this.ajaxUrl = nexflo_ai.ajax_url;
            this.nonce = nexflo_ai.nonce;
            this.cacheEnabled = nexflo_ai.cache_enabled;
            this.responseCache = new Map();
            this.rateLimitDelay = 1000; // 1 second between requests
            this.lastRequestTime = 0;

            this.init();
        }

        init() {
            this.bindEvents();
            this.initTerminalAI();
            this.preloadCommands();
        }

        bindEvents() {
            // Enhanced terminal command input
            $(document).on('keydown', '.terminal-input', this.handleTerminalInput.bind(this));
            $(document).on('click', '.ai-chat-trigger', this.initAIChat.bind(this));
            $(document).on('submit', '.ai-chat-form', this.handleChatSubmit.bind(this));

            // Performance monitoring
            this.startPerformanceMonitoring();
        }

        /**
         * Enhanced terminal input handling with AI integration
         */
        handleTerminalInput(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const input = $(e.target);
                const command = input.val().trim();

                if (command) {
                    this.executeCommand(command, input.closest('.terminal'));
                    input.val('');
                }
            } else if (e.key === 'Tab') {
                e.preventDefault();
                this.handleAutoComplete($(e.target));
            }
        }

        /**
         * Execute terminal command with caching and performance optimization
         */
        async executeCommand(command, terminal) {
            const startTime = performance.now();

            // Check cache first
            if (this.cacheEnabled && this.responseCache.has(command)) {
                const cached = this.responseCache.get(command);
                this.displayCommandResult(command, cached.output, terminal, true);
                this.logPerformance(command, performance.now() - startTime, true);
                return;
            }

            // Rate limiting
            const now = Date.now();
            if (now - this.lastRequestTime < this.rateLimitDelay) {
                await this.delay(this.rateLimitDelay - (now - this.lastRequestTime));
            }
            this.lastRequestTime = Date.now();

            // Show loading indicator
            this.showLoadingIndicator(terminal);

            try {
                const response = await this.fetchCommandResponse(command);
                const executionTime = performance.now() - startTime;

                // Cache successful responses
                if (this.cacheEnabled && response.success) {
                    this.responseCache.set(command, {
                        output: response.data.output,
                        timestamp: Date.now()
                    });
                }

                this.displayCommandResult(command, response.data.output, terminal, false, executionTime);
                this.logPerformance(command, executionTime, false);

            } catch (error) {
                console.error('Command execution failed:', error);
                this.displayError(command, terminal, error.message);
            } finally {
                this.hideLoadingIndicator(terminal);
            }
        }

        /**
         * Fetch command response with optimized API call
         */
        async fetchCommandResponse(command) {
            const response = await fetch(`${this.apiUrl}terminal/${encodeURIComponent(command)}`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': this.nonce
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            return await response.json();
        }

        /**
         * Display command result with enhanced formatting
         */
        displayCommandResult(command, output, terminal, fromCache = false, executionTime = 0) {
            const timestamp = new Date().toLocaleTimeString();

            // Create command line
            const commandLine = $(`
                <div class="terminal-line">
                    <span class="terminal-prompt">nexflo@terminal:~$</span>
                    <span class="terminal-command">${this.escapeHtml(command)}</span>
                    ${fromCache ? '<span class="cache-indicator">⚡</span>' : ''}
                </div>
            `);

            // Create output
            const outputDiv = $('<div class="terminal-output"></div>');

            if (typeof output === 'object' && output.error) {
                outputDiv.addClass('error').html(`❌ ${this.escapeHtml(output.message)}`);
            } else {
                outputDiv.html(this.formatOutput(output));
            }

            // Add performance info in debug mode
            if (nexflo_ai.debug_mode && executionTime) {
                const perfInfo = $(`
                    <div class="terminal-performance">
                        <small>⏱️ ${executionTime.toFixed(2)}ms ${fromCache ? '(cached)' : ''} | ${timestamp}</small>
                    </div>
                `);
                outputDiv.append(perfInfo);
            }

            // Add to terminal
            terminal.find('.terminal-content').append(commandLine).append(outputDiv);

            // Add new prompt line
            this.addPromptLine(terminal);

            // Scroll to bottom
            this.scrollToBottom(terminal);

            // Animate new content
            this.animateNewContent(commandLine, outputDiv);
        }

        /**
         * Format output with intelligent parsing
         */
        formatOutput(output) {
            if (typeof output === 'string') {
                // Convert line breaks
                output = output.replace(/\n/g, '<br>');

                // Highlight metrics and numbers
                output = output.replace(/(\d+\.?\d*%)/g, '<span class="metric-highlight">$1</span>');
                output = output.replace(/(\$[\d,]+)/g, '<span class="money-highlight">$1</span>');

                // Highlight status indicators
                output = output.replace(/(ACTIVE|OPTIMAL|SUCCESS)/g, '<span class="status-success">$1</span>');
                output = output.replace(/(INACTIVE|ERROR|FAILED)/g, '<span class="status-error">$1</span>');
                output = output.replace(/(WARNING|PENDING)/g, '<span class="status-warning">$1</span>');
            }

            return output;
        }

        /**
         * Auto-completion for terminal commands
         */
        handleAutoComplete(input) {
            const partial = input.val();
            const commands = ['whoami', 'about', 'business', 'stats', 'demo', 'performance', 'help', 'status', 'contact'];

            const matches = commands.filter(cmd => cmd.startsWith(partial));

            if (matches.length === 1) {
                input.val(matches[0]);
            } else if (matches.length > 1) {
                // Show suggestions
                this.showSuggestions(input, matches);
            }
        }

        /**
         * Show command suggestions
         */
        showSuggestions(input, suggestions) {
            const terminal = input.closest('.terminal');
            const suggestionDiv = $('<div class="terminal-suggestions"></div>');

            suggestions.forEach(cmd => {
                const suggestion = $(`<span class="suggestion">${cmd}</span>`);
                suggestion.click(() => {
                    input.val(cmd);
                    suggestionDiv.remove();
                    input.focus();
                });
                suggestionDiv.append(suggestion);
            });

            terminal.find('.terminal-suggestions').remove();
            terminal.append(suggestionDiv);

            // Auto-hide after 3 seconds
            setTimeout(() => suggestionDiv.fadeOut(), 3000);
        }

        /**
         * AI Chat integration
         */
        initAIChat(e) {
            e.preventDefault();
            const chatContainer = $(`
                <div class="ai-chat-modal">
                    <div class="ai-chat-content">
                        <div class="ai-chat-header">
                            <h3>Chat with Nexflo AI</h3>
                            <button class="ai-chat-close">×</button>
                        </div>
                        <div class="ai-chat-messages"></div>
                        <form class="ai-chat-form">
                            <input type="text" class="ai-chat-input" placeholder="Ask about our agent systems..." />
                            <button type="submit">Send</button>
                        </form>
                    </div>
                </div>
            `);

            $('body').append(chatContainer);
            chatContainer.find('.ai-chat-close').click(() => chatContainer.remove());
            chatContainer.find('.ai-chat-input').focus();
        }

        /**
         * Handle AI chat submission
         */
        async handleChatSubmit(e) {
            e.preventDefault();
            const form = $(e.target);
            const input = form.find('.ai-chat-input');
            const message = input.val().trim();

            if (!message) return;

            const messagesContainer = form.siblings('.ai-chat-messages');

            // Add user message
            this.addChatMessage(messagesContainer, message, 'user');
            input.val('');

            // Show typing indicator
            const typingIndicator = this.addTypingIndicator(messagesContainer);

            try {
                const response = await this.sendChatMessage(message);
                typingIndicator.remove();
                this.addChatMessage(messagesContainer, response.response, 'ai');
            } catch (error) {
                typingIndicator.remove();
                this.addChatMessage(messagesContainer, 'Sorry, I encountered an error. Please try again.', 'ai', true);
            }
        }

        /**
         * Send chat message to AI
         */
        async sendChatMessage(message) {
            const response = await fetch(`${this.apiUrl}ai/chat`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': this.nonce
                },
                body: JSON.stringify({
                    message: message,
                    context: 'nexflo_demo'
                })
            });

            if (!response.ok) {
                throw new Error('Network response was not ok');
            }

            return await response.json();
        }

        /**
         * Add chat message to conversation
         */
        addChatMessage(container, message, sender, isError = false) {
            const messageDiv = $(`
                <div class="chat-message ${sender} ${isError ? 'error' : ''}">
                    <div class="message-content">${this.escapeHtml(message)}</div>
                    <div class="message-time">${new Date().toLocaleTimeString()}</div>
                </div>
            `);

            container.append(messageDiv);
            container.scrollTop(container[0].scrollHeight);

            // Animate new message
            messageDiv.css('opacity', 0).animate({opacity: 1}, 300);
        }

        /**
         * Add typing indicator
         */
        addTypingIndicator(container) {
            const indicator = $(`
                <div class="chat-message ai typing">
                    <div class="typing-dots">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            `);

            container.append(indicator);
            container.scrollTop(container[0].scrollHeight);
            return indicator;
        }

        /**
         * Preload frequently used commands
         */
        async preloadCommands() {
            const criticalCommands = ['whoami', 'business', 'stats'];

            for (const command of criticalCommands) {
                try {
                    const response = await this.fetchCommandResponse(command);
                    if (response.success && this.cacheEnabled) {
                        this.responseCache.set(command, {
                            output: response.data.output,
                            timestamp: Date.now()
                        });
                    }
                } catch (error) {
                    console.warn(`Failed to preload command: ${command}`, error);
                }
            }
        }

        /**
         * Performance monitoring
         */
        startPerformanceMonitoring() {
            this.performanceMetrics = {
                commandCount: 0,
                totalResponseTime: 0,
                cacheHits: 0,
                errors: 0
            };

            // Report metrics every 5 minutes
            setInterval(() => {
                if (nexflo_ai.debug_mode) {
                    console.log('Nexflo AI Performance Metrics:', this.performanceMetrics);
                }
            }, 300000);
        }

        logPerformance(command, responseTime, fromCache) {
            this.performanceMetrics.commandCount++;
            this.performanceMetrics.totalResponseTime += responseTime;

            if (fromCache) {
                this.performanceMetrics.cacheHits++;
            }
        }

        // Utility methods
        showLoadingIndicator(terminal) {
            const indicator = $('<div class="terminal-loading">Processing...</div>');
            terminal.find('.terminal-content').append(indicator);
            this.scrollToBottom(terminal);
        }

        hideLoadingIndicator(terminal) {
            terminal.find('.terminal-loading').remove();
        }

        addPromptLine(terminal) {
            const promptLine = $(`
                <div class="terminal-line active">
                    <span class="terminal-prompt">nexflo@terminal:~$</span>
                    <input type="text" class="terminal-input" autocomplete="off" />
                </div>
            `);

            terminal.find('.terminal-content').append(promptLine);
            promptLine.find('.terminal-input').focus();
        }

        scrollToBottom(terminal) {
            terminal.scrollTop(terminal[0].scrollHeight);
        }

        animateNewContent(commandLine, outputDiv) {
            commandLine.css('opacity', 0).animate({opacity: 1}, 200);
            outputDiv.css('opacity', 0).delay(100).animate({opacity: 1}, 300);
        }

        escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        delay(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        }
    }

    // Initialize when DOM is ready
    $(document).ready(function() {
        // Only initialize if nexflo_ai object exists
        if (typeof nexflo_ai !== 'undefined') {
            window.nexfloAI = new NexfloAI();
        }

        // Add CSS for enhanced terminal styling
        const enhancedStyles = `
            <style>
            .terminal-loading {
                color: #ffb900;
                font-style: italic;
                animation: pulse 1.5s infinite;
            }

            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.5; }
            }

            .cache-indicator {
                color: #46b450;
                margin-left: 5px;
                font-size: 12px;
            }

            .terminal-performance {
                color: #666;
                font-size: 11px;
                margin-top: 5px;
            }

            .metric-highlight {
                color: #0073aa;
                font-weight: bold;
            }

            .money-highlight {
                color: #46b450;
                font-weight: bold;
            }

            .status-success {
                color: #46b450;
                font-weight: bold;
            }

            .status-error {
                color: #dc3232;
                font-weight: bold;
            }

            .status-warning {
                color: #ffb900;
                font-weight: bold;
            }

            .terminal-suggestions {
                background: rgba(0,0,0,0.8);
                border-radius: 4px;
                padding: 8px;
                margin-top: 8px;
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }

            .suggestion {
                background: #333;
                color: #fff;
                padding: 4px 8px;
                border-radius: 3px;
                cursor: pointer;
                font-size: 12px;
                transition: background 0.2s;
            }

            .suggestion:hover {
                background: #0073aa;
            }

            .ai-chat-modal {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.8);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 100000;
            }

            .ai-chat-content {
                background: #fff;
                border-radius: 8px;
                width: 90%;
                max-width: 500px;
                max-height: 600px;
                display: flex;
                flex-direction: column;
            }

            .ai-chat-header {
                padding: 15px 20px;
                border-bottom: 1px solid #ddd;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .ai-chat-close {
                background: none;
                border: none;
                font-size: 24px;
                cursor: pointer;
                color: #666;
            }

            .ai-chat-messages {
                flex: 1;
                padding: 20px;
                overflow-y: auto;
                max-height: 400px;
            }

            .chat-message {
                margin-bottom: 15px;
            }

            .chat-message.user .message-content {
                background: #0073aa;
                color: white;
                padding: 8px 12px;
                border-radius: 12px;
                display: inline-block;
                margin-left: auto;
                margin-right: 0;
            }

            .chat-message.ai .message-content {
                background: #f1f1f1;
                color: #333;
                padding: 8px 12px;
                border-radius: 12px;
                display: inline-block;
            }

            .message-time {
                font-size: 11px;
                color: #666;
                margin-top: 4px;
                text-align: right;
            }

            .chat-message.user .message-time {
                text-align: right;
            }

            .chat-message.ai .message-time {
                text-align: left;
            }

            .typing-dots {
                display: inline-flex;
                gap: 3px;
            }

            .typing-dots span {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: #666;
                animation: typing 1.4s infinite ease-in-out;
            }

            .typing-dots span:nth-child(1) { animation-delay: 0s; }
            .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
            .typing-dots span:nth-child(3) { animation-delay: 0.4s; }

            @keyframes typing {
                0%, 60%, 100% { transform: scale(1); opacity: 0.5; }
                30% { transform: scale(1.2); opacity: 1; }
            }

            .ai-chat-form {
                padding: 15px 20px;
                border-top: 1px solid #ddd;
                display: flex;
                gap: 10px;
            }

            .ai-chat-input {
                flex: 1;
                padding: 8px 12px;
                border: 1px solid #ddd;
                border-radius: 4px;
                outline: none;
            }

            .ai-chat-form button {
                padding: 8px 16px;
                background: #0073aa;
                color: white;
                border: none;
                border-radius: 4px;
                cursor: pointer;
            }

            .terminal-input {
                background: transparent;
                border: none;
                color: inherit;
                font-family: inherit;
                font-size: inherit;
                outline: none;
                flex: 1;
                margin-left: 8px;
            }

            .terminal-line.active {
                display: flex;
                align-items: center;
            }
            </style>
        `;

        $('head').append(enhancedStyles);
    });

})(jQuery);