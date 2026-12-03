## Upgrade Guide

### Upgrading to 13.2.1 from 13.2.0

No code changes are needed.

- `pharaonic/laravel-api-response` now requires `ramsey/uuid` ^4.7 directly, for the IDs of `AssignRequestId`. Laravel 13 already requires it, so nothing changes in your `composer.lock`.
- A profile that already sends another field as `code` works again: it keeps that field, and its errors send no error code. 13.2.0 refused to build its responses.
- Under Octane, log records now carry the request ID of the request that writes them. Before, the processor kept reading the request of the first request a worker served.

### Upgrading to 13.2 from 13.1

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
- `code` is a field a [profile](#profiles) can rename. A profile that already sends another field as `code`, such as `'message' => 'code'`, keeps that field and sends no error code; from 13.2.1 it no longer fails with "sends two fields under the same name". To use `code()` with such a profile, rename the new field, for example `'code' => 'error_code'`.

### Upgrading to 13.1 from 13.0

No code changes are needed. `notify()` takes new optional arguments (`title`, `code`, `action`, `duration`, `position`), and a notification without them is unchanged.

### Upgrading to 13.x from 12.x

Upgrade Laravel to 13 first, following [Laravel's upgrade guide](https://laravel.com/docs/13.x/upgrade), then require the package's 13.x line:

```bash title="Terminal" no-line-numbers
composer require pharaonic/laravel-api-response:^13.0
```

The API, the output and the registration in `bootstrap/app.php` are the same as 12.x. Two things differ:

- **PHP.** 13.x runs on PHP 8.3, 8.4 and 8.5.
- **SEO tags.** `withSEO()` needs pharaonic/laravel-seo 13.1 or later.

### Upgrading from 11.x or Earlier

Follow the [12.x upgrade guide](https://pharaonic.dev/packages/laravel/api-response/12.x#upgrade-guide) first, then the steps above. It links the guides of the earlier lines, down to 6.0, whose methods, classes and configuration keys 6.1 removed.
