<x-admin-layout>
    <x-slot:title>Tambah Item Baru</x-slot:title>

    <x-page-header title="Tambah Item Baru" description="Buat item baru ke dalam sistem pengelolaan." />

    <div class="rounded-xl border border-slate-200 bg-white shadow-xs p-6 sm:p-8 max-w-3xl">
        <form method="POST" action="{{ route('admin.items.store') }}" class="space-y-6">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Nama Item <span class="text-rose-500">*</span></label>
                <div class="mt-1">
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-xs placeholder:text-slate-400 focus:border-indigo-600 focus:outline-hidden focus:ring-1 focus:ring-indigo-600">
                </div>
                @error('name')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-slate-700">Status <span class="text-rose-500">*</span></label>
                <div class="mt-1">
                    <select id="status" name="status" required
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 shadow-xs focus:border-indigo-600 focus:outline-hidden focus:ring-1 focus:ring-indigo-600">
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                @error('status')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">Deskripsi</label>
                <div class="mt-1">
                    <textarea id="description" name="description" rows="4"
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-xs placeholder:text-slate-400 focus:border-indigo-600 focus:outline-hidden focus:ring-1 focus:ring-indigo-600">{{ old('description') }}</textarea>
                </div>
                @error('description')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.items.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition-colors">
                    Simpan Item
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
