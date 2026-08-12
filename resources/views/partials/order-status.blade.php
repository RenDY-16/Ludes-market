@php
    $class = match($status) {
        'Menunggu' => 'bg-warning text-dark',
        'Diproses' => 'bg-info text-dark',
        'Selesai' => 'bg-success',
        'Dibatalkan' => 'bg-secondary',
        default => 'bg-secondary'
    };
@endphp
<span class="badge order-status {{ $class }}">{{ $status }}</span>
