@php $template = $template ?? null; @endphp
<div class="grid grid-cols-1 gap-4">
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Nama Template <span class="text-red-500">*</span></label>
            <input type="text" name="nama" value="{{ old('nama', $template->nama ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Format Penomoran</label>
            <input type="text" name="penomoran_format" value="{{ old('penomoran_format', $template->penomoran_format ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
        </div>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Kop Surat (HTML)</label>
        <textarea name="kop" rows="4" class="w-full rounded-lg border-gray-300 font-mono text-xs dark:border-gray-600 dark:bg-gray-700">{{ old('kop', $template->kop ?? '') }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Isi / Body (HTML)</label>
        <textarea name="body" rows="6" class="w-full rounded-lg border-gray-300 font-mono text-xs dark:border-gray-600 dark:bg-gray-700">{{ old('body', $template->body ?? '') }}</textarea>
        <p class="mt-1 text-xs text-gray-400">Gunakan placeholder {isi_surat} untuk konten dinamis.</p>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Footer (HTML)</label>
        <textarea name="footer" rows="3" class="w-full rounded-lg border-gray-300 font-mono text-xs dark:border-gray-600 dark:bg-gray-700">{{ old('footer', $template->footer ?? '') }}</textarea>
    </div>
    <div>
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $template->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-600">
            Aktif
        </label>
    </div>
</div>
