<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;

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
        Paginator::useBootstrapFive();

        \Storage::extend('database', function ($app, $config) {
            $adapter = new \App\Extensions\DatabaseFlysystemAdapter($config['prefix'] ?? '');
            return new \Illuminate\Filesystem\FilesystemAdapter(
                new \League\Flysystem\Filesystem($adapter, $config),
                $adapter,
                $config
            );
        });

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

                if ($pengaturan) {
                    if (!empty($pengaturan->mail_host)) {
                        config([
                            'mail.default' => 'smtp',
                            'mail.mailers.smtp.host' => $pengaturan->mail_host,
                            'mail.mailers.smtp.port' => $pengaturan->mail_port ?? 587,
                            'mail.mailers.smtp.username' => $pengaturan->mail_username,
                            'mail.mailers.smtp.password' => $pengaturan->mail_password,
                            'mail.mailers.smtp.encryption' => $pengaturan->mail_encryption ?: null,
                        ]);
                    }
                    if (!empty($pengaturan->mail_from_address)) {
                        config([
                            'mail.from.address' => $pengaturan->mail_from_address,
                            'mail.from.name' => $pengaturan->mail_from_name ?? $pengaturan->nama_aplikasi ?? config('app.name'),
                        ]);
                    }
                }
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
