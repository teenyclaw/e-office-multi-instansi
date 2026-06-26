@php $instansi = $instansi ?? null; @endphp
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Nama Instansi <span class="text-red-500">*</span></label>
        <input type="text" name="nama" value="{{ old('nama', $instansi->nama ?? '') }}" required
               class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Slug <span class="text-red-500">*</span></label>
        <input type="text" name="slug" value="{{ old('slug', $instansi->slug ?? '') }}" required
               class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
        <p class="mt-1 text-xs text-gray-400">Digunakan untuk identitas & penomoran surat.</p>
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Alamat</label>
        <textarea name="alamat" rows="2" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">{{ old('alamat', $instansi->alamat ?? '') }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Telepon</label>
        <input type="text" name="telepon" value="{{ old('telepon', $instansi->telepon ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Email</label>
        <input type="email" name="email" value="{{ old('email', $instansi->email ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Website</label>
        <input type="text" name="website" value="{{ old('website', $instansi->website ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Logo</label>
        <input type="file" name="logo" accept="image/*" class="w-full text-sm">
        @if (! empty($instansi?->logo))
            <img src="{{ Storage::url($instansi->logo) }}" class="mt-2 h-12">
        @endif
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Format Penomoran</label>
        <input type="text" name="penomoran_format" value="{{ old('penomoran_format', $instansi->penomoran_format ?? '{nomor}/{kode}/{instansi}/{bulan_romawi}/{tahun}') }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
        <p class="mt-1 text-xs text-gray-400">Placeholder: {nomor} {kode} {instansi} {bulan_romawi} {tahun}</p>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Warna Tema</label>
        <input type="color" name="theme_color" value="{{ old('theme_color', $instansi->theme_color ?? '#2563eb') }}" class="h-10 w-20 rounded border-gray-300">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Format Tanggal</label>
        <input type="text" name="format_tanggal" value="{{ old('format_tanggal', $instansi->format_tanggal ?? 'd F Y') }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Kop Surat (HTML)</label>
        <textarea name="kop_surat" rows="3" class="w-full rounded-lg border-gray-300 font-mono text-xs dark:border-gray-600 dark:bg-gray-700">{{ old('kop_surat', $instansi->kop_surat ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $instansi->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-600">
            Aktif
        </label>
    </div>
</div>
