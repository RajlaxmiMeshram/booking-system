<div class="flex flex-col md:flex-row min-h-screen bg-zinc-950 text-zinc-100 font-sans antialiased">
    <!-- Sidebar -->
    <div class="w-full md:w-80 bg-zinc-900 border-b md:border-b-0 md:border-r border-zinc-800 p-6 flex flex-col justify-between shrink-0">
        <div>
            <!-- Brand & Profile -->
            <div class="mb-8 border-b border-zinc-800 pb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-zinc-800 border flex items-center justify-center font-bold text-lg" style="border-color: {{ $staff->color }}; color: {{ $staff->color }}">
                        {{ substr($staff->name ?? Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <h1 class="text-sm font-bold text-zinc-100 capitalize">{{ $staff->name ?? Auth::user()->name }}</h1>
                        <p class="text-[10px] text-amber-400 uppercase tracking-wider mt-0.5">{{ $staff->title ?? 'Therapist' }}</p>
                    </div>
                </div>
                <div class="mt-4 px-3 py-2 bg-zinc-950/40 border border-zinc-850 rounded-xl text-[10px] text-zinc-400">
                    📍 Branch: <b>{{ $staff->branch->name ?? 'N/A' }}</b>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="space-y-2 mb-6">
                <button wire:click="changeTab('scheduler')" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold transition-all text-sm {{ $activeTab === 'scheduler' ? 'bg-amber-500 text-zinc-950' : 'bg-zinc-950/40 text-zinc-300 hover:bg-zinc-850 hover:text-white border border-zinc-800/80' }}">
                    <span>📅</span> My Appointments
                </button>
                <button wire:click="changeTab('availability')" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold transition-all text-sm {{ $activeTab === 'availability' ? 'bg-amber-500 text-zinc-950' : 'bg-zinc-950/40 text-zinc-300 hover:bg-zinc-850 hover:text-white border border-zinc-800/80' }}">
                    <span>⏰</span> Weekly Shift Availability
                </button>
                <button wire:click="changeTab('holidays')" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold transition-all text-sm {{ $activeTab === 'holidays' ? 'bg-amber-500 text-zinc-950' : 'bg-zinc-950/40 text-zinc-300 hover:bg-zinc-850 hover:text-white border border-zinc-800/80' }}">
                    <span>🌴</span> Register Holidays
                </button>
            </div>
        </div>

        <div class="pt-6 border-t border-zinc-800 flex flex-col gap-4">
            <button wire:click="logout" class="w-full flex items-center gap-3 px-4 py-2.5 bg-red-950/20 text-red-400 hover:bg-red-900 hover:text-white rounded-xl font-bold transition-all text-xs border border-red-900/30">
                <span>🚪</span> Sign Out
            </button>
            <div class="text-[10px] text-zinc-500 uppercase tracking-wider">
                {{ config('app.name', 'Aura Luxury Spa') }} Therapist Panel
            </div>
        </div>
    </div>

    <!-- Main Workspace -->
    <div class="flex-1 flex flex-col min-h-screen">
        <!-- Header -->
        <header class="h-16 border-b border-zinc-800 px-6 sm:px-8 flex items-center justify-between bg-zinc-950 shrink-0">
            <h2 class="text-xl font-bold text-zinc-100 uppercase tracking-wide">
                @if($activeTab === 'scheduler') Appointment Schedule @endif
                @if($activeTab === 'availability') Shift Management @endif
                @if($activeTab === 'holidays') Holidays & Time-offs @endif
            </h2>
        </header>

        <!-- Tab Content -->
        <div class="flex-1 p-6 sm:p-8 bg-zinc-950 overflow-y-auto">
            
            <!-- APPOINTMENTS LIST TAB -->
            @if($activeTab === 'scheduler')
                <div class="space-y-6">
                    <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-6 shadow-xl">
                        <h3 class="text-xs font-bold text-zinc-400 uppercase tracking-wider mb-4">Upcoming Treatments</h3>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-zinc-950 border-b border-zinc-800 text-zinc-400 text-xs uppercase tracking-wider">
                                    <tr>
                                        <th class="p-4">Reference</th>
                                        <th class="p-4">Guest Name</th>
                                        <th class="p-4">Service</th>
                                        <th class="p-4">Starts At</th>
                                        <th class="p-4">Ends At</th>
                                        <th class="p-4">Total</th>
                                        <th class="p-4">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-800/60 bg-zinc-900/40">
                                    @if($appointments->isEmpty())
                                        <tr>
                                            <td colspan="7" class="p-6 text-center text-zinc-500 italic">No appointments booked.</td>
                                        </tr>
                                    @else
                                        @foreach($appointments as $apt)
                                            <tr class="hover:bg-zinc-850/30 transition-colors">
                                                <td class="p-4 font-mono font-bold text-amber-400">{{ $apt->reference }}</td>
                                                <td class="p-4 text-zinc-200">{{ $apt->customer->full_name }}</td>
                                                <td class="p-4 text-zinc-300 font-semibold">{{ $apt->service->name }}</td>
                                                <td class="p-4 text-zinc-300">{{ $apt->starts_at->format('d M Y, g:i A') }}</td>
                                                <td class="p-4 text-zinc-400">{{ $apt->ends_at->format('g:i A') }}</td>
                                                <td class="p-4 text-zinc-300">{{ config('services.general.currency_symbol', '₹') }}{{ number_format($apt->total) }}</td>
                                                <td class="p-4">
                                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $apt->status === 'confirmed' ? 'bg-green-950 text-green-400 border border-green-900/30' : ($apt->status === 'cancelled' ? 'bg-red-950 text-red-400 border border-red-900/30' : 'bg-amber-950 text-amber-400 border border-amber-900/30') }}">
                                                        {{ $apt->status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <!-- SHIFT AVAILABILITY TAB -->
            @if($activeTab === 'availability')
                <div class="max-w-2xl bg-zinc-900 border border-zinc-800 rounded-3xl p-6 shadow-xl">
                    <h3 class="text-xs font-bold text-amber-400 uppercase tracking-wider mb-4">Weekly Availability Template</h3>
                    
                    <form wire:submit.prevent="saveAvailability" class="space-y-4">
                        @foreach($staffAvailabilityData as $dayNum => $data)
                            <div class="p-4 bg-zinc-950/40 border border-zinc-850 rounded-2xl flex items-center justify-between gap-4">
                                <label class="flex items-center gap-3 cursor-pointer shrink-0">
                                    <input type="checkbox" wire:model="staffAvailabilityData.{{ $dayNum }}.is_available" class="w-4 h-4 rounded text-amber-500 focus:ring-0 bg-zinc-900 border-zinc-800">
                                    <span class="text-sm font-bold text-zinc-200 capitalize w-24 inline-block">{{ $data['day_name'] }}</span>
                                </label>
                                
                                <div class="flex items-center gap-2 text-xs">
                                    <input type="time" wire:model="staffAvailabilityData.{{ $dayNum }}.start_time" class="bg-zinc-950 border border-zinc-800 rounded-xl px-3 py-1.5 text-zinc-300 focus:outline-none" {{ !$data['is_available'] ? 'disabled' : '' }}>
                                    <span class="text-zinc-500">to</span>
                                    <input type="time" wire:model="staffAvailabilityData.{{ $dayNum }}.end_time" class="bg-zinc-950 border border-zinc-800 rounded-xl px-3 py-1.5 text-zinc-300 focus:outline-none" {{ !$data['is_available'] ? 'disabled' : '' }}>
                                </div>
                            </div>
                        @endforeach

                        @if (session()->has('availability_saved'))
                            <div class="p-3 bg-green-950/20 border border-green-900/30 text-green-400 text-xs rounded-lg">
                                {{ session('availability_saved') }}
                            </div>
                        @endif

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="px-5 py-3 bg-amber-500 text-zinc-950 font-black rounded-xl text-xs uppercase tracking-wider hover:brightness-105 transition-all shadow-lg shadow-amber-500/10">
                                Save Weekly Template
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- HOLIDAYS TAB -->
            @if($activeTab === 'holidays')
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Add Leave Request Form -->
                    <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-6 shadow-xl h-fit">
                        <h3 class="text-xs font-bold text-amber-400 uppercase tracking-wider mb-4">Register Holiday / Leave</h3>
                        
                        <form wire:submit.prevent="addHoliday" class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Leave Date</label>
                                <input type="date" wire:model="newHolidayDate" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-zinc-200 text-xs focus:outline-none" required>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Start Time (Optional)</label>
                                    <input type="time" wire:model="newHolidayStartTime" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-zinc-200 text-xs focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">End Time (Optional)</label>
                                    <input type="time" wire:model="newHolidayEndTime" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-zinc-200 text-xs focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Reason / Comments</label>
                                <input type="text" wire:model="newHolidayReason" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-zinc-200 text-xs focus:outline-none" placeholder="e.g. Family Function, Medical Appointment" required>
                            </div>

                            @if (session()->has('holiday_saved'))
                                <div class="p-3 bg-green-950/20 border border-green-900/30 text-green-400 text-xs rounded-lg">
                                    {{ session('holiday_saved') }}
                                </div>
                            @endif

                            <div class="flex justify-end pt-2">
                                <button type="submit" class="px-5 py-3 bg-amber-500 text-zinc-950 font-black rounded-xl text-xs uppercase tracking-wider hover:brightness-105 transition-all shadow-lg shadow-amber-500/10">
                                    Add Holiday / Leave
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Holidays List -->
                    <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-6 shadow-xl h-fit">
                        <h3 class="text-xs font-bold text-zinc-400 uppercase tracking-wider mb-4">My Registered Leave & Holidays</h3>
                        
                        <div class="space-y-3 max-h-[500px] overflow-y-auto pr-1">
                            @if(count($staffHolidays) === 0)
                                <div class="text-zinc-500 italic text-sm py-4">No registered leave periods.</div>
                            @else
                                @foreach($staffHolidays as $hol)
                                    <div class="p-4 bg-zinc-950/50 border border-zinc-850 rounded-2xl flex items-center justify-between text-xs gap-4">
                                        <div>
                                            <div class="font-bold text-sm text-zinc-100">{{ \Carbon\Carbon::parse($hol['date'])->format('d M Y') }}</div>
                                            <div class="text-[10px] text-zinc-500 mt-1 uppercase tracking-wider font-semibold">
                                                @if($hol['start_time'])
                                                    🕒 {{ substr($hol['start_time'], 0, 5) }} - {{ substr($hol['end_time'], 0, 5) }}
                                                @else
                                                    📅 Full-Day Leave
                                                @endif
                                                @if($hol['reason'])
                                                    — <span class="text-zinc-400 normal-case font-normal">{{ $hol['reason'] }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <button wire:click="deleteHoliday({{ $hol['id'] }})" class="px-2.5 py-1 bg-red-950/20 text-red-400 border border-red-900/30 hover:bg-red-900 hover:text-white rounded text-[10px] font-bold uppercase tracking-wider transition-all" onclick="return confirm('Delete this leave period?')">
                                            Cancel Leave
                                        </button>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
