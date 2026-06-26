@extends('layouts.admin')

@section('title', 'Detail Surat Masuk')
@section('breadcrumb')<li>/</li><li><a href="{{ route('surat-masuk.index') }}" class="hover:text-brand-600">Surat Masuk</a></li><li>/</li><li class="text-gray-700 dark:text-gray-300">Detail</li>@endsection

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Informasi Surat">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 text-sm">
                    <div><dt class="text-xs text-gray-400">Nomor Agenda</dt><dd class="font-mono">{{ $suratMasuk->nomor_agenda }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Nomor Surat</dt><dd>{{ $suratMasuk->nomor_surat }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Asal Surat</dt><dd>{{ $suratMasuk->asal_surat }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Kategori</dt><dd>{{ $suratMasuk->kategori?->nama ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Tanggal Surat</dt><dd>{{ $suratMasuk->tanggal_surat?->format('d M Y') }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Tanggal Diterima</dt><dd>{{ $suratMasuk->tanggal_diterima?->format('d M Y') }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs text-gray-400">Perihal</dt><dd class="font-medium">{{ $suratMasuk->perihal }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs text-gray-400">Ringkasan</dt><dd>{{ $suratMasuk->ringkasan ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Status</dt><dd><x-status-badge :status="$suratMasuk->status" /></dd></div>
                </dl>

                @if ($suratMasuk->lampirans->count())
                    <div class="mt-4 border-t border-gray-100 pt-4 dark:border-gray-700">
                        <p class="mb-2 text-sm font-medium">Lampiran</p>
                        @foreach ($suratMasuk->lampirans as $lampiran)
                            <a href="{{ route('arsip.download', $lampiran) }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-3 py-1.5 text-sm hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                {{ $lampiran->nama_file }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </x-card>

            <x-card title="Riwayat Disposisi">
                @forelse ($suratMasuk->disposisis as $disp)
                    <div class="border-l-2 border-brand-500 pl-4 pb-4 last:pb-0">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium">{{ $disp->pengirim?->name }} &rarr; {{ $disp->penerima?->name }}</p>
                            <div class="flex gap-1">
                                <x-status-badge :status="$disp->prioritas" />
                                <x-status-badge :status="$disp->status_tindak_lanjut" />
                            </div>
                        </div>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ $disp->catatan }}</p>
                        <p class="mt-1 text-xs text-gray-400">Deadline: {{ $disp->deadline?->format('d M Y') ?? '-' }} &middot; {{ $disp->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="py-4 text-center text-sm text-gray-400">Belum ada disposisi</p>
                @endforelse
            </x-card>
        </div>

        <div class="space-y-6">
            @can('disposisi.create')
                <x-card title="Kirim Disposisi">
                    <form method="POST" action="{{ route('disposisi.store') }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="surat_masuk_id" value="{{ $suratMasuk->id }}">
                        <div>
                            <label class="mb-1 block text-sm font-medium">Tujuan <span class="text-red-500">*</span></label>
                            <select name="to_user_id" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                                <option value="">- Pilih Penerima -</option>
                                @foreach ($penerimaDisposisi as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->jabatan }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium">Prioritas</label>
                            <select name="prioritas" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                                @foreach (['rendah','normal','tinggi','urgent'] as $p)
                                    <option value="{{ $p }}" @selected($p === 'normal')>{{ ucfirst($p) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium">Deadline</label>
                            <input type="date" name="deadline" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium">Catatan</label>
                            <textarea name="catatan" rows="3" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700"></textarea>
                        </div>
                        <button class="w-full rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Kirim Disposisi</button>
                    </form>
                </x-card>
            @endcan
        </div>
    </div>
@endsection
