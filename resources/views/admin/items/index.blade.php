<x-admin-layout>
    <x-slot:title>Data Items</x-slot:title>

    <x-page-header title="Data Items" description="Daftar seluruh item modul CRUD aplikasi.">
        <x-slot:actions>
            <a href="{{ route('admin.items.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Item
            </a>
        </x-slot:actions>
    </x-page-header>

    <!-- Filters & Search Toolbar -->
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.items.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-6 md:col-span-7">
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari berdasarkan nama atau deskripsi..."
                        class="block w-full rounded-lg border border-slate-300 py-2 pl-9 pr-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-600 focus:outline-hidden focus:ring-1 focus:ring-indigo-600">
                </div>
            </div>

            <div class="sm:col-span-3 md:col-span-3">
                <select name="status" class="block w-full rounded-lg border border-slate-300 py-2 px-3 text-sm text-slate-700 focus:border-indigo-600 focus:outline-hidden focus:ring-1 focus:ring-indigo-600">
                    <option value="">Semua Status</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="sm:col-span-3 md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 rounded-lg bg-slate-800 px-3 py-2 text-sm font-semibold text-white hover:bg-slate-700 transition-colors">
                    Filter
                </button>
                @if($search || $status)
                    <a href="{{ route('admin.items.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors text-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="rounded-xl border border-slate-200 bg-white shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 font-semibold text-xs tracking-wider uppercase">
                    <tr>
                        <th class="px-6 py-3.5">
                            <a href="{{ route('admin.items.index', array_merge(request()->query(), ['sort' => 'name', 'direction' => $sort === 'name' && $direction === 'asc' ? 'desc' : 'asc'])) }}" class="group inline-flex items-center gap-1">
                                Nama
                                <span class="text-slate-400 group-hover:text-slate-600">↕</span>
                            </a>
                        </th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Pembuat</th>
                        <th class="px-6 py-3.5">
                            <a href="{{ route('admin.items.index', array_merge(request()->query(), ['sort' => 'created_at', 'direction' => $sort === 'created_at' && $direction === 'asc' ? 'desc' : 'asc'])) }}" class="group inline-flex items-center gap-1">
                                Tanggal Dibuat
                                <span class="text-slate-400 group-hover:text-slate-600">↕</span>
                            </a>
                        </th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4 font-medium text-slate-900">
                                <a href="{{ route('admin.items.show', $item) }}" class="hover:text-indigo-600">
                                    {{ $item->name }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <x-status-badge :status="$item->status" />
                            </td>
                            <td class="px-6 py-4 text-slate-500">{{ $item->creator->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ $item->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('admin.items.show', $item) }}" class="text-slate-600 hover:text-slate-900 text-xs font-semibold">
                                        Detail
                                    </a>
                                    <a href="{{ route('admin.items.edit', $item) }}" class="text-indigo-600 hover:text-indigo-800 text-xs font-semibold">
                                        Edit
                                    </a>
                                    <button type="button" onclick="openConfirmModal('{{ route('admin.items.destroy', $item) }}', '{{ addslashes($item->name) }}')"
                                        class="text-rose-600 hover:text-rose-800 text-xs font-semibold">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="mx-auto max-w-sm text-center">
                                    <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-semibold text-slate-900">Tidak ada item ditemukan</h3>
                                    <p class="mt-1 text-xs text-slate-500">
                                        @if($search || $status)
                                            Coba ubah kata kunci pencarian atau filter Anda.
                                        @else
                                            Belum ada item yang dibuat. Mulai dengan membuat item baru.
                                        @endif
                                    </p>
                                    <div class="mt-4">
                                        @if($search || $status)
                                            <a href="{{ route('admin.items.index') }}" class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200">
                                                Hapus Filter
                                            </a>
                                        @else
                                            <a href="{{ route('admin.items.create') }}" class="rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-500">
                                                Tambah Item Baru
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $items->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
