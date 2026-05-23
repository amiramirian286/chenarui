<?php return array (
  2 => 'broadcasting',
  4 => 'concurrency',
  5 => 'cors',
  8 => 'hashing',
  14 => 'view',
  'app' => 
  array (
    'name' => 'شرکت برنامه نویسی چنار خیام',
    'env' => 'local',
    'debug' => true,
    'url' => 'http://192.168.21.198:8000',
    'frontend_url' => 'http://localhost:3000',
    'asset_url' => NULL,
    'timezone' => 'UTC',
    'locale' => 'fa',
    'fallback_locale' => 'fa',
    'faker_locale' => 'fa_US',
    'cipher' => 'AES-256-CBC',
    'key' => 'base64:8BPwW+gKinpD5vx2Fi8L/aq44MHiYlk1MSRYjTV4Pkg=',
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
      23 => 'App\\Providers\\AppServiceProvider',
      24 => 'App\\Providers\\Filament\\AdminPanelProvider',
      25 => 'App\\Providers\\ViewServiceProvider',
      26 => 'App\\Providers\\ViewServiceProvider',
    ),
    'aliases' => 
    array (
      'App' => 'Illuminate\\Support\\Facades\\App',
      'Arr' => 'Illuminate\\Support\\Arr',
      'Artisan' => 'Illuminate\\Support\\Facades\\Artisan',
      'Auth' => 'Illuminate\\Support\\Facades\\Auth',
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
      'URL' => 'Illuminate\\Support\\Facades\\URL',
      'Uri' => 'Illuminate\\Support\\Uri',
      'Validator' => 'Illuminate\\Support\\Facades\\Validator',
      'View' => 'Illuminate\\Support\\Facades\\View',
      'Vite' => 'Illuminate\\Support\\Facades\\Vite',
    ),
    'shop_name' => 'شرکت برنامه نویسی چنار خیام',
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
      'admin' => 
      array (
        'driver' => 'session',
        'provider' => 'admins',
      ),
    ),
    'providers' => 
    array (
      'users' => 
      array (
        'driver' => 'eloquent',
        'model' => 'App\\Models\\User',
      ),
      'admins' => 
      array (
        'driver' => 'eloquent',
        'model' => 'App\\Models\\Admin',
      ),
    ),
    'passwords' => 
    array (
      'users' => 
      array (
        'provider' => 'users',
        'table' => 'password_reset_tokens',
        'expire' => 60,
        'throttle' => 60,
      ),
    ),
    'password_timeout' => 10800,
  ),
  'cache' => 
  array (
    'default' => 'database',
    'stores' => 
    array (
      'array' => 
      array (
        'driver' => 'array',
        'serialize' => false,
      ),
      'database' => 
      array (
        'driver' => 'database',
        'connection' => NULL,
        'table' => 'cache',
        'lock_connection' => NULL,
        'lock_table' => NULL,
      ),
      'file' => 
      array (
        'driver' => 'file',
        'path' => 'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\storage\\framework/cache/data',
        'lock_path' => 'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\storage\\framework/cache/data',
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
        'connection' => 'cache',
        'lock_connection' => 'default',
      ),
      'dynamodb' => 
      array (
        'driver' => 'dynamodb',
        'key' => '',
        'secret' => '',
        'region' => 'us-east-1',
        'table' => 'cache',
        'endpoint' => NULL,
      ),
      'octane' => 
      array (
        'driver' => 'octane',
      ),
    ),
    'prefix' => 'shrkt_brnamh_noysy_chnar_khyam_cache_',
  ),
  'database' => 
  array (
    'default' => 'mysql',
    'connections' => 
    array (
      'sqlite' => 
      array (
        'driver' => 'sqlite',
        'url' => NULL,
        'database' => 'chenarkhayyam',
        'prefix' => '',
        'foreign_key_constraints' => true,
        'busy_timeout' => NULL,
        'journal_mode' => NULL,
        'synchronous' => NULL,
      ),
      'mysql' => 
      array (
        'driver' => 'mysql',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'chenarkhayyam',
        'username' => 'root',
        'password' => '',
        'unix_socket' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'prefix_indexes' => true,
        'strict' => true,
        'engine' => 'InnoDB',
        'options' => 
        array (
        ),
      ),
      'mariadb' => 
      array (
        'driver' => 'mariadb',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'chenarkhayyam',
        'username' => 'root',
        'password' => '',
        'unix_socket' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'prefix_indexes' => true,
        'strict' => true,
        'engine' => 'InnoDB',
        'options' => 
        array (
        ),
      ),
      'pgsql' => 
      array (
        'driver' => 'pgsql',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'chenarkhayyam',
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
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'chenarkhayyam',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
      ),
    ),
    'migrations' => 
    array (
      'table' => 'migrations',
      'update_date_on_publish' => true,
    ),
    'redis' => 
    array (
      'client' => 'phpredis',
      'options' => 
      array (
        'cluster' => 'redis',
        'prefix' => 'shrkt_brnamh_noysy_chnar_khyam_database_',
        'persistent' => false,
      ),
      'default' => 
      array (
        'url' => NULL,
        'host' => '127.0.0.1',
        'username' => NULL,
        'password' => NULL,
        'port' => '6379',
        'database' => '0',
      ),
      'cache' => 
      array (
        'url' => NULL,
        'host' => '127.0.0.1',
        'username' => NULL,
        'password' => NULL,
        'port' => '6379',
        'database' => '1',
      ),
    ),
  ),
  'eloquent-sortable' => 
  array (
    'order_column_name' => 'order_column',
    'sort_when_creating' => true,
    'ignore_timestamps' => false,
  ),
  'filament-forms-tinyeditor' => 
  array (
    'profiles' => 
    array (
      'default' => 
      array (
        'plugins' => 'advlist autoresize codesample directionality emoticons fullscreen hr image imagetools link lists media table toc wordcount',
        'toolbar' => 'undo redo removeformat | formatselect fontsizeselect | bold italic | rtl ltr | alignjustify alignright aligncenter alignleft | numlist bullist | forecolor backcolor | blockquote table toc hr | image link media codesample emoticons | wordcount fullscreen',
        'upload_directory' => NULL,
      ),
      'simple' => 
      array (
        'plugins' => 'autoresize directionality emoticons link wordcount',
        'toolbar' => 'removeformat | bold italic | rtl ltr | link emoticons',
        'upload_directory' => NULL,
      ),
      'template' => 
      array (
        'plugins' => 'autoresize template',
        'toolbar' => 'template',
        'upload_directory' => NULL,
      ),
    ),
    'templates' => 
    array (
      'example' => 
      array (
        0 => 
        array (
          'title' => 'Some title 1',
          'description' => 'Some desc 1',
          'content' => 'My content',
        ),
        1 => 
        array (
          'title' => 'Some title 2',
          'description' => 'Some desc 2',
          'url' => 'http://localhost',
        ),
      ),
    ),
  ),
  'filesystems' => 
  array (
    'default' => 'local',
    'disks' => 
    array (
      'local' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\storage\\app/private',
        'serve' => true,
        'throw' => false,
        'report' => false,
      ),
      'public' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\storage\\app/public',
        'url' => 'http://192.168.21.198:8000/storage',
        'visibility' => 'public',
        'throw' => false,
        'report' => false,
      ),
      's3' => 
      array (
        'driver' => 's3',
        'key' => '',
        'secret' => '',
        'region' => 'us-east-1',
        'bucket' => '',
        'url' => NULL,
        'endpoint' => NULL,
        'use_path_style_endpoint' => false,
        'throw' => false,
        'report' => false,
      ),
    ),
    'links' => 
    array (
      'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\public\\storage' => 'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\storage\\app/public',
    ),
  ),
  'logging' => 
  array (
    'default' => 'stack',
    'deprecations' => 
    array (
      'channel' => NULL,
      'trace' => false,
    ),
    'channels' => 
    array (
      'stack' => 
      array (
        'driver' => 'stack',
        'channels' => 
        array (
          0 => 'single',
        ),
        'ignore_exceptions' => false,
      ),
      'single' => 
      array (
        'driver' => 'single',
        'path' => 'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\storage\\logs/laravel.log',
        'level' => 'debug',
        'replace_placeholders' => true,
      ),
      'daily' => 
      array (
        'driver' => 'daily',
        'path' => 'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\storage\\logs/laravel.log',
        'level' => 'debug',
        'days' => 14,
        'replace_placeholders' => true,
      ),
      'slack' => 
      array (
        'driver' => 'slack',
        'url' => NULL,
        'username' => 'Laravel Log',
        'emoji' => ':boom:',
        'level' => 'debug',
        'replace_placeholders' => true,
      ),
      'papertrail' => 
      array (
        'driver' => 'monolog',
        'level' => 'debug',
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
        'level' => 'debug',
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
        'level' => 'debug',
        'facility' => 8,
        'replace_placeholders' => true,
      ),
      'errorlog' => 
      array (
        'driver' => 'errorlog',
        'level' => 'debug',
        'replace_placeholders' => true,
      ),
      'null' => 
      array (
        'driver' => 'monolog',
        'handler' => 'Monolog\\Handler\\NullHandler',
      ),
      'emergency' => 
      array (
        'path' => 'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\storage\\logs/laravel.log',
      ),
    ),
  ),
  'mail' => 
  array (
    'default' => 'log',
    'mailers' => 
    array (
      'smtp' => 
      array (
        'transport' => 'smtp',
        'scheme' => NULL,
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '2525',
        'username' => NULL,
        'password' => NULL,
        'timeout' => NULL,
        'local_domain' => '192.168.21.198',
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
        'path' => '/usr/sbin/sendmail -bs -i',
      ),
      'log' => 
      array (
        'transport' => 'log',
        'channel' => NULL,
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
    ),
    'from' => 
    array (
      'address' => 'hello@example.com',
      'name' => 'شرکت برنامه نویسی چنار خیام',
    ),
    'markdown' => 
    array (
      'theme' => 'default',
      'paths' => 
      array (
        0 => 'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\resources\\views/vendor/mail',
      ),
    ),
  ),
  'payment' => 
  array (
    'default' => 'zarinpal',
    'drivers' => 
    array (
      'local' => 
      array (
        'callbackUrl' => '/callback',
        'title' => 'درگاه پرداخت تست',
        'description' => 'این درگاه *صرفا* برای تست صحت روند پرداخت و لغو پرداخت میباشد',
        'orderLabel' => 'شماره سفارش',
        'amountLabel' => 'مبلغ قابل پرداخت',
        'payButton' => 'پرداخت موفق',
        'cancelButton' => 'پرداخت ناموفق',
      ),
      'gooyapay' => 
      array (
        'apiPurchaseUrl' => 'https://gooyapay.ir/webservice/rest/PaymentRequest',
        'apiVerificationUrl' => 'https://gooyapay.ir/webservice/rest/PaymentVerification',
        'apiPaymentUrl' => 'https://gooyapay.ir/startPay/',
        'merchantId' => 'XXXX-XXXX-XXXX-XXXXXXXXXXXXXXXXXXXXX',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'currency' => 'T',
      ),
      'fanavacard' => 
      array (
        'baseUri' => 'https://fcp.shaparak.ir',
        'apiPaymentUrl' => '_ipgw_//payment/',
        'apiPurchaseUrl' => 'ref-payment/RestServices/mts/generateTokenWithNoSign/',
        'apiVerificationUrl' => 'ref-payment/RestServices/mts/verifyMerchantTrans/',
        'apiReverseAmountUrl' => 'ref-payment/RestServices/mts/reverseMerchantTrans/',
        'username' => 'xxxxxxx',
        'password' => 'xxxxxxx',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'currency' => 'T',
      ),
      'atipay' => 
      array (
        'atipayTokenUrl' => 'https://mipg.atipay.net/v1/get-token',
        'atipayRedirectGatewayUrl' => 'https://mipg.atipay.net/v1/redirect-to-gateway',
        'atipayVerifyUrl' => 'https://mipg.atipay.net/v1/verify-payment',
        'apikey' => '',
        'currency' => 'R',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using Atipay',
      ),
      'asanpardakht' => 
      array (
        'apiPaymentUrl' => 'https://asan.shaparak.ir',
        'apiRestPaymentUrl' => 'https://ipgrest.asanpardakht.ir/v1/',
        'username' => '',
        'password' => '',
        'merchantConfigID' => '',
        'currency' => 'T',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using asanpardakht',
      ),
      'behpardakht' => 
      array (
        'apiPurchaseUrl' => 'https://bpm.shaparak.ir/pgwchannel/services/pgw?wsdl',
        'apiPaymentUrl' => 'https://bpm.shaparak.ir/pgwchannel/startpay.mellat',
        'apiVerificationUrl' => 'https://bpm.shaparak.ir/pgwchannel/services/pgw?wsdl',
        'terminalId' => '',
        'username' => '',
        'password' => '',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using behpardakht',
        'currency' => 'T',
        'cumulativeDynamicPayStatus' => false,
      ),
      'digipay' => 
      array (
        'apiPaymentUrl' => 'https://api.mydigipay.com',
        'username' => 'username',
        'password' => 'password',
        'client_id' => '',
        'client_secret' => '',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'currency' => 'R',
      ),
      'etebarino' => 
      array (
        'apiPurchaseUrl' => 'https://api.etebarino.com/public/merchant/request-payment',
        'apiPaymentUrl' => 'https://panel.etebarino.com/gateway/public/ipg',
        'apiVerificationUrl' => 'https://api.etebarino.com/public/merchant/verify-payment',
        'merchantId' => '',
        'terminalId' => '',
        'username' => '',
        'password' => '',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using etebarino',
      ),
      'irandargah' => 
      array (
        'apiPurchaseUrl' => 'https://dargaah.com/payment',
        'apiPaymentUrl' => 'https://dargaah.com/ird/startpay/',
        'apiVerificationUrl' => 'https://dargaah.com/verification',
        'sandboxApiPurchaseUrl' => ' https://dargaah.com/sandbox/payment',
        'sandboxApiPaymentUrl' => 'https://dargaah.com/sandbox/ird/startpay/',
        'sandboxApiVerificationUrl' => 'https://dargaah.com/sandbox/verification',
        'sandbox' => false,
        'merchantId' => '',
        'callbackUrl' => '',
        'currency' => 'R',
      ),
      'irankish' => 
      array (
        'apiPurchaseUrl' => 'https://ikc.shaparak.ir/api/v3/tokenization/make',
        'apiPaymentUrl' => 'https://ikc.shaparak.ir/iuiv3/IPG/Index/',
        'apiVerificationUrl' => 'https://ikc.shaparak.ir/api/v3/confirmation/purchase',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using irankish',
        'terminalId' => '',
        'password' => '',
        'acceptorId' => '',
        'pubKey' => '',
        'currency' => 'T',
      ),
      'jibit' => 
      array (
        'apiPaymentUrl' => 'https://napi.jibit.ir/ppg/v3',
        'apiKey' => '',
        'apiSecret' => '',
        'tokenStoragePath' => 'jibit/',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using jibit',
        'currency' => 'T',
      ),
      'nextpay' => 
      array (
        'apiPurchaseUrl' => 'https://nextpay.org/nx/gateway/token',
        'apiPaymentUrl' => 'https://nextpay.org/nx/gateway/payment/',
        'apiVerificationUrl' => 'https://nextpay.org/nx/gateway/verify',
        'merchantId' => '',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using nextpay',
        'currency' => 'T',
      ),
      'omidpay' => 
      array (
        'apiGenerateTokenUrl' => 'https://ref.sayancard.ir/ref-payment/RestServices/mts/generateTokenWithNoSign/',
        'apiPaymentUrl' => 'https://say.shaparak.ir/_ipgw_/MainTemplate/payment/',
        'apiVerificationUrl' => 'https://ref.sayancard.ir/ref-payment/RestServices/mts/verifyMerchantTrans/',
        'username' => '',
        'merchantId' => '',
        'password' => '',
        'callbackUrl' => '',
        'description' => 'payment using omidpay',
        'currency' => 'T',
      ),
      'parsian' => 
      array (
        'apiPurchaseUrl' => 'https://pec.shaparak.ir/NewIPGServices/Sale/SaleService.asmx?wsdl',
        'apiPaymentUrl' => 'https://pec.shaparak.ir/NewIPG/',
        'apiVerificationUrl' => 'https://pec.shaparak.ir/NewIPGServices/Confirm/ConfirmService.asmx?wsdl',
        'merchantId' => '',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using parsian',
        'currency' => 'T',
      ),
      'parspal' => 
      array (
        'apiPurchaseUrl' => 'https://api.parspal.com/v1/payment/request',
        'apiVerificationUrl' => 'https://api.parspal.com/v1/payment/verify',
        'sandboxApiPurchaseUrl' => ' https://sandbox.api.parspal.com/v1/payment/request',
        'sandboxApiVerificationUrl' => 'https://sandbox.api.parspal.com/v1/payment/verify',
        'cachePath' => 'parspal/',
        'cacheExpireTTL' => 3600,
        'sandbox' => false,
        'merchantId' => '',
        'callbackUrl' => '',
        'currency' => 'T',
      ),
      'pasargad' => 
      array (
        'baseUrl' => 'https://pep.shaparak.ir/dorsa1',
        'userName' => '',
        'password' => '',
        'merchantId' => '',
        'terminalCode' => '',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'currency' => 'T',
      ),
      'paypal' => 
      array (
        'accessTokenUrl' => 'https://api-m.paypal.com/v1/oauth2/token',
        'purchaseUrl' => 'https://api-m.paypal.com/v2/checkout/orders',
        'paymentUrl' => 'https://www.paypal.com/checkoutnow?token=',
        'verificationUrl' => 'https://api-m.paypal.com/v2/checkout/orders/{order_id}/capture',
        'sandboxAccessTokenUrl' => 'https://api-m.sandbox.paypal.com/v1/oauth2/token',
        'sandboxPurchaseUrl' => 'https://api-m.sandbox.paypal.com/v2/checkout/orders',
        'sandboxPaymentUrl' => 'https://www.sandbox.paypal.com/checkoutnow?token=',
        'sandboxVerificationUrl' => 'https://api-m.sandbox.paypal.com/v2/checkout/orders/{order_id}/capture',
        'mode' => 'normal',
        'clientId' => '',
        'clientSecret' => '',
        'callbackUrl' => 'https://yoursite.com/path/to',
        'currency' => 'USD',
      ),
      'payping' => 
      array (
        'apiPurchaseUrl' => 'https://api.payping.ir/v3/pay/',
        'apiPaymentUrl' => 'https://api.payping.ir/v3/pay/start/',
        'apiVerificationUrl' => 'https://api.payping.ir/v3/pay/verify/',
        'merchantId' => '',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using payping',
        'currency' => 'T',
      ),
      'paystar' => 
      array (
        'apiPurchaseUrl' => 'https://core.paystar.ir/api/pardakht/create/',
        'apiPaymentUrl' => 'https://core.paystar.ir/api/pardakht/payment/',
        'apiVerificationUrl' => 'https://core.paystar.ir/api/pardakht/verify/',
        'gatewayId' => '',
        'signKey' => '',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using paystar',
        'currency' => 'R',
      ),
      'poolam' => 
      array (
        'apiPurchaseUrl' => 'https://poolam.ir/invoice/request/',
        'apiPaymentUrl' => 'https://poolam.ir/invoice/pay/',
        'apiVerificationUrl' => 'https://poolam.ir/invoice/check/',
        'merchantId' => '',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using poolam',
        'currency' => 'T',
      ),
      'pna' => 
      array (
        'apiNormalSale' => 'https://pna.shaparak.ir/mhipg/api/Payment/NormalSale',
        'apiPaymentUrl' => 'https://pna.shaparak.ir/mhui/home/index/',
        'apiConfirmationUrl' => 'https://pna.shaparak.ir/mhipg/api/Payment/confirm',
        'CorporationPin' => '',
        'currency' => 'R',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using pna',
      ),
      'sadad' => 
      array (
        'apiPaymentByMultiIdentityUrl' => 'https://sadad.shaparak.ir/VPG/api/v0/PaymentByMultiIdentityRequest',
        'apiPaymentByIdentityUrl' => 'https://sadad.shaparak.ir/api/v0/PaymentByIdentity/PaymentRequest',
        'apiPaymentUrl' => 'https://sadad.shaparak.ir/api/v0/Request/PaymentRequest',
        'apiPurchaseUrl' => 'https://sadad.shaparak.ir/Purchase',
        'apiVerificationUrl' => 'https://sadad.shaparak.ir/VPG/api/v0/Advice/Verify',
        'key' => '',
        'merchantId' => '',
        'terminalId' => '',
        'callbackUrl' => '',
        'currency' => 'T',
        'mode' => 'normal',
        'PaymentIdentity' => '',
        'MultiIdentityRows' => 
        array (
          0 => 
          array (
            'IbanNumber' => '',
            'Amount' => 0,
            'PaymentIdentity' => '',
          ),
        ),
        'description' => 'payment using sadad',
      ),
      'saman' => 
      array (
        'apiPurchaseUrl' => 'https://sep.shaparak.ir/Payments/InitPayment.asmx?WSDL',
        'apiPaymentUrl' => 'https://sep.shaparak.ir/payment.aspx',
        'apiVerificationUrl' => 'https://sep.shaparak.ir/payments/referencepayment.asmx?WSDL',
        'merchantId' => '',
        'password' => '',
        'callbackUrl' => '',
        'description' => 'payment using saman',
        'currency' => 'T',
      ),
      'sep' => 
      array (
        'apiGetToken' => 'https://sep.shaparak.ir/onlinepg/onlinepg',
        'apiPaymentUrl' => 'https://sep.shaparak.ir/OnlinePG/OnlinePG',
        'apiVerificationUrl' => 'https://sep.shaparak.ir/verifyTxnRandomSessionkey/ipg/VerifyTransaction',
        'terminalId' => '',
        'callbackUrl' => '',
        'description' => 'Saman Electronic Payment for Saderat & Keshavarzi',
        'currency' => 'T',
      ),
      'sepehr' => 
      array (
        'apiGetToken' => 'https://sepehr.shaparak.ir:8081/V1/PeymentApi/GetToken',
        'apiPaymentUrl' => 'https://sepehr.shaparak.ir:8080/Pay',
        'apiVerificationUrl' => 'https://sepehr.shaparak.ir:8081/V1/PeymentApi/Advice',
        'terminalId' => '',
        'callbackUrl' => '',
        'description' => 'payment using sepehr(saderat)',
        'currency' => 'T',
      ),
      'yekpay' => 
      array (
        'apiPurchaseUrl' => 'https://gate.yekpay.com/api/payment/server?wsdl',
        'apiPaymentUrl' => 'https://gate.yekpay.com/api/payment/start/',
        'apiVerificationUrl' => 'https://gate.yekpay.com/api/payment/server?wsdl',
        'fromCurrencyCode' => 978,
        'toCurrencyCode' => 364,
        'merchantId' => '',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using yekpay',
      ),
      'zarinpal' => 
      array (
        'apiPurchaseUrl' => 'https://api.zarinpal.com/pg/v4/payment/request.json',
        'apiPaymentUrl' => 'https://www.zarinpal.com/pg/StartPay/',
        'apiVerificationUrl' => 'https://api.zarinpal.com/pg/v4/payment/verify.json',
        'sandboxApiPurchaseUrl' => 'https://sandbox.zarinpal.com/pg/v4/payment/request.json',
        'sandboxApiPaymentUrl' => 'https://sandbox.zarinpal.com/pg/StartPay/',
        'sandboxApiVerificationUrl' => 'https://sandbox.zarinpal.com/pg/v4/payment/verify.json',
        'zaringateApiPurchaseUrl' => 'https://ir.zarinpal.com/pg/services/WebGate/wsdl',
        'zaringateApiPaymentUrl' => 'https://www.zarinpal.com/pg/StartPay/:authority/ZarinGate',
        'zaringateApiVerificationUrl' => 'https://ir.zarinpal.com/pg/services/WebGate/wsdl',
        'mode' => 'sandbox',
        'merchantId' => '00000000-0000-0000-0000-000000000000',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using zarinpal',
        'currency' => 'T',
      ),
      'zibal' => 
      array (
        'apiPurchaseUrl' => 'https://gateway.zibal.ir/v1/request',
        'apiPaymentUrl' => 'https://gateway.zibal.ir/start/',
        'apiVerificationUrl' => 'https://gateway.zibal.ir/v1/verify',
        'mode' => 'normal',
        'merchantId' => '',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using zibal',
        'currency' => 'T',
      ),
      'sepordeh' => 
      array (
        'apiPurchaseUrl' => 'https://sepordeh.com/merchant/invoices/add',
        'apiPaymentUrl' => 'https://sepordeh.com/merchant/invoices/pay/id:',
        'apiDirectPaymentUrl' => 'https://sepordeh.com/merchant/invoices/pay/automatic:true/id:',
        'apiVerificationUrl' => 'https://sepordeh.com/merchant/invoices/verify',
        'mode' => 'normal',
        'merchantId' => '',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using sepordeh',
        'currency' => 'T',
      ),
      'rayanpay' => 
      array (
        'apiPurchaseUrl' => 'https://bpm.shaparak.ir/pgwchannel/startpay.mellat',
        'apiTokenUrl' => 'https://pms.rayanpay.com/api/v1/auth/token/generate',
        'apiPayStart' => 'https://pms.rayanpay.com/api/v1/ipg/payment/start',
        'apiPayVerify' => 'https://pms.rayanpay.com/api/v1/ipg/payment/response/parse',
        'username' => '',
        'client_id' => '',
        'password' => '',
        'callbackUrl' => '',
        'currency' => 'R',
      ),
      'shepa' => 
      array (
        'apiPurchaseUrl' => 'https://merchant.shepa.com/api/v1/token',
        'apiPaymentUrl' => 'https://merchant.shepa.com/v1/',
        'apiVerificationUrl' => 'https://merchant.shepa.com/api/v1/verify',
        'sandboxApiPurchaseUrl' => 'https://sandbox.shepa.com/api/v1/token',
        'sandboxApiPaymentUrl' => 'https://sandbox.shepa.com/v1/',
        'sandboxApiVerificationUrl' => 'https://sandbox.shepa.com/api/v1/verify',
        'sandbox' => false,
        'merchantId' => '',
        'callbackUrl' => '',
        'currency' => 'R',
      ),
      'sizpay' => 
      array (
        'apiPurchaseUrl' => 'https://rt.sizpay.ir/KimiaIPGRouteService.asmx?WSDL',
        'apiPaymentUrl' => 'https://rt.sizpay.ir/Route/Payment',
        'apiVerificationUrl' => 'https://rt.sizpay.ir/KimiaIPGRouteService.asmx?WSDL',
        'merchantId' => '',
        'terminal' => '',
        'username' => '',
        'password' => '',
        'SignData' => '',
        'callbackUrl' => '',
        'currency' => 'R',
      ),
      'vandar' => 
      array (
        'apiPurchaseUrl' => 'https://ipg.vandar.io/api/v3/send',
        'apiPaymentUrl' => 'https://ipg.vandar.io/v3/',
        'apiVerificationUrl' => 'https://ipg.vandar.io/api/v3/verify',
        'callbackUrl' => '',
        'merchantId' => '',
        'description' => 'payment using Vandar',
        'currency' => 'T',
      ),
      'aqayepardakht' => 
      array (
        'apiPurchaseUrl' => 'https://panel.aqayepardakht.ir/api/v2/create',
        'apiPaymentUrl' => 'https://panel.aqayepardakht.ir/startpay/',
        'apiPaymentUrlSandbox' => 'https://panel.aqayepardakht.ir/startpay/sandbox/',
        'apiVerificationUrl' => 'https://panel.aqayepardakht.ir/api/v2/verify',
        'mode' => 'normal',
        'callbackUrl' => '',
        'pin' => '',
        'invoice_id' => '',
        'mobile' => '',
        'email' => '',
        'description' => 'payment using Aqayepardakht',
        'currency' => 'T',
      ),
      'azki' => 
      array (
        'apiPaymentUrl' => 'https://api.azkivam.com',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'fallbackUrl' => 'http://yoursite.com/path/to',
        'merchantId' => '',
        'key' => '',
        'currency' => 'T',
        'description' => 'payment using azki',
      ),
      'payfa' => 
      array (
        'apiPurchaseUrl' => 'https://payment.payfa.com/v2/api/Transaction/Request',
        'apiPaymentUrl' => 'https://payment.payfa.ir/v2/api/Transaction/Pay/',
        'apiVerificationUrl' => 'https://payment.payfa.com/v2/api/Transaction/Verify/',
        'callbackUrl' => '',
        'apiKey' => '',
        'currency' => 'T',
      ),
      'toman' => 
      array (
        'base_url' => 'https://escrow-api.toman.ir/api/v1',
        'shop_slug' => '',
        'auth_code' => '',
        'data' => '',
      ),
      'bitpay' => 
      array (
        'apiPurchaseUrl' => 'https://bitpay.ir/payment/gateway-send',
        'apiPaymentUrl' => 'https://bitpay.ir/payment/gateway-{id_get}-get',
        'apiVerificationUrl' => 'https://bitpay.ir/payment/gateway-result-second',
        'callbackUrl' => '',
        'api_token' => '',
        'description' => 'payment using Bitpay',
        'currency' => 'R',
      ),
      'minipay' => 
      array (
        'apiPurchaseUrl' => 'https://v1.minipay.me/api/pg/request/',
        'apiPaymentUrl' => 'https://ipg.minipay.me/',
        'apiVerificationUrl' => 'https://v1.minipay.me/api/pg/verify/',
        'merchantId' => '',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using Minipay.',
        'currency' => 'T',
      ),
      'snapppay' => 
      array (
        'apiPaymentUrl' => 'https://fms-gateway-staging.apps.public.teh-1.snappcloud.io',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'username' => 'username',
        'password' => 'password',
        'client_id' => '',
        'client_secret' => '',
        'description' => 'payment using Snapp Pay.',
        'currency' => 'T',
      ),
      'daracard' => 
      array (
        'apiPurchaseUrl' => 'https://ipg.daracard.co/api/v0/Request/PaymentRequest/',
        'getAction' => 'https://ipg.daracard.co/#/purchase/',
        'apiPaymentUrl' => 'https://ipg.daracard.co/#/purchase/',
        'apiVerificationUrl' => 'https://ipg.daracard.co/api/v0/Advice/Verify/',
        'merchantId' => '',
        'terminalId' => '',
        'username' => '',
        'password' => '',
        'callbackUrl' => 'http://yoursite.com/path/to',
        'description' => 'payment using daracard',
      ),
    ),
    'map' => 
    array (
      'local' => 'Shetabit\\Multipay\\Drivers\\Local\\Local',
      'gooyapay' => 'Shetabit\\Multipay\\Drivers\\Gooyapay\\Gooyapay',
      'fanavacard' => 'Shetabit\\Multipay\\Drivers\\Fanavacard\\Fanavacard',
      'asanpardakht' => 'Shetabit\\Multipay\\Drivers\\Asanpardakht\\Asanpardakht',
      'atipay' => 'Shetabit\\Multipay\\Drivers\\Atipay\\Atipay',
      'behpardakht' => 'Shetabit\\Multipay\\Drivers\\Behpardakht\\Behpardakht',
      'digipay' => 'Shetabit\\Multipay\\Drivers\\Digipay\\Digipay',
      'etebarino' => 'Shetabit\\Multipay\\Drivers\\Etebarino\\Etebarino',
      'irandargah' => 'Shetabit\\Multipay\\Drivers\\IranDargah\\IranDargah',
      'irankish' => 'Shetabit\\Multipay\\Drivers\\Irankish\\Irankish',
      'jibit' => 'Shetabit\\Multipay\\Drivers\\Jibit\\Jibit',
      'nextpay' => 'Shetabit\\Multipay\\Drivers\\Nextpay\\Nextpay',
      'omidpay' => 'Shetabit\\Multipay\\Drivers\\Omidpay\\Omidpay',
      'parsian' => 'Shetabit\\Multipay\\Drivers\\Parsian\\Parsian',
      'parspal' => 'Shetabit\\Multipay\\Drivers\\Parspal\\Parspal',
      'pasargad' => 'Shetabit\\Multipay\\Drivers\\Pasargad\\Pasargad',
      'paypal' => 'Shetabit\\Multipay\\Drivers\\Paypal\\Paypal',
      'payping' => 'Shetabit\\Multipay\\Drivers\\Payping\\Payping',
      'paystar' => 'Shetabit\\Multipay\\Drivers\\Paystar\\Paystar',
      'poolam' => 'Shetabit\\Multipay\\Drivers\\Poolam\\Poolam',
      'sadad' => 'Shetabit\\Multipay\\Drivers\\Sadad\\Sadad',
      'saman' => 'Shetabit\\Multipay\\Drivers\\Saman\\Saman',
      'sep' => 'Shetabit\\Multipay\\Drivers\\SEP\\SEP',
      'sepehr' => 'Shetabit\\Multipay\\Drivers\\Sepehr\\Sepehr',
      'yekpay' => 'Shetabit\\Multipay\\Drivers\\Yekpay\\Yekpay',
      'zarinpal' => 'Shetabit\\Multipay\\Drivers\\Zarinpal\\Zarinpal',
      'zibal' => 'Shetabit\\Multipay\\Drivers\\Zibal\\Zibal',
      'sepordeh' => 'Shetabit\\Multipay\\Drivers\\Sepordeh\\Sepordeh',
      'rayanpay' => 'Shetabit\\Multipay\\Drivers\\Rayanpay\\Rayanpay',
      'shepa' => 'Shetabit\\Multipay\\Drivers\\Shepa\\Shepa',
      'sizpay' => 'Shetabit\\Multipay\\Drivers\\Sizpay\\Sizpay',
      'vandar' => 'Shetabit\\Multipay\\Drivers\\Vandar\\Vandar',
      'aqayepardakht' => 'Shetabit\\Multipay\\Drivers\\Aqayepardakht\\Aqayepardakht',
      'azki' => 'Shetabit\\Multipay\\Drivers\\Azki\\Azki',
      'payfa' => 'Shetabit\\Multipay\\Drivers\\Payfa\\Payfa',
      'toman' => 'Shetabit\\Multipay\\Drivers\\Toman\\Toman',
      'bitpay' => 'Shetabit\\Multipay\\Drivers\\Bitpay\\Bitpay',
      'minipay' => 'Shetabit\\Multipay\\Drivers\\Minipay\\Minipay',
      'snapppay' => 'Shetabit\\Multipay\\Drivers\\SnappPay\\SnappPay',
      'pna' => 'Shetabit\\Multipay\\Drivers\\Pna\\Pna',
    ),
  ),
  'queue' => 
  array (
    'default' => 'database',
    'connections' => 
    array (
      'sync' => 
      array (
        'driver' => 'sync',
      ),
      'database' => 
      array (
        'driver' => 'database',
        'connection' => NULL,
        'table' => 'jobs',
        'queue' => 'default',
        'retry_after' => 90,
        'after_commit' => false,
      ),
      'beanstalkd' => 
      array (
        'driver' => 'beanstalkd',
        'host' => 'localhost',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => 0,
        'after_commit' => false,
      ),
      'sqs' => 
      array (
        'driver' => 'sqs',
        'key' => '',
        'secret' => '',
        'prefix' => 'https://sqs.us-east-1.amazonaws.com/your-account-id',
        'queue' => 'default',
        'suffix' => NULL,
        'region' => 'us-east-1',
        'after_commit' => false,
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => NULL,
        'after_commit' => false,
      ),
    ),
    'batching' => 
    array (
      'database' => 'mysql',
      'table' => 'job_batches',
    ),
    'failed' => 
    array (
      'driver' => 'database-uuids',
      'database' => 'mysql',
      'table' => 'failed_jobs',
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
      'key' => '',
      'secret' => '',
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
  ),
  'session' => 
  array (
    'driver' => 'database',
    'lifetime' => 120,
    'expire_on_close' => false,
    'encrypt' => false,
    'files' => 'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\storage\\framework/sessions',
    'connection' => NULL,
    'table' => 'sessions',
    'store' => NULL,
    'lottery' => 
    array (
      0 => 2,
      1 => 100,
    ),
    'cookie' => 'shrkt_brnamh_noysy_chnar_khyam_session',
    'path' => '/',
    'domain' => NULL,
    'secure' => NULL,
    'http_only' => true,
    'same_site' => 'lax',
    'partitioned' => false,
  ),
  'smsir' => 
  array (
    'middlewares' => 
    array (
      0 => 'web',
    ),
    'route' => 'sms-admin',
    'api-key' => '1bgmoHozWp24K790ITlVh2fX784NePfnfaEn2Z76L4BQruk78Gh5PmIfS3qrsHrR',
    'line-number' => '30007732011016',
    'db-log' => false,
    'panel-routes' => true,
    'title' => 'مدیریت پیامک ها',
    'in-page' => true,
  ),
  'broadcasting' => 
  array (
    'default' => 'log',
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
          'cluster' => NULL,
          'host' => 'api-mt1.pusher.com',
          'port' => 443,
          'scheme' => 'https',
          'encrypted' => true,
          'useTLS' => true,
        ),
        'client_options' => 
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
    ),
  ),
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
      'rounds' => '12',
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
  'view' => 
  array (
    'paths' => 
    array (
      0 => 'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\resources\\views',
    ),
    'compiled' => 'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\storage\\framework\\views',
  ),
  'filament-jalali' => 
  array (
    'date_format' => 'Y/m/d',
    'date_time_format' => 'Y/m/d H:i:s',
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
  'filament' => 
  array (
    'broadcasting' => 
    array (
    ),
    'default_filesystem_disk' => 'public',
    'assets_path' => NULL,
    'cache_path' => 'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\bootstrap/cache/filament',
    'livewire_loading_delay' => 'default',
    'system_route_prefix' => 'filament',
  ),
  'livewire' => 
  array (
    'class_namespace' => 'App\\Livewire',
    'view_path' => 'C:\\Users\\Bee-Honey\\Desktop\\NewFolder\\Website\\chenarkhayyamlaravel\\laravel\\resources\\views/livewire',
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
      'cleanup' => true,
    ),
    'render_on_redirect' => false,
    'legacy_model_binding' => false,
    'inject_assets' => true,
    'navigate' => 
    array (
      'show_progress_bar' => true,
      'progress_bar_color' => '#2299dd',
    ),
    'inject_morph_markers' => true,
    'pagination_theme' => 'tailwind',
  ),
  'tinker' => 
  array (
    'commands' => 
    array (
    ),
    'alias' => 
    array (
    ),
    'dont_alias' => 
    array (
      0 => 'App\\Nova',
    ),
  ),
);
