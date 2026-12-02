<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\ApiResponse\Support;

use Illuminate\Http\Request;

/**
 * Reads the request ID from its request attribute. The ID lives on the
 * request, so it never outlives it.
 *
 * @internal
 */
final class RequestIdExtractor
{
    public const ATTRIBUTE = 'pharaonic.api-response.request_id';

    public static function extract(Request $request): ?string
    {
        $id = $request->attributes->get(self::ATTRIBUTE);

        return is_string($id) ? $id : null;
    }
}
