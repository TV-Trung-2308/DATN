<?php

namespace App\Actions\Setting;

use App\DTO\SettingDTO;
use App\Models\Setting;
use Throwable;

final class FindDefaultSettingAction
{
    public function __construct()
    {

    }

    /**
     * @throws Throwable
     */
    public function handle(): ?SettingDTO
    {
        $setting = Setting::query()->first();

        if (is_null($setting)) {
            return null;
        }

        return SettingDTO::from($setting);
    }
}
