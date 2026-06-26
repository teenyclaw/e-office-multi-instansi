@php $suratKeluar = $suratKeluar ?? null; @endphp
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Tujuan <span class="text-red-500">*</span></label>
        <input type="text" name="tujuan" value="{{ old('tujuan', $suratKeluar->tujuan ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Perihal <span class="text-red-500">*</span></label>
        <input type="text" name="perihal" value="{{ old('perihal', $suratKeluar->perihal ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Kategori</label>
        <select name="kategori_id" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
            <option value="">- Pilih -</option>
            @foreach ($kategoris as $k)
                <option value="{{ $k->id }}" @selected(old('kategori_id', $suratKeluar->kategori_id ?? '') == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Template</label>
        <select name="template_id" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
            <option value="">- Tanpa Template -</option>
            @foreach ($templates as $t)
                <option value="{{ $t->id }}" @selected(old('template_id', $suratKeluar->template_id ?? '') == $t->id)>{{ $t->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Isi Surat (HTML)</label>
        <textarea name="isi" rows="10" class="w-full rounded-lg border-gray-300 font-mono text-xs dark:border-gray-600 dark:bg-gray-700">{{ old('isi', $suratKeluar->isi ?? '') }}</textarea>
    </div>
    @if ($suratKeluar)
        <div>
            <label class="mb-1 block text-sm font-medium">Status</label>
            <select name="status" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
                @foreach (['draft','review','ditandatangani','dikirim','arsip'] as $s)
                    <option value="{{ $s }}" @selected(old('status', $suratKeluar->status) === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Catatan Revisi</label>
            <input type="text" name="catatan_revisi" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700" placeholder="Opsional, dicatat jika isi diubah">
        </div>
    @endif
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Lampiran PDF</label>
        <input type="file" name="file" accept="application/pdf" class="w-full text-sm">
    </div>
</div>
