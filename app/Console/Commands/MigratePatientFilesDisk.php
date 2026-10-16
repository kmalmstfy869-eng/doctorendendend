<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class MigratePatientFilesDisk extends Command
{
    private const PATH_PATTERN = '#^doctors/\d+/patients/\d+/[0-9a-fA-F-]{36}\.(pdf|jpg|png|webp)$#';

    protected $signature = 'patient-files:migrate-disk
        {from : source disk name}
        {to : destination disk name}
        {--dry-run : list what would be copied, copy nothing}';

    protected $description = 'Copy patient files between two disks (stream copy, size verified, never deletes the source)';

    public function handle(): int
    {
        $fromName = (string) $this->argument('from');
        $toName = (string) $this->argument('to');
        $dry = (bool) $this->option('dry-run');

        if ($fromName === $toName) {
            $this->error('from and to must be different disks');

            return self::FAILURE;
        }

        foreach ([$fromName, $toName] as $name) {
            if (! is_array(config("filesystems.disks.{$name}"))) {
                $this->error("unknown disk: {$name}");

                return self::FAILURE;
            }
        }

        try {
            $src = Storage::disk($fromName);
            $dst = Storage::disk($toName);
            $all = $src->allFiles();
        } catch (Throwable $e) {
            $this->error('cannot open disks: '.Str::limit($e->getMessage(), 200, ''));

            return self::FAILURE;
        }

        $c = ['copied' => 0, 'skipped' => 0, 'failed' => 0, 'ignored' => 0, 'bytes' => 0];

        foreach ($all as $path) {
            if (! preg_match(self::PATH_PATTERN, $path)) {
                $c['ignored']++;

                continue;
            }

            try {
                $size = (int) $src->size($path);

                if ($dst->exists($path) && (int) $dst->size($path) === $size) {
                    $c['skipped']++;

                    continue;
                }

                if ($dry) {
                    $this->line("would copy: {$path}");
                } else {
                    $this->copyOne($src, $dst, $path, $size);
                }

                $c['copied']++;
                $c['bytes'] += $size;
            } catch (Throwable $e) {
                $c['failed']++;
                $this->error("failed: {$path} (".Str::limit($e->getMessage(), 120, '').')');
                Log::error('patient file disk migration failed', ['path' => $path]);
            }
        }

        $label = $dry ? 'would_copy' : 'copied';
        $this->info("{$label}={$c['copied']} skipped={$c['skipped']} failed={$c['failed']} ignored={$c['ignored']} bytes={$c['bytes']}");

        return $c['failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function copyOne(Filesystem $src, Filesystem $dst, string $path, int $size): void
    {
        $stream = $src->readStream($path);
        if (! is_resource($stream)) {
            throw new RuntimeException('source unreadable');
        }

        try {
            $ok = $dst->writeStream($path, $stream);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        if ($ok === false) {
            throw new RuntimeException('write failed');
        }

        if ((int) $dst->size($path) !== $size) {
            throw new RuntimeException('size mismatch after copy');
        }
    }
}
