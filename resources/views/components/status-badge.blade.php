@props(['status' => ''])

@php
    $map = [
        'baru' => ['blue', 'Baru'],
        'diproses' => ['amber', 'Diproses'],
        'disposisi' => ['purple', 'Disposisi'],
        'selesai' => ['green', 'Selesai'],
        'arsip' => ['gray', 'Arsip'],
        'draft' => ['gray', 'Draft'],
        'review' => ['amber', 'Review'],
        'ditandatangani' => ['blue', 'Ditandatangani'],
        'dikirim' => ['green', 'Dikirim'],
        'menunggu' => ['amber', 'Menunggu'],
        'proses' => ['blue', 'Proses'],
        'rendah' => ['gray', 'Rendah'],
        'normal' => ['blue', 'Normal'],
        'tinggi' => ['amber', 'Tinggi'],
        'urgent' => ['red', 'Urgent'],
    ];
    [$color, $label] = $map[$status] ?? ['gray', ucfirst($status)];
@endphp

<x-badge :color="$color">{{ $label }}</x-badge>
