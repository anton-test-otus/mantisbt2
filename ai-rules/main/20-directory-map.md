# Main Directories And Purpose (Skeleton)

## Purpose

This map helps developers and AI agents understand where changes belong.

## Core Application Areas

- `core/` - Main backend business logic, APIs, utilities, and shared internals.
- `config/` - Configuration files and setup-related assets.
- `api/` - Public API entry points and API-related integration surface.
- `plugins/` - Optional extensions and plugin modules.
- `lang/` - Localization resources and language strings.
- `js/` - Frontend JavaScript assets.
- `css/` - Frontend stylesheet assets.
- `images/` - UI image assets.
- `fonts/` - Font resources used by UI.

## Quality And Tooling

- `tests/` - Automated test suites (core, REST, SOAP, and helpers).
- `scripts/` - Operational and maintenance scripts.
- `build/` - Build-time or packaging-related resources.
- `vendor/` - Third-party dependencies (treat as external unless instructed).

## Docs And Reference

- `doc/` - Project documentation.
- `docbook/` - Documentation source material and publishing artifacts.

## Conventions For Placement

- Put business logic in `core/` and call it from entry-point scripts.
- Keep integration-facing behavior in `api/` or plugin extension points.
- Place reusable test helpers under `tests/core/`.
- Avoid adding new root-level scripts when a domain folder exists.

## Decisions (resolved)

### Root-level PHP entry points

- **Actively maintained UI flows:** root `*_page.php`, `bug_*.php`, `manage_*.php`, `account_*.php`, and similar scripts that render pages or handle form posts. Prefer extending via `core/commands` and existing `core/*_api.php` rather than duplicating business logic in the script.
- **Integration / API:** new work goes to `api/rest/restcore` and `core/commands`; avoid new root scripts when a domain folder exists.
- **Legacy but frozen for expansion:** `api/soap/` — maintain for compatibility, do not add endpoints.
- **Operational / setup:** `admin/install.php`, `admin/schema.php`, upgrade paths — change only for install/upgrade tasks.

### Read-only for routine feature work

| Path | Rationale |
|------|-----------|
| `vendor/` | Composer dependencies |
| `library/` | Bundled third-party code |
| `docbook/` | Generated or publish-oriented docs (CI ignores on push) |
| `build/` | Packaging artifacts unless doing a release task |
| Third-party assets inside `plugins/*` that are not the plugin’s own source | Upstream copies |

Routine features belong in `core/`, `api/rest/`, `tests/`, and touched UI entry scripts — not in the paths above.
