# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Architecture Overview

This is a Claude Code Template enhanced repository containing a FastAPI-based client portal application for secure marketing report delivery. It combines the template's specialized agents, commands, and hooks with a real-world application implementing secure authentication and file serving.

### Application Architecture

- **FastAPI Backend** (`app.py`): JWT-authenticated API serving marketing reports with dual storage strategy
- **AWS S3 Integration**: Primary storage for marketing reports in `.mdfiles/` path with graceful local fallback
- **Client Portal**: Secure web interface for clients to access their reports
- **File Management**: Dynamic report serving with metadata and categorization from S3 or local filesystem
- **Security**: JWT tokens, bcrypt password hashing, and role-based access

### Claude Code Template Components

- **Agents**: Specialized AI sub-agents with deep domain expertise
- **Commands**: Custom slash commands for automated development workflows
- **Hooks**: Event-triggered scripts for security, quality control, and developer experience
- **Settings**: Configuration in `settings.json` that orchestrates the entire system

## Common Commands

### KC Commands (Kai Commands)
These are the primary workflow commands for development:

```bash
# Break down feature into manageable tasks
/kc:split-task {feature-name}

# Implement a specific task with automated testing and review
/kc:impl {task-number}

# Automated bug fixing workflow
/kc:bug-fix {issue-number} --with-tests

# Display prioritized list of open PRs
/kc:pr-list
```

### Development Environment

This project uses Python 3.13+ with uv for dependency management. Key commands:

```bash
# Install dependencies
uv sync

# Activate virtual environment
source .venv/bin/activate

# Run the FastAPI application
python app.py
# or with uvicorn directly
uvicorn app:app --reload --host 0.0.0.0 --port 8000

# Type checking
python type_check.py

# Password hashing utility
python hash_password.py

# Upload marketing reports to S3 (requires AWS credentials)
python upload_reports.py
```

The application serves on http://localhost:8000 with the client portal interface.

## Session Context Management

**CRITICAL**: Before starting any work, you must:

1. Check for existing context file: `.claude/tasks/context_session_x.md` (where x is session ID)
2. If file doesn't exist, create one to track the session
3. Continuously update this file with context as work progresses
4. Sub-agents must also contribute to this context file

## Sub-Agent Architecture

You have access to 11 specialized sub-agents that must be consulted for specific tasks:

### Platform Experts (MANDATORY for respective tasks)
- **vercel-ai-sdk-v5-expert**: All Vercel AI SDK v5 tasks MUST use this agent
- **shadcn-ui-expert**: All shadcn/ui component building & tweaking MUST use this agent
- **nextjs-expert**: Next.js development, App Router, Server Components
- **frontend-expert**: React, TypeScript, Tailwind CSS, responsive design
- **python-backend-expert**: FastAPI, Django, Flask, uv package management

### Quality & Process Specialists
- **code-reviewer**: Security vulnerabilities, best practices, architecture analysis
- **technical-documentation-writer**: API docs, user guides, technical content

### Kiro SDD (Spec-Driven Development) Workflow
- **kiro-requirement**: Transform ideas into structured requirements
- **kiro-design**: Create comprehensive design documents from requirements
- **kiro-plan**: Generate actionable task lists from approved designs
- **kiro-executor**: Execute specific tasks with strict adherence to specs

### Available Agents
The 11 agents in the `agents/` directory are:
1. `vercel-ai-sdk-v5-expert` - Vercel AI SDK v5 development
2. `shadcn-ui-expert` - shadcn/ui component building
3. `nextjs-expert` - Next.js development and App Router
4. `frontend-expert` - React, TypeScript, Tailwind CSS
5. `python-backend-expert` - FastAPI, Flask, Django, uv management
6. `code-reviewer` - Security, architecture, best practices
7. `technical-documentation-writer` - API docs, user guides
8. `kiro-requirement` - Requirements engineering
9. `kiro-design` - Technical design documents
10. `kiro-plan` - Implementation planning
11. `kiro-executor` - Focused task execution

### Agent Usage Pattern
1. Sub-agents perform research and planning
2. Main agent performs actual implementation
3. Always pass context file (`.claude/tasks/session_context_x.md`) to sub-agents
4. Read sub-agent documentation before implementing

## Automated Quality Assurance

