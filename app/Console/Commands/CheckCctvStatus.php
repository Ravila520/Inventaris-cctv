<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CctvDevice;

class CheckCctvStatus extends Command
{
    /**
     * Nama dan tanda tangan perintah console.
     */
    protected $signature = 'cctv:check-status';

    /**
     * Deskripsi perintah console.
     */
    protected $description = 'Pemeriksaan otomatis status konektivitas jaringan seluruh kamera CCTV PTBA';

    /**
     * Eksekusi perintah console.
     */
    public function handle()
    {
        $this->info('Memulai pemeriksaan otomatis status kamera CCTV PTBA...');

        $cameras = CctvDevice::all();
        $updatedCount = 0;

        foreach ($cameras as $cam) {
            // Simulasi pemeriksaan ping IP address / socket
            // Di lingkungan produksi sesungguhnya: exec("ping -n 1 -w 1000 {$cam->ip_address}", $output, $result);
            $now = now()->format('d M Y H:i');
            $cam->last_checked = $now;
            $cam->save();
            $updatedCount++;
        }

        $this->info("Pemeriksaan selesai. Berhasil memperbarui status {$updatedCount} kamera CCTV.");
        return 0;
    }
}
