<?php

namespace App\Livewire;

use App\Models\Patien;
use App\Models\Payment;
use App\Models\Queue;
use App\Models\Setting;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('GliciaCare — Dashboard')]
class Dashboard extends Component
{
    public function render(): View
    {
        $setting = Setting::query()->first();
        $user = Auth::user();

        return view('livewire.dashboard', [
            'setting' => $setting,
            'user' => $user,
            'user_count' => User::query()->count(),
            'dashboard' => [
                'patients' => Patien::query()->count(),
                'queues' => Queue::query()->where('status', 'waiting')->count(),
                'visits' => Visit::query()->count(),
                'payments' => Payment::query()->count(),
                'paid_total' => Payment::query()->where('status', 'paid')->sum('payment_amount'),
                'active_queues' => Queue::query()
                    ->with('patien')
                    ->whereIn('status', ['waiting', 'in_progress'])
                    ->latest('scheduled_at')
                    ->limit(6)
                    ->get(),
                'recent_visits' => Visit::query()
                    ->with(['patien', 'queue'])
                    ->latest()
                    ->limit(5)
                    ->get(),
                'recent_payments' => Payment::query()
                    ->with(['visit.patien'])
                    ->latest()
                    ->limit(5)
                    ->get(),
            ],
        ]);
    }
}
