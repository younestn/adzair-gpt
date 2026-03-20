<?php

namespace App\Services\Admin;

use App\Models\Setting;

class SettingsService
{
    public function grouped()
    {
        return Setting::query()->orderBy('group')->orderBy('key')->get()->groupBy('group');
    }

    public function store(array $data): Setting
    {
        return Setting::query()->updateOrCreate(
            ['key' => $data['key']],
            ['group' => $data['group'], 'value' => $data['value']]
        );
    }
}
