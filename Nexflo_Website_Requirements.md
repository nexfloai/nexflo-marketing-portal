# Nexflo WordPress Website Requirements

## Project Overview
**Client**: Alexander Laplante
**Project**: Nexflo WordPress Website Development
**Date Started**: 2025-09-21
**Status**: Requirements Gathering Phase

---

## Section 1: Business & Personal Information

### Personal Profile
**Name**: Alexander LaPlante
**Role**: Fractional CMO & Agent Systems Architect
**Mission**: Revolutionize SMB growth by replacing headcount with agent systems

### Business Overview
**Company**: Nexflo - The Agent Systems Company
**Tagline**: "We build and deploy AI-powered systems of agents that replace departments with outcomes. Led by a Fractional CMO, delivered as a platform, and measured on installs and margins."
**Core Service**: AI-powered automation + behavioral data pipelines (DaaS + SaaS)
**Focus**: Lowering ad spend, boosting installs, and deploying agent systems that scale like a 35-person team overnight

### Target Audience - Refined Positioning
**Revenue Range**: $500K–$7.5M annually
**Business Type**: Contractors and service providers
**Sweet Spot**: Big enough to feel the pain, small enough to pivot fast

**Why This Range**:
- Below $500K: Still founder-driven, not ready to systematize
- Above $7.5M: Get swallowed by enterprise CRMs and agencies with bloated overhead
- $500K–$7.5M: The gold zone for transformation

### Target Verticals
- Artificial Turf / Landscaping
- Roofing / Solar / HVAC
- Kitchen & Bath Remodelers
- Flooring / Hardscape Contractors
- Garage / Door & Window Installers
- Pool & Outdoor Living
- Medspas & High-ticket Local Services

### Company Values
- Precision
- Transparency
- Automation over payroll
- Scalability
- Measurable ROI

### Service Offerings
- **Data Agents**: Enrichment + scoring
- **Automation Agents**: Email, SMS, CRM, D2D routing
- **Field Agents**: Door-to-door teams wired into CRM + AI stack
- **Command Briefs**: C-suite alignment & growth forecasting
- **Fractional CMO**: Strategic field architect role for vision and KPIs

### Performance Metrics & Track Record
```
nexflo@terminal:~$ stats
> Ad Spend ↓ 40–50% (target with data agents)
> Installs/Month: 115–165 (projection by market)
> Net Margin: ~40% (vs ~30% baseline)
> Close Rate: 61%+ (track record)
> Retention: 82% (track record)
> Speed-to-Lead: <60s (SLA)
> No-Show Reduction: 20–35% (with automation)
> D2D Throughput: 12 reps × 50–70 doors/day
```

### Leadership Positioning Strategy

**Brand Focus**: Nexflo (not personal brand)
**Leadership Role**: Fractional CMO as field architect behind the systems

#### Copy Templates for Leadership Positioning:

**About Page**:
"Our leadership acts as a Fractional CMO — a field architect who designs and deploys agent systems that grow installs, reduce ad spend, and unlock margins."

**Case Studies/Press**:
"Led by our Fractional CMO, Nexflo delivered a 40% ad spend reduction and scaled installs to 165/month."

**Future Team Page Structure**:
- Fractional CMO – Systems Architect
- Head of Data Agents
- Director of Automation Agents
(Role is one title in the machine, not the brand)

---

## Section 2: Website Vision & Requirements

### Domain & SEO Setup
**Domain**: nexflo.ai
**Meta Title**: Nexflo — Fractional CMO | AI-Powered Agent Systems for Contractors
**Meta Description**: Nexflo designs AI-powered systems of agents that replace bloated marketing teams. Lower ad spend, boost installs, and scale with data + automation (DaaS & SaaS).

### Terminal-Style Branding Elements
```
nexflo@terminal:~$ whoami
> Alexander LaPlante — Fractional CMO & Agent Systems Architect

nexflo@terminal:~$ about
> I design full-stack systems of agents that replace bloated marketing departments.
> From contractors to medspas, I build engines that sync data, automation, and AI into predictable growth.

nexflo@terminal:~$ business
> Nexflo delivers AI-powered automation + behavioral data pipelines (DaaS + SaaS).
> Focus: lowering ad spend, boosting installs, and deploying agent systems that scale like a 35-person team overnight.

nexflo@terminal:~$ demo
> Type 'demo' or press / to see how agent systems can scale your installs.
```

### Website Copy - About/Services Section
"Nexflo partners with contractors and service providers in the $500K–$7.5M revenue range. These are the businesses that can't afford to waste time chasing junk leads, burning out D2D teams, or throwing another $50K at ads just to stand still.

We design agent systems that replace bloated departments — so your installs scale up without payroll scaling with them."

### Hidden SEO Elements
```html
<h1 class="sr-only">Nexflo — Fractional CMO building AI-powered agent systems for contractors ($500K–$7.5M)</h1>
<h2 class="sr-only">Reduce ad spend, boost installs, and scale with data + automation (DaaS & SaaS)</h2>
<style>
  .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
</style>
```

