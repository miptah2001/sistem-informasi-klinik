<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class BackupDatabase extends Command
{
    protected $signature = 'db:backup';
    protected $description = 'Backup database ke storage/app/backups';

    public function handle(): int
    {
        $filename = 'backup_' . now()->format('Ymd_His') . '.sql';
        $backupDir = storage_path('app/backups');
        $path = $backupDir . DIRECTORY_SEPARATOR . $filename;

        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        // ⚠️ Sesuaikan path mysqldump dengan instalasi MySQL Anda
        $mysqldumpPath = $this->findMysqldump();

        if (!$mysqldumpPath) {
            $this->error('❌ mysqldump tidak ditemukan. Set path manual di BackupDatabase.php');
            return 1;
        }

        $command = sprintf(
            '"%s" -u%s -p%s %s > "%s" 2>&1',
            $mysqldumpPath,
            config('database.connections.mysql.username'),
            config('database.connections.mysql.password'),
            config('database.connections.mysql.database'),
            $path
        );

        exec($command, $output, $code);

        if ($code === 0 && file_exists($path) && filesize($path) > 0) {
            $this->info("✅ Backup berhasil: {$filename}");
            $this->info("📁 Lokasi: {$path}");
            $this->info("📦 Size: " . round(filesize($path) / 1024, 2) . " KB");
        } else {
            $this->error("❌ Backup gagal.");
            if (!empty($output)) {
                $this->error(implode("\n", $output));
            }
        }

        return $code;
    }

    private function findMysqldump(): ?string
    {
        // Coba beberapa path umum Windows
        $paths = [
            'C:\xampp\mysql\bin\mysqldump.exe',
            'C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqldump.exe',
            'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysqldump.exe',
            'C:\Program Files\MySQL\MySQL Server 8.4\bin\mysqldump.exe',
        ];

        foreach ($paths as $p) {
            if (file_exists($p)) return $p;
        }

        // Coba via 'where' command (kalau sudah di PATH)
        exec('where mysqldump 2>NUL', $out, $code);
        if ($code === 0 && !empty($out[0])) {
            return trim($out[0]);
        }

        return null;
    }
}