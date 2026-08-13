# Capability Manifest — Header Footer Builder for Elementor

```yaml
capability: header-footer-builder-for-elementor
version: "2.1.0"
last_updated: "2026-08-12"
owner: "Turbo Addons Team"
domain: "wordpress-elementor-plugin"

# Core Components
prompt: "v3"                    # AGENTS.md + copilot instructions version
skill: "v4"                     # Combined skills version (below)
model: "gpt-4o / claude-3.5-sonnet"  # Primary models used
tools: "v2"                     # opencode + copilot agents
mcp_config: "v1"                # No external MCP servers yet
knowledge: "v3"                 # specs/ + AGENTS.md + this manifest
memory_policy: "v1"             # Spec-driven, no long-term memory
business_rules: "v2"            # AGENTS.md workflow + Ponytail Ruleset
policy: "v1"                    # Security skill + WordPress standards
evaluator: "v1"                 # PHP syntax + regression review (manual)
dataset: "v1"                   # specs/ + changelog + widget test cases
runtime_config: "v1"            # WordPress + Elementor runtime

# Skills Bundle (loaded by opencode/Copilot/Claude Code)
skills:
  - elementor-widget-development     # v1 - generic Elementor patterns
  - hfbe-elementor-architecture      # v2 - plugin-specific architecture
  - hfbe-widget-patterns             # v3 - HFBE widget control/render patterns
  - hfbe-turbo-patterns              # v2 - turbo header/footer system
  - elementor-widget-security        # v1 - escaping, validation, capabilities

# Component Versions
components:
  plugin_core: "2.1.0"
  widgets:
    navigation-menu-hf: "2.1.0"
    site-logo-hf: "2.1.0"
    top-bar-hf: "2.1.0"
    icon-button-hf: "2.1.0"
    copy-right-hf: "2.1.0"
  turbo_system:
    header: "2.1.0"
    footer: "2.1.0"
    conditions: "2.1.0"
  admin_dashboard: "2.1.0"
  freemius_sdk: "2.7.0"  # vendor/freemius

# Dependencies
requires:
  wordpress: ">= 5.8"
  elementor: ">= 3.5.0"
  php: ">= 7.4"
  elementor_pro: "optional"  # some features enhanced

# Quality Gates (from AGENTS.md + skills)
quality_gates:
  spec_required: true           # No code without spec
  php_syntax: true              # php -l on changed files
  regression_review: true       # Manual per AGENTS.md
  security_review: true         # elementor-widget-security skill
  changelog_updated: true       # User-visible changes

# Optimization History
optimization_runs:
  - run: "RUN-2026-08-12-001"
    date: "2026-08-12"
    type: "skills_init"
    changes: "Created 5 skills for opencode/Copilot"
    approved_by: "Turbo Addons Team"
    status: "active"

# Deployment
deployment:
  environment: "production"
  wordpress_repo: "header-footer-builder-for-elementor"
  version_strategy: "semver"
  rollback: "git revert + tag"
  freemius_deploy: "auto on tag"
```

## Skills Inventory (`.claude/skills/`)

| Skill ID | Version | Purpose | Last Updated |
|---|---|---|---|
| elementor-widget-development | 1.0 | Generic Elementor widget patterns | 2026-08-12 |
| hfbe-elementor-architecture | 2.0 | Plugin architecture, CPTs, turbo system | 2026-08-12 |
| hfbe-widget-patterns | 3.0 | Control/render patterns from navigation-menu-hf.php | 2026-08-12 |
| hfbe-turbo-patterns | 2.0 | Turbo header/footer, conditions, sticky, behaviors | 2026-08-12 |
| elementor-widget-security | 1.0 | Escaping, validation, capabilities, nonces | 2026-08-12 |

## How to Use

### Load Skills in opencode / Copilot / Claude Code
```bash
# Global (already have gmail, graphify)
# Project-specific — agents auto-load from .claude/skills/
```

### Update a Skill
1. Edit the relevant `SKILL.md` in `.claude/skills/<skill-name>/`
2. Update version in this manifest
3. Commit — agents pick up on next session

### Add a New Skill
1. Create `.claude/skills/new-skill-name/SKILL.md` with frontmatter
2. Add to `skills:` list above
3. Bump `skill:` version in manifest
4. Commit

### Bump Plugin Version
```bash
# Update version in:
# - header-footer-builder-for-elementor.php (plugin header)
# - This manifest (version:)
# - CHANGELOG.md
git tag v2.1.1
git push --tags  # triggers Freemius deploy
```

## Quality Checklist (per AGENTS.md + skills)

Before any PR/commit:
- [ ] Spec exists in `specs/` for the change
- [ ] PHP syntax: `php -l` on changed files
- [ ] Security review: elementor-widget-security skill applied
- [ ] Regression review: affected widgets/templates tested
- [ ] Changelog updated for user-visible changes
- [ ] Spec marked complete with verification evidence