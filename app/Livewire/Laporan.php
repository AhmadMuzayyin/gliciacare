<?php

namespace App\Livewire;

use App\Models\Patien;
use App\Models\Payment;
use App\Models\Queue;
use App\Models\Visit;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('GliciaCare — Laporan')]
class Laporan extends Component
{
    public string $reportFrom = '';

    public string $reportTo = '';

    public string $reportJenis = 'all';

    public string $reportStatus = 'all';

    public function mount(): void
    {
        $this->reportFrom = now()->startOfMonth()->toDateString();
        $this->reportTo = now()->toDateString();
    }

    public function render(): View
    {
        $patients = Patien::query()->get();
        $queues = Queue::query()->with('patien')->get();
        $visits = Visit::query()->with('patien')->get();
        $payments = Payment::query()->with(['visit.patien'])->get();

        return view('livewire.laporan', [
            'reportCounts' => [
                'patients' => $patients->count(),
                'queues' => $queues->count(),
                'visits' => $visits->count(),
                'payments' => $payments->count(),
            ],
            'reportPayments' => $payments->filter(function (Payment $payment): bool {
                $date = $payment->created_at?->toDateString() ?? '';
                $statusOk = $this->reportStatus === 'all' || $payment->status === $this->reportStatus;

                return $date >= $this->reportFrom && $date <= $this->reportTo && $statusOk;
            })->values(),
            'reportVisits' => $visits->filter(function (Visit $visit): bool {
                $date = $visit->created_at?->toDateString() ?? '';

                return $date >= $this->reportFrom && $date <= $this->reportTo;
            })->values(),
            'reportQueues' => $queues->filter(function (Queue $queue): bool {
                $date = $queue->scheduled_at?->toDateString() ?? '';

                return $date >= $this->reportFrom && $date <= $this->reportTo;
            })->values(),
        ]);
    }
}
