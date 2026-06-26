@php $unit = $unit ?? null; @endphp
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Nama Unit <span class="text-red-500">*</span></label>
        <input type="text" name="nama" value="{{ old('nama', $unit->nama ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Kode</label>
        <input type="text" name="kode" value="{{ old('kode', $unit->kode ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Unit Induk</label>
        <select name="parent_id" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
            <option value="">- Tidak ada -</option>
            @foreach ($parents as $p)
                <option value="{{ $p->id }}" @selected(old('parent_id', $unit->parent_id ?? '') == $p->id)>{{ $p->nama }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Level</label>
        <input type="number" name="level" min="0" value="{{ old('level', $unit->level ?? 0) }}" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700">
    </div>
</div>
