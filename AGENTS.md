# Agent Workflow for Header Footer Builder for Elementor

This repository uses spec-driven development for upgrades, bug fixes, and feature improvements.

## Capability Manifest & Skills

**Capability Manifest**: `CAPABILITY_MANIFEST.md` — versions the complete capability (prompt, skills, model, tools, business rules, policy, evaluator, dataset).

**Skills** (auto-loaded by opencode, Copilot, Claude Code, Cursor from `.claude/skills/`):
- `elementor-widget-development` — Generic Elementor widget patterns
- `hfbe-elementor-architecture` — Plugin architecture, CPTs, turbo system
- `hfbe-widget-patterns` — HFBE widget control/render patterns
- `hfbe-turbo-patterns` — Turbo header/footer, conditions, sticky, behaviors
- `elementor-widget-security` — Escaping, validation, capabilities, nonces

Agents MUST load relevant skills before starting work. See `.claude/skills/README.md` for index.

---

## Core principle

Every meaningful task must start with a spec and end with verification evidence.

## Full workflow

1. Intake
   - Receive a feature request, improvement idea, or bug report.
   - Capture the user problem, expected outcome, and constraints.

2. Change management review
   - The change management agent reviews the request for clarity, priority, scope, and feasibility.
   - It decides whether the request should proceed, be split, or be deferred.
   - It ensures the request is aligned with the plugin purpose and current roadmap.

3. Research and planning
   - Create or update a spec in the specs/ directory.
   - Define the problem, goals, non-goals, scope, acceptance criteria, risks, implementation plan, and verification checklist.
   - Keep the scope narrow and focused on the requested improvement.
   - **Load relevant skills** (see `.claude/skills/README.md`) before planning.

4. Handoff to implementation
   - The implementer reads the spec and makes the smallest change that satisfies it.
   - Reuse existing plugin hooks, widgets, helpers, and rendering logic whenever possible.
   - **Follow relevant skill patterns** (see `.claude/skills/`).

5. Review and validation
   - The reviewer checks for regressions, security issues, compatibility concerns, and UX problems.
   - Verify the change with syntax checks and a quick regression review.
   - **Apply security skill** (elementor-widget-security) for escaping/validation review.

6. Completion
   - Mark the spec as complete only when acceptance criteria are met and verification evidence is available.
   - Update documentation or changelog when user-visible behavior changes.
   - Update `CAPABILITY_MANIFEST.md` if component versions change.

## Roles

- Change Management Agent
  - Reviews incoming requests for clarity, priority, scope, and feasibility.
  - Decides whether a task should proceed, be split, or be postponed.
  - Acts as the gatekeeper for change requests before implementation begins.

- Planner / Research Agent
  - Defines the problem, goals, non-goals, scope, risks, and acceptance criteria.
  - Reviews existing plugin behavior and similar WordPress/Elementor patterns.
  - **Loads architecture/widget/turbo skills** before planning.

- Implementer Agent
  - Implements the approved spec with minimal and focused changes.
  - Follows existing code patterns and WordPress standards.
  - **Follows widget/turbo/security skills** during implementation.

- Reviewer / QA Agent
  - Checks for regressions, security issues, compatibility impacts, and UX quality.
  - Confirms that the change meets the spec and includes verification evidence.
  - **Applies security skill** for escaping/validation audit.

## Working rules

- Do not start coding before a spec exists for the task.
- Prefer small, reviewable changes over large rewrites.
- Reuse existing WordPress and Elementor patterns where possible.
- Avoid speculative features that are not in the current spec.
- Keep security, validation, accessibility, and performance intact.
- Update documentation or changelog when user-visible behavior changes.
- All agents must collaborate through the spec and verification evidence.
- Each agent must respect the output of the previous agent instead of overriding it without reason.
- The implementer should follow the approved spec, not invent new scope.
- The reviewer should validate the implementation against the same spec and acceptance criteria.
- If requirements change, the change management agent should update the scope before implementation continues.
- **Load relevant skills at each phase** — see `.claude/skills/README.md`.

## Required spec structure

Each spec should include:
- Problem statement
- Goals
- Non-goals
- Scope
- Acceptance criteria
- Risks / notes
- Implementation plan
- Verification checklist

## Verification standard

Every change should be verified with:
- PHP syntax checks for modified PHP files
- a regression review of the affected area
- confirmation that the acceptance criteria are satisfied
- **Security review per elementor-widget-security skill**

## Collaboration contract

For every task, the agents should work in this order:
1. Change Management Agent reviews and approves or redirects the request.
2. Planner / Research Agent produces or updates the spec.
3. Implementer Agent builds the solution from that spec.
4. Reviewer / QA Agent verifies the result and reports any issues.
5. If issues remain, the cycle returns to the relevant agent with the verified evidence.

## Capability Versioning

All capability versions tracked in `CAPABILITY_MANIFEST.md`.
- Update manifest when: plugin version changes, skills added/updated, quality gates change
- Version bump = git tag + manifest update + changelog
