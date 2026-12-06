<?php

namespace App\Console\Commands;

use App\Services\OverdueSyncService;
use Illuminate\Console\Command;

class SyncOverdueRentalsCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'app:sync-overdue-rentals';

    /**
     * @var string
     */
    protected $description = 'Menandai status barang menjadi terlambat untuk penyewaan yang melewati tanggal jatuh tempo.';

    public function handle(OverdueSyncService $overdueSyncService): int
    {
        $count = $overdueSyncService->syncOverdueItems();
        $this->info("Sinkronisasi selesai. {$count} unit barang ditandai terlambat.");

        return self::SUCCESS;
    }
}