### Pre-execution Hooks (Security)
- **deny_check.sh**: Prevents dangerous commands (`rm -rf /`, `shutdown now`)
- **check_ai_commit.sh**: Prevents commits with AI-generated signatures

### Post-execution Hooks (Code Quality)
- **formatter.sh**: Auto-formats code after edits
  - Python: `ruff check --fix` + `ruff format`
  - TypeScript/JavaScript: `prettier --write`

### Developer Experience
- Sound notifications (Funk.aiff) on task completion and when input required

## File Structure Patterns

```
.claude/tasks/                    # Session context files
agents/                          # Specialized agent definitions
commands/kc/                     # KC workflow command definitions
hooks/                           # Event-triggered automation scripts
docs/specs/{feature}/            # Feature specifications and tasks
  tasks/                        # Individual task files (0001.md, 0002.md, etc.)
logs/                           # Hook execution logs
settings.json                   # Hook and agent configuration

# Application Files
app.py                          # Main FastAPI application with S3/local dual storage
templates/                      # Jinja2 HTML templates (not implemented)
static/                         # Static assets (not implemented)
pyproject.toml                  # Python project configuration with AWS dependencies
hash_password.py                # Password hashing utility
type_check.py                   # Type checking script
upload_reports.py               # S3 upload utility for marketing reports
.env                           # Environment variables including AWS credentials
uv.lock                        # Dependency lock file

# Marketing Content
*_Marketing_*.md               # Marketing strategy documents
*_Phase*.md                    # Implementation phase documentation
NEXFLO_*.md                    # Website and business requirements
```

## Implementation Workflow

For feature implementation using `/kc:impl`:

1. Read task file from `./docs/specs/{feature}/tasks/{number}.md`
2. Create git branch for implementation
3. Use appropriate specialist agents (frontend-expert, python-backend-expert, etc.)
4. Write comprehensive tests
5. Use code-reviewer agent for review
6. Run environment-specific tests (`python type_check.py` for type checking)
7. Commit and optionally create PR via `gh` command
8. Update task file with implementation notes

## Application-Specific Workflows

### Working with the Client Portal

- **Authentication**: Client credentials are stored in `clients_db` dictionary in `app.py:72`
- **Report Management**: Marketing reports served with dual storage strategy:
  - **Primary**: AWS S3 bucket at `s3://nexflobucket/.mdfiles/`
  - **Fallback**: Local filesystem (*.md files in root directory)
- **Security**: JWT tokens with 24-hour expiration, bcrypt password hashing
- **File Serving**: Dynamic metadata extraction with file size and modification dates
- **Storage Strategy**: App automatically tries S3 first, falls back to local files on access denial

### Common Development Tasks

```bash
# Add new client credentials
python hash_password.py  # Generate bcrypt hash
# Add to clients_db in app.py

# Test authentication endpoints
curl -X POST localhost:8000/login -H "Content-Type: application/json" \
  -d '{"username":"demo_client","password":"demo123"}'

# Type check the application
python type_check.py

# Upload marketing reports to S3 (if permissions allow)
python upload_reports.py

# Test API endpoints
curl -X POST localhost:8001/api/login -H "Content-Type: application/json" \
  -d '{"username":"demo_client","password":"password"}'

# Get reports list (with JWT token)
curl -H "Authorization: Bearer <token>" localhost:8001/api/reports
```

### AWS S3 Configuration

The application uses AWS S3 for primary storage with the following configuration:
- **Bucket**: `nexflobucket`
- **Path**: `.mdfiles/` (marketing reports stored here)
- **Fallback**: Local filesystem when S3 access is denied
- **Required Environment Variables**:
  ```
  AWS_ACCESS_KEY_ID=your-access-key
  AWS_SECRET_ACCESS_KEY=your-secret-key
  AWS_REGION=us-east-1
  AWS_S3_BUCKET=nexflobucket
  ```

### Troubleshooting S3 Access

If S3 access fails with "permissions boundary" errors:
1. Check IAM user permissions and permissions boundaries
2. Verify bucket policy allows your IAM user
3. App will automatically fall back to local files
4. Upload files manually via AWS Console to `s3://nexflobucket/.mdfiles/`

## Quality Standards

- All code changes trigger automatic formatting via hooks (ruff for Python)
- Security checks prevent dangerous command execution
- Code review agent must validate implementations before completion
- Type checking mandatory for Python code (`python type_check.py`)
- Session context must be maintained throughout development process