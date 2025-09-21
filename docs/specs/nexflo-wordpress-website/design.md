# Nexflo WordPress Website Design Document

## Executive Summary

### Feature Overview and Business Value
The Nexflo WordPress website serves as the primary digital presence for "The Agent Systems Company," positioning Nexflo as the leading provider of AI-powered automation and behavioral data pipelines for contractors in the $500K-$7.5M revenue range. The design follows GitHub's minimal interface approach, creating a clean, professional developer tool aesthetic that emphasizes credibility, performance metrics, and systematic automation solutions.

### Key Architectural Decisions and Rationale

**1. GitHub-Minimal Interface Design**
- **Decision**: Adopt GitHub's clean, minimal aesthetic with white backgrounds (#ffffff), subtle grays (#f6f8fa), and excellent typography
- **Rationale**: Creates professional credibility similar to GitHub's developer tool positioning while ensuring excellent readability and performance
- **Implementation**: Clean white layouts, Inter/SF Pro typography, minimal navigation patterns, GitHub-style component library

**2. Logo Integration with Clean Design**
- **Decision**: Integrate colorful geometric logo elements (orange, blue, green) as accent colors within otherwise minimal design
- **Rationale**: Maintains brand identity while leveraging clean GitHub aesthetic for professional credibility
- **Implementation**: Logo colors as highlights, clean white backgrounds, professional typography hierarchy

**3. Terminal Elements in Clean Context**
- **Decision**: Present terminal/code elements within GitHub-style clean interface rather than dark terminal aesthetic
- **Rationale**: Maintains technical expertise messaging while ensuring accessibility and professional appearance
- **Implementation**: Code blocks with GitHub-style syntax highlighting, clean terminal-inspired components, repository-style layouts

### Implementation Timeline and Milestones

**Phase 1: Foundation (Weeks 1-2)**
- WordPress setup with GitHub-minimal inspired theme framework
- Inter/SF Pro typography implementation and brand asset integration
- Clean navigation structure and minimal layout patterns

**Phase 2: Design System (Weeks 3-4)**
- GitHub-style component library development
- Clean terminal elements and code block styling
- Performance metrics dashboard with GitHub-style cards/tables

**Phase 3: Content & Optimization (Weeks 5-6)**
- Content implementation with clean typography hierarchy
- SEO optimization and schema markup
- GitHub-style conversion optimization elements

**Phase 4: Testing & Launch (Week 7)**
- Cross-device testing with focus on minimal design performance
- Mobile responsiveness matching GitHub's approach
- Final content review and go-live preparation

---

## System Architecture

### High-Level System Design

```mermaid
graph TB
    A[WordPress Core] --> B[GitHub-Minimal Theme]
    B --> C[Clean Component Library]
    B --> D[Performance Dashboard Module]
    B --> E[Lead Generation System]

    C --> F[GitHub-Style Navigation]
    C --> G[Inter/SF Pro Typography]
    C --> H[Clean Code Block Components]

    D --> I[Metrics API Integration]
    D --> J[GitHub-Style Cards/Tables]
    D --> K[Performance Analytics]

    E --> L[Minimal Contact Forms]
    E --> M[Clean Consultation Booking]
    E --> N[Lead Scoring Integration]

    style A fill:#ffffff,stroke:#d0d7de,color:#24292f
    style B fill:#f6f8fa,stroke:#d0d7de,color:#24292f
    style C fill:#f6f8fa,stroke:#d0d7de,color:#24292f
    style D fill:#f6f8fa,stroke:#d0d7de,color:#24292f
    style E fill:#f6f8fa,stroke:#d0d7de,color:#24292f
```

### Data Flow and Interaction Patterns

**User Journey Flow:**
1. **Landing**: Clean GitHub-style introduction with performance metrics in cards/tables
2. **Education**: Agent systems explanation through repository-style organization
3. **Qualification**: Revenue range and industry vertical filtering with minimal forms
4. **Conversion**: Clean consultation booking with GitHub-style interface

