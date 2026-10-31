<header class="h-24 bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30 flex items-center justify-between px-10 sm:px-16 transition-all shadow-xs">
    <div class="flex items-center gap-4">
        <!-- Mobile Sidebar Hamburger -->
        <button type="button" onclick="toggleMobileSidebar()" class="lg:hidden p-2 -ml-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- Current Page Title -->
        <h1 class="text-lg sm:text-xl font-bold tracking-tight text-slate-900">
            @if(request()->routeIs('admin.dashboard'))
                Dashboard
            @elseif(request()->routeIs('admin.items.index'))
                Data Items
            @elseif(request()->routeIs('admin.items.create'))
                Tambah Item
            @elseif(request()->routeIs('admin.items.edit'))
                Edit Item
            @elseif(request()->routeIs('admin.items.show'))
                Detail Item
            @else
                Dashboard
            @endif
        </h1>
    </div>

    <!-- Right Side User Profile -->
    <div class="flex items-center gap-4">
        <div class="flex items-center gap-3 pl-3">
            <div class="h-10 w-10 rounded-full ring-2 ring-indigo-600/20 bg-indigo-600 text-white font-bold flex items-center justify-center text-sm shadow-xs">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div class="text-left hidden sm:block">
                <div class="text-sm font-semibold text-slate-900 leading-tight">{{ auth()->user()->name ?? 'Administrator' }}</div>
                <div class="text-xs text-slate-500 capitalize">{{ auth()->user()->role ?? 'admin' }}</div>
            </div>
        </div>
    </div>
</header>
