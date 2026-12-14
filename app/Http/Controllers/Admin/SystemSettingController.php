<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\SystemSettings;
use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSystemSettingRequest;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class SystemSettingController extends Controller
{
    public function index(): View
    {
        $setting = app(SystemSettings::class)->record();

        return view('admin.settings.index', ['setting' => $setting, 'values' => $setting->resolvedValues(), 'featureLabels' => SystemSetting::FEATURES]);
    }

    public function edit(): View
    {
        $setting = app(SystemSettings::class)->record();

        return view('admin.settings.edit', ['setting' => $setting, 'values' => $setting->resolvedValues(), 'featureLabels' => SystemSetting::FEATURES]);
    }

    public function update(UpdateSystemSettingRequest $request): RedirectResponse
    {
        $setting = app(SystemSettings::class)->record();
        $newPaths = [];
        $oldPaths = [];

        try {
            DB::transaction(function () use ($request, $setting, &$newPaths, &$oldPaths): void {
                foreach (['logo', 'favicon', 'banner'] as $image) {
                    if ($request->hasFile($image) || $request->boolean('remove_' . $image)) {
                        $column = $image . '_path';
                        if ($setting->{$column}) {
                            $oldPaths[] = $setting->{$column};
                        }

                        $setting->{$column} = $request->hasFile($image)
                            ? UploadHelper::upload($request->file($image), 'settings/branding', validateSize: $image !== 'favicon')
                            : null;

                        if ($setting->{$column}) {
                            $newPaths[] = $setting->{$column};
                        }
                    }
                }

                $values = $request->safe()->except(['logo', 'favicon', 'banner', 'remove_logo', 'remove_favicon', 'remove_banner']);
                foreach (['membership_duration', 'renewal_reminder_days', 'per_page', 'log_retention_days'] as $field) {
                    $values[$field] = (int) $values[$field];
                }
                $setting->membership_fee = $values['membership_fee'];
                unset($values['membership_fee']);
                $setting->values = $values;
                $setting->updated_by = $request->user()->id;
                $setting->save();
            });
        } catch (Throwable $exception) {
            $this->deleteBrandingFiles($newPaths);
            throw $exception;
        }

        $this->deleteBrandingFiles($oldPaths);

        return $request->user()->can('settings.view')
            ? to_route('admin.settings.index')->with('status', 'সিস্টেম সেটিংস সংরক্ষণ করা হয়েছে।')
            : to_route('admin.settings.edit')->with('status', 'সিস্টেম সেটিংস সংরক্ষণ করা হয়েছে।');
    }

    /** @param array<int, string> $paths */
    private function deleteBrandingFiles(array $paths): void
    {
        foreach ($paths as $path) {
            if (str_starts_with($path, 'uploads/settings/branding/') && ! str_contains($path, '..')) {
                Storage::disk('uploads')->delete(substr($path, strlen('uploads/')));
            }
        }
    }
}
