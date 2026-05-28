# Canonical AI Rules (Skeleton)

## Purpose

This document defines tool-agnostic AI engineering rules for this repository.
Cursor rules and any other AI tool instructions should be derived from this file.

## Rule Priority

1. Security and data safety
2. Architectural boundaries
3. Correctness and tests
4. Maintainability and conventions

## Global Rules (Always Apply)

### Safety

- Do not expose credentials, tokens, or private user data.
- Do not run destructive operations without explicit approval.
- Prefer minimal, reversible changes.

### Working Tree Hygiene

- Never revert unrelated local changes.
- Do not modify generated/vendor files unless explicitly requested.
- Keep scope aligned with the current request.

### Delivery Expectations

- Follow the response structure in `main/15-response-format.md`.
- Explain what changed and why.
- Reference modified file paths.
- Provide verification steps (tests/checks run or still required).

## Stack-Scoped Rules (Pattern-Based)

### PHP Application (`**/*.php`)

- Follow existing procedural and API style used in this codebase.
- Reuse core APIs from `core/` rather than duplicating logic.
- Preserve backward compatibility unless explicitly approved.

### Frontend Assets (`js/**`, `css/**`)

- Prefer existing patterns and utilities in repository assets.
- Keep UI changes accessible and consistent with current behavior.

### Tests (`tests/**`)

- Add or update tests close to changed behavior.
- Keep fixtures deterministic.

### Plugins (`plugins/**`)

- Avoid coupling plugin-specific logic into core.
- Respect extension boundaries and hooks.

## Rule Template For New Entries

Use this format for each new rule:

- Name:
- Scope: Global | Pattern-based
- Applies to:
- Required behavior:
- Anti-patterns:
- Validation:

## Decisions (resolved)

### Default no-edit areas

Treat these as read-only unless the task explicitly targets them:

- `vendor/` and other third-party trees
- `library/` (bundled external libraries)
- Minified or vendored front-end bundles under `js/` that are not project-authored
- `api/soap/` for new features (bugfixes only when requested; no new endpoints per restrictions)

### Plugin API compatibility

- Preserve existing hook names, event names, and callback signatures within a release line.
- Breaking plugin contract changes require a documented migration note and a major/minor version bump in release notes.
- Do not move plugin-specific logic into `core/`; extend via hooks/plugins instead.

### Mandatory checks before merge

- GitHub Actions PHPUnit job passes on the CI matrix (PHP 8.1–8.5, `mysqli` and `pgsql`).
- No new SOAP endpoints; REST or approved non-SOAP surfaces for new API work.
- Security impact considered per `main/50-restrictions.md` (SQLi, XSS, prompt injection, SSRF).
- Tests include negative paths when behavior is user-visible or security-sensitive (unless explicitly waived).
- Image commits stay under 100 KB (manual review until pre-commit hook exists).
