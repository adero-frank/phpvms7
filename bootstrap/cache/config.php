<?php return array (
  'concurrency' => 
  array (
    'default' => 'process',
  ),
  'cors' => 
  array (
    'paths' => 
    array (
      0 => 'api/*',
      1 => 'sanctum/csrf-cookie',
    ),
    'allowed_methods' => 
    array (
      0 => '*',
    ),
    'allowed_origins' => 
    array (
      0 => '*',
    ),
    'allowed_origins_patterns' => 
    array (
    ),
    'allowed_headers' => 
    array (
      0 => '*',
    ),
    'exposed_headers' => 
    array (
    ),
    'max_age' => 0,
    'supports_credentials' => false,
  ),
  'hashing' => 
  array (
    'driver' => 'bcrypt',
    'bcrypt' => 
    array (
      'rounds' => 12,
      'verify' => true,
      'limit' => NULL,
    ),
    'argon' => 
    array (
      'memory' => 65536,
      'threads' => 1,
      'time' => 4,
      'verify' => true,
    ),
    'rehash_on_login' => true,
  ),
  'activitylog' => 
  array (
    'enabled' => true,
    'delete_records_older_than_days' => 60,
    'default_log_name' => 'default',
    'default_auth_driver' => NULL,
    'subject_returns_soft_deleted_models' => false,
    'activity_model' => 'Spatie\\Activitylog\\Models\\Activity',
    'table_name' => 'activity_log',
    'database_connection' => NULL,
  ),
  'app' => 
  array (
    'name' => 'Air Jamaica Virtual',
    'env' => 'development',
    'debug' => true,
    'url' => 'https://localhost',
    'frontend_url' => 'http://localhost:3000',
    'asset_url' => NULL,
    'timezone' => 'UTC',
    'locale' => 'en',
    'fallback_locale' => 'en',
    'faker_locale' => 'en_US',
    'cipher' => 'AES-256-CBC',
    'key' => 'base64:i75wkUzobRpd/XmT0u0bLuNVHBwHKCAI6aj1E64p0h0=',
    'previous_keys' => 
    array (
    ),
    'maintenance' => 
    array (
      'driver' => 'file',
      'store' => 'database',
    ),
    'providers' => 
    array (
      0 => 'Illuminate\\Auth\\AuthServiceProvider',
      1 => 'Illuminate\\Broadcasting\\BroadcastServiceProvider',
      2 => 'Illuminate\\Bus\\BusServiceProvider',
      3 => 'Illuminate\\Cache\\CacheServiceProvider',
      4 => 'Illuminate\\Foundation\\Providers\\ConsoleSupportServiceProvider',
      5 => 'Illuminate\\Concurrency\\ConcurrencyServiceProvider',
      6 => 'Illuminate\\Cookie\\CookieServiceProvider',
      7 => 'Illuminate\\Database\\DatabaseServiceProvider',
      8 => 'Illuminate\\Encryption\\EncryptionServiceProvider',
      9 => 'Illuminate\\Filesystem\\FilesystemServiceProvider',
      10 => 'Illuminate\\Foundation\\Providers\\FoundationServiceProvider',
      11 => 'Illuminate\\Hashing\\HashServiceProvider',
      12 => 'Illuminate\\Mail\\MailServiceProvider',
      13 => 'Illuminate\\Notifications\\NotificationServiceProvider',
      14 => 'Illuminate\\Pagination\\PaginationServiceProvider',
      15 => 'Illuminate\\Auth\\Passwords\\PasswordResetServiceProvider',
      16 => 'Illuminate\\Pipeline\\PipelineServiceProvider',
      17 => 'Illuminate\\Queue\\QueueServiceProvider',
      18 => 'Illuminate\\Redis\\RedisServiceProvider',
      19 => 'Illuminate\\Session\\SessionServiceProvider',
      20 => 'Illuminate\\Translation\\TranslationServiceProvider',
      21 => 'Illuminate\\Validation\\ValidationServiceProvider',
      22 => 'Illuminate\\View\\ViewServiceProvider',
      23 => 'Laracasts\\Flash\\FlashServiceProvider',
      24 => 'Prettus\\Repository\\Providers\\RepositoryServiceProvider',
      25 => 'Igaster\\LaravelTheme\\themeServiceProvider',
      26 => 'Nwidart\\Modules\\LaravelModulesServiceProvider',
      27 => 'SocialiteProviders\\Manager\\ServiceProvider',
      28 => 'App\\Providers\\AppServiceProvider',
      29 => 'App\\Providers\\AuthServiceProvider',
      30 => 'App\\Providers\\BindServiceProviders',
      31 => 'App\\Providers\\BroadcastServiceProvider',
      32 => 'App\\Providers\\ViewComposerServiceProvider',
      33 => 'App\\Providers\\CronServiceProvider',
      34 => 'App\\Providers\\DirectiveServiceProvider',
      35 => 'App\\Providers\\EventServiceProvider',
      36 => 'App\\Providers\\MeasurementsProvider',
      37 => 'App\\Providers\\ObserverServiceProviders',
      38 => 'App\\Providers\\ModulesServiceProvider',
      39 => 'App\\Providers\\Filament\\AdminPanelProvider',
      40 => 'App\\Providers\\Filament\\SystemPanelProvider',
      41 => 'App\\Providers\\RouteServiceProvider',
    ),
    'aliases' => 
    array (
      'App' => 'Illuminate\\Support\\Facades\\App',
      'Arr' => 'Illuminate\\Support\\Arr',
      'Artisan' => 'Illuminate\\Support\\Facades\\Artisan',
      'Auth' => 'Illuminate\\Support\\Facades\\Auth',
      'Benchmark' => 'Illuminate\\Support\\Benchmark',
      'Blade' => 'Illuminate\\Support\\Facades\\Blade',
      'Broadcast' => 'Illuminate\\Support\\Facades\\Broadcast',
      'Bus' => 'Illuminate\\Support\\Facades\\Bus',
      'Cache' => 'Illuminate\\Support\\Facades\\Cache',
      'Concurrency' => 'Illuminate\\Support\\Facades\\Concurrency',
      'Config' => 'Illuminate\\Support\\Facades\\Config',
      'Context' => 'Illuminate\\Support\\Facades\\Context',
      'Cookie' => 'Illuminate\\Support\\Facades\\Cookie',
      'Crypt' => 'Illuminate\\Support\\Facades\\Crypt',
      'Date' => 'Illuminate\\Support\\Facades\\Date',
      'DB' => 'Illuminate\\Support\\Facades\\DB',
      'Eloquent' => 'Illuminate\\Database\\Eloquent\\Model',
      'Event' => 'Illuminate\\Support\\Facades\\Event',
      'File' => 'Illuminate\\Support\\Facades\\File',
      'Gate' => 'Illuminate\\Support\\Facades\\Gate',
      'Hash' => 'Illuminate\\Support\\Facades\\Hash',
      'Http' => 'Illuminate\\Support\\Facades\\Http',
      'Js' => 'Illuminate\\Support\\Js',
      'Lang' => 'Illuminate\\Support\\Facades\\Lang',
      'Log' => 'Illuminate\\Support\\Facades\\Log',
      'Mail' => 'Illuminate\\Support\\Facades\\Mail',
      'Notification' => 'Illuminate\\Support\\Facades\\Notification',
      'Number' => 'Illuminate\\Support\\Number',
      'Password' => 'Illuminate\\Support\\Facades\\Password',
      'Process' => 'Illuminate\\Support\\Facades\\Process',
      'Queue' => 'Illuminate\\Support\\Facades\\Queue',
      'RateLimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
      'Redirect' => 'Illuminate\\Support\\Facades\\Redirect',
      'Request' => 'Illuminate\\Support\\Facades\\Request',
      'Response' => 'Illuminate\\Support\\Facades\\Response',
      'Route' => 'Illuminate\\Support\\Facades\\Route',
      'Schedule' => 'Illuminate\\Support\\Facades\\Schedule',
      'Schema' => 'Illuminate\\Support\\Facades\\Schema',
      'Session' => 'Illuminate\\Support\\Facades\\Session',
      'Storage' => 'Illuminate\\Support\\Facades\\Storage',
      'Str' => 'Illuminate\\Support\\Str',
      'Uri' => 'Illuminate\\Support\\Uri',
      'URL' => 'Illuminate\\Support\\Facades\\URL',
      'Validator' => 'Illuminate\\Support\\Facades\\Validator',
      'View' => 'Illuminate\\Support\\Facades\\View',
      'Vite' => 'Illuminate\\Support\\Facades\\Vite',
      'Carbon' => 'Carbon\\Carbon',
      'Flash' => 'Laracasts\\Flash\\Flash',
      'Theme' => 'Igaster\\LaravelTheme\\Facades\\Theme',
      'Yaml' => 'Symfony\\Component\\Yaml\\Yaml',
      'ActiveState' => 'App\\Models\\Enums\\ActiveState',
      'UserState' => 'App\\Models\\Enums\\UserState',
      'PirepSource' => 'App\\Models\\Enums\\PirepSource',
      'PirepState' => 'App\\Models\\Enums\\PirepState',
      'PirepStatus' => 'App\\Models\\Enums\\PirepStatus',
    ),
    'version' => '8.0.0',
    'debug_toolbar' => false,
  ),
  'auth' => 
  array (
    'defaults' => 
    array (
      'guard' => 'web',
      'passwords' => 'users',
    ),
    'guards' => 
    array (
      'web' => 
      array (
        'driver' => 'session',
        'provider' => 'users',
      ),
      'api' => 
      array (
        'driver' => 'token',
        'provider' => 'users',
      ),
    ),
    'providers' => 
    array (
      'users' => 
      array (
        'driver' => 'eloquent',
        'model' => 'App\\Models\\User',
        'table' => 'users',
      ),
    ),
    'passwords' => 
    array (
      'users' => 
      array (
        'provider' => 'users',
        'table' => 'password_resets',
        'expire' => 60,
      ),
    ),
    'password_timeout' => 10800,
  ),
  'backup' => 
  array (
    'backup' => 
    array (
      'name' => 'Air Jamaica Virtual',
      'enabled' => false,
      'source' => 
      array (
        'files' => 
        array (
          'include' => 
          array (
            0 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7',
          ),
          'exclude' => 
          array (
            0 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\vendor',
            1 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\node_modules',
          ),
          'follow_links' => true,
          'ignore_unreadable_directories' => false,
          'relative_path' => NULL,
        ),
        'databases' => 
        array (
          0 => 'mysql',
        ),
      ),
      'database_dump_filename_base' => 'database',
      'database_dump_compressor' => 'Spatie\\DbDumper\\Compressors\\GzipCompressor',
      'database_dump_file_timestamp_format' => NULL,
      'database_dump_file_extension' => 'gzip',
      'destination' => 
      array (
        'compression_method' => -1,
        'compression_level' => 9,
        'filename_prefix' => '',
        'disks' => 
        array (
          0 => 'local',
        ),
      ),
      'temporary_directory' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\app/backup-temp',
      'password' => NULL,
      'encryption' => 'default',
      'tries' => 1,
      'retry_delay' => 0,
    ),
    'notifications' => 
    array (
      'notifications' => 
      array (
        'Spatie\\Backup\\Notifications\\Notifications\\BackupHasFailedNotification' => 
        array (
          0 => 'mail',
        ),
        'Spatie\\Backup\\Notifications\\Notifications\\UnhealthyBackupWasFoundNotification' => 
        array (
          0 => 'mail',
        ),
        'Spatie\\Backup\\Notifications\\Notifications\\CleanupHasFailedNotification' => 
        array (
          0 => 'mail',
        ),
        'Spatie\\Backup\\Notifications\\Notifications\\BackupWasSuccessfulNotification' => 
        array (
          0 => '',
        ),
        'Spatie\\Backup\\Notifications\\Notifications\\HealthyBackupWasFoundNotification' => 
        array (
          0 => '',
        ),
        'Spatie\\Backup\\Notifications\\Notifications\\CleanupWasSuccessfulNotification' => 
        array (
          0 => '',
        ),
      ),
      'notifiable' => 'Spatie\\Backup\\Notifications\\Notifiable',
      'mail' => 
      array (
        'to' => 'your@example.com',
        'from' => 
        array (
          'address' => 'noreply@airjamaicavirtual.com',
          'name' => 'Air Jamaica Virtual Airlines',
        ),
      ),
      'slack' => 
      array (
        'webhook_url' => '',
        'channel' => NULL,
        'username' => NULL,
        'icon' => NULL,
      ),
      'discord' => 
      array (
        'webhook_url' => '',
        'username' => 'phpVMS Backup',
        'avatar_url' => 'https://localhost/assets/img/logo.png',
      ),
    ),
    'monitor_backups' => 
    array (
      0 => 
      array (
        'name' => 'Air Jamaica Virtual',
        'disks' => 
        array (
          0 => 'local',
        ),
        'health_checks' => 
        array (
          'Spatie\\Backup\\Tasks\\Monitor\\HealthChecks\\MaximumAgeInDays' => 1,
          'Spatie\\Backup\\Tasks\\Monitor\\HealthChecks\\MaximumStorageInMegabytes' => 5000,
        ),
      ),
    ),
    'cleanup' => 
    array (
      'strategy' => 'Spatie\\Backup\\Tasks\\Cleanup\\Strategies\\DefaultStrategy',
      'default_strategy' => 
      array (
        'keep_all_backups_for_days' => 7,
        'keep_daily_backups_for_days' => 0,
        'keep_weekly_backups_for_weeks' => 0,
        'keep_monthly_backups_for_months' => 0,
        'keep_yearly_backups_for_years' => 0,
        'delete_oldest_backups_when_using_more_megabytes_than' => 5000,
      ),
      'tries' => 1,
      'retry_delay' => 0,
    ),
  ),
  'broadcasting' => 
  array (
    'default' => 'null',
    'connections' => 
    array (
      'reverb' => 
      array (
        'driver' => 'reverb',
        'key' => NULL,
        'secret' => NULL,
        'app_id' => NULL,
        'options' => 
        array (
          'host' => NULL,
          'port' => 443,
          'scheme' => 'https',
          'useTLS' => true,
        ),
        'client_options' => 
        array (
        ),
      ),
      'pusher' => 
      array (
        'driver' => 'pusher',
        'key' => NULL,
        'secret' => NULL,
        'app_id' => NULL,
        'options' => 
        array (
        ),
      ),
      'ably' => 
      array (
        'driver' => 'ably',
        'key' => NULL,
      ),
      'log' => 
      array (
        'driver' => 'log',
      ),
      'null' => 
      array (
        'driver' => 'null',
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
      ),
    ),
  ),
  'cache' => 
  array (
    'default' => 'file',
    'stores' => 
    array (
      'array' => 
      array (
        'driver' => 'array',
      ),
      'session' => 
      array (
        'driver' => 'session',
        'key' => '_cache',
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'cache',
        'connection' => NULL,
      ),
      'file' => 
      array (
        'driver' => 'file',
        'path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\framework/cache',
      ),
      'memcached' => 
      array (
        'driver' => 'memcached',
        'persistent_id' => NULL,
        'sasl' => 
        array (
          0 => NULL,
          1 => NULL,
        ),
        'options' => 
        array (
        ),
        'servers' => 
        array (
          0 => 
          array (
            'host' => '127.0.0.1',
            'port' => 11211,
            'weight' => 100,
          ),
        ),
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
      ),
      'dynamodb' => 
      array (
        'driver' => 'dynamodb',
        'key' => NULL,
        'secret' => NULL,
        'region' => 'us-east-1',
        'table' => 'cache',
        'endpoint' => NULL,
      ),
      'octane' => 
      array (
        'driver' => 'octane',
      ),
      'apc' => 
      array (
        'driver' => 'apc',
      ),
      'opcache' => 
      array (
        'driver' => 'opcache',
      ),
    ),
    'prefix' => '',
    'keys' => 
    array (
      'AIRPORT_VACENTRAL_LOOKUP' => 
      array (
        'key' => 'airports.lookup:',
        'time' => 1800,
      ),
      'METAR_WEATHER_LOOKUP' => 
      array (
        'key' => 'airports.weather.metar.',
        'time' => 3600,
      ),
      'RANKS_PILOT_LIST' => 
      array (
        'key' => 'ranks.pilot_list',
        'time' => 600,
      ),
      'SETTINGS' => 
      array (
        'key' => 'settings.',
        'time' => 86400,
      ),
      'MODULES' => 
      array (
        'key' => 'modules',
        'time' => 86400,
      ),
      'TAF_WEATHER_LOOKUP' => 
      array (
        'key' => 'airports.weather.taf.',
        'time' => 3600,
      ),
      'USER_API_KEY' => 
      array (
        'key' => 'user.apikey',
        'time' => 300,
      ),
    ),
  ),
  'columnsortable' => 
  array (
    'columns' => 
    array (
      'alpha' => 
      array (
        'rows' => 
        array (
          0 => 'description',
          1 => 'email',
          2 => 'name',
          3 => 'slug',
          4 => 'registration',
          5 => 'icao',
          6 => 'iata',
          7 => 'dpt_airport_id',
          8 => 'arr_airport_id',
          9 => 'home_airport_id',
          10 => 'curr_airport_id',
          11 => 'airport_id',
        ),
        'class' => 'bi bi-sort-alpha',
      ),
      'amount' => 
      array (
        'rows' => 
        array (
          0 => 'amount',
          1 => 'price',
          2 => 'cost',
          3 => 'balance',
        ),
        'class' => 'bi bi-sort',
      ),
      'numeric' => 
      array (
        'rows' => 
        array (
          0 => 'created_at',
          1 => 'updated_at',
          2 => 'submitted_at',
          3 => 'level',
          4 => 'id',
          5 => 'phone_number',
          6 => 'mtow',
          7 => 'zfw',
          8 => 'distance',
          9 => 'flight_time',
          10 => 'score',
          11 => 'landing_rate',
        ),
        'class' => 'bi bi-sort-numeric',
      ),
    ),
    'enable_icons' => true,
    'default_icon_set' => 'bi bi-sort-down',
    'sortable_icon' => 'bi bi-sort-down',
    'clickable_icon' => false,
    'icon_text_separator' => ' ',
    'asc_suffix' => '-up',
    'desc_suffix' => '-down',
    'anchor_class' => NULL,
    'active_anchor_class' => NULL,
    'direction_anchor_class_prefix' => NULL,
    'uri_relation_column_separator' => '.',
    'formatting_function' => 'ucfirst',
    'format_custom_titles' => true,
    'inject_title_as' => NULL,
    'allow_request_modification' => true,
    'default_direction' => 'asc',
    'default_direction_unsorted' => 'asc',
    'default_first_column' => false,
    'join_type' => 'leftJoin',
  ),
  'compile' => 
  array (
    'files' => 
    array (
    ),
    'providers' => 
    array (
    ),
  ),
  'cron' => 
  array (
    'timezone' => 'UTC',
  ),
  'data-migrations' => 
  array (
    'table' => 'migrations_data',
  ),
  'database' => 
  array (
    'default' => 'sqlite',
    'connections' => 
    array (
      'sqlite' => 
      array (
        'driver' => 'sqlite',
        'database' => 'database/database.sqlite',
        'timezone' => '+00:00',
        'prefix' => '',
        'prefix_indexes' => true,
      ),
      'mysql' => 
      array (
        'driver' => 'mysql',
        'host' => '127.0.0.1',
        'port' => 3306,
        'database' => 'database/database.sqlite',
        'username' => '',
        'password' => '',
        'prefix' => '',
        'prefix_indexes' => true,
        'timezone' => '+00:00',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'strict' => false,
        'engine' => NULL,
        'options' => 
        array (
          20 => false,
        ),
        'dump' => 
        array (
          'timeout' => 300,
        ),
      ),
      'mariadb' => 
      array (
        'driver' => 'mariadb',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'database/database.sqlite',
        'username' => '',
        'password' => '',
        'unix_socket' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'prefix_indexes' => true,
        'strict' => true,
        'engine' => NULL,
        'options' => 
        array (
        ),
      ),
      'pgsql' => 
      array (
        'driver' => 'pgsql',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '5432',
        'database' => 'database/database.sqlite',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
        'search_path' => 'public',
        'sslmode' => 'prefer',
      ),
      'sqlsrv' => 
      array (
        'driver' => 'sqlsrv',
        'url' => NULL,
        'host' => 'localhost',
        'port' => '1433',
        'database' => 'database/database.sqlite',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
      ),
      'testing' => 
      array (
        'driver' => 'sqlite',
        'database' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\testing.sqlite',
        'timezone' => '+00:00',
        'prefix' => '',
        'prefix_indexes' => true,
      ),
      'memory' => 
      array (
        'driver' => 'sqlite',
        'database' => ':memory:',
        'timezone' => '+00:00',
        'prefix' => '',
        'prefix_indexes' => true,
      ),
    ),
    'migrations' => 'migrations',
    'redis' => 
    array (
      'cluster' => false,
      'client' => 'phpredis',
      'default' => 
      array (
        'host' => 'redis',
        'password' => NULL,
        'port' => '6379',
        'database' => 1,
      ),
      'cache' => 
      array (
        'url' => 'redis',
        'host' => 'redis',
        'password' => NULL,
        'port' => '6379',
        'database' => 1,
      ),
    ),
    'fetch' => 2,
  ),
  'filament' => 
  array (
    'broadcasting' => 
    array (
    ),
    'default_filesystem_disk' => 'public',
    'assets_path' => NULL,
    'cache_path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\bootstrap/cache/filament',
    'livewire_loading_delay' => 'default',
    'file_generation' => 
    array (
      'flags' => 
      array (
      ),
    ),
    'system_route_prefix' => 'filament',
  ),
  'filament-shield' => 
  array (
    'shield_resource' => 
    array (
      'slug' => 'shield/roles',
      'show_model_path' => true,
      'cluster' => NULL,
      'tabs' => 
      array (
        'pages' => true,
        'widgets' => true,
        'resources' => true,
        'custom_permissions' => false,
      ),
    ),
    'tenant_model' => NULL,
    'auth_provider_model' => 'App\\Models\\User',
    'super_admin' => 
    array (
      'enabled' => true,
      'name' => 'super_admin',
      'define_via_gate' => false,
      'intercept_gate' => 'before',
    ),
    'panel_user' => 
    array (
      'enabled' => true,
      'name' => 'panel_user',
    ),
    'permissions' => 
    array (
      'separator' => ':',
      'case' => 'pascal',
      'generate' => true,
    ),
    'policies' => 
    array (
      'path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\app\\Policies',
      'merge' => true,
      'generate' => true,
      'methods' => 
      array (
        0 => 'viewAny',
        1 => 'view',
        2 => 'create',
        3 => 'update',
        4 => 'delete',
        5 => 'restore',
        6 => 'forceDelete',
        7 => 'forceDeleteAny',
        8 => 'restoreAny',
        9 => 'replicate',
        10 => 'reorder',
      ),
      'single_parameter_methods' => 
      array (
        0 => 'viewAny',
        1 => 'create',
        2 => 'deleteAny',
        3 => 'forceDeleteAny',
        4 => 'restoreAny',
        5 => 'reorder',
      ),
    ),
    'localization' => 
    array (
      'enabled' => false,
      'key' => 'filament-shield::filament-shield',
    ),
    'resources' => 
    array (
      'subject' => 'model',
      'manage' => 
      array (
        'BezhanSalleh\\FilamentShield\\Resources\\Roles\\RoleResource' => 
        array (
          0 => 'viewAny',
          1 => 'view',
          2 => 'create',
          3 => 'update',
          4 => 'delete',
        ),
      ),
      'exclude' => 
      array (
      ),
    ),
    'pages' => 
    array (
      'subject' => 'class',
      'prefix' => 'view',
      'exclude' => 
      array (
        0 => 'Filament\\Pages\\Dashboard',
      ),
    ),
    'widgets' => 
    array (
      'subject' => 'class',
      'prefix' => 'view',
      'exclude' => 
      array (
        0 => 'Filament\\Widgets\\AccountWidget',
        1 => 'Filament\\Widgets\\FilamentInfoWidget',
      ),
    ),
    'custom_permissions' => 
    array (
    ),
    'discovery' => 
    array (
      'discover_all_resources' => false,
      'discover_all_widgets' => false,
      'discover_all_pages' => false,
    ),
    'register_role_policy' => true,
  ),
  'filesystems' => 
  array (
    'default' => 'local',
    'disks' => 
    array (
      'local' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\app',
      ),
      'public' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\public\\uploads',
        'url' => '/uploads',
        'visibility' => 'public',
      ),
      's3' => 
      array (
        'driver' => 's3',
        'key' => '',
        'secret' => '',
        'region' => '',
        'bucket' => '',
      ),
      'seeds' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\database\\seeders',
      ),
      'r2' => 
      array (
        'driver' => 's3',
        'region' => 'us-east-1',
        'key' => '',
        'secret' => '',
        'bucket' => '',
        'url' => '',
        'endpoint' => '',
        'use_path_style_endpoint' => false,
        'visibility' => 'private',
        'throw' => false,
      ),
      'sftp' => 
      array (
        'driver' => 'sftp',
        'host' => '',
        'username' => '',
        'password' => '',
        'privateKey' => '',
        'passphrase' => '',
        'visibility' => 'private',
        'directory_visibility' => 'private',
        'hostFingerprint' => '',
        'port' => 22,
        'root' => '',
      ),
    ),
    'links' => 
    array (
      'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\public\\storage' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\app/public',
    ),
    'public_files' => 'public',
    'cloud' => 's3',
  ),
  'flare' => 
  array (
    'key' => NULL,
    'flare_middleware' => 
    array (
      0 => 'Spatie\\FlareClient\\FlareMiddleware\\RemoveRequestIp',
      1 => 'Spatie\\FlareClient\\FlareMiddleware\\AddGitInformation',
      2 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddNotifierName',
      3 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddEnvironmentInformation',
      4 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddExceptionInformation',
      5 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddDumps',
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddLogs' => 
      array (
        'maximum_number_of_collected_logs' => 200,
      ),
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddQueries' => 
      array (
        'maximum_number_of_collected_queries' => 200,
        'report_query_bindings' => true,
      ),
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddJobs' => 
      array (
        'max_chained_job_reporting_depth' => 5,
      ),
      6 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddContext',
      7 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddExceptionHandledStatus',
      'Spatie\\FlareClient\\FlareMiddleware\\CensorRequestBodyFields' => 
      array (
        'censor_fields' => 
        array (
          0 => 'password',
          1 => 'password_confirmation',
        ),
      ),
      'Spatie\\FlareClient\\FlareMiddleware\\CensorRequestHeaders' => 
      array (
        'headers' => 
        array (
          0 => 'API-KEY',
          1 => 'Authorization',
          2 => 'Cookie',
          3 => 'Set-Cookie',
          4 => 'X-CSRF-TOKEN',
          5 => 'X-XSRF-TOKEN',
        ),
      ),
    ),
    'send_logs_as_events' => true,
    'reporting' => 
    array (
      'anonymize_ips' => true,
      'collect_git_information' => false,
      'report_queries' => true,
      'maximum_number_of_collected_queries' => 200,
      'report_query_bindings' => true,
      'report_view_data' => true,
      'grouping_type' => NULL,
    ),
  ),
  'gravatar' => 
  array (
    'url' => 'https://www.gravatar.com/avatar/',
    'default' => 'https://en.gravatar.com/userimage/12856995/aa6c0527a723abfd5fb9e246f0ff8af4.png',
  ),
  'ide-helper' => 
  array (
    'filename' => '_ide_helper.php',
    'models_filename' => '_ide_helper_models.php',
    'meta_filename' => '.phpstorm.meta.php',
    'include_fluent' => false,
    'include_factory_builders' => false,
    'write_model_magic_where' => true,
    'write_model_external_builder_methods' => true,
    'write_model_relation_count_properties' => true,
    'write_model_relation_exists_properties' => false,
    'write_eloquent_model_mixins' => false,
    'include_helpers' => false,
    'helper_files' => 
    array (
      0 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/vendor/laravel/framework/src/Illuminate/Support/helpers.php',
      1 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/vendor/laravel/framework/src/Illuminate/Foundation/helpers.php',
    ),
    'model_locations' => 
    array (
      0 => 'app',
    ),
    'ignored_models' => 
    array (
    ),
    'model_hooks' => 
    array (
      0 => 'Staudenmeir\\EloquentHasManyDeep\\IdeHelper\\DeepRelationsHook',
      1 => 'Staudenmeir\\BelongsToThrough\\IdeHelper\\BelongsToThroughRelationsHook',
    ),
    'extra' => 
    array (
      'Eloquent' => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Builder',
        1 => 'Illuminate\\Database\\Query\\Builder',
      ),
      'Session' => 
      array (
        0 => 'Illuminate\\Session\\Store',
      ),
    ),
    'magic' => 
    array (
    ),
    'interfaces' => 
    array (
    ),
    'model_camel_case_properties' => false,
    'type_overrides' => 
    array (
      'integer' => 'int',
      'boolean' => 'bool',
    ),
    'include_class_docblocks' => false,
    'force_fqn' => false,
    'use_generics_annotations' => true,
    'macro_default_return_types' => 
    array (
      'Illuminate\\Http\\Client\\Factory' => 'Illuminate\\Http\\Client\\PendingRequest',
    ),
    'additional_relation_types' => 
    array (
    ),
    'additional_relation_return_types' => 
    array (
    ),
    'enforce_nullable_relationships' => true,
    'post_migrate' => 
    array (
    ),
  ),
  'ignition' => 
  array (
    'editor' => 'phpstorm',
    'theme' => 'light',
    'enable_share_button' => true,
    'register_commands' => false,
    'solution_providers' => 
    array (
      0 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\BadMethodCallSolutionProvider',
      1 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\MergeConflictSolutionProvider',
      2 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\UndefinedPropertySolutionProvider',
      3 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\IncorrectValetDbCredentialsSolutionProvider',
      4 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingAppKeySolutionProvider',
      5 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\DefaultDbNameSolutionProvider',
      6 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\TableNotFoundSolutionProvider',
      7 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingImportSolutionProvider',
      8 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\InvalidRouteActionSolutionProvider',
      9 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\ViewNotFoundSolutionProvider',
      10 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\RunningLaravelDuskInProductionProvider',
      11 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingColumnSolutionProvider',
      12 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UnknownValidationSolutionProvider',
      13 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingMixManifestSolutionProvider',
      14 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingViteManifestSolutionProvider',
      15 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingLivewireComponentSolutionProvider',
      16 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UndefinedViewVariableSolutionProvider',
      17 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\GenericLaravelExceptionSolutionProvider',
      18 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\OpenAiSolutionProvider',
      19 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\SailNetworkSolutionProvider',
      20 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UnknownMysql8CollationSolutionProvider',
      21 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UnknownMariadbCollationSolutionProvider',
    ),
    'ignored_solution_providers' => 
    array (
      0 => 'Facade\\Ignition\\SolutionProviders\\MissingPackageSolutionProvider',
    ),
    'enable_runnable_solutions' => false,
    'remote_sites_path' => '',
    'local_sites_path' => '',
    'housekeeping_endpoint_prefix' => '_ignition',
    'settings_file_path' => '',
    'recorders' => 
    array (
      0 => 'Spatie\\LaravelIgnition\\Recorders\\DumpRecorder\\DumpRecorder',
      1 => 'Spatie\\LaravelIgnition\\Recorders\\JobRecorder\\JobRecorder',
      2 => 'Spatie\\LaravelIgnition\\Recorders\\LogRecorder\\LogRecorder',
      3 => 'Spatie\\LaravelIgnition\\Recorders\\QueryRecorder\\QueryRecorder',
    ),
    'open_ai_key' => NULL,
    'with_stack_frame_arguments' => true,
    'argument_reducers' => 
    array (
      0 => 'Spatie\\Backtrace\\Arguments\\Reducers\\BaseTypeArgumentReducer',
      1 => 'Spatie\\Backtrace\\Arguments\\Reducers\\ArrayArgumentReducer',
      2 => 'Spatie\\Backtrace\\Arguments\\Reducers\\StdClassArgumentReducer',
      3 => 'Spatie\\Backtrace\\Arguments\\Reducers\\EnumArgumentReducer',
      4 => 'Spatie\\Backtrace\\Arguments\\Reducers\\ClosureArgumentReducer',
      5 => 'Spatie\\Backtrace\\Arguments\\Reducers\\DateTimeArgumentReducer',
      6 => 'Spatie\\Backtrace\\Arguments\\Reducers\\DateTimeZoneArgumentReducer',
      7 => 'Spatie\\Backtrace\\Arguments\\Reducers\\SymphonyRequestArgumentReducer',
      8 => 'Spatie\\LaravelIgnition\\ArgumentReducers\\ModelArgumentReducer',
      9 => 'Spatie\\LaravelIgnition\\ArgumentReducers\\CollectionArgumentReducer',
      10 => 'Spatie\\Backtrace\\Arguments\\Reducers\\StringableArgumentReducer',
    ),
  ),
  'importer' => 
  array (
    'importer' => 
    array (
      'batch_size' => 20,
    ),
  ),
  'installer' => 
  array (
    'php' => 
    array (
      'version' => '8.2',
    ),
    'cache' => 
    array (
      'default' => 'file',
      'drivers' => 
      array (
      ),
    ),
    'extensions' => 
    array (
      0 => 'fileinfo',
      1 => 'openssl',
      2 => 'pdo',
      3 => 'intl',
      4 => 'mbstring',
      5 => 'tokenizer',
      6 => 'json',
      7 => 'curl',
      8 => 'dom',
      9 => 'zip',
    ),
    'permissions' => 
    array (
      0 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\bootstrap/cache',
      1 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\public\\uploads',
      2 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage',
      3 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\app/public',
      4 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\app/public/avatars',
      5 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\app/public/uploads',
      6 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\framework',
      7 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\framework/cache',
      8 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\framework/sessions',
      9 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\framework/views',
      10 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\logs',
    ),
  ),
  'languages' => 
  array (
    'en' => 
    array (
      'display' => 'English',
      'flag-icon' => 'us',
    ),
    'de' => 
    array (
      'display' => 'German',
      'flag-icon' => 'de',
    ),
    'es-es' => 
    array (
      'display' => 'Spanish (Spain)',
      'flag-icon' => 'es',
    ),
    'fr' => 
    array (
      'display' => 'French',
      'flag-icon' => 'fr',
    ),
    'it' => 
    array (
      'display' => 'Italian',
      'flag-icon' => 'it',
    ),
    'pt-br' => 
    array (
      'display' => 'Portuguese (Brazilian)',
      'flag-icon' => 'br',
    ),
    'jp' => 
    array (
      'display' => 'Japanese (日本語)',
      'flag-icon' => 'jp',
    ),
    'tr' => 
    array (
      'display' => 'Turkish (Türkçe)',
      'flag-icon' => 'tr',
    ),
  ),
  'laravel-widgets' => 
  array (
    'use_jquery_for_ajax_calls' => true,
    'route_middleware' => 
    array (
      0 => 'web',
    ),
    'widget_stub' => 'resources/stubs/widgets/widget.stub',
    'widget_plain_stub' => 'resources/stubs/widgets/widget_plain.stub',
    'default_namespace' => 'App\\Widgets',
  ),
  'livewire' => 
  array (
    'class_namespace' => 'App\\Livewire',
    'view_path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\resources\\views/livewire',
    'layout' => 'components.layouts.app',
    'lazy_placeholder' => NULL,
    'temporary_file_upload' => 
    array (
      'disk' => NULL,
      'rules' => NULL,
      'directory' => NULL,
      'middleware' => NULL,
      'preview_mimes' => 
      array (
        0 => 'png',
        1 => 'gif',
        2 => 'bmp',
        3 => 'svg',
        4 => 'wav',
        5 => 'mp4',
        6 => 'mov',
        7 => 'avi',
        8 => 'wmv',
        9 => 'mp3',
        10 => 'm4a',
        11 => 'jpg',
        12 => 'jpeg',
        13 => 'mpga',
        14 => 'webp',
        15 => 'wma',
      ),
      'max_upload_time' => 5,
    ),
    'render_on_redirect' => false,
    'legacy_model_binding' => false,
    'inject_assets' => true,
    'navigate' => 
    array (
      'show_progress_bar' => true,
    ),
    'inject_morph_markers' => true,
    'pagination_theme' => 'tailwind',
  ),
  'log-viewer' => 
  array (
    'enabled' => true,
    'api_only' => false,
    'require_auth_in_production' => true,
    'route_domain' => NULL,
    'route_path' => '/admin/log-viewer',
    'assets_path' => 'vendor/log-viewer',
    'back_to_system_url' => '/admin',
    'back_to_system_label' => NULL,
    'timezone' => NULL,
    'datetime_format' => 'Y-m-d H:i:s',
    'middleware' => 
    array (
      0 => 'web',
      1 => 'Opcodes\\LogViewer\\Http\\Middleware\\AuthorizeLogViewer',
    ),
    'api_middleware' => 
    array (
      0 => 'Opcodes\\LogViewer\\Http\\Middleware\\EnsureFrontendRequestsAreStateful',
      1 => 'Opcodes\\LogViewer\\Http\\Middleware\\AuthorizeLogViewer',
    ),
    'api_stateful_domains' => NULL,
    'hosts' => 
    array (
      'local' => 
      array (
        'name' => 'Development',
      ),
    ),
    'include_files' => 
    array (
      0 => '*.log',
      1 => '**/*.log',
      '/var/log/httpd/*' => 'Apache',
      '/var/log/nginx/*' => 'Nginx',
      2 => '/opt/homebrew/var/log/nginx/*',
      3 => '/opt/homebrew/var/log/httpd/*',
      4 => '/opt/homebrew/var/log/php-fpm.log',
      5 => '/opt/homebrew/var/log/postgres*log',
      6 => '/opt/homebrew/var/log/redis*log',
      7 => '/opt/homebrew/var/log/supervisor*log',
    ),
    'exclude_files' => 
    array (
    ),
    'hide_unknown_files' => true,
    'shorter_stack_trace_excludes' => 
    array (
      0 => '/vendor/symfony/',
      1 => '/vendor/laravel/framework/',
      2 => '/vendor/barryvdh/laravel-debugbar/',
    ),
    'cache_driver' => NULL,
    'cache_key_prefix' => 'lv',
    'lazy_scan_chunk_size_in_mb' => 50,
    'strip_extracted_context' => true,
    'per_page_options' => 
    array (
      0 => 10,
      1 => 25,
      2 => 50,
      3 => 100,
      4 => 250,
      5 => 500,
    ),
    'defaults' => 
    array (
      'use_local_storage' => true,
      'folder_sorting_method' => 'ModifiedTime',
      'folder_sorting_order' => 'desc',
      'log_sorting_order' => 'desc',
      'per_page' => 25,
      'theme' => 'System',
      'shorter_stack_traces' => false,
    ),
    'exclude_ip_from_identifiers' => false,
    'root_folder_prefix' => 'root',
  ),
  'logging' => 
  array (
    'default' => 'stack',
    'deprecations' => 
    array (
      'channel' => 'null',
      'trace' => false,
    ),
    'channels' => 
    array (
      'stack' => 
      array (
        'driver' => 'stack',
        'channels' => 
        array (
          0 => 'daily',
        ),
      ),
      'single' => 
      array (
        'driver' => 'single',
        'path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\logs/laravel.log',
        'level' => 'info',
      ),
      'daily' => 
      array (
        'driver' => 'daily',
        'path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\logs/laravel.log',
        'level' => 'info',
        'days' => 3,
      ),
      'slack' => 
      array (
        'driver' => 'slack',
        'url' => NULL,
        'username' => 'Laravel Log',
        'emoji' => ':boom:',
        'level' => 'critical',
      ),
      'papertrail' => 
      array (
        'driver' => 'monolog',
        'level' => 'info',
        'handler' => 'Monolog\\Handler\\SyslogUdpHandler',
        'handler_with' => 
        array (
          'host' => NULL,
          'port' => NULL,
          'connectionString' => 'tls://:',
        ),
        'processors' => 
        array (
          0 => 'Monolog\\Processor\\PsrLogMessageProcessor',
        ),
      ),
      'stderr' => 
      array (
        'driver' => 'monolog',
        'level' => 'info',
        'handler' => 'Monolog\\Handler\\StreamHandler',
        'handler_with' => 
        array (
          'stream' => 'php://stderr',
        ),
        'formatter' => NULL,
        'processors' => 
        array (
          0 => 'Monolog\\Processor\\PsrLogMessageProcessor',
        ),
      ),
      'syslog' => 
      array (
        'driver' => 'syslog',
        'level' => 'info',
      ),
      'errorlog' => 
      array (
        'driver' => 'errorlog',
        'level' => 'info',
      ),
      'null' => 
      array (
        'driver' => 'monolog',
        'handler' => 'Monolog\\Handler\\NullHandler',
      ),
      'emergency' => 
      array (
        'path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\logs/laravel.log',
      ),
      'cron' => 
      array (
        'driver' => 'stack',
        'channels' => 
        array (
          0 => 'cron_rotating',
        ),
      ),
      'cron_rotating' => 
      array (
        'driver' => 'daily',
        'path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\logs/cron.log',
        'level' => 'info',
        'days' => 3,
      ),
      'stdout' => 
      array (
        'driver' => 'custom',
        'via' => 'App\\Console\\Logger',
      ),
    ),
  ),
  'mail' => 
  array (
    'default' => 'smtp',
    'mailers' => 
    array (
      'smtp' => 
      array (
        'transport' => 'smtp',
        'host' => 'mail.airjamaicavirtual.com',
        'port' => '465',
        'encryption' => 'ssl',
        'username' => 'noreply@airjamaicavirtual.com',
        'password' => 'PvSWhwt*EnwdF2f4rC7ugQ',
        'timeout' => NULL,
        'verify_peer' => true,
        'verify_peer_name' => true,
        'allow_self_signed' => false,
      ),
      'ses' => 
      array (
        'transport' => 'ses',
      ),
      'postmark' => 
      array (
        'transport' => 'postmark',
      ),
      'resend' => 
      array (
        'transport' => 'resend',
      ),
      'sendmail' => 
      array (
        'transport' => 'sendmail',
        'path' => '/usr/sbin/sendmail -bs',
      ),
      'log' => 
      array (
        'transport' => 'log',
        'channel' => 'stack',
      ),
      'array' => 
      array (
        'transport' => 'array',
      ),
      'failover' => 
      array (
        'transport' => 'failover',
        'mailers' => 
        array (
          0 => 'smtp',
          1 => 'log',
        ),
        'retry_after' => 60,
      ),
      'roundrobin' => 
      array (
        'transport' => 'roundrobin',
        'mailers' => 
        array (
          0 => 'ses',
          1 => 'postmark',
        ),
        'retry_after' => 60,
      ),
      'mailgun' => 
      array (
        'transport' => 'mailgun',
      ),
      'mailersend' => 
      array (
        'transport' => 'mailersend',
      ),
    ),
    'from' => 
    array (
      'name' => 'Air Jamaica Virtual Airlines',
      'address' => 'noreply@airjamaicavirtual.com',
    ),
    'markdown' => 
    array (
      'theme' => 'default',
      'paths' => 
      array (
        0 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\resources\\views/vendor/mail',
      ),
    ),
  ),
  'map' => 
  array (
    'metar_wms' => 
    array (
      'url' => 'https://ogcie.iblsoft.com/observations?',
      'params' => 
      array (
        'layers' => 'metar',
      ),
    ),
  ),
  'modules' => 
  array (
    'namespace' => 'Modules',
    'stubs' => 
    array (
      'enabled' => false,
      'path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\resources/stubs/modules',
      'files' => 
      array (
        'routes/web' => 'routes/web.php',
        'routes/api' => 'routes/api.php',
        'views/index' => 'resources/views/index.blade.php',
        'scaffold/config' => 'config/config.php',
        'composer' => 'composer.json',
        'assets/js/app' => 'resources/assets/js/app.js',
        'assets/sass/app' => 'resources/assets/sass/app.scss',
        'vite' => 'vite.config.js',
        'package' => 'package.json',
        'admin-panel-provider' => 'Providers/Filament/AdminPanelProvider.php',
      ),
      'replacements' => 
      array (
        'routes/web' => 
        array (
          0 => 'LOWER_NAME',
          1 => 'STUDLY_NAME',
          2 => 'KEBAB_NAME',
          3 => 'MODULE_NAMESPACE',
          4 => 'CONTROLLER_NAMESPACE',
        ),
        'routes/api' => 
        array (
          0 => 'LOWER_NAME',
          1 => 'STUDLY_NAME',
          2 => 'KEBAB_NAME',
          3 => 'MODULE_NAMESPACE',
          4 => 'CONTROLLER_NAMESPACE',
        ),
        'vite' => 
        array (
          0 => 'LOWER_NAME',
          1 => 'STUDLY_NAME',
          2 => 'KEBAB_NAME',
        ),
        'json' => 
        array (
          0 => 'LOWER_NAME',
          1 => 'STUDLY_NAME',
          2 => 'KEBAB_NAME',
          3 => 'MODULE_NAMESPACE',
          4 => 'PROVIDER_NAMESPACE',
        ),
        'views/index' => 
        array (
          0 => 'LOWER_NAME',
        ),
        'views/master' => 
        array (
          0 => 'LOWER_NAME',
          1 => 'STUDLY_NAME',
          2 => 'KEBAB_NAME',
        ),
        'scaffold/config' => 
        array (
          0 => 'STUDLY_NAME',
        ),
        'composer' => 
        array (
          0 => 'LOWER_NAME',
          1 => 'STUDLY_NAME',
          2 => 'VENDOR',
          3 => 'AUTHOR_NAME',
          4 => 'AUTHOR_EMAIL',
          5 => 'MODULE_NAMESPACE',
          6 => 'PROVIDER_NAMESPACE',
          7 => 'APP_FOLDER_NAME',
        ),
        'admin-panel-provider' => 
        array (
          0 => 'LOWER_NAME',
          1 => 'STUDLY_NAME',
          2 => 'MODULE_NAMESPACE',
        ),
      ),
      'gitkeep' => false,
    ),
    'paths' => 
    array (
      'modules' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\modules',
      'assets' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\public\\modules',
      'migration' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\database/migrations',
      'app_folder' => '/',
      'generator' => 
      array (
        'actions' => 
        array (
          'path' => 'Actions',
          'generate' => false,
        ),
        'casts' => 
        array (
          'path' => 'Casts',
          'generate' => false,
        ),
        'channels' => 
        array (
          'path' => 'Broadcasting',
          'generate' => false,
        ),
        'class' => 
        array (
          'path' => 'Classes',
          'generate' => false,
        ),
        'command' => 
        array (
          'path' => 'Console',
          'generate' => false,
        ),
        'component-class' => 
        array (
          'path' => 'View/Components',
          'generate' => false,
        ),
        'emails' => 
        array (
          'path' => 'Emails',
          'generate' => false,
        ),
        'event' => 
        array (
          'path' => 'Events',
          'generate' => false,
        ),
        'enums' => 
        array (
          'path' => 'Enums',
          'generate' => false,
        ),
        'exceptions' => 
        array (
          'path' => 'Exceptions',
          'generate' => false,
        ),
        'jobs' => 
        array (
          'path' => 'Jobs',
          'generate' => false,
        ),
        'helpers' => 
        array (
          'path' => 'Helpers',
          'generate' => false,
        ),
        'interfaces' => 
        array (
          'path' => 'Interfaces',
          'generate' => false,
        ),
        'listener' => 
        array (
          'path' => 'Listeners',
          'generate' => false,
        ),
        'model' => 
        array (
          'path' => 'Models',
          'generate' => false,
        ),
        'notifications' => 
        array (
          'path' => 'Notifications',
          'generate' => false,
        ),
        'observer' => 
        array (
          'path' => 'Observers',
          'generate' => false,
        ),
        'policies' => 
        array (
          'path' => 'Policies',
          'generate' => false,
        ),
        'provider' => 
        array (
          'path' => 'Providers',
          'generate' => true,
        ),
        'repository' => 
        array (
          'path' => 'Repositories',
          'generate' => false,
        ),
        'resource' => 
        array (
          'path' => 'Transformers',
          'generate' => false,
        ),
        'route-provider' => 
        array (
          'path' => 'Providers',
          'generate' => true,
        ),
        'rules' => 
        array (
          'path' => 'Rules',
          'generate' => false,
        ),
        'services' => 
        array (
          'path' => 'Services',
          'generate' => false,
        ),
        'scopes' => 
        array (
          'path' => 'Models/Scopes',
          'generate' => false,
        ),
        'traits' => 
        array (
          'path' => 'Traits',
          'generate' => false,
        ),
        'controller' => 
        array (
          'path' => 'Http/Controllers',
          'generate' => true,
        ),
        'filter' => 
        array (
          'path' => 'Http/Middleware',
          'generate' => false,
        ),
        'request' => 
        array (
          'path' => 'Http/Requests',
          'generate' => false,
        ),
        'filament' => 
        array (
          'path' => 'Filament',
          'generate' => false,
        ),
        'config' => 
        array (
          'path' => 'config',
          'generate' => true,
        ),
        'factory' => 
        array (
          'path' => 'database/factories',
          'generate' => true,
        ),
        'migration' => 
        array (
          'path' => 'database/migrations',
          'generate' => true,
        ),
        'seeder' => 
        array (
          'path' => 'database/seeders',
          'generate' => true,
        ),
        'assets' => 
        array (
          'path' => 'resources/assets',
          'generate' => true,
        ),
        'component-view' => 
        array (
          'path' => 'resources/views/components',
          'generate' => false,
        ),
        'views' => 
        array (
          'path' => 'resources/views',
          'generate' => true,
        ),
        'lang' => 
        array (
          'path' => 'resources/lang',
          'generate' => false,
        ),
        'routes' => 
        array (
          'path' => 'routes',
          'generate' => true,
        ),
        'test-feature' => 
        array (
          'path' => 'tests/Feature',
          'generate' => true,
        ),
        'test-unit' => 
        array (
          'path' => 'tests/Unit',
          'generate' => true,
        ),
      ),
    ),
    'auto-discover' => 
    array (
      'migrations' => true,
      'translations' => false,
    ),
    'commands' => 
    array (
      0 => 'Nwidart\\Modules\\Commands\\Actions\\CheckLangCommand',
      1 => 'Nwidart\\Modules\\Commands\\Actions\\DisableCommand',
      2 => 'Nwidart\\Modules\\Commands\\Actions\\DumpCommand',
      3 => 'Nwidart\\Modules\\Commands\\Actions\\EnableCommand',
      4 => 'Nwidart\\Modules\\Commands\\Actions\\InstallCommand',
      5 => 'Nwidart\\Modules\\Commands\\Actions\\ListCommand',
      6 => 'Nwidart\\Modules\\Commands\\Actions\\ModelPruneCommand',
      7 => 'Nwidart\\Modules\\Commands\\Actions\\ModelShowCommand',
      8 => 'Nwidart\\Modules\\Commands\\Actions\\ModuleDeleteCommand',
      9 => 'Nwidart\\Modules\\Commands\\Actions\\UnUseCommand',
      10 => 'Nwidart\\Modules\\Commands\\Actions\\UpdateCommand',
      11 => 'Nwidart\\Modules\\Commands\\Actions\\UseCommand',
      12 => 'Nwidart\\Modules\\Commands\\Database\\MigrateCommand',
      13 => 'Nwidart\\Modules\\Commands\\Database\\MigrateRefreshCommand',
      14 => 'Nwidart\\Modules\\Commands\\Database\\MigrateResetCommand',
      15 => 'Nwidart\\Modules\\Commands\\Database\\MigrateRollbackCommand',
      16 => 'Nwidart\\Modules\\Commands\\Database\\MigrateStatusCommand',
      17 => 'Nwidart\\Modules\\Commands\\Database\\SeedCommand',
      18 => 'Nwidart\\Modules\\Commands\\Make\\ActionMakeCommand',
      19 => 'Nwidart\\Modules\\Commands\\Make\\CastMakeCommand',
      20 => 'Nwidart\\Modules\\Commands\\Make\\ChannelMakeCommand',
      21 => 'Nwidart\\Modules\\Commands\\Make\\ClassMakeCommand',
      22 => 'Nwidart\\Modules\\Commands\\Make\\CommandMakeCommand',
      23 => 'Nwidart\\Modules\\Commands\\Make\\ComponentClassMakeCommand',
      24 => 'Nwidart\\Modules\\Commands\\Make\\ComponentViewMakeCommand',
      25 => 'Nwidart\\Modules\\Commands\\Make\\ControllerMakeCommand',
      26 => 'Nwidart\\Modules\\Commands\\Make\\EventMakeCommand',
      27 => 'Nwidart\\Modules\\Commands\\Make\\EventProviderMakeCommand',
      28 => 'Nwidart\\Modules\\Commands\\Make\\EnumMakeCommand',
      29 => 'Nwidart\\Modules\\Commands\\Make\\ExceptionMakeCommand',
      30 => 'Nwidart\\Modules\\Commands\\Make\\FactoryMakeCommand',
      31 => 'Nwidart\\Modules\\Commands\\Make\\InterfaceMakeCommand',
      32 => 'Nwidart\\Modules\\Commands\\Make\\HelperMakeCommand',
      33 => 'Nwidart\\Modules\\Commands\\Make\\JobMakeCommand',
      34 => 'Nwidart\\Modules\\Commands\\Make\\ListenerMakeCommand',
      35 => 'Nwidart\\Modules\\Commands\\Make\\MailMakeCommand',
      36 => 'Nwidart\\Modules\\Commands\\Make\\MiddlewareMakeCommand',
      37 => 'Nwidart\\Modules\\Commands\\Make\\MigrationMakeCommand',
      38 => 'Nwidart\\Modules\\Commands\\Make\\ModelMakeCommand',
      39 => 'Nwidart\\Modules\\Commands\\Make\\ModuleMakeCommand',
      40 => 'Nwidart\\Modules\\Commands\\Make\\NotificationMakeCommand',
      41 => 'Nwidart\\Modules\\Commands\\Make\\ObserverMakeCommand',
      42 => 'Nwidart\\Modules\\Commands\\Make\\PolicyMakeCommand',
      43 => 'Nwidart\\Modules\\Commands\\Make\\ProviderMakeCommand',
      44 => 'Nwidart\\Modules\\Commands\\Make\\RepositoryMakeCommand',
      45 => 'Nwidart\\Modules\\Commands\\Make\\RequestMakeCommand',
      46 => 'Nwidart\\Modules\\Commands\\Make\\ResourceMakeCommand',
      47 => 'Nwidart\\Modules\\Commands\\Make\\RouteProviderMakeCommand',
      48 => 'Nwidart\\Modules\\Commands\\Make\\RuleMakeCommand',
      49 => 'Nwidart\\Modules\\Commands\\Make\\ScopeMakeCommand',
      50 => 'Nwidart\\Modules\\Commands\\Make\\SeedMakeCommand',
      51 => 'Nwidart\\Modules\\Commands\\Make\\ServiceMakeCommand',
      52 => 'Nwidart\\Modules\\Commands\\Make\\TraitMakeCommand',
      53 => 'Nwidart\\Modules\\Commands\\Make\\TestMakeCommand',
      54 => 'Nwidart\\Modules\\Commands\\Make\\ViewMakeCommand',
      55 => 'Nwidart\\Modules\\Commands\\Publish\\PublishCommand',
      56 => 'Nwidart\\Modules\\Commands\\Publish\\PublishConfigurationCommand',
      57 => 'Nwidart\\Modules\\Commands\\Publish\\PublishMigrationCommand',
      58 => 'Nwidart\\Modules\\Commands\\Publish\\PublishTranslationCommand',
      59 => 'Nwidart\\Modules\\Commands\\ComposerUpdateCommand',
      60 => 'Nwidart\\Modules\\Commands\\LaravelModulesV6Migrator',
      61 => 'Nwidart\\Modules\\Commands\\ModuleDiscoverCommand',
      62 => 'Nwidart\\Modules\\Commands\\ModuleClearCompiledCommand',
      63 => 'Nwidart\\Modules\\Commands\\SetupCommand',
      64 => 'Nwidart\\Modules\\Commands\\UpdatePhpunitCoverage',
      65 => 'Nwidart\\Modules\\Commands\\Database\\MigrateFreshCommand',
    ),
    'scan' => 
    array (
      'enabled' => false,
      'paths' => 
      array (
        0 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\vendor/*/*',
      ),
    ),
    'composer' => 
    array (
      'vendor' => 'nwidart',
      'author' => 
      array (
        'name' => 'Nicolas Widart',
        'email' => 'n.widart@gmail.com',
      ),
      'composer-output' => false,
    ),
    'register' => 
    array (
      'translations' => true,
      'files' => 'register',
    ),
    'activators' => 
    array (
      'file' => 
      array (
        'class' => 'Nwidart\\Modules\\Activators\\FileActivator',
        'statuses-file' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\modules_statuses.json',
      ),
      'database' => 
      array (
        'class' => 'App\\Support\\Modules\\DatabaseActivator',
        'statuses-file' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\config\\modules_statuses.json',
      ),
    ),
    'activator' => 'database',
  ),
  'money' => 
  array (
    'defaults' => 
    array (
      'currency' => 'USD',
      'convert' => false,
    ),
    'currencies' => 
    array (
      'AED' => 
      array (
        'name' => 'UAE Dirham',
        'code' => 784,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'د.إ',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'AFN' => 
      array (
        'name' => 'Afghani',
        'code' => 971,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '؋',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'ALL' => 
      array (
        'name' => 'Lek',
        'code' => 8,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'L',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'AMD' => 
      array (
        'name' => 'Armenian Dram',
        'code' => 51,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'դր.',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'ANG' => 
      array (
        'name' => 'Netherlands Antillean Guilder',
        'code' => 532,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'ƒ',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'AOA' => 
      array (
        'name' => 'Kwanza',
        'code' => 973,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Kz',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'ARS' => 
      array (
        'name' => 'Argentine Peso',
        'code' => 32,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'AUD' => 
      array (
        'name' => 'Australian Dollar',
        'code' => 36,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ' ',
      ),
      'AWG' => 
      array (
        'name' => 'Aruban Florin',
        'code' => 533,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'ƒ',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'AZN' => 
      array (
        'name' => 'Azerbaijanian Manat',
        'code' => 944,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₼',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'BAM' => 
      array (
        'name' => 'Convertible Mark',
        'code' => 977,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'КМ',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'BBD' => 
      array (
        'name' => 'Barbados Dollar',
        'code' => 52,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'BDT' => 
      array (
        'name' => 'Taka',
        'code' => 50,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '৳',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'BGN' => 
      array (
        'name' => 'Bulgarian Lev',
        'code' => 975,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'лв',
        'symbol_first' => false,
        'decimal_mark' => ',',
        'thousands_separator' => ' ',
      ),
      'BHD' => 
      array (
        'name' => 'Bahraini Dinar',
        'code' => 48,
        'precision' => 3,
        'subunit' => 1000,
        'symbol' => 'ب.د',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'BIF' => 
      array (
        'name' => 'Burundi Franc',
        'code' => 108,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'Fr',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'BMD' => 
      array (
        'name' => 'Bermudian Dollar',
        'code' => 60,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'BND' => 
      array (
        'name' => 'Brunei Dollar',
        'code' => 96,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'BOB' => 
      array (
        'name' => 'Boliviano',
        'code' => 68,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Bs.',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'BOV' => 
      array (
        'name' => 'Mvdol',
        'code' => 984,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Bs.',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'BRL' => 
      array (
        'name' => 'Brazilian Real',
        'code' => 986,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'R$',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'BSD' => 
      array (
        'name' => 'Bahamian Dollar',
        'code' => 44,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'BTN' => 
      array (
        'name' => 'Ngultrum',
        'code' => 64,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Nu.',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'BWP' => 
      array (
        'name' => 'Pula',
        'code' => 72,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'P',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'BYN' => 
      array (
        'name' => 'Belarussian Ruble',
        'code' => 974,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'Br',
        'symbol_first' => false,
        'decimal_mark' => ',',
        'thousands_separator' => ' ',
      ),
      'BZD' => 
      array (
        'name' => 'Belize Dollar',
        'code' => 84,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'CAD' => 
      array (
        'name' => 'Canadian Dollar',
        'code' => 124,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'CDF' => 
      array (
        'name' => 'Congolese Franc',
        'code' => 976,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Fr',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'CHF' => 
      array (
        'name' => 'Swiss Franc',
        'code' => 756,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'CHF',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'CLF' => 
      array (
        'name' => 'Unidades de fomento',
        'code' => 990,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'UF',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'CLP' => 
      array (
        'name' => 'Chilean Peso',
        'code' => 152,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'CNY' => 
      array (
        'name' => 'Yuan Renminbi',
        'code' => 156,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '¥',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'COP' => 
      array (
        'name' => 'Colombian Peso',
        'code' => 170,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'CRC' => 
      array (
        'name' => 'Costa Rican Colon',
        'code' => 188,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₡',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'CUC' => 
      array (
        'name' => 'Peso Convertible',
        'code' => 931,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'CUP' => 
      array (
        'name' => 'Cuban Peso',
        'code' => 192,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'CVE' => 
      array (
        'name' => 'Cape Verde Escudo',
        'code' => 132,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'CZK' => 
      array (
        'name' => 'Czech Koruna',
        'code' => 203,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Kč',
        'symbol_first' => false,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'DJF' => 
      array (
        'name' => 'Djibouti Franc',
        'code' => 262,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'Fdj',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'DKK' => 
      array (
        'name' => 'Danish Krone',
        'code' => 208,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'kr',
        'symbol_first' => false,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'DOP' => 
      array (
        'name' => 'Dominican Peso',
        'code' => 214,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'DZD' => 
      array (
        'name' => 'Algerian Dinar',
        'code' => 12,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'د.ج',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'EGP' => 
      array (
        'name' => 'Egyptian Pound',
        'code' => 818,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'ج.م',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'ERN' => 
      array (
        'name' => 'Nakfa',
        'code' => 232,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Nfk',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'ETB' => 
      array (
        'name' => 'Ethiopian Birr',
        'code' => 230,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Br',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'EUR' => 
      array (
        'name' => 'Euro',
        'code' => 978,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '€',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'FJD' => 
      array (
        'name' => 'Fiji Dollar',
        'code' => 242,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'FKP' => 
      array (
        'name' => 'Falkland Islands Pound',
        'code' => 238,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '£',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'GBP' => 
      array (
        'name' => 'Pound Sterling',
        'code' => 826,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '£',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'GEL' => 
      array (
        'name' => 'Lari',
        'code' => 981,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₾',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'GHS' => 
      array (
        'name' => 'Ghana Cedi',
        'code' => 936,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₵',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'GIP' => 
      array (
        'name' => 'Gibraltar Pound',
        'code' => 292,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '£',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'GMD' => 
      array (
        'name' => 'Dalasi',
        'code' => 270,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'D',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'GNF' => 
      array (
        'name' => 'Guinea Franc',
        'code' => 324,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'Fr',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'GTQ' => 
      array (
        'name' => 'Quetzal',
        'code' => 320,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Q',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'GYD' => 
      array (
        'name' => 'Guyana Dollar',
        'code' => 328,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'HKD' => 
      array (
        'name' => 'Hong Kong Dollar',
        'code' => 344,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'HNL' => 
      array (
        'name' => 'Lempira',
        'code' => 340,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'L',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'HRK' => 
      array (
        'name' => 'Croatian Kuna',
        'code' => 191,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'kn',
        'symbol_first' => false,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'HTG' => 
      array (
        'name' => 'Gourde',
        'code' => 332,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'G',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'HUF' => 
      array (
        'name' => 'Forint',
        'code' => 348,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Ft',
        'symbol_first' => false,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'IDR' => 
      array (
        'name' => 'Rupiah',
        'code' => 360,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Rp',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'ILS' => 
      array (
        'name' => 'New Israeli Sheqel',
        'code' => 376,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₪',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'INR' => 
      array (
        'name' => 'Indian Rupee',
        'code' => 356,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₹',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'IQD' => 
      array (
        'name' => 'Iraqi Dinar',
        'code' => 368,
        'precision' => 3,
        'subunit' => 1000,
        'symbol' => 'ع.د',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'IRR' => 
      array (
        'name' => 'Iranian Rial',
        'code' => 364,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '﷼',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'ISK' => 
      array (
        'name' => 'Iceland Krona',
        'code' => 352,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'kr',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'JMD' => 
      array (
        'name' => 'Jamaican Dollar',
        'code' => 388,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'JOD' => 
      array (
        'name' => 'Jordanian Dinar',
        'code' => 400,
        'precision' => 3,
        'subunit' => 100,
        'symbol' => 'د.ا',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'JPY' => 
      array (
        'name' => 'Yen',
        'code' => 392,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => '¥',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'KES' => 
      array (
        'name' => 'Kenyan Shilling',
        'code' => 404,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'KSh',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'KGS' => 
      array (
        'name' => 'Som',
        'code' => 417,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'som',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'KHR' => 
      array (
        'name' => 'Riel',
        'code' => 116,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '៛',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'KMF' => 
      array (
        'name' => 'Comoro Franc',
        'code' => 174,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'Fr',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'KPW' => 
      array (
        'name' => 'North Korean Won',
        'code' => 408,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₩',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'KRW' => 
      array (
        'name' => 'Won',
        'code' => 410,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => '₩',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'KWD' => 
      array (
        'name' => 'Kuwaiti Dinar',
        'code' => 414,
        'precision' => 3,
        'subunit' => 1000,
        'symbol' => 'د.ك',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'KYD' => 
      array (
        'name' => 'Cayman Islands Dollar',
        'code' => 136,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'KZT' => 
      array (
        'name' => 'Tenge',
        'code' => 398,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '〒',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'LAK' => 
      array (
        'name' => 'Kip',
        'code' => 418,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₭',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'LBP' => 
      array (
        'name' => 'Lebanese Pound',
        'code' => 422,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'ل.ل',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'LKR' => 
      array (
        'name' => 'Sri Lanka Rupee',
        'code' => 144,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₨',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'LRD' => 
      array (
        'name' => 'Liberian Dollar',
        'code' => 430,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'LSL' => 
      array (
        'name' => 'Loti',
        'code' => 426,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'L',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'LTL' => 
      array (
        'name' => 'Lithuanian Litas',
        'code' => 440,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Lt',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'LVL' => 
      array (
        'name' => 'Latvian Lats',
        'code' => 428,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Ls',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'LYD' => 
      array (
        'name' => 'Libyan Dinar',
        'code' => 434,
        'precision' => 3,
        'subunit' => 1000,
        'symbol' => 'ل.د',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'MAD' => 
      array (
        'name' => 'Moroccan Dirham',
        'code' => 504,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'د.م.',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'MDL' => 
      array (
        'name' => 'Moldovan Leu',
        'code' => 498,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'L',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'MGA' => 
      array (
        'name' => 'Malagasy Ariary',
        'code' => 969,
        'precision' => 2,
        'subunit' => 5,
        'symbol' => 'Ar',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'MKD' => 
      array (
        'name' => 'Denar',
        'code' => 807,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'ден',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'MMK' => 
      array (
        'name' => 'Kyat',
        'code' => 104,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'K',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'MNT' => 
      array (
        'name' => 'Tugrik',
        'code' => 496,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₮',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'MOP' => 
      array (
        'name' => 'Pataca',
        'code' => 446,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'P',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'MRO' => 
      array (
        'name' => 'Ouguiya',
        'code' => 478,
        'precision' => 2,
        'subunit' => 5,
        'symbol' => 'UM',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'MUR' => 
      array (
        'name' => 'Mauritius Rupee',
        'code' => 480,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₨',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'MVR' => 
      array (
        'name' => 'Rufiyaa',
        'code' => 462,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'MVR',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'MWK' => 
      array (
        'name' => 'Kwacha',
        'code' => 454,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'MK',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'MXN' => 
      array (
        'name' => 'Mexican Peso',
        'code' => 484,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'MYR' => 
      array (
        'name' => 'Malaysian Ringgit',
        'code' => 458,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'RM',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'MZN' => 
      array (
        'name' => 'Mozambique Metical',
        'code' => 943,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'MTn',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'NAD' => 
      array (
        'name' => 'Namibia Dollar',
        'code' => 516,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'NGN' => 
      array (
        'name' => 'Naira',
        'code' => 566,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₦',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'NIO' => 
      array (
        'name' => 'Cordoba Oro',
        'code' => 558,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'C$',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'NOK' => 
      array (
        'name' => 'Norwegian Krone',
        'code' => 578,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'kr',
        'symbol_first' => false,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'NPR' => 
      array (
        'name' => 'Nepalese Rupee',
        'code' => 524,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₨',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'NZD' => 
      array (
        'name' => 'New Zealand Dollar',
        'code' => 554,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'OMR' => 
      array (
        'name' => 'Rial Omani',
        'code' => 512,
        'precision' => 3,
        'subunit' => 1000,
        'symbol' => 'ر.ع.',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'PAB' => 
      array (
        'name' => 'Balboa',
        'code' => 590,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'B/.',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'PEN' => 
      array (
        'name' => 'Sol',
        'code' => 604,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'S/',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'PGK' => 
      array (
        'name' => 'Kina',
        'code' => 598,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'K',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'PHP' => 
      array (
        'name' => 'Philippine Peso',
        'code' => 608,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₱',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'PKR' => 
      array (
        'name' => 'Pakistan Rupee',
        'code' => 586,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₨',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'PLN' => 
      array (
        'name' => 'Zloty',
        'code' => 985,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'zł',
        'symbol_first' => false,
        'decimal_mark' => ',',
        'thousands_separator' => ' ',
      ),
      'PYG' => 
      array (
        'name' => 'Guarani',
        'code' => 600,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => '₲',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'QAR' => 
      array (
        'name' => 'Qatari Rial',
        'code' => 634,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'ر.ق',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'RON' => 
      array (
        'name' => 'New Romanian Leu',
        'code' => 946,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Lei',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'RSD' => 
      array (
        'name' => 'Serbian Dinar',
        'code' => 941,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'РСД',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'RUB' => 
      array (
        'name' => 'Russian Ruble',
        'code' => 643,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₽',
        'symbol_first' => false,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'RWF' => 
      array (
        'name' => 'Rwanda Franc',
        'code' => 646,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'FRw',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'SAR' => 
      array (
        'name' => 'Saudi Riyal',
        'code' => 682,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'ر.س',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'SBD' => 
      array (
        'name' => 'Solomon Islands Dollar',
        'code' => 90,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'SCR' => 
      array (
        'name' => 'Seychelles Rupee',
        'code' => 690,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₨',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'SDG' => 
      array (
        'name' => 'Sudanese Pound',
        'code' => 938,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '£',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'SEK' => 
      array (
        'name' => 'Swedish Krona',
        'code' => 752,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'kr',
        'symbol_first' => false,
        'decimal_mark' => ',',
        'thousands_separator' => ' ',
      ),
      'SGD' => 
      array (
        'name' => 'Singapore Dollar',
        'code' => 702,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'SHP' => 
      array (
        'name' => 'Saint Helena Pound',
        'code' => 654,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '£',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'SLL' => 
      array (
        'name' => 'Leone',
        'code' => 694,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Le',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'SOS' => 
      array (
        'name' => 'Somali Shilling',
        'code' => 706,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Sh',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'SRD' => 
      array (
        'name' => 'Surinam Dollar',
        'code' => 968,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'SSP' => 
      array (
        'name' => 'South Sudanese Pound',
        'code' => 728,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '£',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'STD' => 
      array (
        'name' => 'Dobra',
        'code' => 678,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Db',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'SVC' => 
      array (
        'name' => 'El Salvador Colon',
        'code' => 222,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₡',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'SYP' => 
      array (
        'name' => 'Syrian Pound',
        'code' => 760,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '£S',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'SZL' => 
      array (
        'name' => 'Lilangeni',
        'code' => 748,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'E',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'THB' => 
      array (
        'name' => 'Baht',
        'code' => 764,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '฿',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'TJS' => 
      array (
        'name' => 'Somoni',
        'code' => 972,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'ЅМ',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'TMT' => 
      array (
        'name' => 'Turkmenistan New Manat',
        'code' => 934,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'T',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'TND' => 
      array (
        'name' => 'Tunisian Dinar',
        'code' => 788,
        'precision' => 3,
        'subunit' => 1000,
        'symbol' => 'د.ت',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'TOP' => 
      array (
        'name' => 'Pa’anga',
        'code' => 776,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'T$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'TRY' => 
      array (
        'name' => 'Turkish Lira',
        'code' => 949,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₺',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'TTD' => 
      array (
        'name' => 'Trinidad and Tobago Dollar',
        'code' => 780,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'TWD' => 
      array (
        'name' => 'New Taiwan Dollar',
        'code' => 901,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'TZS' => 
      array (
        'name' => 'Tanzanian Shilling',
        'code' => 834,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Sh',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'UAH' => 
      array (
        'name' => 'Hryvnia',
        'code' => 980,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '₴',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'UGX' => 
      array (
        'name' => 'Uganda Shilling',
        'code' => 800,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'USh',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'USD' => 
      array (
        'name' => 'US Dollar',
        'code' => 840,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'UYU' => 
      array (
        'name' => 'Peso Uruguayo',
        'code' => 858,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'UZS' => 
      array (
        'name' => 'Uzbekistan Sum',
        'code' => 860,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'лв',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'VEF' => 
      array (
        'name' => 'Bolivar',
        'code' => 937,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'Bs F',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'VND' => 
      array (
        'name' => 'Dong',
        'code' => 704,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => '₫',
        'symbol_first' => true,
        'decimal_mark' => ',',
        'thousands_separator' => '.',
      ),
      'VUV' => 
      array (
        'name' => 'Vatu',
        'code' => 548,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'Vt',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'WST' => 
      array (
        'name' => 'Tala',
        'code' => 882,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'T',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'XAF' => 
      array (
        'name' => 'CFA Franc BEAC',
        'code' => 950,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'Fr',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'XAG' => 
      array (
        'name' => 'Silver',
        'code' => 961,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'oz t',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'XAU' => 
      array (
        'name' => 'Gold',
        'code' => 959,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'oz t',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'XCD' => 
      array (
        'name' => 'East Caribbean Dollar',
        'code' => 951,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'XDR' => 
      array (
        'name' => 'SDR (Special Drawing Right)',
        'code' => 960,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'SDR',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'XOF' => 
      array (
        'name' => 'CFA Franc BCEAO',
        'code' => 952,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'FCFA',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'XPF' => 
      array (
        'name' => 'CFP Franc',
        'code' => 953,
        'precision' => 0,
        'subunit' => 1,
        'symbol' => 'Fr',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'YER' => 
      array (
        'name' => 'Yemeni Rial',
        'code' => 886,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '﷼',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'ZAR' => 
      array (
        'name' => 'Rand',
        'code' => 710,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'R',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'ZMW' => 
      array (
        'name' => 'Zambian Kwacha',
        'code' => 967,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => 'ZK',
        'symbol_first' => false,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
      'ZWL' => 
      array (
        'name' => 'Zimbabwe Dollar',
        'code' => 932,
        'precision' => 2,
        'subunit' => 100,
        'symbol' => '$',
        'symbol_first' => true,
        'decimal_mark' => '.',
        'thousands_separator' => ',',
      ),
    ),
  ),
  'notifications' => 
  array (
    'channels' => 
    array (
      'App\\Notifications\\Messages\\AdminUserRegistered' => 
      array (
        0 => 'mail',
      ),
      'App\\Notifications\\Messages\\NewsAdded' => 
      array (
        0 => 'mail',
      ),
      'App\\Notifications\\Messages\\PirepAccepted' => 
      array (
        0 => 'mail',
      ),
      'App\\Notifications\\Messages\\PirepRejected' => 
      array (
        0 => 'mail',
      ),
      'App\\Notifications\\Messages\\PirepFiled' => 
      array (
        0 => 'mail',
      ),
      'App\\Notifications\\Messages\\UserPending' => 
      array (
        0 => 'mail',
      ),
      'App\\Notifications\\Messages\\UserRegistered' => 
      array (
        0 => 'mail',
      ),
      'App\\Notifications\\Messages\\UserRejected' => 
      array (
        0 => 'mail',
      ),
    ),
  ),
  'opcache' => 
  array (
    'url' => 'https://localhost',
    'verify_ssl' => true,
    'headers' => 
    array (
    ),
    'directories' => 
    array (
      0 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\app',
      1 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\bootstrap',
      2 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\public',
      3 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\resources/lang',
      4 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\routes',
      5 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\storage/framework/views',
      6 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\vendor/appstract',
      7 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\vendor/composer',
      8 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\vendor/laravel/framework',
    ),
  ),
  'permission' => 
  array (
    'models' => 
    array (
      'permission' => 'Spatie\\Permission\\Models\\Permission',
      'role' => 'Spatie\\Permission\\Models\\Role',
    ),
    'table_names' => 
    array (
      'roles' => 'roles',
      'permissions' => 'permissions',
      'model_has_permissions' => 'model_has_permissions',
      'model_has_roles' => 'model_has_roles',
      'role_has_permissions' => 'role_has_permissions',
    ),
    'column_names' => 
    array (
      'role_pivot_key' => NULL,
      'permission_pivot_key' => NULL,
      'model_morph_key' => 'model_id',
      'team_foreign_key' => 'team_id',
    ),
    'register_permission_check_method' => true,
    'register_octane_reset_listener' => false,
    'events_enabled' => false,
    'teams' => false,
    'team_resolver' => 'Spatie\\Permission\\DefaultTeamResolver',
    'use_passport_client_credentials' => false,
    'display_permission_in_exception' => false,
    'display_role_in_exception' => false,
    'enable_wildcard_permission' => false,
    'cache' => 
    array (
      'expiration_time' => 
      \DateInterval::__set_state(array(
         'from_string' => true,
         'date_string' => '24 hours',
      )),
      'key' => 'spatie.permission.cache',
      'store' => 'default',
    ),
  ),
  'phpvms' => 
  array (
    'installed' => false,
    'avatar' => 
    array (
      'width' => '200',
      'height' => '200',
    ),
    'login_redirect' => '/dashboard',
    'registration_redirect' => '/profile',
    'metar_lookup' => 'App\\Services\\Metar\\AviationWeather',
    'airport_lookup' => 'App\\Services\\AirportLookup\\VaCentralLookup',
    'simbrief_url' => 'https://www.simbrief.com/ofp/flightplans/xml/{id}.xml',
    'simbrief_update_url' => 'https://www.simbrief.com/api/xml.fetcher.php?userid={sb_user_id}&static_id={sb_static_id}',
    'simbrief_airframes_url' => 'http://www.simbrief.com/api/inputs.airframes.json',
    'simbrief_layouts_url' => 'http://www.simbrief.com/api/inputs.list.json',
    'vacentral_api_key' => '',
    'vacentral_api_url' => 'https://api.vacentral.net',
    'news_feed_url' => 'http://forum.phpvms.net/rss/1-announcements-feed.xml/?',
    'version_file' => 'https://api.github.com/repos/nabeelio/phpvms/releases',
    'distrib_url' => 'http://downloads.phpvms.net/phpvms-{VERSION}.zip',
    'tld_list_url' => 'https://publicsuffix.org/list/public_suffix_list.dat',
    'kvp_storage_path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\app/kvp.json',
    'internal_units' => 
    array (
      'altitude' => 'feet',
      'distance' => 'nmi',
      'fuel' => 'lbs',
      'mass' => 'lbs',
      'temperature' => 'celsius',
      'velocity' => 'knots',
      'volume' => 'gallons',
    ),
    'error_root' => 'https://phpvms.net/errors',
    'docs' => 
    array (
      'root' => 'https://docs.phpvms.net',
      'cron' => '/installation/cron',
      'finances' => '/concepts/finances',
      'importing_legacy' => '/installation/importing',
      'load_factor' => '/operations/flights#load-factor',
      'subfleets' => '/concepts/basics#subfleets-and-aircraft',
      'installation' => '/installation',
    ),
    'registration' => 
    array (
      'email_verification' => true,
    ),
    'use_prefetching_in_admin' => false,
  ),
  'queue' => 
  array (
    'default' => 'sync',
    'connections' => 
    array (
      'sync' => 
      array (
        'driver' => 'sync',
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'jobs',
        'queue' => 'default',
        'retry_after' => 90,
      ),
      'beanstalkd' => 
      array (
        'driver' => 'beanstalkd',
        'host' => 'localhost',
        'queue' => 'default',
        'retry_after' => 90,
      ),
      'sqs' => 
      array (
        'driver' => 'sqs',
        'key' => 'your-public-key',
        'secret' => 'your-secret-key',
        'prefix' => 'https://sqs.us-east-1.amazonaws.com/your-account-id',
        'queue' => 'your-queue-name',
        'region' => 'us-east-1',
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => 'default',
        'retry_after' => 90,
      ),
    ),
    'batching' => 
    array (
      'database' => 'sqlite',
      'table' => 'job_batches',
    ),
    'failed' => 
    array (
      'database' => 'sqlite',
      'table' => 'failed_jobs',
    ),
    'worker' => true,
  ),
  'repository' => 
  array (
    'pagination' => 
    array (
      'limit' => 20,
    ),
    'fractal' => 
    array (
      'params' => 
      array (
        'include' => 'include',
      ),
      'serializer' => 'League\\Fractal\\Serializer\\DataArraySerializer',
    ),
    'cache' => 
    array (
      'enabled' => false,
      'minutes' => 30,
      'repository' => 'cache',
      'clean' => 
      array (
        'enabled' => true,
        'on' => 
        array (
          'create' => true,
          'update' => true,
          'delete' => true,
        ),
      ),
      'params' => 
      array (
        'skipCache' => 'skipCache',
      ),
      'allowed' => 
      array (
        'only' => NULL,
        'except' => NULL,
      ),
    ),
    'criteria' => 
    array (
      'acceptedConditions' => 
      array (
        0 => '=',
        1 => 'like',
      ),
      'params' => 
      array (
        'search' => 'search',
        'searchFields' => 'searchFields',
        'filter' => 'filter',
        'orderBy' => 'orderBy',
        'sortedBy' => 'sortedBy',
        'with' => 'with',
      ),
    ),
    'generator' => 
    array (
      'basePath' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\app',
      'rootNamespace' => 'App\\',
      'paths' => 
      array (
        'models' => 'Models',
        'repositories' => 'Repositories',
        'interfaces' => 'Repositories',
        'transformers' => 'Transformers',
        'presenters' => 'Presenters',
        'validators' => 'Validators',
        'controllers' => 'Http/Controllers',
        'provider' => 'RepositoryServiceProvider',
        'criteria' => 'Criteria',
        'stubsOverridePath' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\app',
      ),
    ),
  ),
  'self-update' => 
  array (
    'default' => 'vms',
    'version_installed' => '',
    'repository_types' => 
    array (
      'github' => 
      array (
        'type' => 'github',
        'repository_vendor' => 'nabeelio',
        'repository_name' => 'phpvms',
        'repository_url' => 'https://github.com/nabeelio/phpvms',
        'download_path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\app',
        'private_access_token' => '',
        'use_branch' => '',
      ),
    ),
    'mail_to' => 
    array (
      'address' => 'no-reply@phpvms.net',
      'name' => 'no name',
      'subject_update_available' => 'Update available',
      'subject_update_succeeded' => 'Update succeeded',
    ),
    'exclude_folders' => 
    array (
      0 => 'node_modules',
      1 => 'bootstrap/cache',
      2 => 'bower',
      3 => 'storage/app',
      4 => 'storage/framework',
      5 => 'storage/logs',
      6 => 'storage/self-update',
    ),
    'log_events' => true,
    'artisan_commands' => 
    array (
      'pre_update' => 
      array (
      ),
      'post_update' => 
      array (
      ),
    ),
  ),
  'services' => 
  array (
    'postmark' => 
    array (
      'token' => NULL,
    ),
    'resend' => 
    array (
      'key' => NULL,
    ),
    'ses' => 
    array (
      'key' => NULL,
      'secret' => NULL,
      'region' => 'us-east-1',
    ),
    'slack' => 
    array (
      'notifications' => 
      array (
        'bot_user_oauth_token' => NULL,
        'channel' => NULL,
      ),
    ),
    'mailgun' => 
    array (
      'domain' => NULL,
      'secret' => NULL,
      'endpoint' => 'api.mailgun.net',
    ),
    'discord' => 
    array (
      'enabled' => false,
      'client_id' => NULL,
      'client_secret' => NULL,
      'scopes' => 
      array (
      ),
      'redirect' => '/oauth/discord/callback',
      'bot_token' => NULL,
      'allow_gif_avatars' => true,
      'avatar_default_extension' => 'png',
    ),
    'vatsim' => 
    array (
      'enabled' => false,
      'client_id' => NULL,
      'client_secret' => NULL,
      'scopes' => 
      array (
      ),
      'redirect' => '/oauth/vatsim/callback',
      'test' => false,
    ),
    'ivao' => 
    array (
      'enabled' => false,
      'client_id' => NULL,
      'client_secret' => NULL,
      'scopes' => 
      array (
      ),
      'redirect' => '/oauth/ivao/callback',
    ),
  ),
  'session' => 
  array (
    'driver' => 'file',
    'lifetime' => 120,
    'expire_on_close' => false,
    'encrypt' => false,
    'files' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\framework/sessions',
    'connection' => 'mysql',
    'table' => 'sessions',
    'store' => NULL,
    'lottery' => 
    array (
      0 => 1,
      1 => 100,
    ),
    'cookie' => 'phpvms_session',
    'path' => '/',
    'domain' => NULL,
    'secure' => NULL,
    'http_only' => true,
    'same_site' => 'lax',
    'partitioned' => false,
  ),
  'themes' => 
  array (
    'themes_path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\resources\\views/layouts',
    'asset_not_found' => 'LOG_ERROR',
    'default' => 'seven',
    'cache' => true,
    'themes' => 
    array (
    ),
  ),
  'updater' => 
  array (
  ),
  'vacentral' => 
  array (
    'name' => 'vacentral',
    'address' => 'https://api.vacentral.net',
    'api_key' => '',
    'api_url' => 'https://api.vacentral.net',
  ),
  'view' => 
  array (
    'paths' => 
    array (
      0 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\resources\\views/layouts/seven',
      1 => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\resources\\views',
    ),
    'compiled' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\framework/views',
  ),
  'debugbar' => 
  array (
    'enabled' => NULL,
    'hide_empty_tabs' => true,
    'except' => 
    array (
      0 => 'telescope*',
      1 => 'horizon*',
    ),
    'storage' => 
    array (
      'enabled' => true,
      'open' => NULL,
      'driver' => 'file',
      'path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7/storage\\debugbar',
      'connection' => NULL,
      'provider' => '',
      'hostname' => '127.0.0.1',
      'port' => 2304,
    ),
    'editor' => 'phpstorm',
    'remote_sites_path' => NULL,
    'local_sites_path' => NULL,
    'include_vendors' => true,
    'capture_ajax' => true,
    'add_ajax_timing' => false,
    'ajax_handler_auto_show' => true,
    'ajax_handler_enable_tab' => true,
    'defer_datasets' => false,
    'error_handler' => false,
    'clockwork' => false,
    'collectors' => 
    array (
      'phpinfo' => false,
      'messages' => true,
      'time' => true,
      'memory' => true,
      'exceptions' => true,
      'log' => true,
      'db' => true,
      'views' => true,
      'route' => false,
      'auth' => false,
      'gate' => true,
      'session' => false,
      'symfony_request' => true,
      'mail' => true,
      'laravel' => true,
      'events' => false,
      'default_request' => false,
      'logs' => false,
      'files' => false,
      'config' => false,
      'cache' => false,
      'models' => true,
      'livewire' => true,
      'jobs' => false,
      'pennant' => false,
    ),
    'options' => 
    array (
      'time' => 
      array (
        'memory_usage' => false,
      ),
      'messages' => 
      array (
        'trace' => true,
        'capture_dumps' => false,
      ),
      'memory' => 
      array (
        'reset_peak' => false,
        'with_baseline' => false,
        'precision' => 0,
      ),
      'auth' => 
      array (
        'show_name' => true,
        'show_guards' => true,
      ),
      'gate' => 
      array (
        'trace' => false,
      ),
      'db' => 
      array (
        'with_params' => true,
        'exclude_paths' => 
        array (
        ),
        'backtrace' => true,
        'backtrace_exclude_paths' => 
        array (
        ),
        'timeline' => false,
        'duration_background' => true,
        'explain' => 
        array (
          'enabled' => false,
        ),
        'hints' => false,
        'show_copy' => true,
        'slow_threshold' => false,
        'memory_usage' => false,
        'soft_limit' => 100,
        'hard_limit' => 500,
      ),
      'mail' => 
      array (
        'timeline' => true,
        'show_body' => true,
      ),
      'views' => 
      array (
        'timeline' => true,
        'data' => false,
        'group' => 50,
        'inertia_pages' => 'js/Pages',
        'exclude_paths' => 
        array (
          0 => 'vendor/filament',
        ),
      ),
      'route' => 
      array (
        'label' => true,
      ),
      'session' => 
      array (
        'hiddens' => 
        array (
        ),
      ),
      'symfony_request' => 
      array (
        'label' => true,
        'hiddens' => 
        array (
        ),
      ),
      'events' => 
      array (
        'data' => false,
        'excluded' => 
        array (
        ),
      ),
      'logs' => 
      array (
        'file' => NULL,
      ),
      'cache' => 
      array (
        'values' => true,
      ),
    ),
    'inject' => true,
    'route_prefix' => '_debugbar',
    'route_middleware' => 
    array (
    ),
    'route_domain' => NULL,
    'theme' => 'auto',
    'debug_backtrace_limit' => 50,
  ),
  'blade-heroicons' => 
  array (
    'prefix' => 'heroicon',
    'fallback' => '',
    'class' => '',
    'attributes' => 
    array (
    ),
  ),
  'blade-icons' => 
  array (
    'sets' => 
    array (
    ),
    'class' => '',
    'attributes' => 
    array (
    ),
    'fallback' => '',
    'components' => 
    array (
      'disabled' => false,
      'default' => 'icon',
    ),
  ),
  'image' => 
  array (
    'driver' => 'gd',
  ),
  'migrations-generator' => 
  array (
    'migration_template_path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\vendor\\kitloong\\laravel-migrations-generator\\config/../stubs/migration.generate.stub',
    'migration_target_path' => 'C:\\Users\\adero\\Vscode Code\\Hosted\\airjamaicavirtual\\phpvms7\\database/migrations',
    'filename_pattern' => 
    array (
      'table' => '[datetime]_create_[name]_table.php',
      'view' => '[datetime]_create_[name]_view.php',
      'procedure' => '[datetime]_create_[name]_proc.php',
      'foreign_key' => '[datetime]_add_foreign_keys_to_[name]_table.php',
    ),
  ),
  'mailersend-driver' => 
  array (
    'api_key' => NULL,
    'host' => 'api.mailersend.com',
    'protocol' => 'https',
    'api_path' => 'v1',
  ),
  'smartcars3phpvms7api' => 
  array (
    'name' => 'SmartCARS3phpVMS7Api',
  ),
  'eloquent-has-many-deep' => 
  array (
    'ide_helper_enabled' => true,
  ),
);
