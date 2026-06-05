<?php

namespace App\Livewire;

use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\Patien;
use App\Models\PatienAddres;
use App\Models\Payment;
use App\Models\Provinsi;
use App\Models\Queue;
use App\Models\Setting;
use App\Models\Visit;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;

#[Layout('layouts.auth')]
#[Title('GliciaCare')]
class ClinicPortal extends Component
{
    public bool $patientModalOpen = false;

    public ?int $editingPatientId = null;

    public ?int $detailPatientId = null;

    public string $patientSearch = '';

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

    public bool $paymentModalOpen = false;

    /**
     * @var array<string, mixed>
     */
    public array $paymentForm = [
        'visit_id' => '',
        'cost_total' => 0,
        'payment_amount' => 0,
        'return_amount' => 0,
        'payment_method' => 'cash',
        'status' => 'pending',
    ];

    public bool $userModalOpen = false;

    public ?int $editingUserId = null;

    /**
     * @var array<string, mixed>
     */
    public array $userForm = [
        'name' => '',
        'email' => '',
        'password' => '',
        'role' => 'staff',
        'avatar' => '',
    ];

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

    public string $reportFrom = '';

    public string $reportTo = '';

    public string $reportJenis = 'all';

    public string $reportStatus = 'all';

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

        $this->reportFrom = now()->startOfMonth()->toDateString();
        $this->reportTo = now()->toDateString();
    }

    /**
     * @var array<string, mixed>
     */
    public array $patientForm = [
        'rm' => '',
        'fullname' => '',
        'date_of_birth' => '',
        'gender' => 'L',
        'telephone' => '',
        'age' => 0,
        'visits_count' => 0,
        'provinsi_id' => '',
        'kabupaten_id' => '',
        'kecamatan_id' => '',
        'kelurahan_id' => '',
    ];

    public function openCreatePatient(): void
    {
        $this->editingPatientId = null;
        $this->detailPatientId = null;
        $this->patientForm = $this->makeEmptyPatientForm();
        $this->patientForm['rm'] = $this->generatePatientRm();
        $this->patientModalOpen = true;
    }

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

    public function openCreatePayment(): void
    {
        $this->paymentForm = [
            'visit_id' => '',
            'cost_total' => 0,
            'payment_amount' => 0,
            'return_amount' => 0,
            'payment_method' => 'cash',
            'status' => 'pending',
        ];
        $this->paymentModalOpen = true;
    }

    public function openCreateUser(): void
    {
        $this->editingUserId = null;
        $this->userForm = [
            'name' => '',
            'email' => '',
            'password' => '',
            'role' => 'staff',
            'avatar' => '',
        ];
        $this->userModalOpen = true;
    }

    public function openEditPatient(int $patientId): void
    {
        $patient = Patien::query()->with('address')->findOrFail($patientId);
        $address = $patient->address;

        $this->editingPatientId = $patient->id;
        $this->detailPatientId = null;
        $this->patientForm = [
            'rm' => $patient->rm,
            'fullname' => $patient->fullname,
            'date_of_birth' => $patient->date_of_birth?->format('Y-m-d') ?? '',
            'gender' => $patient->gender,
            'telephone' => $patient->telephone ?? '',
            'age' => $patient->age,
            'visits_count' => $patient->visits_count,
            'provinsi_id' => $address?->provinsi_id ? (string) $address->provinsi_id : '',
            'kabupaten_id' => $address?->kabupaten_id ? (string) $address->kabupaten_id : '',
            'kecamatan_id' => $address?->kecamatan_id ? (string) $address->kecamatan_id : '',
            'kelurahan_id' => $address?->kelurahan_id ? (string) $address->kelurahan_id : '',
        ];
        $this->patientModalOpen = true;
    }

    public function closePatientModal(): void
    {
        $this->patientModalOpen = false;
        $this->editingPatientId = null;
        $this->patientForm = $this->makeEmptyPatientForm();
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

    public function closePaymentModal(): void
    {
        $this->paymentModalOpen = false;
        $this->paymentForm = [
            'visit_id' => '',
            'cost_total' => 0,
            'payment_amount' => 0,
            'return_amount' => 0,
            'payment_method' => 'cash',
            'status' => 'pending',
        ];
    }

    public function closeUserModal(): void
    {
        $this->userModalOpen = false;
        $this->editingUserId = null;
        $this->userForm = [
            'name' => '',
            'email' => '',
            'password' => '',
            'role' => 'staff',
            'avatar' => '',
        ];
    }

    public function openPatientDetail(int $patientId): void
    {
        $this->detailPatientId = $patientId;
    }

    public function closePatientDetail(): void
    {
        $this->detailPatientId = null;
    }

    public function savePatient(): void
    {
        $validated = Validator::make($this->patientForm, $this->patientRules())->validate();
        $validated['telephone'] = $validated['telephone'] !== '' ? $validated['telephone'] : null;
        $validated['visits_count'] = (int) $validated['visits_count'];
        $validated['age'] = $this->calculateAge($validated['date_of_birth']);

        $patient = $this->editingPatientId
            ? Patien::query()->findOrFail($this->editingPatientId)
            : new Patien();

        $patient->fill([
            'rm' => $validated['rm'],
            'fullname' => $validated['fullname'],
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'telephone' => $validated['telephone'],
            'age' => $validated['age'],
            'visits_count' => $validated['visits_count'],
        ]);
        $patient->save();

        if ($validated['provinsi_id'] !== '' && $validated['kabupaten_id'] !== '' && $validated['kecamatan_id'] !== '' && $validated['kelurahan_id'] !== '') {
            PatienAddres::query()->updateOrCreate(
                ['patien_id' => $patient->id],
                [
                    'provinsi_id' => $validated['provinsi_id'],
                    'kabupaten_id' => $validated['kabupaten_id'],
                    'kecamatan_id' => $validated['kecamatan_id'],
                    'kelurahan_id' => $validated['kelurahan_id'],
                ],
            );
        }

        $this->closePatientModal();
    }

    public function deletePatient(int $patientId): void
    {
        Patien::query()->whereKey($patientId)->delete();
        if ($this->detailPatientId === $patientId) {
            $this->detailPatientId = null;
        }
    }

    public function saveQueue(): void
    {
        $validated = Validator::make($this->queueForm, [
            'patien_id' => ['required', 'exists:patiens,id'],
            'scheduled_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['waiting', 'in_progress', 'completed'])],
        ])->validate();

        $queue = new Queue();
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

    public function openVisitHistory(int $patientId): void
    {
        $this->visitHistoryPatientId = $patientId;
    }

    public function closeVisitHistory(): void
    {
        $this->visitHistoryPatientId = null;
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

        $visit = new Visit();
        $visit->fill($validated);
        $visit->save();

        Patien::query()->whereKey($validated['patien_id'])->increment('visits_count');

        $this->closeVisitModal();
    }

    public function savePayment(): void
    {
        $validated = Validator::make($this->paymentForm, [
            'visit_id' => ['required', 'exists:visits,id'],
            'cost_total' => ['required', 'integer', 'min:0'],
            'payment_amount' => ['required', 'integer', 'min:0'],
            'return_amount' => ['required', 'integer', 'min:0'],
            'payment_method' => ['required', Rule::in(['cash', 'card', 'insurance'])],
            'status' => ['required', Rule::in(['pending', 'paid', 'failed'])],
        ])->validate();

        $payment = new Payment();
        $payment->fill($validated);
        $payment->save();

        $this->closePaymentModal();
    }

    public function setPaymentStatus(int $paymentId, string $status): void
    {
        if (! in_array($status, ['pending', 'paid', 'failed'], true)) {
            return;
        }

        Payment::query()->whereKey($paymentId)->update(['status' => $status]);
    }

    public function deletePayment(int $paymentId): void
    {
        Payment::query()->whereKey($paymentId)->delete();
    }

    public function saveUser(): void
    {
        $validated = Validator::make($this->userForm, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->editingUserId)],
            'password' => [$this->editingUserId ? 'nullable' : 'required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'staff'])],
            'avatar' => ['nullable', 'string'],
        ])->validate();

        $user = $this->editingUserId ? User::query()->findOrFail($this->editingUserId) : new User();
        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'avatar' => $validated['avatar'] ?: null,
        ]);

        if ($validated['password'] !== '') {
            $user->password = $validated['password'];
        }

        $user->save();
        $this->closeUserModal();
    }

    public function openEditUser(int $userId): void
    {
        $user = User::query()->findOrFail($userId);

        $this->editingUserId = $user->id;
        $this->userForm = [
            'name' => $user->name,
            'email' => $user->email,
            'password' => '',
            'role' => $user->role,
            'avatar' => $user->avatar ?? '',
        ];
        $this->userModalOpen = true;
    }

    public function deleteUser(int $userId): void
    {
        if (Auth::id() === $userId) {
            return;
        }

        User::query()->whereKey($userId)->delete();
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

        $setting = Setting::query()->first() ?? new Setting();
        $setting->fill($validated);
        $setting->save();
    }

    public function updatedPaymentFormCostTotal(): void
    {
        $this->paymentForm['return_amount'] = max((int) $this->paymentForm['payment_amount'] - (int) $this->paymentForm['cost_total'], 0);
    }

    public function updatedPaymentFormPaymentAmount(): void
    {
        $this->paymentForm['return_amount'] = max((int) $this->paymentForm['payment_amount'] - (int) $this->paymentForm['cost_total'], 0);
    }

    public function deleteVisit(int $visitId): void
    {
        Visit::query()->whereKey($visitId)->delete();
    }

    public function updatedPatientFormDateOfBirth(?string $value): void
    {
        $this->patientForm['age'] = $value ? $this->calculateAge($value) : 0;
    }

    public function updatedPatientFormProvinsiId(): void
    {
        $this->patientForm['kabupaten_id'] = '';
        $this->patientForm['kecamatan_id'] = '';
        $this->patientForm['kelurahan_id'] = '';
    }

    public function updatedPatientFormKabupatenId(): void
    {
        $this->patientForm['kecamatan_id'] = '';
        $this->patientForm['kelurahan_id'] = '';
    }

    public function updatedPatientFormKecamatanId(): void
    {
        $this->patientForm['kelurahan_id'] = '';
    }

    public function render(): View
    {
        $patients = Patien::query()
            ->with(['address.provinsi', 'address.kabupaten', 'address.kecamatan', 'address.kelurahan'])
            ->latest()
            ->get();

        $queues = Queue::query()->with('patien')->latest()->get();

        $visits = Visit::query()->with(['patien', 'queue', 'payment'])->latest()->get();
        $payments = Payment::query()->with(['visit.patien'])->latest()->get();
        $users = User::query()->latest()->get();

        $filteredPatients = $this->patientSearch === ''
            ? $patients
            : $patients->filter(function (Patien $patient): bool {
                $search = Str::lower($this->patientSearch);

                return Str::contains(Str::lower($patient->rm), $search)
                    || Str::contains(Str::lower($patient->fullname), $search);
            })->values();

        $setting = Setting::query()->first();
        $user = Auth::user();

        return view('livewire.clinic-portal', [
            'detailPatient' => $this->detailPatientId
                ? $patients->firstWhere('id', $this->detailPatientId)
                : null,
            'filteredPatients' => $filteredPatients,
            'patientCounts' => [
                'total' => $patients->count(),
                'male' => $patients->where('gender', 'L')->count(),
                'female' => $patients->where('gender', 'P')->count(),
                'visits' => $patients->sum('visits_count'),
            ],
            'queueCounts' => [
                'waiting' => $queues->where('status', 'waiting')->count(),
                'progress' => $queues->where('status', 'in_progress')->count(),
                'completed' => $queues->where('status', 'completed')->count(),
                'total' => $queues->count(),
            ],
            'queuePatients' => $patients,
            'activeQueues' => $queues->whereIn('status', ['waiting', 'in_progress'])->values(),
            'completedQueues' => $queues->where('status', 'completed')->values(),
            'visitPatients' => $patients,
            'visitQueues' => $queues,
            'visits' => $visits,
            'visitHistory' => $this->visitHistoryPatientId
                ? $visits->where('patien_id', $this->visitHistoryPatientId)->values()
                : collect(),
            'paymentCounts' => [
                'paid' => $payments->where('status', 'paid')->count(),
                'pending' => $payments->where('status', 'pending')->count(),
                'failed' => $payments->where('status', 'failed')->count(),
                'total' => $payments->count(),
            ],
            'payments' => $payments,
            'paymentVisits' => $visits,
            'users' => $users,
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
            'locationOptions' => [
                'provinsis' => Provinsi::query()->orderBy('name')->get(),
                'kabupatens' => $this->patientForm['provinsi_id'] !== ''
                    ? Kabupaten::query()->where('provinsi_id', $this->patientForm['provinsi_id'])->orderBy('name')->get()
                    : collect(),
                'kecamatans' => $this->patientForm['kabupaten_id'] !== ''
                    ? Kecamatan::query()->where('kabupaten_id', $this->patientForm['kabupaten_id'])->orderBy('name')->get()
                    : collect(),
                'kelurahans' => $this->patientForm['kecamatan_id'] !== ''
                    ? Kelurahan::query()->where('kecamatan_id', $this->patientForm['kecamatan_id'])->orderBy('name')->get()
                    : collect(),
            ],
            'dashboard' => [
                'patients' => $patients->count(),
                'queues' => Queue::query()->count(),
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
            'setting' => $setting,
            'user' => $user,
            'user_count' => User::query()->count(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function makeEmptyPatientForm(): array
    {
        return [
            'rm' => '',
            'fullname' => '',
            'date_of_birth' => '',
            'gender' => 'L',
            'telephone' => '',
            'age' => 0,
            'visits_count' => 0,
            'provinsi_id' => '',
            'kabupaten_id' => '',
            'kecamatan_id' => '',
            'kelurahan_id' => '',
        ];
    }

    protected function generatePatientRm(): string
    {
        $nextId = (Patien::query()->max('id') ?? 0) + 1;

        return 'RM' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
    }

    protected function generateQueueRegistrationCode(): string
    {
        return 'REG-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));
    }

    protected function nextQueueNumberForDate(string $date): int
    {
        return Queue::query()
            ->whereDate('scheduled_at', $date)
            ->count() + 1;
    }

    /**
     * @return array<string, array<int, string|array<string, string|int>>>
     */
    protected function patientRules(): array
    {
        return [
            'rm' => [
                'required',
                'string',
                'max:255',
                Rule::unique('patiens', 'rm')->ignore($this->editingPatientId),
            ],
            'fullname' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date'],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'telephone' => ['nullable', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:0'],
            'visits_count' => ['nullable', 'integer', 'min:0'],
            'provinsi_id' => ['required', 'exists:provinsis,id'],
            'kabupaten_id' => ['required', 'exists:kabupatens,id'],
            'kecamatan_id' => ['required', 'exists:kecamatans,id'],
            'kelurahan_id' => ['required', 'exists:kelurahans,id'],
        ];
    }

    protected function calculateAge(string $dateOfBirth): int
    {
        $birthDate = \Carbon\Carbon::parse($dateOfBirth);

        return max($birthDate->diffInYears(now()), 0);
    }
}
