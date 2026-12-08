<?php

namespace App\Modules\RplApplication\Commands;

use App\Modules\RplApplication\Services\RplApplicationService;
use Illuminate\Console\Command;

class AutoSubmitRplCommand extends Command
{
    protected $signature = 'rpl:auto-submit';
    protected $description = 'Tutup dan kirim otomatis pengajuan RPL mahasiswa setelah melewati batas jadwal';

    public function handle(RplApplicationService $service): int
    {
        $count = $service->autoSubmitIfPastDeadline();
        $this->info("Auto-submitted {$count} draft RPL applications.");

        return self::SUCCESS;
    }
}
