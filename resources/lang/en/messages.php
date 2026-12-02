<?php

declare(strict_types=1);

// HTTP exceptions without a message keep Symfony's English status text;
// other languages translate it under 'status', by status code.
return [
    'unauthenticated' => 'Unauthenticated.',
    'forbidden' => 'This action is unauthorized.',
    'not_found' => 'Not Found.',
    'page_expired' => 'CSRF token mismatch.',
    'server_error' => 'Server Error.',
];
