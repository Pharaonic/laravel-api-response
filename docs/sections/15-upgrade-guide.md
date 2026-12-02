## Upgrade Guide

### Upgrading to 7.0.2 from 7.0.x

No code changes are needed. `pharaonic/laravel-api-response` now requires `ramsey/uuid` (^3.7 or ^4.0) directly, for the IDs of `AssignRequestId`. Laravel 7 applications already have it, so nothing changes in your `composer.lock`.

### Upgrading to 7.x from 6.x

Upgrade Laravel to 7 first, following [Laravel's upgrade guide](https://laravel.com/docs/7.x/upgrade), then require the package's 7.x line:

```bash title="Terminal" no-line-numbers
composer require pharaonic/laravel-api-response:^7.0
```

The API and the envelope are the same as 6.1 and 6.2. The renderer is still called from `render()` in your handler, as on 6.x. Two things differ:

- **Messages.** The renderer's messages come only from the package's `api-response::messages` lines, never from your JSON translation file. 6.2 read a JSON line such as `"Server Error."` first; on 7.x, move it to `resources/lang/vendor/api-response/{locale}/messages.php` after publishing the translations (`php artisan vendor:publish --tag=api-response-translations`). Laravel's own English messages, such as "Unauthenticated." and "The given data was invalid.", are translated through the same lines.
- **SEO tags.** `withSEO()` needs pharaonic/laravel-seo 7.1 or later.

### Upgrading from 6.0

6.1 replaced the 6.0 API, inside the 6.x line, with the one 7.x keeps. Follow the steps for every removed method, class and configuration key in the [6.x upgrade guide](https://pharaonic.dev/packages/laravel/api-response/6.x#upgrade-guide) before moving to 7.x.
