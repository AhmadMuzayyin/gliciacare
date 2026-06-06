<?php

namespace App\Livewire;

use App\Models\Payment;
use App\Models\Visit;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('GliciaCare — Pembayaran')]
class Pembayaran extends Component
{
    public bool $paymentModalOpen = false;

    public ?Visit $visit = null;

    /**
     * @var array<string, mixed>
     */
    public array $paymentForm = [
        'visit_id' => '',
        'cost_total' => '',
        'payment_amount' => '',
        'return_amount' => '',
        'payment_method' => 'cash',
        'status' => 'paid',
    ];

    public function openPayment(int $visitId): void
    {
        $this->visit = Visit::query()->with(['patien', 'queue'])->find($visitId);

        $existing = Payment::query()->where('visit_id', $visitId)->first();

        $this->paymentForm = [
            'visit_id'       => $visitId,
            'cost_total'     => $existing?->cost_total ?? 0,
            'payment_amount' => $existing?->payment_amount ?? 0,
            'return_amount'  => $existing?->return_amount ?? 0,
            'payment_method' => $existing?->payment_method ?? 'cash',
            'status'         => 'paid',
        ];
        $this->paymentModalOpen = true;
    }

    public function closePaymentModal(): void
    {
        $this->paymentModalOpen = false;
        $this->paymentForm = [
            'visit_id' => '',
            'cost_total' => '',
            'payment_amount' => '',
            'return_amount' => '',
            'payment_method' => 'cash',
            'status' => 'paid',
        ];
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
        Payment::query()
            ->where('visit_id', $validated['visit_id'])
            ->update($validated);

        $this->closePaymentModal();
    }

    public function setPaymentStatus(int $patienId, string $status): void
    {
        if (! in_array($status, ['pending', 'paid', 'failed'], true)) {
            return;
        }

        Payment::query()->whereKey($patienId)->update(['status' => $status]);
    }

    public function deletePayment(int $patienId): void
    {
        Payment::query()->whereKey($patienId)->delete();
    }

    public function updatedPaymentFormCostTotal(): void
    {
        $this->paymentForm['return_amount'] = max((int) $this->paymentForm['payment_amount'] - (int) $this->paymentForm['cost_total'], 0);
    }

    public function updatedPaymentFormPaymentAmount(): void
    {
        $this->paymentForm['return_amount'] = max((int) $this->paymentForm['payment_amount'] - (int) $this->paymentForm['cost_total'], 0);
    }

    public function render(): View
    {
        $payments = Payment::query()->with(['visit.patien'])->latest()->get();

        return view('livewire.pembayaran', [
            'payments' => $payments,
        ]);
    }
}
