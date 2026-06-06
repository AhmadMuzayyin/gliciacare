<?php

namespace App\Livewire;

use App\Models\Patien;
use App\Models\Payment;
use App\Models\Queue;
use App\Models\Visit;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('GliciaCare — Kunjungan')]
class Kunjungan extends Component
{
    public bool $visitModalOpen = false;

    public ?int $visitHistoryPatientId = null;

    /**
     * @var array<string, mixed>
     */
    public array $visitForm = [
        'patien_id' => '',
        'queue_id' => '',
        'date' => '',
        's' => '',
        'o' => '',
        'a' => '',
        'p' => '',
        'actions' => '',
        'visited_at' => '',
    ];

    public function saveVisit(): void
    {
        $validated = Validator::make($this->visitForm, [
            'queue_id' => ['required', 'exists:queues,id'],
            'patien_id' => ['required', 'exists:patiens,id'],
            's' => ['nullable', 'string'],
            'o' => ['nullable', 'string'],
            'a' => ['nullable', 'string'],
            'p' => ['nullable', 'string'],
            'visited_at' => ['nullable', 'date'],
            'actions' => ['nullable', 'string'],
        ])->validate();

        $visit = new Visit;
        $validated['status'] = 'completed';
        $visit->fill($validated);
        $visit->save();

        Patien::query()->whereKey($validated['patien_id'])->increment('visits_count');
        Queue::query()->whereKey($validated['queue_id'])->update(['status' => 'completed']);
        Payment::query()->create([
            'visit_id' => $visit->id,
            'cost_total' => 0,
            'payment_amount' => 0,
            'return_amount' => 0,
            'payment_method' => 'cash',
            'status' => 'pending',
        ]);
        $this->visitForm = [
            'patien_id' => '',
            'queue_id' => '',
            'date' => '',
            's' => '',
            'o' => '',
            'a' => '',
            'p' => '',
            'actions' => '',
            'visited_at' => '',
        ];
    }

    public function deleteVisit(int $visitId): void
    {
        Visit::query()->whereKey($visitId)->delete();
    }

    public function openVisitHistory(int $patientId): void
    {
        $this->visitHistoryPatientId = $patientId;
    }

    public function closeVisitHistory(): void
    {
        $this->visitHistoryPatientId = null;
    }

    public function render(): View
    {
        $visits = Visit::query()->with(['patien', 'queue', 'payment'])
            ->latest()
            ->get()
            ->unique('patien_id')
            ->values();
        $patients = Patien::query()->latest()->get();

        // Ambil antrian terdepan: prioritaskan in_progress, fallback ke waiting
        $currentQueue = Queue::query()
            ->with('patien')
            ->where('status', 'in_progress')
            ->oldest()
            ->first()
            ?? Queue::query()
            ->with('patien')
            ->where('status', 'in_progress')
            ->oldest()
            ->first();

        // Auto-fill form jika belum diisi manual
        if ($currentQueue && empty($this->visitForm['queue_id'])) {
            $this->visitForm['queue_id'] = $currentQueue->id;
            $this->visitForm['patien_id'] = $currentQueue->patien_id;
            $this->visitForm['visited_at'] = $currentQueue->scheduled_at ?? now()->toDateString();
        }

        return view('livewire.kunjungan', [
            'visits' => $visits,
            'currentQueue' => $currentQueue,
            'visitHistory' => $this->visitHistoryPatientId
                ? Visit::query()->where('patien_id', $this->visitHistoryPatientId)->latest()->get()
                : collect(),
        ]);
    }
}
