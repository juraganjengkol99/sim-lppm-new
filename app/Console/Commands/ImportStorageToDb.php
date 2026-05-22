<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ImportStorageToDb extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'storage:import-to-db';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import all physical files from local storage directories into the database-backed storage';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting storage import to database...');

        $publicPath = storage_path('app/public');
        $this->info("Scanning public files in: $publicPath");
        $this->importDirectory($publicPath, 'public');

        $privatePath = storage_path('app/private');
        $this->info("Scanning private files in: $privatePath");
        $this->importDirectory($privatePath, 'local');

        $this->info('Storage import completed.');
        return Command::SUCCESS;
    }

    /**
     * Recursively import files from a physical directory to a target Laravel storage disk.
     */
    protected function importDirectory(string $physicalDir, string $diskName)
    {
        if (!is_dir($physicalDir)) {
            $this->warn("Directory does not exist: $physicalDir");
            return;
        }

        $realPhysicalDir = realpath($physicalDir);
        if ($realPhysicalDir === false) {
            $this->warn("Could not resolve path: $physicalDir");
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($realPhysicalDir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        $count = 0;
        foreach ($iterator as $item) {
            if ($item->isFile()) {
                $filename = $item->getFilename();
                if ($filename === '.gitignore' || $filename === '.gitkeep') {
                    continue;
                }

                $filePath = $item->getRealPath();
                $relativePath = substr($filePath, strlen($realPhysicalDir) + 1);
                // Convert backslashes to forward slashes for cross-platform safety
                $relativePath = str_replace('\\', '/', $relativePath);

                $this->info("Importing to disk [$diskName]: $relativePath");

                try {
                    $contents = file_get_contents($filePath);
                    \Storage::disk($diskName)->put($relativePath, $contents);
                    $count++;
                } catch (\Exception $e) {
                    $this->error("Failed to import $relativePath: " . $e->getMessage());
                }
            }
        }
        $this->info("Finished importing $count files to disk [$diskName].");
    }
}
