# Практическая реализация (AI rules validation)

Документ фиксирует три практических задания из сессии проверки `ai-rules`: промпт, результат обработки и артефакты в репозитории.

---

## Задача 1. REST-контроллер обновления view_state проекта

### Промпт

```
create new controller for project state update (use ProjectAddCommand as a reference)
```

Уточнение:

```
1. view_state 2. dedicated command is ok. 3. yes 4. yes PATCH /project/{id}/state is ok.
```

### Результат обработки запроса

Реализован отдельный REST-маршрут и команда (не расширен общий `ProjectUpdateCommand`):

| Компонент | Путь |
|-----------|------|
| Команда | `core/commands/ProjectViewStateUpdateCommand.php` |
| Маршруты | `PATCH /api/rest/projects/{id}/state` (с `/` и без) |
| Handler | `rest_project_view_state_update()` в `api/rest/restcore/projects_rest.php` |

**Поведение:**

- Тело запроса: `{ "view_state": { "id": … } }` или `{ "view_state": { "name": "public" \| "private" } }`.
- Проверки: существование проекта, `manage_project_threshold`, обязательное поле `view_state`.
- Ответ `200` + JSON `{ "project": { … } }` (как у `rest_project_update`).
- Событие `EVENT_MANAGE_PROJECT_UPDATE` после успешного обновления.

**Пример запроса:**

```http
PATCH /api/rest/projects/5/state
Content-Type: application/json
Authorization: …

{
  "view_state": { "name": "private" }
}
```

**Пример ответа (фрагмент):**

```json
{
  "project": {
    "id": 5,
    "name": "PHPUnit Test Project 12345",
    "view_state": {
      "id": 50,
      "name": "private",
      "label": "private"
    }
  }
}
```

Ключевые фрагменты кода:

- Регистрация маршрута: `projects_rest.php` — `$g_app->patch( '/{id}/state', 'rest_project_view_state_update' );`
- Handler вызывает `new ProjectViewStateUpdateCommand( $t_data )->execute()` с `return_project => true`.
- `ProjectViewStateUpdateCommand::validate()` — парсинг `view_state` через `mci_get_project_view_state_id()`.
- `ProjectViewStateUpdateCommand::process()` — `project_update()` с текущими полями проекта и новым `view_state`.

---

## Задача 2. Тесты для нового контроллера

### Промпт

```
add tests for this controller
```

### Результат обработки запроса

В `tests/rest/RestProjectTest.php` добавлены три метода:

| Тест | Назначение |
|------|------------|
| `testUpdateProjectViewState` | Успешная смена `public` ↔ `private`, проверка `view_state` в теле ответа |
| `testUpdateProjectViewStateValidation` | Пустой payload → `400`; несуществующий id → `404` |
| `testUpdateProjectViewStateAnonymous` | Анонимный PATCH → `403`, view_state не меняется |

**Команда проверки (локально / CI):**

```bash
vendor/bin/phpunit --filter 'RestProjectTest::testUpdateProjectViewState'
vendor/bin/phpunit --filter 'RestProjectTest::testUpdateProjectViewStateValidation'
vendor/bin/phpunit --filter 'RestProjectTest::testUpdateProjectViewStateAnonymous'
# или весь класс:
vendor/bin/phpunit tests/rest/RestProjectTest.php
```

**Примечание среды:** при генерации документа в окружении агента `php` / `vendor/bin/phpunit` отсутствовали; тесты предназначены для запуска в стандартном CI MantisBT (PHP 8.1–8.5, БД `mysqli`/`pgsql`).

---

## Задача 3. Хелпер процента по статусу и проекту

### Промпт

```
add helper to get_percentage_by_status_and_project (use get_percentage_by_status as a reference)
```

### Результат обработки запроса

В `core/helper_api.php`:

1. Добавлена **`get_percentage_by_status_and_project( $p_project_id, $p_user_id = null )`** — та же SQL-логика, что была в `get_percentage_by_status()`, с явным проектом и пользователем.
2. **`get_percentage_by_status()`** делегирует в новый хелпер:

```php
return get_percentage_by_status_and_project(
    helper_get_current_project(),
    auth_get_current_user_id()
);
```

3. Для проверки приватных issue используется  
   `access_has_project_level( config_get( 'private_bug_threshold' ), $p_project_id, $p_user_id )`.
4. При нуле issue возвращается пустой массив (без деления на ноль).

**Сигнатура:**

```php
function get_percentage_by_status_and_project( $p_project_id, $p_user_id = null );
function get_percentage_by_status(); // wrapper, поведение для UI без изменений
```

---

## Сводка изменённых файлов

```
api/rest/restcore/projects_rest.php          — маршрут PATCH …/state, handler
core/commands/ProjectViewStateUpdateCommand.php — новая команда
core/helper_api.php                          — get_percentage_by_status_and_project
tests/rest/RestProjectTest.php               — 3 REST-теста view_state
```

**Итого:** 4 файла (1 новый), ~270 строк добавлено.

---

## Соответствие сценариям ai-rules

| Задача | Сценарий |
|--------|----------|
| 1 | `create-new-endpoint.md` + `add-new-command.md` |
| 2 | `create-test-for-new-controller.md` |
| 3 | `add-new-helper.md` |

Критерии готовности из сценариев: тонкий REST-handler, отдельная команда, негативные тесты, хелпер с делегированием и сохранением обратной совместимости `get_percentage_by_status()`.
