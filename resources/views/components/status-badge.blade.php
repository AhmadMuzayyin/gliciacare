@props(['status'])

@php
    $styles = [
        'waiting' => 'bg-status-waiting/15 text-status-waiting border-status-waiting/30',
        'in_progress' => 'bg-status-progress/15 text-status-progress border-status-progress/30',
        'completed' => 'bg-status-done/15 text-status-done border-status-done/30',
        'pending' => 'bg-status-waiting/15 text-status-waiting border-status-waiting/30',
        'paid' => 'bg-status-done/15 text-status-done border-status-done/30',
        'failed' => 'bg-status-failed/15 text-status-failed border-status-failed/30',
    ];

    $labels = [
        'waiting' => 'Menunggu',
        'in_progress' => 'Diproses',
        'completed' => 'Selesai',
        'pending' => 'Pending',
        'paid' => 'Lunas',
        'failed' => 'Gagal',
    ];
@endphp

<span
    {{ $attributes->class(['inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium', $styles[$status] ?? 'bg-muted text-muted-foreground border-border']) }}>
    {{ $labels[$status] ?? $status }}
</span>
