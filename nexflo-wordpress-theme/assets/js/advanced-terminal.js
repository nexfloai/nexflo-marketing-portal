/**
 * Advanced Terminal System for Nexflo
 * Real-time CRM integration and AI-powered demonstrations
 */

class NexfloTerminalSystem {
    constructor() {
        this.terminals = new Map();
        this.websocket = null;
        this.apiEndpoints = {
            openai: '/wp-json/nexflo/v1/ai/chat',
            crm: '/wp-json/nexflo/v1/crm/data',
            leads: '/wp-json/nexflo/v1/leads/score',
            metrics: '/wp-json/nexflo/v1/metrics/live'
        };
        this.init();
    }

    init() {
        this.initWebSocket();
        this.initTerminals();
        this.bindEvents();
        this.startLiveMetrics();
    }

    // WebSocket for real-time updates
    initWebSocket() {
        try {
            this.websocket = new WebSocket('wss://nexflo.ai/ws/metrics');

            this.websocket.onopen = () => {
                console.log('Nexflo Terminal System connected');
                this.updateTerminalOutput('system', '> WebSocket connected to agent systems');
            };

            this.websocket.onmessage = (event) => {
                const data = JSON.parse(event.data);
                this.handleRealTimeUpdate(data);
            };

            this.websocket.onerror = () => {
                console.log('Using simulated data mode');
                this.startSimulatedData();
            };
        } catch (error) {
            console.log('WebSocket not available, using simulated data');
            this.startSimulatedData();
        }
    }

    // Initialize all terminal instances
    initTerminals() {
        const terminals = document.querySelectorAll('.nexflo-terminal');
        terminals.forEach((terminal, index) => {
            const terminalId = terminal.id || `terminal-${index}`;
            this.terminals.set(terminalId, new TerminalInstance(terminalId, terminal));
        });
    }

