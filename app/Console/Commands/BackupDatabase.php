<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;
use Throwable;

class BackupDatabase extends Command
{
    protected $signature = 'backup:run {--keep-days=7}';

    protected $description = 'Backup database MySQL ke storage/app/backup dan hapus backup yang lebih dari 7 hari.';

    public function handle(): int
    {
        $driver = config('database.default');

        if ($driver !== 'mysql') {
            $this->error('Backup hanya mendukung koneksi MySQL. Driver aktif: '.$driver.'.');

            return self::FAILURE;
        }

        $connection = config('database.connections.mysql');
        $directory = storage_path('app/backup');
        File::ensureDirectoryExists($directory);

        $filename = $directory.'/kos-'.now()->format('Ymd-His').'.sql';

        $process = new Process([
            'mysqldump',
            '--host='.$connection['host'],
            '--port='.$connection['port'],
            '--user='.$connection['username'],
            '--single-transaction',
            '--quick',
            '--skip-lock-tables',
            (string) $connection['database'],
        ], null, ['MYSQL_PWD' => (string) $connection['password']]);

        $process->setTimeout(300);

        try {
            $process->run();
        } catch (Throwable $exception) {
            $this->error('Backup gagal: '.$exception->getMessage());

            return self::FAILURE;
        }

        if (! $process->isSuccessful()) {
            $this->error('Backup gagal: '.trim($process->getErrorOutput()));

            return self::FAILURE;
        }

        File::put($filename, $process->getOutput());

        $removed = $this->removeOldBackups($directory, max(1, (int) $this->option('keep-days')));

        $this->info('Backup dibuat: '.$filename);

        if ($removed > 0) {
            $this->info($removed.' backup lama dihapus.');
        }

        return self::SUCCESS;
    }

    private function removeOldBackups(string $directory, int $keepDays): int
    {
        $threshold = now()->subDays($keepDays)->getTimestamp();
        $removed = 0;

        foreach (File::glob($directory.'/kos-*.sql') as $file) {
            if (File::lastModified($file) < $threshold) {
                File::delete($file);
                $removed++;
            }
        }

        return $removed;
    }
}
