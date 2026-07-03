<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class BackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically backup the database day by day based on settings';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $enabled = Setting::where('key', 'auto_backup_enabled')->value('value');
        if ($enabled !== '1') {
            $this->info('Auto backup is disabled in settings.');
            return;
        }

        $filename = 'backup-' . date('Y-m-d_H-i-s') . '.sql';
        
        $database = env('DB_DATABASE');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');
        $host = env('DB_HOST', '127.0.0.1');
        
        $backupDir = storage_path('app/backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $path = $backupDir . '/' . $filename;
        
        $passwordStr = empty($password) ? '' : " -p\"$password\"";
        
        // Use XAMPP mysqldump path if exists, otherwise fallback to global
        $mysqldump = file_exists('C:\xampp\mysql\bin\mysqldump.exe') ? 'C:\xampp\mysql\bin\mysqldump.exe' : 'mysqldump';
        
        $command = "\"$mysqldump\" --user={$username}{$passwordStr} --host={$host} {$database} > \"{$path}\"";
        
        exec($command, $output, $returnVar);
        
        if ($returnVar === 0) {
            $this->info('Backup created successfully: ' . $path);
            
            // Delete old backups older than 30 days
            $files = File::files($backupDir);
            foreach ($files as $file) {
                if (now()->diffInDays(now()->setTimestamp(filemtime($file))) > 30) {
                    File::delete($file);
                }
            }
        } else {
            $this->error('Backup failed. ' . implode("\n", $output));
        }
    }
}
