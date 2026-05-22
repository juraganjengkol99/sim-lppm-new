<?php

namespace App\Extensions;

use League\Flysystem\FilesystemAdapter;
use League\Flysystem\Config;
use League\Flysystem\FileAttributes;
use League\Flysystem\DirectoryAttributes;
use League\Flysystem\UnableToReadFile;
use League\Flysystem\UnableToWriteFile;
use League\Flysystem\UnableToRetrieveMetadata;
use League\Flysystem\UnableToSetVisibility;
use League\Flysystem\UnableToMoveFile;
use League\Flysystem\UnableToCopyFile;
use Illuminate\Support\Facades\DB;

class DatabaseFlysystemAdapter implements FilesystemAdapter
{
    protected string $prefix;

    public function __construct(string $prefix = '')
    {
        $this->prefix = $prefix ? rtrim($prefix, '/') . '/' : '';
    }

    public function getUrl(string $path): string
    {
        $relativePath = $this->stripPrefix($path);
        return rtrim(config('app.url', ''), '/') . '/storage/' . ltrim($relativePath, '/');
    }

    protected function applyPrefix(string $path): string
    {
        return $this->prefix . ltrim($path, '/');
    }

    protected function stripPrefix(string $path): string
    {
        if ($this->prefix === '') {
            return $path;
        }
        if (strpos($path, $this->prefix) === 0) {
            return substr($path, strlen($this->prefix));
        }
        return $path;
    }

    public function fileExists(string $path): bool
    {
        $fullPath = $this->applyPrefix($path);
        return DB::table('stored_files')
            ->where('path', $fullPath)
            ->where('type', 'file')
            ->exists();
    }

    public function directoryExists(string $path): bool
    {
        $fullPath = $this->applyPrefix($path);
        if ($path === '' || $path === '.') {
            return true;
        }
        return DB::table('stored_files')
            ->where('path', $fullPath)
            ->where('type', 'dir')
            ->exists() ||
            DB::table('stored_files')
            ->where('path', 'like', $fullPath . '/%')
            ->exists();
    }

    protected function ensureMaxAllowedPacket(int $requiredSize): void
    {
        try {
            $connection = DB::connection();
            $pdo = $connection->getPdo();
            $result = $pdo->query("SHOW VARIABLES LIKE 'max_allowed_packet'")->fetch(\PDO::FETCH_ASSOC);
            $currentLimit = $result ? (int) $result['Value'] : 1048576;

            $neededLimit = $requiredSize + 102400; // Add 100KB padding

            if ($currentLimit < $neededLimit) {
                $targetLimit = max(67108864, $neededLimit);
                $pdo->exec("SET GLOBAL max_allowed_packet = {$targetLimit}");
                
                // Disconnect to force a reconnect with the new global setting on next query
                DB::disconnect();
            }
        } catch (\Exception $e) {
            // Ignore if we cannot read/write global variables or if not using MySQL/MariaDB
        }
    }

    public function write(string $path, string $contents, Config $config): void
    {
        $fullPath = $this->applyPrefix($path);
        $size = strlen($contents);
        
        $this->ensureMaxAllowedPacket($size);
        
        // Dynamic mime-type detection if not provided
        $mimeType = $config->get('mime_type');
        if (!$mimeType) {
            $finfo = new \Finfo(FILEINFO_MIME_TYPE);
            $detected = $finfo->buffer($contents);
            $mimeType = $detected ?: 'application/octet-stream';
        }

        $visibility = $config->get('visibility', 'public');

        // Compression logic: Compress only if it reduces size
        $compressed = @gzencode($contents, 5);
        if ($compressed !== false && strlen($compressed) < $size) {
            $contentsToStore = '__COMPRESSED__:' . $compressed;
        } else {
            $contentsToStore = $contents;
        }

        try {
            DB::table('stored_files')->updateOrInsert(
                ['path' => $fullPath],
                [
                    'contents' => $contentsToStore,
                    'size' => $size, // Store original (uncompressed) size for metadata
                    'mime_type' => $mimeType,
                    'last_modified' => time(),
                    'visibility' => $visibility,
                    'type' => 'file',
                    'updated_at' => now(),
                ]
            );
        } catch (\Exception $e) {
            throw UnableToWriteFile::atLocation($path, $e->getMessage(), $e);
        }
    }

