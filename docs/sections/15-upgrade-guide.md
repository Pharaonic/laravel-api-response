## Upgrade Guide

### Upgrading to 6.2 from 6.1

No code changes are needed.

- The package ships English and Arabic messages again, under the `api-response` namespace. An application with the `ar` locale now gets Arabic for "Server Error.", "Not Found.", "CSRF token mismatch." and the status texts of HTTP exceptions without a message, unless its JSON translation file already translates them: your JSON lines still win. To change a package line, publish the translations with `php artisan vendor:publish --tag=api-response-translations` and edit `resources/lang/vendor/api-response/{locale}/messages.php`.
- `pharaonic/laravel-api-response` now requires `ramsey/uuid` ^3.7 directly. Laravel 6 applications already have it, so nothing changes in your `composer.lock`.

### Upgrading to 6.1 from 6.0

6.1 replaced the 6.0 API with a smaller one. 6.0.0 was available for about a day, and the maintainer accepted this break inside the 6.x line on 2026-12-02. The steps below cover every removal.

#### Starting a Response

| 6.0 | 6.1 |
| --- | --- |
| `Response::created($data)` | `Response::success($data)->status(201)` |
| `Response::accepted($data)` | `Response::success($data)->status(202)` |
| `Response::noContent()` | `Response::success()->status(204)` |
| `Response::unauthorized($message)` | `Response::error($message ?? 'Unauthenticated.', 401)` |
| `Response::forbidden($message)` | `Response::error($message ?? 'This action is unauthorized.', 403)` |
| `Response::notFound($message)` | `Response::error($message ?? 'Not Found.', 404)` |
| `Response::validationError($errors, $message)` | `Response::error($message ?? 'The given data was invalid.', 422)->errors($errors)` |

#### Fluent Methods

| 6.0 | 6.1 |
| --- | --- |
| `->data($data)` | Pass the data to `Response::success($data)`. |
| `->code($code)` | Removed with the `code` field. Put a code in `meta()` if your clients need one. |
| `->header($name, $value)`, `->withHeaders($headers)` | `->response()->header($name, $value)` or `->withHeaders($headers)` on the built response. |
| `->withoutRequestId()` | A profile whose `requestIdInBody()` returns `false`. |
| `->withoutPagination()` | Pass `$paginator->items()` instead of the paginator. |
| `->when()`, `->unless()`, `->transform()` | Plain `if` statements around the builder. |
| `Response::macro()`, `Response::flushMacros()` | Removed; `Response` is final. Wrap it in your own class if you need shortcuts. |
| `->notify($message, $type, $title, $duration, $data)` | `->notify($message, $type)`, with `success`, `info`, `warning` or `error`. |

#### Envelope

- The `code` field is gone. `message`, `data` (success) or `errors` (error) and `meta` are always sent, `meta` as `null` while empty.
- `meta.pagination` is flat: `type`, then the paginator's own fields, then `links`. See [Pagination](#pagination).
- JSON uses Laravel's default `JsonResponse` encoding; `json_options` is gone.
- A success refuses 3xx statuses, and 205 has no body, like 204.

#### Profiles

- Extend `Pharaonic\Laravel\ApiResponse\Profile` instead of `Profiles\Profile`.
- `fields()` returns only the fields you rename. `requestIdInBody()` replaces `includesRequestId()` and `request_id.include_in_body`.
- `body()`, `pagination()`, `notification()`, `headers()` and `paginates()` are removed; there is no replacement for reshaping the body.
- The `UseResponseProfile` middleware and `content_negotiation` are removed: call `profile($name)` on the response, or set `default_profile`.

#### Exceptions

- `Contracts\ExceptionMapper` and `exceptions.mappers` are removed. Handle those exceptions in your handler before calling the renderer, or give them a `render()` method that returns a `Response`.
- `errorCode()` and `localizedMessage()` on exceptions are no longer read.
- With `app.debug` on, an unexpected exception is left to Laravel's debug page instead of `meta.debug`.

#### Pagination

- `Contracts\PaginationAdapter` and `pagination.adapters` are removed; Laravel's three paginators are built in.
- `pagination.enabled` is removed. `pagination.query_string.enabled` is now `pagination.query_string`, and `pagination.query_string.except` is now `pagination.sensitive_query`.

#### Configuration

Republish the configuration (`php artisan vendor:publish --tag=api-response-config --force`) and copy your values back. Removed keys: `json_options`, `envelope.fields`, `pagination.enabled`, `pagination.adapters`, `notifications`, `seo.missing_driver` (`withSEO()` without pharaonic/laravel-seo always throws), `request_id.generator` (always a UUID), `request_id.max_length` (always 128), `request_id.include_in_body`, `exceptions.mappers` and `content_negotiation`.
