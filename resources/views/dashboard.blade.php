@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Total Surat Masuk" :value="$stats['surat_masuk']" icon="inbox" color="brand" />
        <x-stat-card label="Total Surat Keluar" :value="$stats['surat_keluar']" icon="outbox" color="green" />
        <x-stat-card label="Belum Diproses" :value="$stats['belum_diproses']" icon="clock" color="amber" />
        <x-stat-card label="Disposisi Aktif" :value="$stats['disposisi_aktif']" icon="share" color="purple" />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <x-card title="Grafik Surat {{ $tahun }}">
                <canvas id="chartSurat" height="110"></canvas>
            </x-card>
        </div>

        <x-card title="Disposisi Untuk Saya">
            @forelse ($disposisiSaya as $disp)
                <a href="{{ route('disposisi.show', $disp) }}" class="block border-b border-gray-100 py-3 last:border-0 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium truncate">{{ $disp->suratMasuk?->perihal }}</p>
                        <x-status-badge :status="$disp->prioritas" />
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Deadline: {{ $disp->deadline?->format('d M Y') ?? '-' }}</p>
                </a>
            @empty
                <p class="py-6 text-center text-sm text-gray-400">Tidak ada disposisi aktif</p>
            @endforelse
        </x-card>
    </div>

    <div class="mt-6">
        <x-card title="Aktivitas Terbaru">
            <div class="flow-root">
                <ul class="-mb-4">
                    @forelse ($aktivitas as $act)
                        <li class="flex items-start gap-3 border-b border-gray-50 py-3 last:border-0 dark:border-gray-700/50">
                            <div class="mt-1 h-2 w-2 shrink-0 rounded-full bg-brand-500"></div>
                            <div>
                                <p class="text-sm">{{ ucfirst($act->description) }} <span class="text-gray-400">{{ class_basename($act->subject_type) }}</span></p>
                                <p class="text-xs text-gray-500">{{ $act->causer?->name ?? 'Sistem' }} &middot; {{ $act->created_at->diffForHumans() }}</p>
                            </div>
                        </li>
                    @empty
                        <li class="py-6 text-center text-sm text-gray-400">Belum ada aktivitas</li>
                    @endforelse
                </ul>
            </div>
        </x-card>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    const ctx = document.getElementById('chartSurat');
    const dark = document.documentElement.classList.contains('dark');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            datasets: [
                { label: 'Surat Masuk', data: @json($chartMasuk), backgroundColor: '#2563eb', borderRadius: 4 },
                { label: 'Surat Keluar', data: @json($chartKeluar), backgroundColor: '#16a34a', borderRadius: 4 },
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { labels: { color: dark ? '#e5e7eb' : '#374151' } } },
            scales: {
                x: { ticks: { color: dark ? '#9ca3af' : '#6b7280' }, grid: { display: false } },
                y: { beginAtZero: true, ticks: { color: dark ? '#9ca3af' : '#6b7280', precision: 0 } }
            }
        }
    });
</script>
@endpush
