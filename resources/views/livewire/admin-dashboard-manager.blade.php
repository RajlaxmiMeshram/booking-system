<div class="flex flex-col md:flex-row min-h-screen bg-zinc-950 text-zinc-100 font-sans antialiased">
    <!-- Sidebar -->
    <div class="w-64 border-r border-zinc-800 p-6 flex flex-col justify-between shrink-0 bg-zinc-900">
        <div>
            <div class="mb-8 px-2 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-amber-500 flex items-center justify-center text-zinc-950 font-black text-xl">
                    {{ substr(config('app.name', 'Aura Spa'), 0, 1) }}
                </div>
                <h1 class="font-bold tracking-tight text-lg">{{ config('app.name', 'Aura Spa') }}</h1>
            </div>
            
            <div class="space-y-1.5">
                <button wire:click="changeTab('scheduler')" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold transition-all text-sm {{ $activeTab === 'scheduler' ? 'bg-amber-500 text-zinc-950' : 'bg-zinc-950/40 text-zinc-300 hover:bg-zinc-850 hover:text-white border border-zinc-800/80' }}">
                    <span>📅</span> Calendar Scheduler
                </button>
                <button wire:click="changeTab('branches')" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold transition-all text-sm {{ $activeTab === 'branches' ? 'bg-amber-500 text-zinc-950' : 'bg-zinc-950/40 text-zinc-300 hover:bg-zinc-850 hover:text-white border border-zinc-800/80' }}">
                    <span>📍</span> Manage Branches
                </button>
                <button wire:click="changeTab('services')" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold transition-all text-sm {{ $activeTab === 'services' ? 'bg-amber-500 text-zinc-950' : 'bg-zinc-950/40 text-zinc-300 hover:bg-zinc-850 hover:text-white border border-zinc-800/80' }}">
                    <span>💆</span> Manage Treatments
                </button>
                <button wire:click="changeTab('staff')" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold transition-all text-sm {{ $activeTab === 'staff' ? 'bg-amber-500 text-zinc-950' : 'bg-zinc-950/40 text-zinc-300 hover:bg-zinc-850 hover:text-white border border-zinc-800/80' }}">
                    <span>👩💼</span> Manage Therapists
                </button>
                <button wire:click="changeTab('customers')" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold transition-all text-sm {{ $activeTab === 'customers' ? 'bg-amber-500 text-zinc-950' : 'bg-zinc-950/40 text-zinc-300 hover:bg-zinc-850 hover:text-white border border-zinc-800/80' }}">
                    <span>👤</span> Manage Customers
                </button>
                <button wire:click="changeTab('settings')" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold transition-all text-sm {{ $activeTab === 'settings' ? 'bg-amber-500 text-zinc-950' : 'bg-zinc-950/40 text-zinc-300 hover:bg-zinc-850 hover:text-white border border-zinc-800/80' }}">
                    <span>💬</span> WhatsApp Config
                </button>
                
                <a href="{{ route('admin.whatsapp.sandbox') }}" class="w-full flex items-center gap-3 px-4 py-2.5 bg-zinc-950/20 text-indigo-400 hover:bg-zinc-850 hover:text-indigo-300 rounded-xl font-medium transition-all text-sm border border-indigo-900/30">
                    <span>⚡</span> Open Chat Simulator
                </a>
            </div>

            <!-- Legend for scheduler -->
            @if($activeTab === 'scheduler')
                <div class="mb-6 pt-6 border-t border-zinc-800">
                    <label class="block text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-3">Therapist Legend</label>
                    <div class="space-y-2">
                        @foreach($staffList as $s)
                            <div class="flex items-center gap-3 text-sm text-zinc-300">
                                <span class="w-3.5 h-3.5 rounded-full inline-block shrink-0 shadow-sm" style="background-color: {{ $s->color }}"></span>
                                <div>
                                    <div class="font-semibold">{{ $s->name }}</div>
                                    <div class="text-[10px] text-zinc-500 uppercase">{{ $s->title ?? 'Therapist' }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="pt-6 border-t border-zinc-800 flex flex-col gap-4">
            <button wire:click="logout" class="w-full flex items-center gap-3 px-4 py-2.5 bg-red-950/20 text-red-400 hover:bg-red-900 hover:text-white rounded-xl font-bold transition-all text-xs border border-red-900/30">
                <span>🚪</span> Sign Out
            </button>
            <div class="text-[10px] text-zinc-500 uppercase tracking-wider">
                {{ config('app.name', 'Aura Luxury Spa') }} Manager
            </div>
        </div>
    </div>

    <!-- Main Workspace -->
    <div class="flex-1 flex flex-col min-h-screen">
        
        <!-- Header -->
        <header class="h-16 border-b border-zinc-800 px-6 sm:px-8 flex items-center justify-between bg-zinc-950 shrink-0">
            <div class="flex items-center gap-4">
                <h2 class="text-xl font-bold text-zinc-100 uppercase tracking-wide">
                    @if($activeTab === 'scheduler') Scheduler Dashboard @endif
                    @if($activeTab === 'branches') Branch Management @endif
                    @if($activeTab === 'services') Treatment Catalog @endif
                    @if($activeTab === 'staff') Therapist Roster @endif
                    @if($activeTab === 'customers') Guest Directory @endif
                    @if($activeTab === 'settings') WhatsApp Templates @endif
                </h2>
            </div>
            
            <div class="flex gap-2">
                @if($activeTab === 'branches')
                    <button wire:click="openCreateModal('branch')" class="px-4 py-2 bg-gradient-to-r from-amber-500 to-amber-400 text-zinc-950 font-bold rounded-xl text-xs uppercase tracking-wider hover:brightness-105 active:scale-[0.98] transition-all">+ Add Branch</button>
                @elseif($activeTab === 'services')
                    <button wire:click="openCreateModal('category')" class="px-3 py-2 bg-zinc-800 hover:bg-zinc-700 text-zinc-200 font-bold rounded-xl text-xs uppercase tracking-wider transition-all">+ Add Category</button>
                    <button wire:click="openCreateModal('service')" class="px-4 py-2 bg-gradient-to-r from-amber-500 to-amber-400 text-zinc-950 font-bold rounded-xl text-xs uppercase tracking-wider hover:brightness-105 active:scale-[0.98] transition-all">+ Add Treatment</button>
                @elseif($activeTab === 'staff')
                    <button wire:click="openCreateModal('staff')" class="px-4 py-2 bg-gradient-to-r from-amber-500 to-amber-400 text-zinc-950 font-bold rounded-xl text-xs uppercase tracking-wider hover:brightness-105 active:scale-[0.98] transition-all">+ Add Therapist</button>
                @elseif($activeTab === 'customers')
                    <button wire:click="openCreateModal('customer')" class="px-4 py-2 bg-gradient-to-r from-amber-500 to-amber-400 text-zinc-950 font-bold rounded-xl text-xs uppercase tracking-wider hover:brightness-105 active:scale-[0.98] transition-all">+ Register Guest</button>
                @endif
            </div>
        </header>

        <!-- Tab Content -->
        <div class="flex-1 p-6 sm:p-8 bg-zinc-950 overflow-y-auto">
            
            <!-- SCHEDULER TAB -->
            <div class="{{ $activeTab === 'scheduler' ? '' : 'hidden' }} h-full">
                <!-- Drop-in calendar view exactly as configured in AppointmentController -->
                <div class="h-full bg-zinc-900/40 border border-zinc-800 rounded-3xl p-6 shadow-xl relative" wire:ignore>
                    <div id="calendar" class="h-full"></div>
                </div>
            </div>

            <!-- BRANCHES TAB -->
            @if($activeTab === 'branches')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($branches as $b)
                        <div class="p-6 bg-zinc-900 border border-zinc-800 rounded-2xl relative overflow-hidden group">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-xl font-bold text-zinc-100 group-hover:text-amber-300 transition-colors">{{ $b->name }}</h3>
                                <div class="flex gap-2">
                                    <button wire:click="editBranch({{ $b->id }})" class="p-1.5 bg-zinc-800 hover:bg-zinc-700 text-zinc-300 rounded-lg text-xs">Edit</button>
                                    <button wire:click="deleteBranch({{ $b->id }})" class="p-1.5 bg-red-950/40 border border-red-900/30 hover:bg-red-900 text-red-300 rounded-lg text-xs" onclick="return confirm('Delete this branch?')">Delete</button>
                                </div>
                            </div>
                            <p class="text-zinc-400 text-sm mb-2">📍 Address: {{ $b->address }}</p>
                            <p class="text-zinc-400 text-sm mb-2">📞 Phone: {{ $b->phone }}</p>
                            <p class="text-zinc-500 text-xs mt-4">Working hours configured ({{ count($b->working_hours ?? []) }} days)</p>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- SERVICES TAB -->
            @if($activeTab === 'services')
                <div class="space-y-8">
                    <!-- Categories and Services -->
                    @foreach($categories as $cat)
                        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6">
                            <div class="flex items-center justify-between border-b border-zinc-800 pb-4 mb-4">
                                <div class="flex items-center gap-3">
                                    <span class="w-3.5 h-3.5 rounded-full" style="background-color: {{ $cat->color }}"></span>
                                    <h3 class="text-lg font-bold text-zinc-100">{{ $cat->name }}</h3>
                                </div>
                                <button wire:click="deleteCategory({{ $cat->id }})" class="text-xs text-red-400 hover:text-red-300" onclick="return confirm('Delete category? All associated services will be deleted.')">Delete Category</button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($services->where('service_category_id', $cat->id) as $s)
                                    <div class="p-4 bg-zinc-950/50 hover:bg-zinc-850/50 border border-zinc-800 rounded-xl flex items-center justify-between group">
                                        <div>
                                            <h4 class="font-bold text-zinc-200 group-hover:text-amber-300 transition-colors">{{ $s->name }}</h4>
                                            <p class="text-zinc-500 text-xs mt-1">{{ $s->description }}</p>
                                            <div class="flex gap-4 mt-2 text-[10px] text-zinc-400 uppercase font-medium">
                                                <span>⏰ {{ $s->duration }} min</span>
                                                <span>💰 {{ config('services.general.currency_symbol', '₹') }}{{ number_format($s->price) }}</span>
                                            </div>
                                        </div>
                                        <div class="flex gap-2">
                                            <button wire:click="editService({{ $s->id }})" class="px-2 py-1 bg-zinc-800 text-zinc-300 rounded text-xs hover:bg-zinc-700">Edit</button>
                                            <button wire:click="deleteService({{ $s->id }})" class="px-2 py-1 bg-red-950/20 text-red-400 border border-red-900/30 rounded text-xs hover:bg-red-900 hover:text-white" onclick="return confirm('Delete this service?')">Delete</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- STAFF (THERAPISTS) TAB -->
            @if($activeTab === 'staff')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($staffList as $st)
                        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 text-center relative overflow-hidden group">
                            <!-- Header actions row -->
                            <div class="flex items-center justify-between mb-4">
                                <span class="w-4 h-4 rounded-full shadow-inner" style="background-color: {{ $st->color }}"></span>
                                <div class="flex gap-1.5">
                                    <button wire:click="manageAvailability({{ $st->id }})" class="px-2 py-1 bg-amber-500 text-zinc-950 font-bold rounded hover:brightness-110 text-[10px] transition-all">📅 Schedule</button>
                                    <button wire:click="editStaff({{ $st->id }})" class="px-2 py-1 bg-zinc-800 text-zinc-300 rounded hover:bg-zinc-700 text-[10px] transition-all">Edit</button>
                                    <button wire:click="deleteStaff({{ $st->id }})" class="px-2 py-1 bg-red-950/20 text-red-400 border border-red-900/30 rounded hover:bg-red-900 hover:text-white text-[10px] transition-all" onclick="return confirm('Delete therapist and their associated user account?')">Delete</button>
                                </div>
                            </div>

                            <div class="w-16 h-16 mx-auto rounded-full bg-zinc-800 border border-zinc-700 flex items-center justify-center text-xl font-bold mb-4" style="color: {{ $st->color }}">
                                {{ substr($st->name, 0, 1) }}
                            </div>

                            <h3 class="text-lg font-bold text-zinc-100">{{ $st->name }}</h3>
                            <p class="text-amber-400 text-xs uppercase tracking-wider mt-1">{{ $st->title ?? 'Therapist' }}</p>
                            <p class="text-zinc-500 text-xs mt-1">📍 Branch: {{ $st->branch->name }}</p>
                            <p class="text-zinc-400 text-xs mt-3 line-clamp-3 px-2 leading-relaxed">{{ $st->bio ?? 'No bio provided.' }}</p>

                            <div class="mt-4 pt-4 border-t border-zinc-850 text-left">
                                <span class="text-[10px] text-zinc-500 uppercase tracking-widest block mb-2">Qualifications</span>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($st->services as $qual)
                                        <span class="text-[9px] bg-zinc-950 text-zinc-400 px-2 py-0.5 border border-zinc-850 rounded">{{ $qual->name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- CUSTOMERS TAB -->
            @if($activeTab === 'customers')
                <div class="bg-zinc-900 border border-zinc-800 rounded-3xl overflow-hidden shadow-xl">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-zinc-950 border-b border-zinc-800 text-zinc-400 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="p-4">Name</th>
                                <th class="p-4">Phone</th>
                                <th class="p-4">Email</th>
                                <th class="p-4">Date of Birth</th>
                                <th class="p-4">Allergies / Notes</th>
                                <th class="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800/60 bg-zinc-900/40">
                            @foreach($customers as $c)
                                <tr class="hover:bg-zinc-850/30 transition-colors">
                                    <td class="p-4 font-bold text-zinc-200">{{ $c->full_name }}</td>
                                    <td class="p-4 font-mono text-zinc-300">{{ $c->phone }}</td>
                                    <td class="p-4 text-zinc-400 text-xs">{{ $c->email ?? 'N/A' }}</td>
                                    <td class="p-4 text-zinc-400">{{ $c->date_of_birth ? $c->date_of_birth->format('d M Y') : 'N/A' }}</td>
                                    <td class="p-4 text-zinc-500 text-xs max-w-xs truncate">{{ $c->allergies ?? $c->notes ?? 'None' }}</td>
                                    <td class="p-4 text-right flex justify-end gap-2">
                                        <button wire:click="editCustomer({{ $c->id }})" class="px-2 py-1 bg-zinc-800 text-zinc-300 rounded text-xs hover:bg-zinc-700">Edit</button>
                                        <button wire:click="deleteCustomer({{ $c->id }})" class="px-2 py-1 bg-red-950/20 text-red-400 border border-red-900/30 rounded text-xs hover:bg-red-900 hover:text-white" onclick="return confirm('Delete customer?')">Delete</button>
                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <!-- SETTINGS TAB -->
            @if($activeTab === 'settings')
                <div class="space-y-8">
                    <!-- General Settings Card -->
                    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6">
                        <h3 class="text-sm font-bold text-zinc-200 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span>🏢</span> General & Business Settings
                        </h3>
                        <form wire:submit.prevent="saveGeneralSettings" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Spa Brand Name</label>
                                    <input type="text" wire:model="spaName" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" required placeholder="e.g. Aura Luxury Spa">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Currency Symbol</label>
                                    <input type="text" wire:model="currencySymbol" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" required placeholder="e.g. ₹ or $">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Timezone</label>
                                    <select wire:model="timezone" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" required>
                                        <option value="Asia/Kolkata">Asia/Kolkata (IST)</option>
                                        <option value="UTC">UTC</option>
                                        <option value="Europe/London">Europe/London</option>
                                        <option value="America/New_York">America/New_York (EST)</option>
                                        <option value="Asia/Singapore">Asia/Singapore</option>
                                    </select>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Contact Email</label>
                                    <input type="email" wire:model="contactEmail" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="contact@auraspa.com">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Contact Phone</label>
                                    <input type="text" wire:model="contactPhone" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="+919876543210">
                                </div>
                            </div>

                            @if (session()->has('general_settings_saved'))
                                <div class="p-3 bg-green-950/20 border border-green-900/30 text-green-400 text-xs rounded-lg">
                                    {{ session('general_settings_saved') }}
                                </div>
                            @endif

                            <div class="flex justify-end pt-2">
                                <button type="submit" class="px-5 py-2.5 bg-amber-500 text-zinc-950 font-black rounded-xl text-xs uppercase tracking-wider hover:brightness-105 transition-all">Save Business Settings</button>
                            </div>
                        </form>
                    </div>

                    <!-- Third Party APIs Card -->
                    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6">
                        <h3 class="text-sm font-bold text-zinc-200 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span>🔌</span> Third Party Integrations (Google Maps & Twilio SMS)
                        </h3>
                        <form wire:submit.prevent="saveThirdPartySettings" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Google Maps API Key</label>
                                    <input type="text" wire:model="googleMapsKey" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="AIzaSy...">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Twilio Account SID</label>
                                    <input type="text" wire:model="twilioSid" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="AC...">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Twilio Auth Token</label>
                                    <input type="password" wire:model="twilioAuthToken" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="Twilio Auth Token">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Twilio Sender Number</label>
                                    <input type="text" wire:model="twilioPhoneNumber" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="+1...">
                                </div>
                            </div>

                            @if (session()->has('third_party_settings_saved'))
                                <div class="p-3 bg-green-950/20 border border-green-900/30 text-green-400 text-xs rounded-lg">
                                    {{ session('third_party_settings_saved') }}
                                </div>
                            @endif

                            <div class="flex justify-end pt-2">
                                <button type="submit" class="px-5 py-2.5 bg-amber-500 text-zinc-950 font-black rounded-xl text-xs uppercase tracking-wider hover:brightness-105 transition-all">Save API Configurations</button>
                            </div>
                        </form>
                    </div>

                    <!-- Mail SMTP Config Card -->
                    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6">
                        <h3 class="text-sm font-bold text-zinc-200 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span>📧</span> Mail Server (SMTP) Configuration
                        </h3>
                        <form wire:submit.prevent="saveMailSettings" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">SMTP Host</label>
                                    <input type="text" wire:model="mailHost" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="smtp.mailtrap.io">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">SMTP Port</label>
                                    <input type="number" wire:model="mailPort" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="2525">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Encryption</label>
                                    <select wire:model="mailEncryption" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none">
                                        <option value="tls">TLS</option>
                                        <option value="ssl">SSL</option>
                                        <option value="none">None</option>
                                    </select>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">SMTP Username</label>
                                    <input type="text" wire:model="mailUsername" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="Username">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">SMTP Password</label>
                                    <input type="password" wire:model="mailPassword" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="Password">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">From Email Address</label>
                                    <input type="email" wire:model="mailFromAddress" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="noreply@auraspa.com">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">From Name</label>
                                    <input type="text" wire:model="mailFromName" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="Aura Spa">
                                </div>
                            </div>

                            @if (session()->has('mail_settings_saved'))
                                <div class="p-3 bg-green-950/20 border border-green-900/30 text-green-400 text-xs rounded-lg">
                                    {{ session('mail_settings_saved') }}
                                </div>
                            @endif

                            <div class="flex justify-end pt-2">
                                <button type="submit" class="px-5 py-2.5 bg-amber-500 text-zinc-950 font-black rounded-xl text-xs uppercase tracking-wider hover:brightness-105 transition-all">Save Mail Configuration</button>
                            </div>
                        </form>
                    </div>

                    <!-- WhatsApp API Credentials Card -->
                    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6">
                        <h3 class="text-sm font-bold text-zinc-200 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span>🔑</span> Meta WhatsApp Cloud API Credentials
                        </h3>
                        <form wire:submit.prevent="saveWhatsAppCredentials" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">WhatsApp Access Token (Bearer)</label>
                                    <input type="password" wire:model="whatsappTokenInput" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" required placeholder="EAAVk1...">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Phone Number ID</label>
                                    <input type="text" wire:model="whatsappPhoneIdInput" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" required placeholder="e.g. 1134114573123425">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Webhook Verify Token</label>
                                    <input type="text" wire:model="whatsappVerifyTokenInput" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" required placeholder="e.g. your_verify_token">
                                </div>
                            </div>

                            @if (session()->has('whatsapp_credentials_saved'))
                                <div class="p-3 bg-green-950/20 border border-green-900/30 text-green-400 text-xs rounded-lg">
                                    {{ session('whatsapp_credentials_saved') }}
                                </div>
                            @endif

                            <div class="flex justify-end pt-2">
                                <button type="submit" class="px-5 py-2.5 bg-amber-500 text-zinc-950 font-black rounded-xl text-xs uppercase tracking-wider hover:brightness-105 transition-all">Save API Credentials</button>
                            </div>
                        </form>
                    </div>

                    <!-- Payment Gateways Configuration Card -->
                    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6">
                        <h3 class="text-sm font-bold text-zinc-200 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span>💳</span> Stripe & Razorpay Gateway Configuration
                        </h3>
                        <form wire:submit.prevent="savePaymentSettings" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Stripe -->
                                <div class="space-y-4 border-r border-zinc-800/40 pr-0 md:pr-6">
                                    <h4 class="text-xs font-bold text-amber-500 uppercase tracking-wider">Stripe Setup (Test Environment)</h4>
                                    <div>
                                        <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Stripe Publishable Key</label>
                                        <input type="text" wire:model="stripeKey" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="pk_test_...">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Stripe Secret Key</label>
                                        <input type="password" wire:model="stripeSecret" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="sk_test_...">
                                    </div>
                                </div>

                                <!-- Razorpay -->
                                <div class="space-y-4">
                                    <h4 class="text-xs font-bold text-amber-500 uppercase tracking-wider">Razorpay Setup (Test Environment)</h4>
                                    <div>
                                        <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Razorpay Key ID</label>
                                        <input type="text" wire:model="razorpayKey" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="rzp_test_...">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Razorpay Key Secret</label>
                                        <input type="password" wire:model="razorpaySecret" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none" placeholder="jXHW...">
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-zinc-800 flex items-center justify-between gap-4 flex-wrap">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Active Payment Gateway Mode</label>
                                    <select wire:model="gatewayMode" class="bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-xs focus:outline-none">
                                        <option value="both">Enable Both Stripe & Razorpay</option>
                                        <option value="stripe">Stripe Only</option>
                                        <option value="razorpay">Razorpay Only</option>
                                        <option value="off">Disable Payments (Cash/Offline)</option>
                                    </select>
                                </div>

                                @if (session()->has('payment_settings_saved'))
                                    <div class="p-3 bg-green-950/20 border border-green-900/30 text-green-400 text-xs rounded-lg">
                                        {{ session('payment_settings_saved') }}
                                    </div>
                                @endif

                                <button type="submit" class="px-5 py-2.5 bg-amber-500 text-zinc-950 font-black rounded-xl text-xs uppercase tracking-wider hover:brightness-105 transition-all">Save Payment Configuration</button>
                            </div>
                        </form>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Template List -->
                        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 space-y-2">
                            <h3 class="text-xs font-bold text-zinc-500 uppercase tracking-widest mb-4">Message Templates</h3>
                            @foreach($whatsappTemplates as $tpl)
                                <button wire:click="loadTemplateSetting('{{ $tpl->name }}')" class="w-full text-left p-3 rounded-xl border text-sm flex items-center justify-between transition-all {{ $selectedTemplateName === $tpl->name ? 'bg-amber-500 text-zinc-950 font-bold border-amber-500' : 'bg-zinc-950/30 border-zinc-850 hover:bg-zinc-850 text-zinc-300' }}">
                                    <span class="capitalize">{{ str_replace('_', ' ', $tpl->name) }}</span>
                                    <span class="text-xs opacity-75">➔</span>
                                </button>
                            @endforeach
                        </div>

                        <!-- Template Editor -->
                        <div class="col-span-2 bg-zinc-900 border border-zinc-800 rounded-2xl p-6">
                            @if($selectedTemplateName)
                                <h3 class="text-sm font-bold text-zinc-200 uppercase tracking-wider mb-4">Edit: <span class="text-amber-400 capitalize">{{ str_replace('_', ' ', $selectedTemplateName) }}</span></h3>
                                
                                <form wire:submit.prevent="saveTemplateSetting" class="space-y-4">
                                    <div>
                                        <textarea wire:model="templateValue" rows="10" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-zinc-200 text-xs font-mono focus:outline-none leading-relaxed" placeholder="Type WhatsApp message body..." required></textarea>
                                    </div>

                                    <div class="p-4 bg-zinc-950/40 border border-zinc-850 rounded-xl text-xs text-zinc-500 space-y-1">
                                        <div class="font-bold text-zinc-400 mb-1">Supported Dynamic Variables:</div>
                                        @if($selectedTemplateName === 'booking_confirm')
                                            <div><b class="text-zinc-300">{name}</b> (Guest First Name), <b class="text-zinc-300">{reference}</b> (Booking Ref), <b class="text-zinc-300">{service}</b> (Treatment), <b class="text-zinc-300">{staff}</b> (Therapist), <b class="text-zinc-300">{date}</b>, <b class="text-zinc-300">{time}</b>, <b class="text-zinc-300">{branch}</b>, <b class="text-zinc-300">{branch_address}</b>, <b class="text-zinc-300">{total}</b></div>
                                        @elseif($selectedTemplateName === 'reminder_24h' || $selectedTemplateName === 'reminder_1h')
                                            <div><b class="text-zinc-300">{name}</b>, <b class="text-zinc-300">{service}</b>, <b class="text-zinc-300">{date}</b>, <b class="text-zinc-300">{time}</b>, <b class="text-zinc-300">{time_left}</b> (e.g. 1 hour), <b class="text-zinc-300">{branch}</b>, <b class="text-zinc-300">{reference}</b></div>
                                        @elseif($selectedTemplateName === 'reschedule')
                                            <div><b class="text-zinc-300">{name}</b>, <b class="text-zinc-300">{service}</b>, <b class="text-zinc-300">{date}</b> (new date), <b class="text-zinc-300">{time}</b> (new time), <b class="text-zinc-300">{reference}</b></div>
                                        @elseif($selectedTemplateName === 'cancellation')
                                            <div><b class="text-zinc-300">{name}</b>, <b class="text-zinc-300">{service}</b>, <b class="text-zinc-300">{reference}</b></div>
                                        @endif
                                    </div>

                                    @if (session()->has('settings_saved'))
                                        <div class="p-3 bg-green-950/20 border border-green-900/30 text-green-400 text-xs rounded-lg">
                                            {{ session('settings_saved') }}
                                        </div>
                                    @endif

                                    <div class="flex justify-end pt-2">
                                        <button type="submit" class="px-5 py-2.5 bg-amber-500 text-zinc-950 font-black rounded-xl text-xs uppercase tracking-wider hover:brightness-105 transition-all">Save Template</button>
                                    </div>
                                </form>
                            @else
                                <div class="h-64 flex items-center justify-center text-zinc-600 text-sm">
                                    Select a template on the left to start editing.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

    <!-- DYNAMIC CRUD MODAL OVERLAY -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/85 backdrop-blur-sm z-50 flex items-center justify-center p-4">
            <div class="bg-zinc-900 border border-zinc-800 rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl">
                <!-- Modal Header -->
                <div class="px-6 py-5 border-b border-zinc-800 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-zinc-100 uppercase tracking-wide">
                        {{ $editMode ? 'Edit' : 'Create New' }} 
                        @if($modalType === 'branch') Branch @endif
                        @if($modalType === 'category') Treatment Category @endif
                        @if($modalType === 'service') Treatment Service @endif
                        @if($modalType === 'staff') Therapist Profile @endif
                        @if($modalType === 'customer') Guest Record @endif
                    </h3>
                    <button wire:click="$set('showModal', false)" class="text-zinc-500 hover:text-zinc-300 text-xl font-bold">&times;</button>
                </div>

                <!-- Modal Body Forms -->
                <div class="p-6 max-h-[80vh] overflow-y-auto">
                    
                    <!-- Branch Form -->
                    @if($modalType === 'branch')
                        <form wire:submit.prevent="saveBranch" class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Branch Name</label>
                                <input type="text" wire:model="branchName" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" required placeholder="e.g. Aura Spa Bandra">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Address</label>
                                <input type="text" wire:model="branchAddress" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" placeholder="e.g. Linking Road, Bandra West">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Phone</label>
                                    <input type="text" wire:model="branchPhone" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" placeholder="+91987...">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">WhatsApp Phone</label>
                                    <input type="text" wire:model="branchWhatsapp" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" placeholder="+91987...">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Email</label>
                                <input type="email" wire:model="branchEmail" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" placeholder="bandra@auraspa.com">
                            </div>
                            
                            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800">
                                <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2.5 bg-zinc-800 text-zinc-300 font-semibold rounded-xl text-xs uppercase transition-all">Cancel</button>
                                <button type="submit" class="px-5 py-2.5 bg-amber-500 text-zinc-950 font-black rounded-xl text-xs uppercase transition-all">Save Branch</button>
                            </div>
                        </form>
                    @endif

                    <!-- Category Form -->
                    @if($modalType === 'category')
                        <form wire:submit.prevent="saveCategory" class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Category Name</label>
                                <input type="text" wire:model="catName" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" required placeholder="e.g. Massages">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Color Label</label>
                                    <input type="color" wire:model="catColor" class="w-full h-10 bg-zinc-950 border border-zinc-800 rounded-xl p-1 focus:outline-none" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Sort Order</label>
                                    <input type="number" wire:model="catSort" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" required>
                                </div>
                            </div>

                            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800">
                                <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2.5 bg-zinc-800 text-zinc-300 font-semibold rounded-xl text-xs uppercase transition-all">Cancel</button>
                                <button type="submit" class="px-5 py-2.5 bg-amber-500 text-zinc-950 font-black rounded-xl text-xs uppercase transition-all">Save Category</button>
                            </div>
                        </form>
                    @endif

                    <!-- Service Form -->
                    @if($modalType === 'service')
                        <form wire:submit.prevent="saveService" class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Category</label>
                                <select wire:model="serviceCatId" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-sm focus:outline-none" required>
                                    <option value="">Select Category...</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Treatment / Service Name</label>
                                <input type="text" wire:model="serviceName" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" required placeholder="e.g. Balinese Massage">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Description</label>
                                <textarea wire:model="serviceDescription" rows="2" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" placeholder="Description of the service..."></textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Duration (mins)</label>
                                    <input type="number" wire:model="serviceDuration" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Buffer Time (mins)</label>
                                    <input type="number" wire:model="serviceBuffer" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" required>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Price ({{ config('services.general.currency_symbol', '₹') }})</label>
                                    <input type="number" step="0.01" wire:model="servicePrice" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" required placeholder="e.g. 2500">
                                </div>
                                <div class="flex items-center pt-6">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" wire:model="servicePatchTest" class="w-4 h-4 rounded text-amber-500 focus:ring-0 bg-zinc-950 border-zinc-800">
                                        <span class="text-xs text-zinc-300">Requires patch test</span>
                                    </label>
                                </div>
                            </div>

                            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800">
                                <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2.5 bg-zinc-800 text-zinc-300 font-semibold rounded-xl text-xs uppercase transition-all">Cancel</button>
                                <button type="submit" class="px-5 py-2.5 bg-amber-500 text-zinc-950 font-black rounded-xl text-xs uppercase transition-all">Save Treatment</button>
                            </div>
                        </form>
                    @endif

                    <!-- Therapist Form -->
                    @if($modalType === 'staff')
                        <form wire:submit.prevent="saveStaff" class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Full Name</label>
                                    <input type="text" wire:model="staffName" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" required placeholder="e.g. Emily Watson">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Email Login</label>
                                    <input type="email" wire:model="staffEmail" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" required placeholder="emily@auraspa.com">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Password {{ $editMode ? '(Leave blank to keep current)' : '' }}</label>
                                <input type="password" wire:model="staffPassword" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" {{ $editMode ? '' : 'required' }}>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Home Branch</label>
                                    <select wire:model="staffBranchId" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-sm focus:outline-none" required>
                                        <option value="">Select Branch...</option>
                                        @foreach($branches as $b)
                                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Title / Designation</label>
                                    <input type="text" wire:model="staffTitle" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" placeholder="e.g. Senior Therapist">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Calendar Label Color</label>
                                    <input type="color" wire:model="staffColor" class="w-full h-10 bg-zinc-950 border border-zinc-800 rounded-xl p-1 focus:outline-none" required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Bio</label>
                                <textarea wire:model="staffBio" rows="2" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" placeholder="Bio description..."></textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Qualified Treatments</label>
                                <div class="grid grid-cols-2 gap-2 max-h-36 overflow-y-auto p-3 bg-zinc-950 border border-zinc-800 rounded-xl">
                                    @foreach($services as $s)
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" wire:model="staffSelectedServices" value="{{ $s->id }}" class="w-4 h-4 rounded text-amber-500 focus:ring-0 bg-zinc-900 border-zinc-800">
                                            <span class="text-xs text-zinc-300">{{ $s->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800">
                                <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2.5 bg-zinc-800 text-zinc-300 font-semibold rounded-xl text-xs uppercase transition-all">Cancel</button>
                                <button type="submit" class="px-5 py-2.5 bg-amber-500 text-zinc-950 font-black rounded-xl text-xs uppercase transition-all">Save Therapist</button>
                            </div>
                        </form>
                    @endif

                    <!-- Customer Form -->
                    @if($modalType === 'customer')
                        <form wire:submit.prevent="saveCustomer" class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">First Name</label>
                                    <input type="text" wire:model="custFirst" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" required placeholder="e.g. Mary">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Last Name</label>
                                    <input type="text" wire:model="custLast" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" required placeholder="e.g. Jane">
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Phone</label>
                                    <input type="text" wire:model="custPhone" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" required placeholder="e.g. 9876543210">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Email</label>
                                    <input type="email" wire:model="custEmail" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" placeholder="e.g. mary@gmail.com">
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Date of Birth</label>
                                    <input type="date" wire:model="custDob" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Gender</label>
                                    <select wire:model="custGender" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none">
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                        <option value="prefer_not_to_say">Prefer Not To Say</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Medical Notes / Allergies</label>
                                <textarea wire:model="custNotes" rows="2" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" placeholder="Any allergies, preferences, etc."></textarea>
                            </div>

                            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800">
                                <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2.5 bg-zinc-800 text-zinc-300 font-semibold rounded-xl text-xs uppercase transition-all">Cancel</button>
                                <button type="submit" class="px-5 py-2.5 bg-amber-500 text-zinc-950 font-black rounded-xl text-xs uppercase transition-all">Register Guest</button>
                            </div>
                        </form>
                    @endif

                </div>
            </div>
        </div>
    @endif

    <!-- THERAPIST SCHEDULE & HOLIDAY MODAL OVERLAY -->
    @if($showAvailabilityModal)
        <div class="fixed inset-0 bg-black/85 backdrop-blur-sm z-50 flex items-center justify-center p-4">
            <div class="bg-zinc-900 border border-zinc-800 rounded-3xl w-full max-w-4xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">
                <!-- Modal Header -->
                <div class="px-6 py-5 border-b border-zinc-800 flex items-center justify-between shrink-0">
                    <div>
                        <h3 class="text-lg font-bold text-zinc-100 uppercase tracking-wide">
                            Therapist Schedule & Holidays
                        </h3>
                        <p class="text-xs text-zinc-400 mt-1">Configure weekly shifts and register holidays/time-offs.</p>
                    </div>
                    <button wire:click="$set('showAvailabilityModal', false)" class="text-zinc-500 hover:text-zinc-300 text-xl font-bold">&times;</button>
                </div>

                <!-- Modal Body -->
                <div class="p-6 overflow-y-auto space-y-8 flex-1">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Weekly Schedule Column -->
                        <div class="space-y-4">
                            <h4 class="text-xs font-bold text-amber-400 uppercase tracking-wider mb-2">Weekly Availability Template</h4>
                            <form wire:submit.prevent="saveStaffAvailability" class="space-y-3">
                                @foreach($staffAvailabilityData as $dayNum => $data)
                                    <div class="p-3 bg-zinc-950/40 border border-zinc-850 rounded-xl flex items-center justify-between gap-4">
                                        <label class="flex items-center gap-2 cursor-pointer shrink-0">
                                            <input type="checkbox" wire:model="staffAvailabilityData.{{ $dayNum }}.is_available" class="w-4 h-4 rounded text-amber-500 focus:ring-0 bg-zinc-900 border-zinc-800">
                                            <span class="text-xs font-bold text-zinc-200 capitalize w-20 inline-block">{{ $data['day_name'] }}</span>
                                        </label>
                                        
                                        <div class="flex items-center gap-2 text-xs">
                                            <input type="time" wire:model="staffAvailabilityData.{{ $dayNum }}.start_time" class="bg-zinc-950 border border-zinc-800 rounded px-2 py-1 text-zinc-300 focus:outline-none" {{ !$data['is_available'] ? 'disabled' : '' }}>
                                            <span class="text-zinc-500">to</span>
                                            <input type="time" wire:model="staffAvailabilityData.{{ $dayNum }}.end_time" class="bg-zinc-950 border border-zinc-800 rounded px-2 py-1 text-zinc-300 focus:outline-none" {{ !$data['is_available'] ? 'disabled' : '' }}>
                                        </div>
                                    </div>
                                @endforeach

                                @if (session()->has('availability_saved'))
                                    <div class="p-3 bg-green-950/20 border border-green-900/30 text-green-400 text-xs rounded-lg">
                                        {{ session('availability_saved') }}
                                    </div>
                                @endif

                                <div class="flex justify-end pt-2">
                                    <button type="submit" class="px-4 py-2 bg-amber-500 text-zinc-950 font-bold rounded-xl text-xs uppercase tracking-wider hover:brightness-105 transition-all">Save Weekly Template</button>
                                </div>
                            </form>
                        </div>

                        <!-- Holidays / Time-offs Column -->
                        <div class="space-y-6">
                            <!-- Register Holiday Form -->
                            <div class="space-y-3">
                                <h4 class="text-xs font-bold text-amber-400 uppercase tracking-wider">Register Holiday / Time-off</h4>
                                <form wire:submit.prevent="addStaffHoliday" class="space-y-3 bg-zinc-950/20 border border-zinc-850 rounded-2xl p-4">
                                    <div>
                                        <label class="block text-[10px] font-semibold text-zinc-400 uppercase tracking-wider mb-1">Date</label>
                                        <input type="date" wire:model="newHolidayDate" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-xs focus:outline-none" required>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[10px] font-semibold text-zinc-400 uppercase tracking-wider mb-1">Start Time (Optional)</label>
                                            <input type="time" wire:model="newHolidayStartTime" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-xs focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-semibold text-zinc-400 uppercase tracking-wider mb-1">End Time (Optional)</label>
                                            <input type="time" wire:model="newHolidayEndTime" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-xs focus:outline-none">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold text-zinc-400 uppercase tracking-wider mb-1">Reason / Description</label>
                                        <input type="text" wire:model="newHolidayReason" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-xs focus:outline-none" placeholder="e.g. Annual Leave, Sick Leave">
                                    </div>

                                    @if (session()->has('holiday_saved'))
                                        <div class="p-3 bg-green-950/20 border border-green-900/30 text-green-400 text-xs rounded-lg">
                                            {{ session('holiday_saved') }}
                                        </div>
                                    @endif

                                    <div class="flex justify-end pt-1">
                                        <button type="submit" class="px-4 py-2 bg-zinc-800 hover:bg-zinc-700 text-zinc-200 font-bold rounded-xl text-xs uppercase tracking-wider transition-all">+ Add Holiday</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Holidays List -->
                            <div class="space-y-3">
                                <h4 class="text-xs font-bold text-zinc-400 uppercase tracking-wider">Upcoming & Registered Holidays</h4>
                                <div class="max-h-56 overflow-y-auto space-y-2 pr-1">
                                    @if(count($staffHolidays) === 0)
                                        <div class="text-xs text-zinc-600 italic py-2">No registered holidays.</div>
                                    @else
                                        @foreach($staffHolidays as $hol)
                                            <div class="p-3 bg-zinc-950/60 border border-zinc-850 rounded-xl flex items-center justify-between text-xs gap-3">
                                                <div>
                                                    <div class="font-bold text-zinc-200">{{ \Carbon\Carbon::parse($hol['date'])->format('d M Y') }}</div>
                                                    <div class="text-[10px] text-zinc-500 mt-0.5">
                                                        @if($hol['start_time'])
                                                            🕒 {{ substr($hol['start_time'], 0, 5) }} - {{ substr($hol['end_time'], 0, 5) }}
                                                        @else
                                                            📅 All Day
                                                        @endif
                                                        @if($hol['reason'])
                                                            — {{ $hol['reason'] }}
                                                        @endif
                                                    </div>
                                                </div>
                                                <button wire:click="deleteStaffHoliday({{ $hol['id'] }})" class="text-red-400 hover:text-red-300 font-bold px-2 py-1 bg-red-950/20 border border-red-900/30 rounded text-[10px]" onclick="return confirm('Delete this holiday?')">Delete</button>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-6 py-4 border-t border-zinc-800 bg-zinc-950/40 flex justify-end shrink-0">
                    <button wire:click="$set('showAvailabilityModal', false)" class="px-5 py-2.5 bg-zinc-800 text-zinc-300 font-semibold rounded-xl text-xs uppercase transition-all">Close</button>
                </div>
            </div>
        </div>
    @endif
</div>