---

## Section 3: Brand & Design Preferences
*[To be filled with client design preferences]*

---

## Section 4: WordPress Technical Specifications

### Robots.txt Configuration
```
User-agent: *
Disallow: /wp-admin/
Allow: /wp-admin/admin-ajax.php
Sitemap: https://nexflo.ai/sitemap_index.xml
```

### Schema Markup for Blog Posts
```json
<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"Article",
  "headline":"How AI Agent Systems Cut Contractor CPL by 27%",
  "author":{"@type":"Person","name":"Alexander LaPlante"},
  "publisher":{"@type":"Organization","name":"Nexflo","logo":{"@type":"ImageObject","url":"https://nexflo.ai/wp-content/uploads/nexflo-logo.png"}},
  "datePublished":"2025-09-21",
  "mainEntityOfPage":"https://nexflo.ai/blog/ai-agent-systems-cpl/"
}
</script>
```

### Open Graph & Twitter Card Tags
```html
<meta property="og:type" content="website">
<meta property="og:title" content="Nexflo — Fractional CMO | AI-Powered Agent Systems for Contractors">
<meta property="og:description" content="Replace headcount with agent systems. Lower ad spend, boost installs, and scale with data + automation.">
<meta property="og:url" content="https://nexflo.ai/">
<meta property="og:image" content="https://nexflo.ai/wp-content/uploads/nexflo-og.jpg">
<meta name="twitter:card" content="summary_large_image">
```

### URL Structure & Slug Requirements
- Clean, SEO-friendly URLs
- Sitemap integration
- Proper permalink structure
- Blog post slugs optimized for keywords

### Recommended Plugins
- SEMrush or RankMath for schema and SEO
- Sitemap generation
- Open Graph/Twitter card integration (if not handled by theme)

---

## Section 5: Content Requirements

### Page Structure & Heading Templates

#### About Page
- **H1**: Fractional CMO who builds systems of agents
- **H2**: Replace payroll growth with install growth (data + automation)

#### Solutions Page
- **H1**: Agent Systems for Contractors ($500K–$7.5M)
- **H2**: Data Agents • Automation Agents • Field Agents • Command Briefs

### Internal Linking Strategy
- Strategic internal links between service pages
- Blog posts linking to relevant service pages
- About page linking to solutions and case studies
- Solutions page linking to specific agent system details

### Content Hierarchy
1. **Homepage**: Terminal-style introduction with core value proposition
2. **About**: Personal brand story and methodology
3. **Solutions**: Detailed breakdown of agent systems
4. **Case Studies**: Success stories with measurable ROI
5. **Blog**: Thought leadership and industry insights
6. **Contact**: Lead capture and consultation booking

### Blog Content Focus
- AI agent system implementations
- Contractor marketing automation
- Data-driven growth strategies
- Case studies with specific metrics (e.g., "Cut Contractor CPL by 27%")
- Industry-specific automation solutions

---

## Section 6: Additional Features & Functionality

### Brand Assets & Visual Identity
**Logo**: /Users/alexanderlaplante/Downloads/Nexflo/Nexflow-03.png
**Logo Features**: Colorful geometric elements (orange, blue, green) with clean white "nexflo" text
**Main Tagline**: "AUTOMATE MORE • CLOSE FASTER • GROW SMARTER"
**Domain**: nexflo.ai

#### New Design System (GitHub-Inspired)
**Color Palette**:
- Primary Background: #ffffff (clean white)
- Secondary Background: #f6f8fa (light gray, like GitHub)
- Text Primary: #24292f (dark gray)
- Text Secondary: #656d76 (medium gray)
- Accent Colors: From logo (orange, blue, green for highlights)
- Border Color: #d0d7de (light gray borders)

**Typography** (GitHub-style):
- Headings: Inter or SF Pro Display (clean, modern)
- Body Text: Inter or SF Pro Text
- Code/Terminal: SF Mono or Consolas (monospace)
- Style: Clean, readable, minimal hierarchy

**Design Aesthetic**:
- GitHub-inspired minimal interface design
- Clean, white backgrounds with excellent typography
- Minimal navigation and content-first approach
- Modern SaaS/developer tool aesthetic
- Terminal elements within GitHub-style clean interface

### Tagline Variations for Different Contexts
- "Departments replaced by outcomes."
- "Systems of agents, built for installs."
- "Fractional CMO + Platform = Growth."
- "AI-powered growth without headcount."
- "The Agent Systems Company."

### Brand Positioning Strategy
- **Primary Brand**: Nexflo (company-focused, not personal brand)
- **Leadership Approach**: Fractional CMO as systems architect (like HubSpot model)
- **Authority Building**: Through company achievements, not personal prominence
- **Scalability**: Brand built to grow beyond founder

---

## Notes & Decisions
*[Running log of important decisions and clarifications]*

---

**Last Updated**: 2025-09-21