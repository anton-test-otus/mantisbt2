# Scenario: Add New Command

## Scope

Use this when introducing a new command in `core/commands`.

## Primary Locations

- `core/commands/Command.php` (base contract)
- `core/commands/*Command.php` (new concrete command)
- `api/rest/restcore/*_rest.php` or UI/action pages that call the command

## Observed Command Structure

- Class extends `Command`.
- Implements `validate()` and `process()`.
- Receives normalized data arrays:
  - `query`
  - `payload`
  - `options`
- Command is executed through `execute()` in base class (auth + defaults + validate + process).

## Common Questions For Command Generation

1. What is the exact command intent (single responsibility)?
2. What are required fields in `query`, `payload`, and `options`?
3. Which validation belongs in `validate()` vs transformation in `process()`?
4. Which permission checks are required (global/project threshold)?
5. Which existing APIs in `core/*_api.php` should be reused?
6. What error codes/messages should be thrown for invalid input?
7. Should command return an id, full object, list, or no-content signal?
8. Which side effects are required (events, notifications, logging, history)?
9. Which existing command is closest and should be used as implementation reference?
10. What negative tests are mandatory (bad ids, empty fields, forbidden access)?

## Example prompt

> Implement `UserTokenCreateCommand` in `core/commands` to create an API token for a user.
> Inputs: `query` with `user_id` (optional for “current user” flows), `payload` with token name/description
> as required by existing user-token APIs. Enforce the same access threshold as the web UI token page.
> Throw `ClientException` with existing error codes for invalid user id or insufficient access.
> Wire the command from `rest_user_create_token` and return the new token id in the REST response.

## Readiness criteria

- [ ] `core/commands/<Name>Command.php` extends `Command` and implements `validate()` + `process()` only (no business logic in REST/page callers).
- [ ] Required `query` / `payload` / `options` fields are parsed in `validate()` using existing helpers (`helper_parse_id`, etc.) where applicable.
- [ ] Permission checks match the closest existing command or page flow (global vs project threshold documented in the PR or commit message).
- [ ] `ClientException` is used for client-visible failures; unexpected failures are not swallowed.
- [ ] `process()` returns a structured array (id, object, or empty) consistent with callers; side effects (events, history, notifications) match neighboring commands.
- [ ] At least one caller is wired (REST handler, action page, or internal flow) and uses `new XxxCommand( $t_data )->execute()`.
- [ ] Negative paths are identified: bad ids, empty required fields, forbidden user — with tests or an explicit test follow-up ticket.

## Command Authoring Checklist

1. Create `core/commands/<Name>Command.php` extending `Command`.
2. In `validate()`, parse and validate all inputs, resolve defaults, and enforce permissions.
3. In `process()`, execute only the core action and return structured result array.
4. Throw `ClientException` for client-visible invalid input/authorization errors.
5. Trigger needed events/hooks consistently with neighboring commands.
6. Wire the command into caller(s) (REST handler, page action, other internal flow).