    public function writeStream(string $path, $contents, Config $config): void
    {
        $streamContents = stream_get_contents($contents);
        if ($streamContents === false) {
            throw UnableToWriteFile::atLocation($path, 'Could not read stream');
        }
        $this->write($path, $streamContents, $config);
    }

    public function read(string $path): string
    {
        $fullPath = $this->applyPrefix($path);
        $file = DB::table('stored_files')
            ->where('path', $fullPath)
            ->where('type', 'file')
            ->first();

        if (!$file) {
            throw UnableToReadFile::fromLocation($path);
        }

        $contents = $file->contents;
        if (is_resource($contents)) {
            $contents = stream_get_contents($contents);
        }

        // Decompression logic for compressed files
        if (is_string($contents) && strpos($contents, '__COMPRESSED__:') === 0) {
            $compressedData = substr($contents, strlen('__COMPRESSED__:'));
            $decompressed = @gzdecode($compressedData);
            if ($decompressed !== false) {
                $contents = $decompressed;
            }
        }

        return (string) $contents;
    }

    public function readStream(string $path)
    {
        $contents = $this->read($path);
        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw UnableToReadFile::fromLocation($path, 'Could not open php://temp stream');
        }
        fwrite($stream, $contents);
        rewind($stream);
        return $stream;
    }

    public function delete(string $path): void
    {
        $fullPath = $this->applyPrefix($path);
        DB::table('stored_files')
            ->where('path', $fullPath)
            ->where('type', 'file')
            ->delete();
    }

    public function deleteDirectory(string $path): void
    {
        $fullPath = $this->applyPrefix($path);
        
        DB::table('stored_files')
            ->where('path', $fullPath)
            ->where('type', 'dir')
            ->delete();

        DB::table('stored_files')
            ->where('path', 'like', $fullPath . '/%')
            ->delete();
    }

    public function createDirectory(string $path, Config $config): void
    {
        $fullPath = $this->applyPrefix($path);
        $visibility = $config->get('visibility', 'public');

        try {
            DB::table('stored_files')->updateOrInsert(
                ['path' => $fullPath],
                [
                    'contents' => null,
                    'size' => 0,
                    'mime_type' => null,
                    'last_modified' => time(),
                    'visibility' => $visibility,
                    'type' => 'dir',
                    'updated_at' => now(),
                ]
            );
        } catch (\Exception $e) {
            // Directory creation failure is not strictly throwing in Flysystem interface return type,
            // but we can ignore or let Laravel throw.
        }
    }

    public function setVisibility(string $path, string $visibility): void
    {
        $fullPath = $this->applyPrefix($path);
        $affected = DB::table('stored_files')
            ->where('path', $fullPath)
            ->update([
                'visibility' => $visibility,
                'updated_at' => now(),
            ]);

        if (!$affected) {
            throw UnableToSetVisibility::atLocation($path);
        }
    }

    public function visibility(string $path): FileAttributes
    {
        $fullPath = $this->applyPrefix($path);
        $file = DB::table('stored_files')
            ->where('path', $fullPath)
            ->first();

        if (!$file) {
            throw UnableToRetrieveMetadata::visibility($path);
        }

        return new FileAttributes(
            $path,
            null,
            $file->visibility
        );
    }

    public function mimeType(string $path): FileAttributes
    {
        $fullPath = $this->applyPrefix($path);
        $file = DB::table('stored_files')
            ->where('path', $fullPath)
            ->first();

        if (!$file || !$file->mime_type) {
            throw UnableToRetrieveMetadata::mimeType($path);
        }

        return new FileAttributes(
            $path,
            null,
            null,
            null,
            $file->mime_type
        );
    }

    public function lastModified(string $path): FileAttributes
    {
        $fullPath = $this->applyPrefix($path);
        $file = DB::table('stored_files')
            ->where('path', $fullPath)
            ->first();

        if (!$file) {
            throw UnableToRetrieveMetadata::lastModified($path);
        }

        return new FileAttributes(
            $path,
            null,
            null,
            (int) $file->last_modified
        );
    }

    public function fileSize(string $path): FileAttributes
    {
        $fullPath = $this->applyPrefix($path);
        $file = DB::table('stored_files')
            ->where('path', $fullPath)
            ->first();

        if (!$file) {
            throw UnableToRetrieveMetadata::fileSize($path);
        }

        return new FileAttributes(
            $path,
            (int) $file->size
        );
    }

    public function listContents(string $path, bool $deep): iterable
    {
        $fullPath = $this->applyPrefix($path);
        $query = DB::table('stored_files');

        if ($path === '' || $path === '.') {
            if (!$deep) {
                $query->where('path', 'like', $this->prefix . '%')
                      ->where('path', 'not like', $this->prefix . '%/%');
            } else {
                $query->where('path', 'like', $this->prefix . '%');
            }
        } else {
            $prefix = rtrim($fullPath, '/') . '/';
            $query->where('path', 'like', $prefix . '%');
        }

        $rows = $query->get();
        $results = [];

        foreach ($rows as $row) {
            $relativePath = $this->stripPrefix($row->path);
            
            // Apply non-deep manual filtering if the query got extra subpaths
            if ($path !== '' && $path !== '.') {
                $prefix = rtrim($path, '/') . '/';
                $subPath = substr($relativePath, strlen($prefix));
                if (!$deep && str_contains($subPath, '/')) {
                    continue;
                }
            }

            if ($row->type === 'dir') {
                $results[] = new DirectoryAttributes($relativePath, $row->visibility, (int)$row->last_modified);
            } else {
                $results[] = new FileAttributes(
                    $relativePath,
                    (int) $row->size,
                    $row->visibility,
                    (int) $row->last_modified,
                    $row->mime_type
                );
            }
        }

        return $results;
    }

    public function move(string $source, string $destination, Config $config): void
    {
        $fullSource = $this->applyPrefix($source);
        $fullDestination = $this->applyPrefix($destination);

        $file = DB::table('stored_files')->where('path', $fullSource)->first();
        if (!$file) {
            throw UnableToMoveFile::fromLocationTo($source, $destination);
        }

        try {
            DB::beginTransaction();

            DB::table('stored_files')->where('path', $fullSource)->delete();

            DB::table('stored_files')->updateOrInsert(
                ['path' => $fullDestination],
                [
                    'contents' => $file->contents,
                    'size' => $file->size,
                    'mime_type' => $file->mime_type,
                    'last_modified' => time(),
                    'visibility' => $file->visibility,
                    'type' => $file->type,
                    'updated_at' => now(),
                ]
            );

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw UnableToMoveFile::fromLocationTo($source, $destination);
        }
    }

    public function copy(string $source, string $destination, Config $config): void
    {
        $fullSource = $this->applyPrefix($source);
        $fullDestination = $this->applyPrefix($destination);

        $file = DB::table('stored_files')->where('path', $fullSource)->first();
        if (!$file) {
            throw UnableToCopyFile::fromLocationTo($source, $destination);
        }

        try {
            DB::table('stored_files')->updateOrInsert(
                ['path' => $fullDestination],
                [
                    'contents' => $file->contents,
                    'size' => $file->size,
                    'mime_type' => $file->mime_type,
                    'last_modified' => time(),
                    'visibility' => $file->visibility,
                    'type' => $file->type,
                    'updated_at' => now(),
                ]
            );
        } catch (\Exception $e) {
            throw UnableToCopyFile::fromLocationTo($source, $destination);
        }
    }
}
