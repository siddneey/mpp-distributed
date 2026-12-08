<?php

namespace Config;

use CodeIgniter\Database\Config;

/**
 * Database Configuration
 */
class Database extends Config
{
    /**
     * The directory that holds the Migrations and Seeds directories.
     */
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;

    /**
     * Lets you choose which connection group to use if no other is specified.
     */
    public string $defaultGroup = 'default';

    /**
     * The default database connection.
     *
     * @var array<string, mixed>
     */
    public array $default = [
        'DSN'          => '',
        'hostname'     => 'localhost',
        'username'     => '',
        'password'     => '',
        'database'     => '',
        'DBDriver'     => 'MySQLi',
        'DBPrefix'     => '',
        'pConnect'     => false,
        'DBDebug'      => true,
        'charset'      => 'utf8mb4',
        'DBCollat'     => 'utf8mb4_unicode_ci',
        'swapPre'      => '',
        'encrypt'      => false,
        'compress'     => false,
        'strictOn'     => false,
        'failover'     => [],
        'port'         => 3306,
        'numberNative' => false,
        'foundRows'    => false,
        'dateFormat'   => [
            'date'     => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time'     => 'H:i:s',
        ],
    ];

    /**
     * Koneksi database Node 2: referensi_wilayah.
     */
    public array $wilayah = [];

    /**
     * Koneksi database Node 3: referensi_kalender.
     */
    public array $kalender = [];

    /**
     * This database connection is used when running PHPUnit database tests.
     *
     * @var array<string, mixed>
     */
    public array $tests = [
        'DSN'         => '',
        'hostname'    => '127.0.0.1',
        'username'    => '',
        'password'    => '',
        'database'    => ':memory:',
        'DBDriver'    => 'SQLite3',
        'DBPrefix'    => 'db_',
        'pConnect'   => false,
        'DBDebug'     => true,
        'charset'     => 'utf8',
        'DBCollat'    => '',
        'swapPre'     => '',
        'encrypt'     => false,
        'compress'    => false,
        'strictOn'    => true,
        'failover'    => [],
        'port'        => 3306,
        'foreignKeys' => true,
        'busyTimeout' => 1000,
        'synchronous' => null,
        'dateFormat'  => [
            'date'     => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time'     => 'H:i:s',
        ],
    ];

    public function __construct()
    {
        parent::__construct();

        $this->wilayah = [
            'DSN'         => '',
            'hostname'    => env('database.wilayah.hostname', '192.168.150.242'),
            'username'    => env('database.wilayah.username', 'mpp_wilayah'),
            'password'    => env('database.wilayah.password', 'wilayah123'),
            'database'    => env('database.wilayah.database', 'referensi_wilayah'),
            'DBDriver'    => env('database.wilayah.DBDriver', 'MySQLi'),
            'DBPrefix'    => '',
            'pConnect'    => false,
            'DBDebug'     => ENVIRONMENT !== 'production',
            'charset'     => 'utf8mb4',
            'DBCollat'    => 'utf8mb4_unicode_ci',
            'swapPre'     => '',
            'encrypt'     => false,
            'compress'    => false,
            'strictOn'    => false,
            'failover'    => [],
            'port'        => (int) env('database.wilayah.port', 3306),
            'numberNative' => false,
            'foundRows'   => false,
            'dateFormat'  => [
                'date'     => 'Y-m-d',
                'datetime' => 'Y-m-d H:i:s',
                'time'     => 'H:i:s',
            ],
        ];

        $this->kalender = [
            'DSN'         => '',
            'hostname'    => env('database.kalender.hostname', '192.168.150.227'),
            'username'    => env('database.kalender.username', 'mpp_kalender'),
            'password'    => env('database.kalender.password', 'kalender123'),
            'database'    => env('database.kalender.database', 'referensi_kalender'),
            'DBDriver'    => env('database.kalender.DBDriver', 'MySQLi'),
            'DBPrefix'    => '',
            'pConnect'    => false,
            'DBDebug'     => ENVIRONMENT !== 'production',
            'charset'     => 'utf8mb4',
            'DBCollat'    => 'utf8mb4_unicode_ci',
            'swapPre'     => '',
            'encrypt'     => false,
            'compress'    => false,
            'strictOn'    => false,
            'failover'    => [],
            'port'        => (int) env('database.kalender.port', 3306),
            'numberNative' => false,
            'foundRows'   => false,
            'dateFormat'  => [
                'date'     => 'Y-m-d',
                'datetime' => 'Y-m-d H:i:s',
                'time'     => 'H:i:s',
            ],
        ];

        if (ENVIRONMENT === 'testing') {
            $this->defaultGroup = 'tests';
        }
    }
}