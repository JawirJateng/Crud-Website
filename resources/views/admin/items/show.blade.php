<x-admin-layout>
    <x-slot:title>Detail Item - {{ $item->name }}</x-slot:title>

    <x-page-header :title="$item->name" description="Detail lengkap data item.">
        <x-slot:actions>
            <a href="{{ route('admin.items.edit', $item) }}" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit Item
            </a>
            <button type="button" onclick="openConfirmModal('{{ route('admin.items.destroy', $item) }}', '{{ addslashes($item->name) }}')"
                class="inline-flex items-center gap-2 rounded-lg border border-rose-300 bg-white px-4 py-2.5 text-sm font-semibold text-rose-700 shadow-xs hover:bg-rose-50 transition-colors">
                Hapus
            </button>
            <a href="{{ route('admin.items.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-xs hover:bg-slate-50 transition-colors">
                Kembali
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="rounded-xl border border-slate-200 bg-white shadow-xs overflow-hidden max-w-4xl">
        <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="text-base font-semibold leading-6 text-slate-900">Informasi Item</h3>
            <p class="mt-1 text-sm text-slate-500">Detail spesifikasi dan riwayat pembuatan data.</p>
        </div>
        <div class="border-t border-slate-100 px-6 py-5">
            <dl class="divide-y divide-slate-100">
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-slate-500">Nama</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900 sm:col-span-2 sm:mt-0">{{ $item->name }}</dd>
                </div>
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-slate-500">Status</dt>
                    <dd class="mt-1 sm:col-span-2 sm:mt-0">
                        <x-status-badge :status="$item->status" />
                    </dd>
                </div>
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-slate-500">Dibuat Oleh</dt>
                    <dd class="mt-1 text-sm text-slate-700 sm:col-span-2 sm:mt-0">
                        {{ $item->creator->name ?? 'Sistem' }} ({{ $item->creator->email ?? '-' }})
                    </dd>
                </div>
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-slate-500">Deskripsi</dt>
                    <dd class="mt-1 text-sm text-slate-700 sm:col-span-2 sm:mt-0 whitespace-pre-line leading-relaxed">
                        {{ $item->description ?: 'Tidak ada deskripsi yang ditambahkan.' }}
                    </dd>
                </div>
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-slate-500">Waktu Dibuat</dt>
                    <dd class="mt-1 text-sm text-slate-700 sm:col-span-2 sm:mt-0">{{ $item->created_at->format('d F Y, H:i:s') }}</dd>
                </div>
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-slate-500">Terakhir Diperbarui</dt>
                    <dd class="mt-1 text-sm text-slate-700 sm:col-span-2 sm:mt-0">{{ $item->updated_at->format('d F Y, H:i:s') }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-admin-layout>