    // Real-time CRM integration
    async fetchCRMData(query) {
        try {
            const response = await fetch(this.apiEndpoints.crm, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': nexflo_ajax.nonce
                },
                body: JSON.stringify({ query })
            });
            return await response.json();
        } catch (error) {
            return this.generateSimulatedCRMData(query);
        }
    }

    // AI-powered lead scoring
    async scoreLeadWithAI(leadData) {
        try {
            const response = await fetch(this.apiEndpoints.leads, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': nexflo_ajax.nonce
                },
                body: JSON.stringify(leadData)
            });
            return await response.json();
        } catch (error) {
            return this.generateSimulatedLeadScore(leadData);
        }
    }

    // OpenAI chat integration
    async chatWithAI(message, context = 'nexflo_demo') {
        try {
            const response = await fetch(this.apiEndpoints.openai, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': nexflo_ajax.nonce
                },
                body: JSON.stringify({
                    message,
                    context,
                    system_prompt: 'You are a Nexflo agent system demonstrating capabilities to potential contractors.'
                })
            });
            return await response.json();
        } catch (error) {
            return { response: this.generateSimulatedAIResponse(message) };
        }
    }

    // Handle real-time updates
    handleRealTimeUpdate(data) {
        switch (data.type) {
            case 'metric_update':
                this.updateMetricDisplay(data.metric, data.value);
                break;
            case 'new_lead':
                this.displayNewLead(data.lead);
                break;
            case 'conversion_event':
                this.celebrateConversion(data.conversion);
                break;
            case 'system_status':
                this.updateSystemStatus(data.status);
                break;
        }
    }

    // Live metrics dashboard
    startLiveMetrics() {
        setInterval(() => {
            this.updateLiveMetrics();
        }, 5000); // Update every 5 seconds
    }

    async updateLiveMetrics() {
        const metrics = await this.fetchLiveMetrics();

        // Update performance dashboard
        this.updateMetricDisplay('close_rate', metrics.close_rate);
        this.updateMetricDisplay('retention', metrics.retention);
        this.updateMetricDisplay('speed_to_lead', metrics.speed_to_lead);
        this.updateMetricDisplay('ad_spend_reduction', metrics.ad_spend_reduction);
    }

    async fetchLiveMetrics() {
        try {
            const response = await fetch(this.apiEndpoints.metrics);
            return await response.json();
        } catch (error) {
            return this.generateSimulatedMetrics();
        }
    }

    // Terminal command handlers
    handleTerminalCommand(terminalId, command, args) {
        const terminal = this.terminals.get(terminalId);
        if (!terminal) return;

        switch (command) {
            case 'lead_score':
                this.handleLeadScoreCommand(terminal, args);
                break;
            case 'crm_query':
                this.handleCRMQuery(terminal, args);
                break;
            case 'ai_chat':
                this.handleAIChat(terminal, args);
                break;
            case 'stats':
                this.handleStatsCommand(terminal);
                break;
            case 'demo':
                this.handleDemoCommand(terminal, args);
                break;
            case 'agents':
                this.handleAgentsCommand(terminal);
                break;
            default:
                terminal.addOutput(`Command not found: ${command}`);
        }
    }

    // Lead scoring demonstration
    async handleLeadScoreCommand(terminal, args) {
        terminal.addOutput('> Analyzing lead data...');

        const leadData = this.parseLeadArgs(args);
        const score = await this.scoreLeadWithAI(leadData);

        await this.typewriter(terminal, [
            `> Company: ${leadData.company}`,
            `> Revenue: ${leadData.revenue}`,
            `> Industry: ${leadData.industry}`,
            `> `,
            `> Lead Score: ${score.score}/100`,
            `> Priority: ${score.priority}`,
            `> Recommended Action: ${score.action}`,
            `> Next Steps: ${score.next_steps}`
        ], 100);
    }

    // CRM integration demonstration
    async handleCRMQuery(terminal, args) {
        terminal.addOutput('> Querying CRM database...');

        const query = args.join(' ');
        const data = await this.fetchCRMData(query);

        await this.typewriter(terminal, [
            `> Query: "${query}"`,
            `> Results found: ${data.results.length}`,
            `> `,
            ...data.results.map(result => `> ${result.company} - ${result.status} - $${result.value}`)
        ], 50);
    }

    // AI chat demonstration
    async handleAIChat(terminal, args) {
        const message = args.join(' ');
        terminal.addOutput(`> You: ${message}`);
        terminal.addOutput('> AI Agent typing...');

        const response = await this.chatWithAI(message);

        await this.typewriter(terminal, [
            `> Nexflo AI: ${response.response}`
        ], 30);
    }

    // Live stats demonstration
    async handleStatsCommand(terminal) {
        terminal.addOutput('> Fetching live performance data...');

        const metrics = await this.fetchLiveMetrics();

        await this.typewriter(terminal, [
            '> LIVE PERFORMANCE METRICS',
            '> ========================',
            `> Close Rate: ${metrics.close_rate}% (Target: >60%)`,
            `> Retention: ${metrics.retention}% (Target: >80%)`,
            `> Speed-to-Lead: ${metrics.speed_to_lead}s (Target: <60s)`,
            `> Ad Spend Reduction: ${metrics.ad_spend_reduction}%`,
            `> Monthly Installs: ${metrics.monthly_installs}`,
            `> Net Margin: ${metrics.net_margin}%`,
            `> `,
            `> Status: ${metrics.status}`,
            `> Last Updated: ${new Date().toLocaleTimeString()}`
        ], 75);
    }

    // Agent system demonstrations
    async handleAgentsCommand(terminal) {
        await this.typewriter(terminal, [
            '> NEXFLO AGENT SYSTEMS STATUS',
            '> ============================',
            '> ',
            '> Data Agents:      [ACTIVE] Processing 1,247 leads/hour',
            '> Automation Agents:[ACTIVE] 23 workflows running',
            '> Field Agents:     [ACTIVE] 12 reps × 67 doors/day avg',
            '> Command Briefs:   [ACTIVE] Real-time C-suite dashboard',
            '> ',
            '> System Health: 99.7% uptime',
            '> Processing Power: 847 operations/minute',
            '> Cost Savings: $47,000/month vs traditional teams'
        ], 100);
    }

    // Demo mode with interactive examples
    async handleDemoCommand(terminal, args) {
        const demoType = args[0] || 'full';

        switch (demoType) {
            case 'lead':
                await this.runLeadDemo(terminal);
                break;
            case 'automation':
                await this.runAutomationDemo(terminal);
                break;
            case 'real-time':
                await this.runRealTimeDemo(terminal);
                break;
            default:
                await this.runFullDemo(terminal);
        }
    }

    // Interactive lead processing demo
    async runLeadDemo(terminal) {
        await this.typewriter(terminal, [
            '> LEAD PROCESSING DEMO',
            '> ===================',
            '> Simulating new lead arrival...'
        ], 100);

        // Simulate lead data
        const lead = {
            company: 'ABC Roofing Solutions',
            contact: 'Mike Johnson',
            phone: '(555) 123-4567',
            revenue: '$2.3M annually',
            location: 'Phoenix, AZ',
            project: 'Commercial roofing expansion'
        };

        await this.typewriter(terminal, [
            '> ',
            '> NEW LEAD DETECTED',
            `> Company: ${lead.company}`,
            `> Contact: ${lead.contact}`,
            `> Phone: ${lead.phone}`,
            `> Revenue: ${lead.revenue}`,
            `> Location: ${lead.location}`,
            `> Project: ${lead.project}`,
            '> ',
            '> Running AI lead scoring...'
        ], 80);

        // Simulate scoring process
        await new Promise(resolve => setTimeout(resolve, 2000));

        await this.typewriter(terminal, [
            '> LEAD SCORE: 94/100 (HOT LEAD)',
            '> - Revenue match: ✓ ($500K-$7.5M range)',
            '> - Industry match: ✓ (Roofing contractor)',
            '> - Geography: ✓ (High-opportunity market)',
            '> - Project size: ✓ (Commercial scale)',
            '> ',
            '> AUTOMATED ACTIONS TRIGGERED:',
            '> 1. Added to high-priority CRM queue',
            '> 2. Assigned to top sales rep (Sarah M.)',
            '> 3. Follow-up scheduled within 15 minutes',
            '> 4. Custom proposal template prepared',
            '> 5. ROI calculator sent via email',
            '> ',
            '> ⚡ Total processing time: 47 seconds',
            '> 🎯 Expected close probability: 73%'
        ], 60);
    }

    // Real-time dashboard demo
    async runRealTimeDemo(terminal) {
        terminal.addOutput('> REAL-TIME MONITORING ACTIVE');
        terminal.addOutput('> Watching for system events...');

        // Simulate real-time events
        const events = [
            { time: 2000, type: 'lead', message: '> NEW LEAD: Kitchen Remodel Co. - Score: 87/100' },
            { time: 4000, type: 'conversion', message: '> CONVERSION: Valley Solar signed $45K contract' },
            { time: 6000, type: 'automation', message: '> AUTOMATION: 23 follow-up emails sent automatically' },
            { time: 8000, type: 'field', message: '> FIELD UPDATE: Team Alpha completed 73 doors today' },
            { time: 10000, type: 'metric', message: '> METRIC UPDATE: Close rate increased to 62.3%' }
        ];

        events.forEach(event => {
            setTimeout(() => {
                terminal.addOutput(event.message);
                this.flashTerminal(terminal.element);
            }, event.time);
        });
    }

    // Utility functions
    typewriter(terminal, lines, speed = 50) {
        return new Promise(resolve => {
            let lineIndex = 0;

            const typeLine = () => {
                if (lineIndex >= lines.length) {
                    resolve();
                    return;
                }

                const line = lines[lineIndex];
                let charIndex = 0;
                const outputElement = terminal.addOutput('');

                const typeChar = () => {
                    if (charIndex >= line.length) {
                        lineIndex++;
                        setTimeout(typeLine, speed);
                        return;
                    }

                    outputElement.textContent += line[charIndex];
                    charIndex++;
                    setTimeout(typeChar, speed);
                };

                typeChar();
            };

            typeLine();
        });
    }

    flashTerminal(terminalElement) {
        terminalElement.style.border = '2px solid #7ee787';
        setTimeout(() => {
            terminalElement.style.border = '1px solid #30363d';
        }, 500);
    }

    updateMetricDisplay(metric, value) {
        const element = document.querySelector(`[data-metric="${metric}"]`);
        if (element) {
            element.textContent = value;
            element.classList.add('metric-update');
            setTimeout(() => element.classList.remove('metric-update'), 1000);
        }
    }

    // Simulated data generators (for demo purposes)
    generateSimulatedMetrics() {
        return {
            close_rate: (61 + Math.random() * 5).toFixed(1),
            retention: (82 + Math.random() * 3).toFixed(0),
            speed_to_lead: (45 + Math.random() * 20).toFixed(0),
            ad_spend_reduction: (40 + Math.random() * 10).toFixed(0),
            monthly_installs: Math.floor(115 + Math.random() * 50),
            net_margin: (38 + Math.random() * 5).toFixed(1),
            status: 'All Systems Operational'
        };
    }

    generateSimulatedLeadScore(leadData) {
        const baseScore = 60;
        const revenueBonus = leadData.revenue.includes('M') ? 25 : 10;
        const industryBonus = Math.random() * 15;

        const score = Math.min(100, baseScore + revenueBonus + industryBonus);

        return {
            score: Math.floor(score),
            priority: score > 85 ? 'HIGH' : score > 70 ? 'MEDIUM' : 'LOW',
            action: score > 85 ? 'Schedule demo within 24h' : 'Add to nurture sequence',
            next_steps: 'Automated follow-up sequence initiated'
        };
    }

    generateSimulatedCRMData(query) {
        const companies = [
            { company: 'Sunshine Solar LLC', status: 'Hot Lead', value: '45000' },
            { company: 'Valley Roofing Co.', status: 'Proposal Sent', value: '32000' },
            { company: 'Desert Landscape Pro', status: 'Demo Scheduled', value: '28000' },
            { company: 'Phoenix HVAC Solutions', status: 'Negotiating', value: '67000' }
        ];

        return {
            results: companies.slice(0, Math.floor(Math.random() * 4) + 1)
        };
    }

    generateSimulatedAIResponse(message) {
        const responses = {
            'hello': 'Hello! I\'m the Nexflo AI agent. I can help demonstrate our lead scoring, CRM integration, and automation capabilities.',
            'demo': 'I\'d be happy to show you our agent systems in action. Try commands like "lead_score", "stats", or "crm_query".',
            'pricing': 'Our pricing scales with your business. For contractors earning $500K-$7.5M, we typically see 40-50% cost reduction vs traditional teams.',
            'default': 'That\'s a great question! Our agent systems are designed to replace bloated departments with measurable outcomes. What specific area interests you most?'
        };

        return responses[message.toLowerCase()] || responses.default;
    }

    parseLeadArgs(args) {
        return {
            company: args.find(arg => arg.startsWith('--company='))?.split('=')[1] || 'Sample Company',
            revenue: args.find(arg => arg.startsWith('--revenue='))?.split('=')[1] || '$2.5M',
            industry: args.find(arg => arg.startsWith('--industry='))?.split('=')[1] || 'Contracting'
        };
    }

    // Event bindings
    bindEvents() {
        // Terminal input handling
        document.addEventListener('keydown', (e) => {
            if (e.target.classList.contains('terminal-input')) {
                if (e.key === 'Enter') {
                    this.handleTerminalInput(e.target);
                }
            }
        });

        // Auto-demo on page load
        setTimeout(() => {
            this.startAutoDemo();
        }, 2000);
    }

    handleTerminalInput(input) {
        const terminalElement = input.closest('.nexflo-terminal');
        const terminalId = terminalElement.id;
        const command = input.value.trim();

        if (command) {
            const [cmd, ...args] = command.split(' ');
            this.handleTerminalCommand(terminalId, cmd, args);
            input.value = '';
        }
    }

    startAutoDemo() {
        const heroTerminal = document.getElementById('hero-terminal');
        if (heroTerminal) {
            this.runAutoDemo(heroTerminal);
        }
    }

    async runAutoDemo(terminalElement) {
        const terminal = new TerminalInstance('auto-demo', terminalElement);

        await this.typewriter(terminal, [
            'nexflo@terminal:~$ whoami',
            'The Agent Systems Company',
            '',
            'nexflo@terminal:~$ stats --live',
            'Fetching real-time performance data...'
        ], 100);

        const metrics = await this.fetchLiveMetrics();

        await this.typewriter(terminal, [
            `Close Rate: ${metrics.close_rate}% ↗`,
            `Retention: ${metrics.retention}% ↗`,
            `Speed-to-Lead: ${metrics.speed_to_lead}s ⚡`,
            `Ad Spend: ↓${metrics.ad_spend_reduction}% 💰`,
            '',
            'nexflo@terminal:~$ _'
        ], 80);
    }

    startSimulatedData() {
        // Simulate WebSocket events
        setInterval(() => {
            const eventTypes = ['metric_update', 'new_lead', 'conversion_event'];
            const eventType = eventTypes[Math.floor(Math.random() * eventTypes.length)];

            this.handleRealTimeUpdate({
                type: eventType,
                metric: 'close_rate',
                value: (61 + Math.random() * 5).toFixed(1),
                lead: { company: 'Demo Company', score: 85 },
                conversion: { company: 'Success Story', value: 45000 }
            });
        }, 10000);
    }
}

