<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DatabaseBackup extends Command
{
    protected $signature = 'app:database-backup
                            {--keep-days= : Override retention days from config}
                            {--compress : Override compression from config}';

    protected $description = 'Create a MySQL database dump and prune old backups';

    public function handle()
    {
        $config = config('backup.database');
        $retentionDays = $this->option('keep-days') ?? $config['retention_days'];
        $compress = $this->option('compress') ?? $config['compress'];
        $backupDir = $config['path'];

        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $db = config('database.connections.mysql');
        $filename = 'backup-' . now()->format('Y-m-d-Hi') . '.sql';
        $filepath = $backupDir . '/' . $filename;

        $cnfPath = tempnam(sys_get_temp_dir(), 'my_') . '.cnf';
        $cnfContent = "[client]\nuser={$db['username']}\npassword={$db['password']}\nhost={$db['host']}\nport={$db['port']}\n";
        file_put_contents($cnfPath, $cnfContent);

        $command = sprintf(
            '"%s" --defaults-extra-file="%s" %s --routines --single-transaction --skip-lock-tables > "%s"',
            $this->findMysqldump(),
            $cnfPath,
            $db['database'],
            $filepath
        );

        $this->info("Backing up database: {$db['database']}");
        $output = null;
        $resultCode = null;
        exec($command, $output, $resultCode);

        unlink($cnfPath);

        if ($resultCode !== 0) {
            $this->error('Backup failed.');
            Log::error('Database backup command failed', ['exit_code' => $resultCode]);
            return 1;
        }

        if ($compress) {
            $gzPath = $filepath . '.gz';
            $gzHandle = gzopen($gzPath, 'w9');
            if ($gzHandle) {
                gzwrite($gzHandle, file_get_contents($filepath));
                gzclose($gzHandle);
                unlink($filepath);
                $filepath = $gzPath;
                $filename = $filename . '.gz';
            }
        }

        $size = round(filesize($filepath) / 1024, 2);
        $this->info("Backup saved: {$filename} ({$size} KB)");

        $this->pruneOldBackups($backupDir, $retentionDays);

        return 0;
    }

    private function findMysqldump(): string
    {
        $candidates = [
            'C:\xampp\mysql\bin\mysqldump.exe',
            '/usr/bin/mysqldump',
            '/usr/local/bin/mysqldump',
            'mysqldump',
        ];

        foreach ($candidates as $path) {
            if (is_executable($path) || $path === 'mysqldump') {
                return $path;
            }
        }

        return 'mysqldump';
    }

    private function pruneOldBackups(string $dir, int $keepDays): void
    {
        $cutoff = now()->subDays($keepDays);
        $deleted = 0;

        foreach (glob($dir . '/backup-*.sql*') as $file) {
            $fileTime = \DateTime::createFromFormat('Y-m-d-Hi', basename($file));
            $mtime = $fileTime ?: \DateTime::createFromFormat('U', (string) filemtime($file));
            if ($mtime && $mtime < $cutoff) {
                unlink($file);
                $deleted++;
            }
        }

        if ($deleted > 0) {
            $this->info("Pruned {$deleted} old backup(s) (retention: {$keepDays} days)");
        }
    }
}
