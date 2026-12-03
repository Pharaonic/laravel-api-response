## Upgrade Guide

### Upgrading to 11.2.1 from 11.2.0

No code changes are needed.

- `pharaonic/laravel-api-response` now requires `ramsey/uuid` ^4.7 directly, for the IDs of `AssignRequestId`. Laravel 11 already requires it, so nothing changes in your `composer.lock`.
- A profile that already sends another field as `code` works again: it keeps that field, and its errors send no error code. 11.2.0 refused to build its responses.
- Under Octane, log records now carry the request ID of the request that writes them. Before, the processor kept reading the request of the first request a worker served.

### Upgrading to 11.2 from 11.1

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
- `code` is a field a [profile](#profiles) can rename. A profile that already sends another field as `code`, such as `'message' => 'code'`, keeps that field and sends no error code; from 11.2.1 it no longer fails with "sends two fields under the same name". To use `code()` with such a profile, rename the new field, for example `'code' => 'error_code'`.

### Upgrading to 11.1 from 11.0

No code changes are needed. `notify()` takes new optional arguments (`title`, `code`, `action`, `duration`, `position`), and a notification without them is unchanged.

### Upgrading to 11.x from 10.x

Upgrade Laravel to 11 first, following [Laravel's upgrade guide](https://laravel.com/docs/11.x/upgrade), then require the package's 11.x line:

```bash title="Terminal" no-line-numbers
composer require pharaonic/laravel-api-response:^11.0
```

The API and the output are the same as 10.x. What differs is where you register things, if your application uses Laravel 11's `bootstrap/app.php` structure:

- **Registering the renderer.** Move `$this->renderable(new ExceptionRenderer);` from your handler to `$exceptions->render(new ExceptionRenderer);` in `withExceptions()`, as shown in [Exception Rendering](#exceptions).
- **Registering the middleware.** Move `AssignRequestId` from the `api` group of `app/Http/Kernel.php` to `$middleware->api(prepend: [AssignRequestId::class]);` in `withMiddleware()`, as shown in [Request IDs](#request-ids).
- **SEO tags.** `withSEO()` needs pharaonic/laravel-seo 11.1 or later.

An application upgraded from Laravel 10 that keeps its `app/Exceptions/Handler.php` and `app/Http/Kernel.php` can leave the registrations where they are.

### Upgrading from 9.x or Earlier

Follow the [10.x upgrade guide](https://pharaonic.dev/packages/laravel/api-response/10.x#upgrade-guide) first, then the steps above. It covers the grouped `meta.pagination` of 10.x and links the guides of the earlier lines, down to 6.0, whose methods, classes and configuration keys 6.1 removed.
