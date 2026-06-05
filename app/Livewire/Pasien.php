<?php

namespace App\Livewire;

use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\Patien;
use App\Models\PatienAddres;
use App\Models\Provinsi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('GliciaCare — Pasien')]
class Pasien extends Component
{
    public bool $patientModalOpen = false;

    public ?int $editingPatientId = null;

    public ?int $detailPatientId = null;

    public string $patientSearch = '';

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
        $validated['age'] = $this->calculateAge($validated['date_of_birth']);

        $patient = $this->editingPatientId
            ? Patien::query()->findOrFail($this->editingPatientId)
            : new Patien;

        $patient->fill([
            'rm' => $validated['rm'],
            'fullname' => $validated['fullname'],
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'telephone' => $validated['telephone'],
            'age' => $validated['age'],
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

        $filteredPatients = $this->patientSearch === ''
            ? $patients
            : $patients->filter(function (Patien $patient): bool {
                $search = Str::lower($this->patientSearch);

                return Str::contains(Str::lower($patient->rm), $search)
                    || Str::contains(Str::lower($patient->fullname), $search);
            })->values();

        return view('livewire.pasien', [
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
            'provinsi_id' => '',
            'kabupaten_id' => '',
            'kecamatan_id' => '',
            'kelurahan_id' => '',
        ];
    }

    protected function generatePatientRm(): string
    {
        $nextId = (Patien::query()->max('id') ?? 0) + 1;

        return 'RM'.str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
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
            'provinsi_id' => ['required', 'exists:provinsis,id'],
            'kabupaten_id' => ['required', 'exists:kabupatens,id'],
            'kecamatan_id' => ['required', 'exists:kecamatans,id'],
            'kelurahan_id' => ['required', 'exists:kelurahans,id'],
        ];
    }

    protected function calculateAge(string $dateOfBirth): int
    {
        $birthDate = Carbon::parse($dateOfBirth);

        return max($birthDate->diffInYears(now()), 0);
    }
}
