# Scenario: Create New Endpoint (REST)

## Scope

Use this when adding a new public REST endpoint under `api/rest/restcore`.

## Primary Locations

- `api/rest/restcore/*_rest.php` (route group + handler function)
- `core/commands/*Command.php` (business logic via command pattern)
- Existing API helpers in `core/` and `api/soap/` bridge functions (`mci_*`, `mc_*`) where relevant

## Common Questions To Ask First

1. Which resource group should own this endpoint (`issues`, `projects`, `users`, etc.)?
2. Is this endpoint public REST, or should it be private under `/internal`?
3. Which HTTP method and status codes are expected (`200`, `201`, `204`, `400`, `404`, `412`)?
4. What is required in `query` vs `payload`?
5. Which command should execute the behavior, and does one already exist?
6. What access threshold must be enforced (global/project-level)?
7. Should ETag or conditional request handling be supported (`If-Match`, `If-None-Match`)?
8. Do we need response expansion/full object return or only ids?
9. Are file uploads/base64 payloads involved (`files_base64_to_temp`)?
10. What negative scenarios must be tested (missing fields, invalid ids, access denied)?

## Implementation Pattern

1. Register routes in the relevant group in `api/rest/restcore/*_rest.php` (keep both with and without trailing slash when existing style does).
2. Add handler function `rest_<resource>_<action>(Request, Response, args)`.
3. Build `$t_data` with `query`, `payload`, and/or `options`.
4. Instantiate and execute command: `new XxxCommand( $t_data )->execute()`.
5. Return explicit HTTP status and JSON body consistent with neighboring endpoints.
6. Reuse existing parsing and validation helpers instead of inline ad-hoc validation.

## Example prompt

> Add a REST endpoint `DELETE /api/rest/filters/{id}` that deletes a saved filter by id.
> Return `204 No Content` on success. Reuse existing filter deletion logic (`mci_filter_delete` or an
> equivalent command). Map SOAP/API faults to the same HTTP status codes as neighboring filter routes.
> Do not add a SOAP endpoint. Include negative cases in the test plan (missing id, non-existent filter,
> access denied).

## Readiness criteria

- [ ] Route is registered in the correct `api/rest/restcore/*_rest.php` group, with and without trailing slash if that group already uses both variants.
- [ ] Handler is named `rest_<resource>_<action>` and stays thin: builds `$t_data`, delegates to command or existing `mci_*`/`mc_*` API, returns explicit status + JSON (or empty body for `204`).
- [ ] Happy path returns the agreed status (`204`, `200`, or `201`) and response shape matches neighboring endpoints in the same resource group.
- [ ] Invalid id, missing required input, not-found, and forbidden cases return documented HTTP statuses (not generic `500` for client errors).
- [ ] No new SOAP surface was added; business rules live in `core/commands` or reused core APIs, not duplicated in the handler.
- [ ] At least one REST test (or an agreed manual check) covers success and one mandatory failure path.

## Guardrails

- Do not add new SOAP endpoints.
- Keep REST handlers thin; put validation/business logic into commands.
- Avoid direct DB queries in REST handlers unless this is already the established pattern for that area.