**Information Architecture:**
```
nexflo.ai/
├── / (Homepage - Terminal Introduction)
├── /about/ (Leadership & Methodology)
├── /solutions/ (Agent Systems Breakdown)
│   ├── /data-agents/
│   ├── /automation-agents/
│   ├── /field-agents/
│   └── /command-briefs/
├── /case-studies/ (ROI-focused success stories)
├── /blog/ (Thought leadership & insights)
└── /contact/ (Lead capture & booking)
```

### Integration Points with Existing Systems

**WordPress Ecosystem:**
- Custom theme built on WordPress framework
- SEO plugins (RankMath/SEMrush) for schema markup
- Performance monitoring integration
- Lead generation form connectivity

**Third-Party Integrations:**
- CRM integration for lead management
- Analytics platforms for performance tracking
- Booking system for consultation scheduling
- Email marketing automation connectivity

### Scalability and Performance Considerations

**Performance Targets:**
- Page load time: <3 seconds
- Core Web Vitals: Green scores across LCP, FID, CLS
- Mobile performance: 90+ PageSpeed score
- Conversion rate: 5%+ (vs. 2.35% industry average)

**Scalability Framework:**
- Modular component architecture for easy updates
- CDN implementation for global performance
- Database optimization for metrics dashboard
- Caching strategy for terminal interface elements

---

## Technical Specifications

### Data Models and Database Schema

**Performance Metrics Schema:**
```sql
CREATE TABLE nexflo_metrics (
    id INT PRIMARY KEY AUTO_INCREMENT,
    metric_type VARCHAR(50) NOT NULL,
    metric_value DECIMAL(10,2) NOT NULL,
    metric_unit VARCHAR(20),
    date_recorded DATETIME DEFAULT CURRENT_TIMESTAMP,
    client_vertical VARCHAR(50),
    revenue_range VARCHAR(20)
);
```

**Lead Qualification Schema:**
```sql
CREATE TABLE lead_qualifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    company_name VARCHAR(255),
    annual_revenue VARCHAR(20),
    industry_vertical VARCHAR(50),
    current_challenges TEXT,
    contact_info JSON,
    qualification_score INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

### API Specifications

**Performance Metrics API:**
```javascript
// GET /api/v1/metrics
{
  "endpoint": "/api/v1/metrics",
  "method": "GET",
  "parameters": {
    "metric_type": "string (optional)",
    "date_range": "string (optional)",
    "client_vertical": "string (optional)"
  },
  "response": {
    "data": [
      {
        "metric_type": "close_rate",
        "value": 61.5,
        "unit": "percentage",
        "last_updated": "2025-09-21T10:30:00Z"
      }
    ],
    "metadata": {
      "total_records": 150,
      "avg_performance": 58.2
    }
  }
}
```

**Lead Capture API:**
```javascript
// POST /api/v1/leads
{
  "endpoint": "/api/v1/leads",
  "method": "POST",
  "payload": {
    "company_name": "string",
    "contact_email": "string",
    "annual_revenue": "string",
    "industry_vertical": "string",
    "current_challenges": "array",
    "preferred_contact": "string"
  },
  "response": {
    "lead_id": "uuid",
    "qualification_score": "number",
    "next_steps": "string"
  }
}
```

### User Interface Mockups and Interaction Flows

**Terminal Command Interface:**
```
nexflo@terminal:~$ stats
> Ad Spend ↓ 40–50% (target with data agents)
> Installs/Month: 115–165 (projection by market)
> Net Margin: ~40% (vs ~30% baseline)
> Close Rate: 61%+ (track record)
> Retention: 82% (track record)

