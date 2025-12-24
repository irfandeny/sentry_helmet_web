<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class HelmetSyncLoop extends Command
{
    protected $signature = 'helmet:sync-loop';
    protected $description = 'Loop: jalankan helmet:sync-firebase tiap 15 detik';

    public function handle(): int
    {
        while (true) {
            Artisan::call('helmet:sync-firebase');
            $this->info('Synced at '.now());
            sleep(15);
        }
    }
}
