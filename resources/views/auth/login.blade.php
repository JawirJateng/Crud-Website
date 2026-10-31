<x-guest-layout>
    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-6">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
            <div class="mt-1">
                <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" placeholder="email@example.com"
                    class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-slate-900 shadow-xs placeholder:text-slate-400 focus:border-indigo-600 focus:outline-hidden focus:ring-2 focus:ring-indigo-600/20 sm:text-sm">
            </div>
            @error('email')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
            <div class="mt-1 relative">
                <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="••••••••"
                    class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-slate-900 shadow-xs placeholder:text-slate-400 focus:border-indigo-600 focus:outline-hidden focus:ring-2 focus:ring-indigo-600/20 sm:text-sm">
            </div>
            @error('password')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <input id="remember" name="remember" type="checkbox"
                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-600">
                <label for="remember" class="ml-2 block text-sm text-slate-600">Ingat saya</label>
            </div>
        </div>

        <div>
            <button type="submit"
                class="w-full flex justify-center rounded-lg bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-colors">
                Masuk ke Panel
            </button>
        </div>
    </form>
</x-guest-layout>
