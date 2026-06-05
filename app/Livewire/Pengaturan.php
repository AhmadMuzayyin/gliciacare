<?php

namespace App\Livewire;

use App\Models\Setting;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('GliciaCare — Pengaturan')]
class Pengaturan extends Component
{
    /**
     * @var array<string, mixed>
     */
    public array $settingsForm = [
        'icon' => '',
        'business' => '',
        'owner' => '',
        'sip_number' => '',
        'address' => '',
        'telephone' => '',
    ];

    public function mount(): void
    {
        $setting = Setting::query()->first();

        $this->settingsForm = [
            'icon' => $setting?->icon ?? '',
            'business' => $setting?->business ?? config('app.name', 'GliciaCare'),
            'owner' => $setting?->owner ?? '',
            'sip_number' => $setting?->sip_number ?? '',
            'address' => $setting?->address ?? '',
            'telephone' => $setting?->telephone ?? '',
        ];
    }

    public function saveSettings(): void
    {
        $validated = Validator::make($this->settingsForm, [
            'icon' => ['nullable', 'string'],
            'business' => ['required', 'string', 'max:255'],
            'owner' => ['required', 'string', 'max:255'],
            'sip_number' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'telephone' => ['required', 'string', 'max:255'],
        ])->validate();

        $setting = Setting::query()->first() ?? new Setting;
        $setting->fill($validated);
        $setting->save();
    }

    public function render(): View
    {
        return view('livewire.pengaturan');
    }
}
