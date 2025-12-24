<?php

namespace App\Console\Commands;

use App\Models\HelmetLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SyncHelmetFromFirebase extends Command
{
    protected $signature = 'helmet:sync-firebase';
    protected $description = 'Ambil data terbaru dari Firebase dan simpan ke MySQL';

    public function handle(): int
    {
        $baseUrl = 'https://pirdasdemo-default-rtdb.asia-southeast1.firebasedatabase.app';

        $response = Http::get($baseUrl.'/sentryHelmet.json');

        if ($response->failed()) {
            $this->error('Gagal ambil data dari Firebase: '.$response->body());
            return Command::FAILURE;
        }

        $data = $response->json() ?? [];

        $status   = $data['status']   ?? [];
        $sensor   = $data['sensor']   ?? [];
        $accident = $data['accident'] ?? [];
        $gps      = $data['gps']      ?? [];

        HelmetLog::create([
            'lock_status'       => $status['lock'] ?? null,
            'helmet_worn'       => (bool)($status['helmetWorn'] ?? false),
            'temperature'       => isset($sensor['temperature']) ? (float)$sensor['temperature'] : null,
            'humidity'          => isset($sensor['humidity']) ? (float)$sensor['humidity'] : null,
            'accident_detected' => (bool)($accident['detected'] ?? false),
            'latitude'          => isset($gps['latitude']) ? (float)$gps['latitude'] : null,
            'longitude'         => isset($gps['longitude']) ? (float)$gps['longitude'] : null,
        ]);

        $this->info('Log helm tersimpan ke MySQL.');

        return Command::SUCCESS;
    }
}
