<!-- .github/copilot-instructions.md - guidance for AI coding agents in this repo -->
# Copilot instructions (project-specific)

This project contains small command-oriented task playbooks under `/commands/kc/*.md` that drive automated agent behaviors. These notes capture the essential, discoverable knowledge an AI coding agent needs to be productive here.

Key facts
- Repo uses command-style task descriptors in `/commands/kc/` (examples: `impl.md`, `bug-fix.md`, `pr-list.md`, `split-task.md`). Treat these as the source of truth for high-level workflows.
- Primary agent workflows expect use of GitHub CLI (`gh`) and conventional git branches (branch naming like `fix/issue-<id>` or `feat/<short-name>`).
- Tests and Python backend conventions (documented in `impl.md`): backend tests run with `pytest` under a `backend` folder and virtualenv activation `cd backend && source .venv/bin/activate`.

What to do first (initial triage)
- Read the relevant `/commands/kc/*.md` file for the requested action (e.g., use `impl.md` for implementation tasks, `bug-fix.md` for issue fixes).
- Search the repo for task-specific files under `./docs/specs/{feature}/tasks/` when `impl.md` instructs to. If those directories don't exist, report that the spec is missing.

Build / Test / Debug workflows (concrete commands)
- Run unit tests: if a `backend` folder exists, activate its venv and run `pytest tests/`:
  - cd backend && source .venv/bin/activate && pytest tests/
- Inspect issues and PRs using GitHub CLI (examples in `pr-list.md` / `bug-fix.md`):
  - gh issue view <id> --json title,body,comments,labels
  - gh pr list --state open --json number,title,author,createdAt,additions,deletions,reviews --limit 30
- Create a branch for changes using conventional names, commit with Conventional Commits and include issue references: `git checkout -b fix/issue-123` then `git commit -m "fix: <short desc>\n\nFixes #123"`.

Project-specific conventions and patterns
- Task/agent mapping: `impl.md` explicitly maps feature types to agent roles (e.g., Python backend -> `@agent-python-backend-expert`, frontend -> `@agent-frontend-expert`). Honor these mappings when planning work.
- File layout for feature specs: `impl.md` and `split-task.md` expect feature specs at `./docs/specs/{feature}/tasks/<nnnn>-<task-name>.md`. When splitting tasks, follow the exact numbering of primary tasks and avoid adding extra primary items.
- CLI-first troubleshooting: many workflows assume `gh` is available; prefer using `gh` to fetch issue/PR metadata rather than making guesses from local files.

Integration & external dependencies
- GitHub (issues, PRs) is a first-class integration point. Use `gh` to fetch metadata, comments, and to create PRs when instructed.
- CI checks and `uv sync` are mentioned in `impl.md` as part of the verification step—if present in the repo, run them and surface failures.

Examples extracted from the repo
- Running a bug-fix flow (from `bug-fix.md`):
  1. gh issue view 123 --json title,body,comments,labels
  2. Search code for stack traces or error strings
  3. git checkout -b fix/issue-123; apply minimal patch; run tests; commit with `Fixes #123` in the body
- Preparing PR lists (from `pr-list.md`):
  1. repo=$(gh repo view --json nameWithOwner | jq -r '.nameWithOwner')
  2. gh pr list --state open --json number,title,author,createdAt,additions,deletions,reviews --limit 30

What NOT to do
- Don't invent hidden build steps or assume complex tooling exists unless you find it in the repo (e.g., no reliance on Docker or special CI unless present).
- Don't change primary task numbering in `./docs/specs/*/tasks/` when splitting tasks; follow `split-task.md` rules.

If something is missing or unclear
- Report missing specs (paths expected by `impl.md` or `split-task.md`) and list the filenames you searched.
- If the backend `backend/.venv` or test folders are missing, state that you couldn't verify tests and recommend the next manual steps.

Where to look first (important files)
- `/commands/kc/impl.md` — implementation workflow and agent mappings
- `/commands/kc/bug-fix.md` — bug-fix CLI flow and `gh` usage
- `/commands/kc/pr-list.md` — PR listing & priority rules
- `/commands/kc/split-task.md` — rules for splitting tasks into `./docs/specs/{feature}/tasks/`

Quick checklist for edits
1. Read the relevant `/commands/kc/*.md` task file.
2. Search `./docs/specs/<feature>/tasks/` for task specs referred to by the command.
3. Run `gh` queries as needed to fetch issue/PR context.
4. Make minimal, pattern-following edits and add tests where the repo contains test infrastructure.

Feedback
If any section of this guidance is unclear or you have more repo files to inspect, tell me which feature or task you want to target and I will extend the instructions with examples.
