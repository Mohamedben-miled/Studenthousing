<?php

return [
    'name' => 'HomeyHub',
    'env' => getenv('APP_ENV') ?: 'development',
    'debug' => (bool) (getenv('APP_DEBUG') ?: true),
    'url' => getenv('APP_URL') ?: 'http://localhost',
    'timezone' => 'Africa/Cairo',
];
