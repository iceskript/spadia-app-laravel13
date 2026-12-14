@props(['status'])

<span
    {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ' . match ($status) {
        'DISETUJUI', 'SELESAI' => 'bg-green-100 text-green-800',
        'PENDING', 'DRAFT' => 'bg-amber-100 text-amber-800',
        'REVISI' => 'bg-orange-100 text-orange-800',
        'BERJALAN' => 'bg-blue-100 text-blue-800',
        default => 'bg-slate-100 text-slate-600',
    }] . ' ' . ($attributes->get('class') ?? '')) }}
    {{ $attributes->except(['class']) }}
    {{ $status }}
</span>