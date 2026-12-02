## Upgrade Guide

### Upgrading to 9.0.2 from 9.0.x

No code changes are needed.

- `pharaonic/laravel-api-response` now requires `ramsey/uuid` ^4.2.2 directly, for the IDs of `AssignRequestId`. Laravel 9 already requires it, so nothing changes in your `composer.lock`.
- Under Octane, log records now carry the request ID of the request that writes them. Before, the processor kept reading the request of the first request a worker served.

### Upgrading to 9.x from 8.x

Upgrade Laravel to 9.33 or later first, following [Laravel's upgrade guide](https://laravel.com/docs/9.x/upgrade), then require the package's 9.x line:

```bash title="Terminal" no-line-numbers
composer require pharaonic/laravel-api-response:^9.0
```

The API, the envelope and the renderer registration are the same as 8.x. Three things differ:

- **Validation messages.** A validation error's `message` is its first error, as Laravel 9 sets it, instead of "The given data was invalid.". The `errors` field is unchanged.
- **Published translations.** `vendor:publish --tag=api-response-translations` writes to `vendor/api-response` under the application's `lang_path()`: `lang/` in a new Laravel 9 application, `resources/lang/` while that directory is still there. Files published on 8.x keep working; move them with your other language files if you move to `lang/`.
- **SEO tags.** `withSEO()` needs pharaonic/laravel-seo 9.1 or later.

### Upgrading from 7.x or 6.x

Follow the [8.x upgrade guide](https://pharaonic.dev/packages/laravel/api-response/8.x#upgrade-guide) first, then the steps above. An application on 6.x also follows the [7.x upgrade guide](https://pharaonic.dev/packages/laravel/api-response/7.x#upgrade-guide), and one still on 6.0 the [6.x upgrade guide](https://pharaonic.dev/packages/laravel/api-response/6.x#upgrade-guide) for the methods, classes and configuration keys 6.1 removed.
