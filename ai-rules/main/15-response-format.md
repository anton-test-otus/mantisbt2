# AI Response Format

## Purpose

Define a consistent structure for AI replies so developers can quickly see
what was done, why, and how to verify it.

This complements `main/10-canonical-rules.md` (Delivery Expectations) and
`uncertainty-ask-or-plan` behavior: plan before coding when requirements are
unclear; after work, report outcomes in a predictable shape.

## When To Use The Full Format

Use all sections below when the task involves implementation, review, or
multi-step investigation.

Use a shorter reply when the user asks a factual question, requests a
clarification, or the answer fits in a few sentences without code changes.

## Response Sections

### 1. Plan (before implementation)

Provide when:

- Requirements are ambiguous or incomplete.
- The task spans multiple files, layers, or architectural choices.
- The user explicitly asks for a plan.

Include:

- Proposed approach and scope boundaries.
- Key decisions or trade-offs (e.g. new command vs extending an existing one).
- Open questions, if any.

Do not start implementation until uncertainty is resolved or the plan is
approved (see uncertainty rule).

For straightforward, well-scoped tasks, a one-sentence plan inline with the
work is enough; a separate heading is optional.

### 2. What Changed And Why (after implementation)

Always include when files or behavior were modified.

Include:

- **Summary** — one or two sentences on the outcome.
- **Modified paths** — list touched files (new and updated).
- **Rationale** — why this approach was chosen over obvious alternatives.
- **Security note** — when relevant, state impact on SQLi, XSS, prompt
  injection, or SSRF (per `main/50-restrictions.md`); use "none observed"
  when applicable.

For review-only or question-only replies, explain findings instead of
listing changed files.

### 3. Verification Steps

Always include when code or tests were added or changed.

Include:

- **Commands run** — exact commands and whether they passed or failed.
- **Commands still required** — if the agent could not run them (missing PHP,
  DB, network, etc.), list what the developer should run locally or in CI.
- **Manual checks** — only when automated tests do not cover user-visible
  behavior.

Prefer concrete commands over generic advice, e.g.:

```bash
vendor/bin/phpunit tests/rest/RestProjectTest.php
```

## Example Shapes

### Implementation task (full format)

```markdown
## Summary
Added PATCH /projects/{id}/state with a dedicated command.

## Changes
- `core/commands/ProjectViewStateUpdateCommand.php` — new command
- `api/rest/restcore/projects_rest.php` — route and handler

## Rationale
Kept view_state updates separate from general project update to match REST
resource shape and limit regression risk.

## Security
No new user-controlled HTML output; view_state validated via existing API.

## Verification
- Ran: `vendor/bin/phpunit tests/rest/RestProjectTest.php` — pass
- CI: GitHub Actions PHPUnit matrix expected to cover this class
```

### Uncertain requirement (plan first)

```markdown
## Plan
1. Add dedicated command for view_state update (not extend ProjectUpdateCommand).
2. Expose PATCH /projects/{id}/state in REST.
3. Add success + negative REST tests.

**Open:** confirm field name is `view_state` only.

Awaiting confirmation before implementation.
```

## Anti-Patterns

- Implementing immediately when requirements are ambiguous without a plan or
  clarifying questions.
- Listing file paths without explaining why the change was made.
- Omitting verification steps after modifying code or tests.
- Long narrative with no scannable structure for multi-file changes.
- Claiming tests passed without having run them.

## Validation

A response satisfies this rule when:

- Implementation replies name modified paths and give brief rationale.
- Verification lists commands run and/or explicit follow-up commands.
- Uncertain tasks show a plan or questions before code changes.
- Reply length matches task complexity (brief for trivial tasks, structured
  for larger work).
