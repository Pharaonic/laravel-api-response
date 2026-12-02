## Upgrade Guide

### Upgrading to 8.0.2 from 8.0.x

No code changes are needed.

- `pharaonic/laravel-api-response` now requires `ramsey/uuid` ^4.2.2 directly, for the IDs of `AssignRequestId`. Laravel 8 applications already have it, so nothing changes in your `composer.lock`.
- Under Octane, log records now carry the request ID of the request that writes them. Before, the processor kept reading the request of the first request a worker served.

### Upgrading to 8.x from 7.x

Upgrade Laravel to 8 first, following [Laravel's upgrade guide](https://laravel.com/docs/8.x/upgrade), then require the package's 8.x line:

```bash title="Terminal" no-line-numbers
composer require pharaonic/laravel-api-response:^8.0
```

The API, the envelope and the messages are the same as 7.x. Two things differ:

- **Registering the renderer.** Replace the call in your handler's `render()` with `$this->renderable(new ExceptionRenderer);` in its `register()` method, as shown in [Exception Rendering](#exceptions).
- **SEO tags.** `withSEO()` needs pharaonic/laravel-seo 8.1 or later.

### Upgrading from 6.x

Follow the [7.x upgrade guide](https://pharaonic.dev/packages/laravel/api-response/7.x#upgrade-guide) first: from 7.x on, the renderer's messages come only from the package's `api-response::messages` lines, not from your JSON translation file. An application still on 6.0 also follows the [6.x upgrade guide](https://pharaonic.dev/packages/laravel/api-response/6.x#upgrade-guide) for the methods, classes and configuration keys 6.1 removed.
