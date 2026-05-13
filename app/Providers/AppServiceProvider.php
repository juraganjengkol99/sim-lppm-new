<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Override sqlsrv connector untuk SQL Server Express (named instance)
        // Agar bisa terkoneksi tanpa TCP/IP (menggunakan named pipes / shared memory)
        \Illuminate\Database\Connection::resolverFor('sqlsrv', function ($connection, $database, $prefix, $config) {
            // Build custom DSN — paksa TrustServerCertificate=1, Encrypt=no
            $dsn = $this->buildSqlsrvDsn($config);

            $pdo = new \PDO($dsn, $config['username'] ?? null, $config['password'] ?? null, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            ]);

            return new \Illuminate\Database\SqlServerConnection($pdo, $database, $prefix, $config);
        });

        // Share Application Settings globally
        try {
            if (\Schema::hasTable('mst_pengaturan')) {
                $pengaturan = \App\Models\Pengaturan::first();
                view()->share('pengaturan', $pengaturan);
            }
        } catch (\Exception $e) {
            // Table might not exist yet during migration
        }
    }

    /**
     * Build custom SQL Server DSN untuk named instance.
     */
    private function buildSqlsrvDsn(array $config): string
    {
        $host     = $config['host'] ?? 'localhost';
        $database = $config['database'] ?? '';
        $port     = $config['port'] ?? '';

        // Jika port kosong atau tidak ada, gunakan named instance saja
        if ($port && $port !== '') {
            $server = "{$host},{$port}";
        } else {
            $server = $host; // Misal: DESKTOP-D35UBJF\SQLEXPRESS
        }

        $dsn = "sqlsrv:Server={$server};Database={$database};TrustServerCertificate=1;Encrypt=no";

        return $dsn;
    }
}
