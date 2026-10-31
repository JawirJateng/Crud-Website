<x-admin-layout>
    <x-slot:title>Dashboard</x-slot:title>

    <x-page-header title="Dashboard Overview" description="Ringkasan data dan metrik utama aplikasi.">
        <x-slot:actions>
            <a href="{{ route('admin.items.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Item
            </a>
        </x-slot:actions>
    </x-page-header>

    <!-- Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Data Items</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ number_format($totalItems) }}</p>
                </div>
                <div class="rounded-xl bg-indigo-50 p-3 text-indigo-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Semua item yang tersimpan dalam sistem</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Item Aktif</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-emerald-600">{{ number_format($activeItems) }}</p>
                </div>
                <div class="rounded-xl bg-emerald-50 p-3 text-emerald-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Item dengan status aktif dan siap dipublikasi</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Item Non-Aktif</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-slate-600">{{ number_format($inactiveItems) }}</p>
                </div>
                <div class="rounded-xl bg-slate-100 p-3 text-slate-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Item yang sedang diarsipkan / dinonaktifkan</p>
        </div>
    </div>

    <!-- Recent Items Table -->
    <div class="rounded-xl border border-slate-200 bg-white shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-slate-900">5 Item Terbaru</h2>
            <a href="{{ route('admin.items.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Lihat semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 font-medium">
                    <tr>
                        <th class="px-6 py-3">Nama Item</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Dibuat Pada</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($recentItems as $item)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-6 py-3.5 font-medium text-slate-900">{{ $item->name }}</td>
                            <td class="px-6 py-3.5">
                                <x-status-badge :status="$item->status" />
                            </td>
                            <td class="px-6 py-3.5 text-slate-500">{{ $item->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-6 py-3.5 text-right">
                                <a href="{{ route('admin.items.show', $item) }}" class="text-indigo-600 hover:text-indigo-800 font-medium text-xs">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-400">
                                Belum ada data item.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
