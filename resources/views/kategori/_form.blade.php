@php $kategori = $kategori ?? null; @endphp
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Nama Kategori <span class="text-red-500">*</span></label>
        <input type="text" name="nama" value="{{ old('nama', $kategori->nama ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Kode</label>
        <input type="text" name="kode" value="{{ old('kode', $kategori->kode ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
        <p class="mt-1 text-xs text-gray-400">Dipakai dalam penomoran surat.</p>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Tipe <span class="text-red-500">*</span></label>
        <select name="tipe" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700" required>
            @foreach (['internal','eksternal','undangan','keputusan','tugas','lainnya'] as $tipe)
                <option value="{{ $tipe }}" @selected(old('tipe', $kategori->tipe ?? '') === $tipe)>{{ ucfirst($tipe) }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex items-end">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $kategori->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-600">
            Aktif
        </label>
    </div>
</div>
