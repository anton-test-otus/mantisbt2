# Scenario: Create Test For New Controller

## Scope

Use this when adding tests for a newly introduced controller/endpoint handler.

## Primary Locations

- `tests/` (select suite closest to controller stack)
- Controller route/handler file (for behavior contract)
- Command/helper code invoked by the controller (for expected side effects)

## Common Questions To Ask First

1. What exact controller behavior is the contract (status, payload shape, side effects)?
2. Which test suite should host this test (REST/API/integration/unit)?
3. What auth/permission level is required for this endpoint?
4. What are required query/path/body fields, and which are optional?
5. Which response codes must be validated for happy path and failures?
6. Do conditional request semantics apply (`If-Match`, `If-None-Match`, ETag)?
7. Are there boundary constraints (empty payload, invalid id, overlong text, bad enum)?
8. Are files/attachments involved (base64 payload conversion)?
9. Which events/notifications/DB-visible side effects should be asserted?
10. What fixtures are required to keep test deterministic and isolated?

## Test Authoring Checklist

1. Start with one happy-path test proving the intended behavior.
2. Add mandatory negative cases: invalid input, unauthorized access, missing required fields.
3. Assert HTTP status, response structure, and key field values (not only status).
4. Validate security-sensitive behaviors (access checks, private data leakage prevention).
5. Keep setup explicit and deterministic; avoid hidden coupling with unrelated fixtures.
6. Add regression tests for tricky edge cases discovered during implementation.

## Example prompt

> Add REST tests for `DELETE /api/rest/filters/{id}` in `tests/rest`, following `RestFiltersTest` style.
> Cover: successful delete returns `204`; delete of non-existent filter returns `404`; unauthenticated
> request returns `401` or `403` per existing REST base behavior. Assert response body on errors, not only
> status code. Clean up created filters in `tearDown()`.

## Readiness criteria

- [ ] Test class lives in the correct suite (`tests/rest` for REST handlers) and extends the established base (`RestBase` or documented equivalent).
- [ ] Happy-path test asserts HTTP status, and key JSON fields or empty body when contract requires it.
- [ ] At least two negative tests: invalid/missing input and authorization or not-found (whichever applies to the endpoint).
- [ ] Fixtures are explicit; created data is removed in `tearDown()` or isolated so tests do not depend on execution order.
- [ ] No assertion-only-on-status-code for error responses when the API returns a fault message or error object.
- [ ] Test run instructions are clear (`vendor/bin/phpunit --filter <Class>` or suite name) and the new tests pass locally or in CI.

## Guardrails

- Do not stop at positive-only tests.
- Keep tests close to observable controller behavior; avoid over-mocking core logic.
- If expected behavior is unclear, ask for acceptance criteria before writing large test sets.
