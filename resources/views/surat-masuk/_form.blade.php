@php $suratMasuk = $suratMasuk ?? null; @endphp
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Nomor Surat <span class="text-red-500">*</span></label>
        <input type="text" name="nomor_surat" value="{{ old('nomor_surat', $suratMasuk->nomor_surat ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Asal Surat <span class="text-red-500">*</span></label>
        <input type="text" name="asal_surat" value="{{ old('asal_surat', $suratMasuk->asal_surat ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Tanggal Surat <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', optional($suratMasuk?->tanggal_surat)->format('Y-m-d')) }}" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Tanggal Diterima <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal_diterima" value="{{ old('tanggal_diterima', optional($suratMasuk?->tanggal_diterima)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Perihal <span class="text-red-500">*</span></label>
        <input type="text" name="perihal" value="{{ old('perihal', $suratMasuk->perihal ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Kategori</label>
        <select name="kategori_id" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
            <option value="">- Pilih -</option>
            @foreach ($kategoris as $k)
                <option value="{{ $k->id }}" @selected(old('kategori_id', $suratMasuk->kategori_id ?? '') == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Status</label>
        <select name="status" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
            @foreach (['baru','diproses','disposisi','selesai','arsip'] as $s)
                <option value="{{ $s }}" @selected(old('status', $suratMasuk->status ?? 'baru') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Ringkasan / Isi</label>
        <textarea name="ringkasan" rows="3" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">{{ old('ringkasan', $suratMasuk->ringkasan ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">File PDF (maks 5MB)</label>
        <input type="file" name="file" accept="application/pdf" class="w-full text-sm">
        @if ($suratMasuk?->lampirans?->count())
            <p class="mt-1 text-xs text-gray-500">File saat ini: {{ $suratMasuk->lampirans->first()->nama_file }}</p>
        @endif
    </div>
</div>
