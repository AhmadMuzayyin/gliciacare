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

    public int $reportYear;

    public int $exportYear;

    public int $exportMonth;

    public int $exportMonthYear;

    public function mount(): void
    {
        $this->reportFrom = now()->startOfMonth()->toDateString();
        $this->reportTo = now()->toDateString();
        $this->reportYear = (int) now()->year;
        $this->exportYear = (int) now()->year;
        $this->exportMonth = (int) now()->month;
        $this->exportMonthYear = (int) now()->year;
    }

    public function render(): View
    {
        $patients = Patien::query()->get();
        $queues = Queue::query()->whereIn('status', ['waiting', 'in_progress'])->with('patien')->get();
        $visits = Visit::query()->with('patien')->get();
        $payments = Payment::query()->with(['visit.patien'])->get();

        // Tahun yang tersedia dari data kunjungan (descending)
        $availableYears = [2022, 2023, 2024, 2025, 2026, 2027, 2028, 2029, 2030, 2031, 2032, 2033, 2034, 2035];

        if (empty($availableYears)) {
            $availableYears = [(int) now()->year];
        }

        // Pastikan tahun yang dipilih ada di list
        foreach ([$this->exportYear, $this->exportMonthYear] as $y) {
            if (! in_array($y, $availableYears)) {
                $availableYears[] = $y;
            }
        }
        rsort($availableYears);
        $availableYears = array_unique($availableYears);

        // Bulan yang tersedia (semua 12 bulan, dengan nama)
        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $availableMonths = collect($monthNames)
            ->map(fn($label, $num) => ['value' => $num, 'label' => $label])
            ->values()
            ->toArray();

        return view('livewire.laporan', [
            'availableYears' => $availableYears,
            'availableMonths' => $availableMonths,
            'reportCounts' => [
                'patients' => $patients->count(),
                'queues' => $queues->count(),
                'visits' => $visits->count(),
                'payments' => $payments->sum('cost_total'),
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
