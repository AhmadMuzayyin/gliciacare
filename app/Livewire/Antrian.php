<?php

namespace App\Livewire;

use App\Models\Patien;
use App\Models\Queue;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('GliciaCare — Antrian')]
class Antrian extends Component
{
    public bool $queueModalOpen = false;

    public ?int $editingQueueId = null;

    /**
     * @var array<string, mixed>
     */
    public array $queueForm = [
        'patien_id' => '',
        'scheduled_at' => '',
        'status' => 'waiting',
    ];

    public function openCreateQueue(): void
    {
        $this->editingQueueId = null;
        $this->queueForm = [
            'patien_id' => '',
            'scheduled_at' => now()->toDateString(),
            'status' => 'waiting',
        ];
        $this->queueModalOpen = true;
    }

    public function closeQueueModal(): void
    {
        $this->queueModalOpen = false;
        $this->editingQueueId = null;
        $this->queueForm = [
            'patien_id' => '',
            'scheduled_at' => '',
            'status' => 'waiting',
        ];
    }

    public function saveQueue(): void
    {
        $validated = Validator::make($this->queueForm, [
            'patien_id' => ['required', 'exists:patiens,id'],
            'scheduled_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['waiting', 'in_progress', 'completed'])],
        ])->validate();

        $queue = new Queue;
        $queue->fill([
            'registration_code' => $this->generateQueueRegistrationCode(),
            'patien_id' => $validated['patien_id'],
            'scheduled_at' => $validated['scheduled_at'],
            'queue_number' => $this->nextQueueNumberForDate($validated['scheduled_at']),
            'status' => $validated['status'],
        ]);
        $queue->save();

        $this->closeQueueModal();
    }

    public function setQueueStatus(int $queueId, string $status): void
    {
        if (! in_array($status, ['waiting', 'in_progress', 'completed'], true)) {
            return;
        }

        Queue::query()->whereKey($queueId)->update(['status' => $status]);
    }

    public function deleteQueue(int $queueId): void
    {
        Queue::query()->whereKey($queueId)->delete();
    }

    public function render(): View
    {
        $queues = Queue::query()->with('patien')->latest()->get();
        $patients = Patien::query()->latest()->get();

        return view('livewire.antrian', [
            'queueCounts' => [
                'waiting' => $queues->where('status', 'waiting')->count(),
                'progress' => $queues->where('status', 'in_progress')->count(),
                'completed' => $queues->where('status', 'completed')->count(),
                'total' => $queues->count(),
            ],
            'activeQueues' => $queues->whereIn('status', ['waiting', 'in_progress'])->values(),
            'completedQueues' => $queues->where('status', 'completed')->values(),
            'queuePatients' => $patients,
        ]);
    }

    protected function generateQueueRegistrationCode(): string
    {
        return 'REG-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4));
    }

    protected function nextQueueNumberForDate(string $date): int
    {
        return Queue::query()
            ->whereDate('scheduled_at', $date)
            ->count() + 1;
    }
}
