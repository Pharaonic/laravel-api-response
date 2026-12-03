## Upgrade Guide

### Upgrading to 10.2.1 from 10.2.0

No code changes are needed.

- `pharaonic/laravel-api-response` now requires `ramsey/uuid` ^4.7 directly, for the IDs of `AssignRequestId`. Laravel 10 already requires it, so nothing changes in your `composer.lock`.
- A profile that already sends another field as `code` works again: it keeps that field, and its errors send no error code. 10.2.0 refused to build its responses.
- Under Octane, log records now carry the request ID of the request that writes them. Before, the processor kept reading the request of the first request a worker served.

### Upgrading to 10.2 from 10.1

Every error now sends `code` after `message`, `null` until you call `code()`:

```json title="Response" no-copy
{
  "success": false,
  "message": "Post not found.",
  "code": null,
  "errors": null,
  "meta": null
}
```

- A client that checks the exact keys of an error must accept `code`.
- `code` is a field a [profile](#profiles) can rename. A profile that already sends another field as `code`, such as `'message' => 'code'`, keeps that field and sends no error code; from 10.2.1 it no longer fails with "sends two fields under the same name". To use `code()` with such a profile, rename the new field, for example `'code' => 'error_code'`.

### Upgrading to 10.1 from 10.0

No code changes are needed. `notify()` takes new optional arguments (`title`, `code`, `action`, `duration`, `position`), and a notification without them is unchanged.

### Upgrading to 10.x from 9.x

Upgrade Laravel to 10 first, following [Laravel's upgrade guide](https://laravel.com/docs/10.x/upgrade), then require the package's 10.x line:

```bash title="Terminal" no-line-numbers
composer require pharaonic/laravel-api-response:^10.0
```

The renderer registration and the methods of 9.x stay the same. Three things differ:

- **Grouped pagination.** `meta.pagination` groups its keys. Update clients that read it:

| 9.x | 10.x |
| --- | --- |
| `current_page` | `pages.current` |
| `last_page` | `pages.last` |
| `per_page` | `pages.per_page` |
| `has_more_pages` | `pages.has_more` |
| `total`, `from`, `to` | `items.total`, `items.from`, `items.to` |
| `next_cursor`, `prev_cursor` | `cursors.next`, `cursors.prev` (plus `cursors.current`) |

`type` and `links` keep their names. See [Pagination](#pagination) for each paginator's shape.

- **Validation messages.** A validation error's `message` follows Laravel 10's wording, such as "The email field must be a valid email address.".
- **SEO tags.** `withSEO()` needs pharaonic/laravel-seo 10.1 or later.

### Upgrading from 8.x or Earlier

Follow the [9.x upgrade guide](https://pharaonic.dev/packages/laravel/api-response/9.x#upgrade-guide) first, then the steps above. It links the guides of the earlier lines, down to 6.0, whose methods, classes and configuration keys 6.1 removed.