nexflo@terminal:~$ demo
> Type 'demo' or press / to see how agent systems can scale your installs.
```

**Component Interaction Patterns:**
- Hover states reveal additional terminal commands
- Click interactions trigger typed animations
- Progressive disclosure of metrics and capabilities
- Mobile touch gestures for terminal navigation

### Security Considerations and Authentication/Authorization

**Data Protection:**
- SSL/TLS encryption for all API communications
- Input sanitization for lead capture forms
- Rate limiting on API endpoints to prevent abuse
- Regular security audits of WordPress installation

**Privacy Compliance:**
- GDPR-compliant data collection and storage
- Clear privacy policy and data usage disclosure
- Opt-in mechanisms for marketing communications
- Data retention policies for lead information

---

## Implementation Details

### Technology Stack Recommendations with Justification

**Core Platform: WordPress**
- **Justification**: Client-friendly content management, SEO optimization capabilities, extensive plugin ecosystem
- **Version**: WordPress 6.4+ for latest performance features
- **Hosting**: Performance-optimized WordPress hosting (WP Engine, Kinsta, or similar)

**Frontend Technologies:**
- **CSS Framework**: Custom GitHub-minimal framework + Tailwind CSS utilities for spacing/layout
- **JavaScript**: Vanilla JS for clean interactions, minimal framework overhead
- **Fonts**: Inter (primary typography), SF Pro (alternative), SF Mono/Consolas (code elements)
- **Icons**: Clean minimal iconography (Heroicons, GitHub-style icons)

**GitHub-Style Design System:**
- **Layout**: CSS Grid and Flexbox for GitHub-like responsive layouts
- **Components**: Clean card systems, minimal button styles, GitHub-inspired navigation
- **Color System**: GitHub color palette implementation with logo accent integration

**Performance Stack:**
- **Caching**: Redis object caching + CDN integration
- **Optimization**: Image compression, CSS/JS minification, critical CSS inlining
- **Monitoring**: WordPress performance monitoring plugins + external analytics

### Development Phases and Dependency Management

**Phase 1: Foundation Development**
Dependencies:
- WordPress installation and security hardening
- Custom theme framework setup
- Brand asset preparation and optimization
- Basic page structure implementation

**Phase 2: Component Development**
Dependencies:
- Terminal interface component library
- Performance dashboard API integration
- Lead capture form functionality
- SEO plugin configuration and schema markup

**Phase 3: Content Integration**
Dependencies:
- Content creation and optimization
- Case study development with client approval
- Blog content structure and initial posts
- Internal linking strategy implementation

**Phase 4: Optimization and Testing**
Dependencies:
- Cross-browser and device testing
- Performance optimization and speed testing
- Conversion tracking setup
- Final content review and approval

### Testing Strategy and Quality Assurance Approach

**Performance Testing:**
- PageSpeed Insights scoring (target: 90+ mobile, 95+ desktop)
- Core Web Vitals monitoring and optimization
- Load testing for metrics dashboard functionality
- Cross-device performance validation

**User Experience Testing:**
- Terminal interface usability testing
- Conversion funnel optimization testing
- Mobile responsiveness validation
- Accessibility compliance (WCAG 2.1 AA)

**Functional Testing:**
- Lead capture form validation and integration testing
- Contact form delivery and notification testing
- SEO markup validation
- Analytics tracking verification

### Deployment and Rollout Strategy

**Pre-Launch Checklist:**
- [ ] SSL certificate installation and testing
- [ ] DNS configuration and propagation
- [ ] Backup and recovery procedures established
- [ ] Performance monitoring dashboards configured
- [ ] Analytics and conversion tracking implemented

**Launch Strategy:**
1. Soft launch with performance monitoring
2. Gradual traffic rollout with A/B testing
3. Conversion optimization based on initial data
4. Full marketing campaign activation

**Post-Launch Optimization:**
- Weekly performance reviews for first month
- Monthly conversion rate optimization updates
- Quarterly content updates and SEO refinements
- Ongoing security monitoring and updates

---

## Risk Assessment

### Technical Risks and Mitigation Strategies

**Risk: Performance Impact from Terminal Animations**
- **Mitigation**: Implement CSS-based animations with fallbacks, optimize JavaScript execution
- **Monitoring**: Real-time performance monitoring with automated alerts

**Risk: WordPress Security Vulnerabilities**
- **Mitigation**: Regular updates, security plugins, hosting-level protection
- **Monitoring**: Daily security scans and vulnerability assessments

**Risk: Mobile Experience Degradation**
- **Mitigation**: Mobile-first design approach, progressive enhancement
- **Testing**: Continuous mobile device testing and optimization

### Dependencies and Potential Blockers

**Content Dependencies:**
- Case study approval process may delay content implementation
- Performance metrics verification and client confidentiality agreements
- Legal review of claims and positioning statements

**Technical Dependencies:**
- Third-party API integrations for performance metrics
- CRM system connectivity for lead management
- Analytics platform integration and tracking setup

**Resource Dependencies:**
- Brand asset finalization and approval
- Content creation and review cycles
- Testing and quality assurance timelines

### Performance and Scalability Concerns

**Traffic Growth Planning:**
- CDN scaling for increased visitor volume
- Database optimization for metrics dashboard performance
- Hosting infrastructure scaling capabilities

**Content Management Scalability:**
- WordPress optimization for content team growth
- Editorial workflow and approval processes
- SEO maintenance and content update procedures

### Security Vulnerabilities and Countermeasures

**Lead Data Protection:**
- Encryption of sensitive customer information
- Secure form submission and data transmission
- Regular backup and disaster recovery procedures

**WordPress-Specific Security:**
- Plugin security audits and update management
- User access control and role-based permissions
- File system security and access restrictions

---

## Component Library Specifications

### GitHub-Minimal Design System

**Color Palette:**
- Primary Background: #ffffff (Clean white)
- Secondary Background: #f6f8fa (Light gray, GitHub-style)
- Text Primary: #24292f (Dark gray)
- Text Secondary: #656d76 (Medium gray)
- Border Color: #d0d7de (Light gray borders)
- Accent Colors: From logo (orange, blue, green for highlights)
- Success: #1a7f37 (GitHub green)
- Warning: #fb8500 (GitHub orange)

**Typography Hierarchy:**
```css
/* Headings - Inter/SF Pro Display */
.heading-xl { font-size: 3rem; font-weight: 600; line-height: 1.1; color: #24292f; }
.heading-lg { font-size: 2.25rem; font-weight: 600; line-height: 1.2; color: #24292f; }
.heading-md { font-size: 1.5rem; font-weight: 600; line-height: 1.3; color: #24292f; }

/* Body Text - Inter/SF Pro Text */
.body-lg { font-size: 1.125rem; line-height: 1.6; color: #24292f; }
.body-md { font-size: 1rem; line-height: 1.5; color: #24292f; }
.body-sm { font-size: 0.875rem; line-height: 1.4; color: #656d76; }

/* Code/Terminal - SF Mono/Consolas */
.code { font-family: 'SF Mono', Consolas, monospace; background: #f6f8fa; color: #24292f; }
```

**Component Specifications:**

**Clean Terminal/Code Block Component:**
```html
<div class="code-block">
  <div class="code-header">
    <span class="code-lang">terminal</span>
    <button class="copy-btn">Copy</button>
  </div>
  <pre class="code-content">
    <code>nexflo@terminal:~$ stats
> Close Rate: 61%+ (track record)
> Retention: 82% (track record)
> Ad Spend ↓ 40–50% (with data agents)</code>
  </pre>
</div>
```

**GitHub-Style Performance Metrics Cards:**
```html
<div class="metrics-grid">
  <div class="metric-card">
    <div class="metric-header">
      <h3 class="metric-title">Close Rate</h3>
      <span class="metric-trend positive">↑</span>
    </div>
    <div class="metric-value">61%+</div>
    <div class="metric-context">Track record</div>
  </div>
</div>
```

**GitHub-Style Button Components:**
```css
.btn-primary {
  background: #24292f;
  color: #ffffff;
  border: 1px solid #24292f;
  border-radius: 6px;
  font-weight: 500;
  padding: 8px 16px;
  transition: background-color 0.2s ease;
}

.btn-primary:hover {
  background: #656d76;
}

.btn-secondary {
  background: #ffffff;
  color: #24292f;
  border: 1px solid #d0d7de;
  border-radius: 6px;
  font-weight: 500;
  padding: 8px 16px;
}

.btn-secondary:hover {
  background: #f6f8fa;
}
```

### Mobile-Responsive Design Patterns

**GitHub-Style Breakpoint Strategy:**
- Mobile: 320px - 767px (Clean mobile-first GitHub patterns)
- Tablet: 768px - 1023px (GitHub tablet responsive layouts)
- Desktop: 1024px+ (Full GitHub desktop experience)

**Mobile GitHub-Style Adaptation:**
- Stack cards vertically on mobile
- Touch-friendly button sizing (44px minimum)
- Condensed navigation with hamburger menu
- Progressive disclosure with GitHub-style collapsible sections

**Responsive Component Behavior:**
- Desktop: Full GitHub-style dashboard layout with sidebar
- Tablet: Condensed layout with reorganized content blocks
- Mobile: Single-column layout with GitHub mobile patterns

### Conversion Optimization Elements

**Lead Qualification Flow:**
1. **Revenue Range Selector** (immediate qualification)
2. **Industry Vertical Selection** (personalization)
3. **Challenge Identification** (need assessment)
4. **Contact Information** (conversion completion)

**Trust Building Elements:**
- Real performance metrics with source attribution
- Client logo display (with permission)
- Industry-specific case study highlights
- LinkedIn and industry credential display

**Urgency and Scarcity:**
- Limited consultation availability messaging
- "Current client load" indicators
- "Results timeline" projections
- Investment range transparency

---

## Visual Hierarchy and Design Strategy

### GitHub-Minimal Aesthetic Integration

**Primary Visual Hierarchy:**
1. **Clean Hero Section** - Immediate brand positioning with logo integration
2. **GitHub-Style Performance Metrics** - Credibility through clean data presentation
3. **Repository-Style Agent Systems** - Service explanation through organized layouts
4. **Client Success Tables** - Social proof with GitHub-style data tables
5. **Minimal Consultation Booking** - Clean conversion interface

**GitHub-Inspired Design Elements:**
- Clean white backgrounds with subtle gray accents
- Minimal border styling (#d0d7de)
- Card-based content organization
- Clean typography hierarchy with Inter/SF Pro fonts
- Subtle shadows and GitHub-style component spacing

**Terminal Integration Points:**
- Clean code blocks with GitHub-style syntax highlighting
- Repository-style file/folder organization for services
- Performance data in GitHub-style tables and cards
- Clean terminal commands within minimal interface context

### Leadership Positioning Design Strategy

**Company-First Branding:**
- Nexflo logo prominence throughout site
- "The Agent Systems Company" tagline integration
- Team structure highlighting multiple expertise areas
- System and process focus over personal brand

**Authority Building Through Design:**
- Technical documentation aesthetic
- Data-driven design decisions
- Process visualization and flowcharts
- Industry credential and result displays

**Scalability Considerations:**
- Modular team member display system
- Role-based content organization
- System-centric messaging hierarchy
- Brand consistency beyond founder presence

---

## GitHub-Style Layout Patterns and Navigation

### Navigation Design Principles

**GitHub-Inspired Navigation Structure:**
```html
<nav class="main-navigation">
  <div class="nav-container">
    <div class="nav-brand">
      <img src="nexflo-logo.png" alt="Nexflo" class="logo">
      <span class="tagline">AUTOMATE MORE • CLOSE FASTER • GROW SMARTER</span>
    </div>
    <ul class="nav-menu">
      <li><a href="/about/">About</a></li>
      <li><a href="/solutions/">Agent Systems</a></li>
      <li><a href="/case-studies/">Results</a></li>
      <li><a href="/blog/">Insights</a></li>
      <li><a href="/contact/" class="btn-primary">Get Started</a></li>
    </ul>
  </div>
</nav>
```

**GitHub-Style Content Layout Patterns:**

**1. Repository-Style Service Pages:**
```html
<div class="service-repository">
  <header class="repository-header">
    <h1>Data Agents</h1>
    <p class="repository-description">Enrichment + scoring systems that reduce ad spend by 40-50%</p>
    <div class="repository-stats">
      <span class="stat">✅ 61%+ Close Rate</span>
      <span class="stat">📈 115-165 Installs/Month</span>
      <span class="stat">💰 ~40% Net Margin</span>
    </div>
  </header>

  <div class="repository-content">
    <div class="file-list">
      <div class="file-item">
        <span class="file-icon">📁</span>
        <span class="file-name">Lead Scoring Algorithm</span>
        <span class="file-description">Behavioral data pipeline for qualification</span>
      </div>
      <div class="file-item">
        <span class="file-icon">📁</span>
        <span class="file-name">Data Enrichment Engine</span>
        <span class="file-description">Real-time prospect data enhancement</span>
      </div>
    </div>
  </div>
</div>
```

**2. GitHub-Style Performance Dashboard:**
```html
<div class="performance-dashboard">
  <h2>Performance Metrics</h2>
  <div class="metrics-grid">
    <div class="metric-card">
      <div class="metric-header">
        <h3>Close Rate</h3>
        <span class="trend positive">↗️ +15%</span>
      </div>
      <div class="metric-value">61%+</div>
      <div class="metric-subtitle">Track record</div>
    </div>

    <div class="metric-card">
      <div class="metric-header">
        <h3>Retention Rate</h3>
        <span class="trend positive">↗️ +12%</span>
      </div>
      <div class="metric-value">82%</div>
      <div class="metric-subtitle">Client retention</div>
    </div>

    <div class="metric-card">
      <div class="metric-header">
        <h3>Ad Spend Reduction</h3>
        <span class="trend positive">↘️ -45%</span>
      </div>
      <div class="metric-value">40-50%</div>
      <div class="metric-subtitle">Average reduction</div>
    </div>
  </div>
</div>
```

**3. Clean Terminal Integration:**
```html
<div class="terminal-section">
  <h2>Agent Systems Command Center</h2>
  <div class="code-block">
    <div class="code-toolbar">
      <span class="code-language">bash</span>
      <button class="copy-button">Copy</button>
    </div>
    <pre class="code-content"><code>nexflo@terminal:~$ deploy agent-system --type=data-enrichment
> Initializing lead scoring pipeline...
> Connecting to CRM systems...
> Deploying behavioral tracking...
> ✅ Data agent system deployed successfully
>
nexflo@terminal:~$ status
> Active Agents: 4
> Leads Processed: 1,247 (this month)
> Conversion Rate: 61.3% (↑ 12% vs baseline)</code></pre>
  </div>
</div>
```

### GitHub-Style Component CSS

```css
/* GitHub-inspired base styles */
.main-navigation {
  background: #ffffff;
  border-bottom: 1px solid #d0d7de;
  padding: 16px 0;
}

.nav-container {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 24px;
}

.logo {
  height: 32px;
  margin-right: 12px;
}

.tagline {
  font-size: 14px;
  color: #656d76;
  font-weight: 500;
}

.nav-menu {
  display: flex;
  list-style: none;
  margin: 0;
  padding: 0;
  gap: 24px;
}

.nav-menu a {
  color: #24292f;
  text-decoration: none;
  font-weight: 500;
  padding: 8px 16px;
  border-radius: 6px;
  transition: background-color 0.2s ease;
}

.nav-menu a:hover {
  background: #f6f8fa;
}

/* Metric cards */
.metrics-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 16px;
  margin: 24px 0;
}

.metric-card {
  background: #ffffff;
  border: 1px solid #d0d7de;
  border-radius: 6px;
  padding: 16px;
  transition: box-shadow 0.2s ease;
}

.metric-card:hover {
  box-shadow: 0 1px 3px rgba(36, 41, 47, 0.12);
}

.metric-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 8px;
}

.metric-title {
  font-size: 14px;
  font-weight: 600;
  color: #656d76;
  margin: 0;
}

.trend.positive {
  color: #1a7f37;
  font-size: 12px;
}

.metric-value {
  font-size: 32px;
  font-weight: 600;
  color: #24292f;
  line-height: 1;
}

.metric-subtitle {
  font-size: 12px;
  color: #656d76;
  margin-top: 4px;
}

/* Code blocks */
.code-block {
  background: #f6f8fa;
  border: 1px solid #d0d7de;
  border-radius: 6px;
  overflow: hidden;
  margin: 16px 0;
}

.code-toolbar {
  background: #ffffff;
  border-bottom: 1px solid #d0d7de;
  padding: 8px 16px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.code-language {
  font-size: 12px;
  color: #656d76;
  font-weight: 500;
}

.copy-button {
  background: none;
  border: 1px solid #d0d7de;
  border-radius: 4px;
  padding: 4px 8px;
  font-size: 12px;
  color: #24292f;
  cursor: pointer;
}

.copy-button:hover {
  background: #f6f8fa;
}

.code-content {
  padding: 16px;
  margin: 0;
  font-family: 'SF Mono', Consolas, monospace;
  font-size: 14px;
  line-height: 1.5;
  color: #24292f;
  overflow-x: auto;
}

/* Repository-style layouts */
.service-repository {
  background: #ffffff;
  border: 1px solid #d0d7de;
  border-radius: 6px;
  margin: 24px 0;
}

.repository-header {
  padding: 16px 20px;
  border-bottom: 1px solid #d0d7de;
}

.repository-header h1 {
  font-size: 20px;
  font-weight: 600;
  margin: 0 0 4px 0;
  color: #24292f;
}

.repository-description {
  color: #656d76;
  margin: 0 0 12px 0;
}

.repository-stats {
  display: flex;
  gap: 16px;
}

.stat {
  font-size: 12px;
  color: #656d76;
  background: #f6f8fa;
  padding: 4px 8px;
  border-radius: 4px;
}

.file-list {
  padding: 0;
}

.file-item {
  display: flex;
  align-items: center;
  padding: 8px 20px;
  border-bottom: 1px solid #d0d7de;
  transition: background-color 0.2s ease;
}

.file-item:hover {
  background: #f6f8fa;
}

.file-item:last-child {
  border-bottom: none;
}

.file-icon {
  margin-right: 12px;
  font-size: 16px;
}

.file-name {
  font-weight: 500;
  color: #0969da;
  margin-right: 12px;
  min-width: 200px;
}

.file-description {
  color: #656d76;
  font-size: 14px;
}

/* Mobile responsiveness */
@media (max-width: 768px) {
  .nav-container {
    flex-direction: column;
    gap: 16px;
  }

  .nav-menu {
    flex-wrap: wrap;
    justify-content: center;
  }

  .metrics-grid {
    grid-template-columns: 1fr;
  }

  .repository-stats {
    flex-direction: column;
    gap: 8px;
  }

  .file-item {
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
  }

  .file-name {
    min-width: auto;
  }
}
```

This comprehensive design document provides the foundation for implementing a clean, GitHub-minimal inspired WordPress website that positions Nexflo as the leading AI agent systems company. The design completely abandons Brutalist elements in favor of GitHub's professional, clean aesthetic while maintaining technical credibility through repository-style organization, clean performance metrics, and well-integrated terminal elements within a minimal interface context.