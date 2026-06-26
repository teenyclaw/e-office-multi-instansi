@extends('layouts.admin')

@section('title', 'Detail Disposisi')
@section('breadcrumb')<li>/</li><li><a href="{{ route('disposisi.index') }}" class="hover:text-brand-600">Disposisi</a></li><li>/</li><li class="text-gray-700 dark:text-gray-300">Detail</li>@endsection

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Informasi Disposisi">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 text-sm">
                    <div class="sm:col-span-2"><dt class="text-xs text-gray-400">Surat Terkait</dt>
                        <dd class="font-medium"><a href="{{ route('surat-masuk.show', $disposisi->surat_masuk_id) }}" class="text-brand-600 hover:underline">{{ $disposisi->suratMasuk?->perihal }}</a></dd></div>
                    <div><dt class="text-xs text-gray-400">Dari</dt><dd>{{ $disposisi->pengirim?->name }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Kepada</dt><dd>{{ $disposisi->penerima?->name }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Prioritas</dt><dd><x-status-badge :status="$disposisi->prioritas" /></dd></div>
                    <div><dt class="text-xs text-gray-400">Deadline</dt><dd>{{ $disposisi->deadline?->format('d M Y') ?? '-' }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs text-gray-400">Catatan</dt><dd>{{ $disposisi->catatan }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Status Tindak Lanjut</dt><dd><x-status-badge :status="$disposisi->status_tindak_lanjut" /></dd></div>
                </dl>
            </x-card>

            @if ($disposisi->children->count())
                <x-card title="Disposisi Lanjutan">
                    @foreach ($disposisi->children as $child)
                        <div class="border-l-2 border-purple-500 pl-4 pb-3 last:pb-0">
                            <p class="text-sm font-medium">&rarr; {{ $child->penerima?->name }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">{{ $child->catatan }}</p>
                        </div>
                    @endforeach
                </x-card>
            @endif
        </div>

        <div class="space-y-6">
            @if ($disposisi->to_user_id === auth()->id() || auth()->user()->isSuperAdmin())
                <x-card title="Tindak Lanjut">
                    <form method="POST" action="{{ route('disposisi.tindak-lanjut', $disposisi) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="mb-1 block text-sm font-medium">Status</label>
                            <select name="status_tindak_lanjut" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                                @foreach (['menunggu','proses','selesai'] as $s)
                                    <option value="{{ $s }}" @selected($disposisi->status_tindak_lanjut === $s)>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium">Catatan</label>
                            <textarea name="catatan" rows="3" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">{{ $disposisi->catatan }}</textarea>
                        </div>
                        <button class="w-full rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Perbarui</button>
                    </form>
                </x-card>
            @endif

            @can('disposisi.create')
                <x-card title="Teruskan Disposisi">
                    <form method="POST" action="{{ route('disposisi.store') }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="surat_masuk_id" value="{{ $disposisi->surat_masuk_id }}">
                        <input type="hidden" name="parent_id" value="{{ $disposisi->id }}">
                        <div>
                            <label class="mb-1 block text-sm font-medium">Tujuan</label>
                            <select name="to_user_id" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                                <option value="">- Pilih -</option>
                                @foreach (\App\Models\User::whereNotNull('instansi_id')->where('instansi_id', $disposisi->instansi_id)->where('id','!=',auth()->id())->get() as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium">Prioritas</label>
                            <select name="prioritas" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                                @foreach (['rendah','normal','tinggi','urgent'] as $p)
                                    <option value="{{ $p }}" @selected($p==='normal')>{{ ucfirst($p) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium">Catatan</label>
                            <textarea name="catatan" rows="2" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700"></textarea>
                        </div>
                        <button class="w-full rounded-lg border border-brand-600 px-4 py-2 text-sm font-medium text-brand-600 hover:bg-brand-50 dark:hover:bg-brand-900/20">Teruskan</button>
                    </form>
                </x-card>
            @endcan
        </div>
    </div>
@endsection
