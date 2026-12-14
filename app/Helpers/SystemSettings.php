<?php

namespace App\Helpers;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Schema;

class SystemSettings
{
    private ?SystemSetting $record = null;

    public function record(): SystemSetting
    {
        if ($this->record === null) {
            $this->record = Schema::hasTable('system_settings')
                ? SystemSetting::current()
                : new SystemSetting(['key' => 'general', 'values' => SystemSetting::defaults()]);
        }

        return $this->record;
    }

    /** @return array<string, mixed> */
    public function all(): array
    {
        $record = $this->record();

        return [
            ...$record->resolvedValues(),
            'logo_path' => $record->logo_path,
            'favicon_path' => $record->favicon_path,
            'banner_path' => $record->banner_path,
        ];
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return data_get($this->all(), $key, $default);
    }

    public function forget(): void
    {
        $this->record = null;
    }
}
