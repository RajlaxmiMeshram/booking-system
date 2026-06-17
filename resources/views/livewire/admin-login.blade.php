<div class="min-h-screen flex items-center justify-center p-6 bg-zinc-950 relative overflow-hidden">
    <!-- Ambient glow shapes -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-amber-500/10 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-yellow-500/15 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="w-full max-w-md bg-zinc-900 border border-zinc-800 rounded-3xl p-8 sm:p-10 shadow-2xl relative z-10">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-2xl bg-amber-500 flex items-center justify-center text-zinc-950 font-black text-2xl mx-auto shadow-lg shadow-amber-500/15">
                {{ substr(config('app.name', 'Aura Spa'), 0, 1) }}
            </div>
            <h2 class="text-2xl font-black bg-gradient-to-r from-amber-400 to-yellow-200 bg-clip-text text-transparent uppercase tracking-wider mt-4">
                {{ config('app.name', 'Aura Luxury Spa') }}
            </h2>
            <p class="text-xs text-zinc-500 uppercase tracking-widest mt-1">Management Portal Login</p>
        </div>

        <!-- Session Message -->
        @if (session()->has('error'))
            <div class="mb-6 p-4 bg-red-950/30 border border-red-900/40 text-red-400 text-xs rounded-2xl">
                {{ session('error') }}
            </div>
        @endif

        <!-- Form -->
        <form wire:submit.prevent="login" class="space-y-6">
            <div>
                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Email Address</label>
                <input type="email" wire:model="email" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-zinc-200 text-sm focus:outline-none transition-all placeholder-zinc-700" placeholder="e.g. director@auraspa.com" required>
                @error('email') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider">Password</label>
                </div>
                <input type="password" wire:model="password" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-zinc-200 text-sm focus:outline-none transition-all placeholder-zinc-700" placeholder="••••••••" required>
                @error('password') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center">
                <label class="flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox" wire:model="remember" class="w-4 h-4 rounded text-amber-500 focus:ring-0 bg-zinc-950 border-zinc-800">
                    <span class="text-xs text-zinc-400">Keep me logged in</span>
                </label>
            </div>

            <div>
                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-amber-500 via-amber-400 to-yellow-400 text-zinc-950 font-black rounded-xl text-center uppercase tracking-widest hover:brightness-110 active:scale-[0.99] transition-all shadow-lg shadow-amber-500/10 text-xs">
                    Sign In to Portal
                </button>
            </div>
            
            <div class="text-center pt-2">
                <a href="{{ route('therapist.register') }}" class="text-xs text-zinc-500 hover:text-amber-400 transition-colors uppercase tracking-wider font-bold">
                    Therapist? Join Roster Here
                </a>
            </div>
        </form>
    </div>
</div>
