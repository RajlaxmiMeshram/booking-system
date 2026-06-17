<div class="min-h-screen flex items-center justify-center p-6 bg-zinc-950 relative overflow-hidden">
    <!-- Ambient glow shapes -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-amber-500/10 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-yellow-500/15 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="w-full max-w-2xl bg-zinc-900 border border-zinc-800 rounded-3xl p-8 sm:p-10 shadow-2xl relative z-10">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-2xl bg-amber-500 flex items-center justify-center text-zinc-950 font-black text-2xl mx-auto shadow-lg shadow-amber-500/15">
                💆
            </div>
            <h2 class="text-2xl font-black bg-gradient-to-r from-amber-400 to-yellow-200 bg-clip-text text-transparent uppercase tracking-wider mt-4">
                Join as Therapist
            </h2>
            <p class="text-xs text-zinc-500 uppercase tracking-widest mt-1">Register your profile with {{ config('app.name', 'Aura Spa') }}</p>
        </div>

        <!-- Form -->
        <form wire:submit.prevent="register" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Full Name</label>
                    <input type="text" wire:model="name" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-zinc-200 text-sm focus:outline-none transition-all" placeholder="e.g. Maya Lin" required>
                    @error('name') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Email Address</label>
                    <input type="email" wire:model="email" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-zinc-200 text-sm focus:outline-none transition-all" placeholder="e.g. maya@auraspa.com" required>
                    @error('email') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Password</label>
                    <input type="password" wire:model="password" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-zinc-200 text-sm focus:outline-none transition-all" placeholder="••••••••" required>
                    @error('password') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Home Branch</label>
                    <select wire:model="branchId" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-zinc-200 text-sm focus:outline-none transition-all" required>
                        <option value="">Select Branch...</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                    @error('branchId') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Designation / Title</label>
                    <input type="text" wire:model="title" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-zinc-200 text-sm focus:outline-none transition-all" placeholder="e.g. Senior Aromatherapist" required>
                    @error('title') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Calendar Event Label Color</label>
                    <div class="flex gap-3 items-center">
                        <input type="color" wire:model="color" class="bg-zinc-950 border border-zinc-800 rounded-xl p-1 w-14 h-12 focus:outline-none cursor-pointer" required>
                        <span class="text-xs text-zinc-500 font-mono">{{ $color }}</span>
                    </div>
                    @error('color') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Biography / Introduction</label>
                <textarea wire:model="bio" rows="2" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-zinc-200 text-sm focus:outline-none transition-all" placeholder="Tell guests about your experience, pressure preferences, specializations..."></textarea>
                @error('bio') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-3">Qualified Treatments / Services</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-40 overflow-y-auto p-4 bg-zinc-950 border border-zinc-850 rounded-2xl">
                    @foreach($services as $s)
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" wire:model="selectedServices" value="{{ $s->id }}" class="w-4 h-4 rounded text-amber-500 focus:ring-0 bg-zinc-900 border-zinc-800">
                            <span class="text-xs text-zinc-400 group-hover:text-zinc-300 transition-colors">{{ $s->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('selectedServices') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-zinc-850">
                <a href="{{ route('admin.login') }}" class="text-xs text-zinc-500 hover:text-amber-400 transition-colors uppercase tracking-wider font-bold">
                    Already registered? Sign In
                </a>
                <button type="submit" class="px-8 py-3.5 bg-gradient-to-r from-amber-500 to-amber-400 text-zinc-950 font-black rounded-xl uppercase tracking-widest hover:brightness-110 active:scale-[0.99] transition-all shadow-lg shadow-amber-500/10 text-xs">
                    Complete Registration
                </button>
            </div>
        </form>
    </div>
</div>
