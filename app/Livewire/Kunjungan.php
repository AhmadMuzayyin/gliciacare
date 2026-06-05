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

    public ?int $editingVisitId = null;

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
    ];

    public function openCreateVisit(): void
    {
        $this->editingVisitId = null;
        $this->visitForm = [
            'patien_id' => '',
            'queue_id' => '',
            'date' => now()->toDateString(),
            's' => '',
            'o' => '',
            'a' => '',
            'p' => '',
            'actions' => '',
        ];
        $this->visitModalOpen = true;
    }

    public function closeVisitModal(): void
    {
        $this->visitModalOpen = false;
        $this->editingVisitId = null;
        $this->visitForm = [
            'patien_id' => '',
            'queue_id' => '',
            'date' => '',
            's' => '',
            'o' => '',
            'a' => '',
            'p' => '',
            'actions' => '',
        ];
    }

    public function saveVisit(): void
    {
        $validated = Validator::make($this->visitForm, [
            'queue_id' => ['required', 'exists:queues,id'],
            'patien_id' => ['required', 'exists:patiens,id'],
            's' => ['nullable', 'string'],
            'o' => ['nullable', 'string'],
            'a' => ['nullable', 'string'],
            'p' => ['nullable', 'string'],
            'actions' => ['nullable', 'string'],
        ])->validate();

        $visit = new Visit;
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

        $this->closeVisitModal();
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
        $visits = Visit::query()->with(['patien', 'queue', 'payment'])->latest()->get();
        $patients = Patien::query()->latest()->get();
        $queues = Queue::query()->with('patien')->where('status', 'in_progress')->latest()->get();

        return view('livewire.kunjungan', [
            'visits' => $visits,
            'visitPatients' => $patients,
            'visitQueues' => $queues,
            'visitHistory' => $this->visitHistoryPatientId
                ? $visits->where('patien_id', $this->visitHistoryPatientId)->values()
                : collect(),
        ]);
    }
}
