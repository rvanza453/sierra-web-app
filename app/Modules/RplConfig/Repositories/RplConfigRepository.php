<?php

namespace App\Modules\RplConfig\Repositories;

use App\Modules\RplConfig\Models\RplConfig;

class RplConfigRepository
{
    public function getFirstOrDefault(): RplConfig
    {
        return RplConfig::first() ?? new RplConfig([
            'max_upload_mb' => 3,
            'allow_drive_link' => true,
        ]);
    }

    public function saveConfig(array $data): RplConfig
    {
        $config = RplConfig::first() ?? new RplConfig();
        $config->fill($data);
        $config->save();

        return $config;
    }
}