// Terminal Instance Class
class TerminalInstance {
    constructor(id, element) {
        this.id = id;
        this.element = element;
        this.output = element.querySelector('.terminal-content') || element;
        this.init();
    }

    init() {
        this.addInput();
    }

    addOutput(text) {
        const line = document.createElement('div');
        line.className = 'terminal-line';
        line.textContent = text;
        this.output.appendChild(line);
        this.scrollToBottom();
        return line;
    }

    addInput() {
        const inputLine = document.createElement('div');
        inputLine.className = 'terminal-line terminal-input-line';
        inputLine.innerHTML = `
            <span class="terminal-prompt">nexflo@terminal:~$</span>
            <input type="text" class="terminal-input" placeholder="Try: stats, demo, lead_score --company=ABC --revenue=2.5M">
        `;
        this.output.appendChild(inputLine);
        this.scrollToBottom();
    }

    scrollToBottom() {
        this.element.scrollTop = this.element.scrollHeight;
    }
}

// CSS for metric updates
const style = document.createElement('style');
style.textContent = `
    .metric-update {
        animation: metricPulse 1s ease-in-out;
    }

    @keyframes metricPulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); color: #7ee787; }
        100% { transform: scale(1); }
    }

    .terminal-input {
        background: transparent;
        border: none;
        color: #e6edf3;
        font-family: inherit;
        font-size: inherit;
        outline: none;
        width: 100%;
        margin-left: 8px;
    }

    .terminal-input::placeholder {
        color: #8b949e;
    }

    .terminal-input-line {
        display: flex;
        align-items: center;
    }
`;
document.head.appendChild(style);

// Initialize the system
document.addEventListener('DOMContentLoaded', () => {
    window.nexfloTerminal = new NexfloTerminalSystem();
});

// Export for WordPress integration
if (typeof module !== 'undefined' && module.exports) {
    module.exports = NexfloTerminalSystem;
}