<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSettingController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService
    ) {
    }

    public function index(): View
    {
        $settings = Setting::query()
            ->orderBy('key')
            ->get();

        return view(
            'admin.settings.index',
            compact('settings')
        );
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = Setting::query()->get();

        foreach ($settings as $setting) {
            $key = 'settings.' . $setting->key;

            $rules = match ($setting->type) {
                'boolean' => ['nullable', 'boolean'],
                'integer' => ['nullable', 'integer'],
                'float' => ['nullable', 'numeric'],
                'json' => ['nullable', 'json'],
                default => ['nullable', 'string'],
            };

            $request->validate([
                $key => $rules,
            ]);

            $oldValue = $setting->value;

            $value = $request->input(
                'settings.' . $setting->key
            );

            if ($setting->type === 'boolean') {
                $value = $request->boolean(
                    'settings.' . $setting->key
                ) ? '1' : '0';
            }

            $setting->update([
                'value' => $value,
            ]);

            if ($oldValue !== $value) {
                $this->auditService->log(
                    'updated',
                    'settings',
                    'Updated setting: ' . $setting->key,
                    $setting,
                    [
                        'value' => $oldValue,
                    ],
                    [
                        'value' => $value,
                    ]
                );
            }
        }

        return back()->with(
            'success',
            'System settings zimehifadhiwa.'
        );
    }
}