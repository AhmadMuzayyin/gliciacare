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

    public  $visit = 0;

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

    public function openPayment(int $visitId): void
    {
        $this->visit = Visit::query()->whereKey($visitId)->first();
        $this->paymentModalOpen = true;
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

        $payment = new Payment;
        $payment->fill($validated);
        $payment->save();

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
            'paymentCounts' => [
                'paid' => $payments->where('status', 'paid')->count(),
                'pending' => $payments->where('status', 'pending')->count(),
                'failed' => $payments->where('status', 'failed')->count(),
                'total' => $payments->count(),
            ],
        ]);
    }
}
