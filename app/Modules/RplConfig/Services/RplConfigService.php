<?php

namespace App\Modules\RplConfig\Services;

use App\Modules\RplConfig\Models\RplConfig;
use App\Modules\RplConfig\Repositories\RplConfigRepository;
use Illuminate\Support\Facades\Log;

class RplConfigService
{
    public function __construct(
        private readonly RplConfigRepository $rplConfigRepository
    ) {}

    public function getConfig(): RplConfig
    {
        return $this->rplConfigRepository->getFirstOrDefault();
    }

    public function updateConfig(array $data): RplConfig
    {
        $config = $this->rplConfigRepository->saveConfig($data);

        Log::info('RPL Config updated', ['config_id' => $config->id]);

        return $config;
    }
}
