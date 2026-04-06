<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value is the name of your application, which will be used when the
    | framework needs to place the application's name in a notification or
    | other UI elements where an application name needs to be displayed.
    |
    */

    'name' => env('APP_NAME', 'FIA'),
	
	/*
	|--------------------------------------------------------------------------
	| Application Version
	|--------------------------------------------------------------------------
	|
	| This value is the version of your application. This value is used when
	| the framework needs to place the application's version in a notification
	| or any other location as required by the application or its packages.
	*/

	'version' => '1.2.4',

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | This value determines the "environment" your application is currently
    | running in. This may determine how you prefer to configure various
    | services the application utilizes. Set this in your ".env" file.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When your application is in debug mode, detailed error messages with
    | stack traces will be shown on every error that occurs within your
    | application. If disabled, a simple generic error page is shown.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | This URL is used by the console to properly generate URLs when using
    | the Artisan command line tool. You should set this to the root of
    | the application so that it's available within Artisan commands.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default timezone for your application, which
    | will be used by the PHP date and date-time functions. The timezone
    | is set to "UTC" by default as it is suitable for most use cases.
    |
    */

    'timezone' => env('APP_TIMEZONE', 'UTC'),

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    |
    | The application locale determines the default locale that will be used
    | by Laravel's translation / localization methods. This option can be
    | set to any locale for which you plan to have translation strings.
    |
    */

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | This key is utilized by Laravel's encryption services and should be set
    | to a random, 32 character string to ensure that all encrypted values
    | are secure. You should do this prior to deploying the application.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Maintenance Mode Driver
    |--------------------------------------------------------------------------
    |
    | These configuration options determine the driver used to determine and
    | manage Laravel's "maintenance mode" status. The "cache" driver will
    | allow maintenance mode to be controlled across multiple machines.
    |
    | Supported drivers: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],
	
	/*
	|--------------------------------------------------------------------------
    | Xero API Settings
    |--------------------------------------------------------------------------
	*/
	
	'xero_cid' => env('XERO_CID'),
    'xero_secret' => env('XERO_SECRET'),
    'xero_scopes' => env('XERO_SCOPES'),
	'xero_state' => env('XERO_STATE'),
	'xero_redirect' => env('XERO_REDIRECT'),	
	'xero_token_url' => env('XERO_TOKEN_URL'),
	'xero_api_url' => env('XERO_API_URL'),
	'xero_tenant_id' => env('XERO_TENANT_ID'),
    'xero_auth_url' => env('XERO_AUTH_URL'),
	
	/*
	|--------------------------------------------------------------------------
    | Google API Settings
    |--------------------------------------------------------------------------
	*/
	
	'gogl_cid' => env('GOGL_CID'),
    'gogl_secret' => env('GOGL_SECRET'),
    'gogl_scopes' => env('GOGL_SCOPES'),
	'gogl_state' => env('GOGL_STATE'),
    'gogl_redirect' => env('GOGL_REDIRECT'),
	'gogl_token_url' => env('GOGL_TOKEN_URL'),
    'gogl_auth_url' => env('GOGL_AUTH_URL'),   
	'gogl_data_sheet_id' => env('GOGL_DATA_SHEET_ID'),   

	'gogl_calendar_api_url' => env('GOGL_CALENDAR_API_URL'),
	'gogl_drive_api_url' => env('GOGL_DRIVE_API_URL'),
	'gogl_sheets_api_url' => env('GOGL_SHEETS_API_URL'),
	'gogl_root_folder_id' => env('GOGL_ROOT_FOLDER_ID'),

];
