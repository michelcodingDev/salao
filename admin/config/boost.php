<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Laravel Boost Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure the Laravel Boost MCP server integration.
    | For full documentation, see the Boost package documentation.
    |
    */

    'enabled' => true,

    'rules' => [

        'enabled' => true,

        'scoped_guidelines' => false,

    ],

    'guidelines' => [

        'exclude' => [],

    ],

    'skills' => [

        'exclude' => [],

    ],

    'executable_paths' => [

        'php' => null,

        'composer' => null,

        'npm' => null,

        'vendor_bin' => null,

        'current_directory' => null,

    ],

    'browser_logs_watcher' => false,

    'browser_logs_middleware_groups' => [

        0 => 'web',

    ],

    'browser_log_levels' => [

        0 => 'error',

        1 => 'warning',

        2 => 'info',

        3 => 'debug',

    ],

];