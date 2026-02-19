<?php

return [
    'secret' => env('LICENSE_SECRET', 'hasemon'),

    'cipher' => 'aes-256-cbc',

    'iv_length' => 16,

    'storage' => [
        'table' => 'settings',
        'license_key_column' => 'license_key',
        'license_expires_at_column' => 'license_expires_at',
    ],

    'redirect_route' => 'license.expired',

    'json_error_message' => 'License has expired.',
];
