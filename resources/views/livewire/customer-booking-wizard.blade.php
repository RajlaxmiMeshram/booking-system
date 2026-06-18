<div class="min-h-screen bg-gradient-to-br from-zinc-950 via-zinc-900 to-zinc-950 text-white font-sans antialiased py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- Brand Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-extrabold tracking-wider bg-gradient-to-r from-amber-400 via-yellow-200 to-amber-400 bg-clip-text text-transparent uppercase drop-shadow-md">
                AURA LUXURY SPA
            </h1>
            <p class="mt-2 text-zinc-400 text-sm tracking-widest uppercase">Rejuvenate Your Mind, Body & Soul</p>
        </div>

        <!-- Progress Tracker -->
        @if($currentStep < 7)
            <div class="mb-10">
                <div class="flex items-center justify-between text-xs font-semibold tracking-wider text-zinc-500 uppercase mb-4">
                    <span class="{{ $currentStep >= 1 ? 'text-amber-400' : '' }}">1. Branch</span>
                    <span class="{{ $currentStep >= 2 ? 'text-amber-400' : '' }}">2. Treatment</span>
                    <span class="{{ $currentStep >= 3 ? 'text-amber-400' : '' }}">3. Therapist</span>
                    <span class="{{ $currentStep >= 4 ? 'text-amber-400' : '' }}">4. Schedule</span>
                    <span class="{{ $currentStep >= 5 ? 'text-amber-400' : '' }}">5. Details</span>
                    <span class="{{ $currentStep >= 6 ? 'text-amber-400' : '' }}">6. Payment</span>
                </div>
                <div class="w-full bg-zinc-800 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-gradient-to-r from-amber-500 to-yellow-300 h-1.5 rounded-full transition-all duration-500" style="width: {{ (($currentStep - 1) / 5) * 100 }}%"></div>
                </div>
            </div>
        @endif

        <!-- Main Wrapper Card -->
        <div class="bg-zinc-900/60 backdrop-blur-xl border border-zinc-800/80 rounded-3xl shadow-2xl p-6 sm:p-10 relative overflow-hidden">
            <!-- Decorative Glows -->
            <div class="absolute -top-20 -left-20 w-48 h-48 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-20 -right-20 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

            @if($errorMessage)
                <div class="mb-6 p-4 bg-red-950/40 border border-red-800/80 text-red-300 rounded-xl text-sm">
                    ⚠️ {{ $errorMessage }}
                </div>
            @endif

            <!-- STEP 1: BRANCH SELECTION -->
            @if($currentStep === 1)
                <div>
                    <h2 class="text-2xl font-bold mb-6 text-zinc-100 flex items-center gap-3">
                        <span class="text-amber-400">📍</span> Select a Branch
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($branches as $branch)
                            <button wire:click="selectBranch({{ $branch->id }})" class="group text-left p-6 bg-zinc-950/50 hover:bg-zinc-850/80 border border-zinc-800 hover:border-amber-500/40 rounded-2xl transition-all duration-300 shadow-lg relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/5 rounded-full translate-x-10 -translate-y-10 group-hover:scale-150 transition-transform duration-500"></div>
                                <h3 class="text-xl font-bold text-zinc-100 group-hover:text-amber-300 transition-colors">{{ $branch->name }}</h3>
                                <p class="text-zinc-400 text-sm mt-2 flex items-center gap-2">
                                    <span>📍</span> {{ $branch->address }}
                                </p>
                                <p class="text-zinc-500 text-xs mt-1 flex items-center gap-2">
                                    <span>📞</span> {{ $branch->phone }}
                                </p>
                                <div class="mt-4 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-amber-400 group-hover:translate-x-2 transition-transform">
                                    Select Branch ➔
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- STEP 2: CATEGORY & SERVICE SELECTION -->
            @if($currentStep === 2)
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <button wire:click="goToStep(1)" class="text-zinc-400 hover:text-zinc-200 text-sm flex items-center gap-2">
                            ← Back to Branches
                        </button>
                        <h2 class="text-2xl font-bold text-zinc-100 flex items-center gap-3">
                            💆 Select a Treatment
                        </h2>
                    </div>

                    <!-- Categories tabs -->
                    <div class="flex flex-wrap gap-2 mb-8 border-b border-zinc-800 pb-4">
                        @foreach($categories as $category)
                            <button wire:click="selectCategory({{ $category->id }})" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all {{ ($selectedCategoryId == $category->id || (!$selectedCategoryId && $loop->first)) ? 'bg-amber-500 text-zinc-950' : 'bg-zinc-800/50 text-zinc-300 hover:bg-zinc-850' }}">
                                {{ $category->name }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Services list -->
                    <div class="space-y-4">
                        @php
                            $activeCategory = $categories->firstWhere('id', $selectedCategoryId) ?? $categories->first();
                        @endphp
                        @if($activeCategory && $activeCategory->services->isNotEmpty())
                            @foreach($activeCategory->services as $service)
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between p-5 bg-zinc-950/40 hover:bg-zinc-850/50 border border-zinc-800 rounded-2xl transition-all shadow-md group">
                                    <div class="mb-4 sm:mb-0">
                                        <h3 class="text-lg font-bold text-zinc-100 group-hover:text-amber-300 transition-colors">{{ $service->name }}</h3>
                                        <p class="text-zinc-400 text-sm mt-1 max-w-xl">{{ $service->description }}</p>
                                        <div class="flex items-center gap-4 mt-3 text-xs text-zinc-500 font-medium uppercase tracking-wider">
                                            <span class="flex items-center gap-1">⏰ {{ $service->duration }} mins</span>
                                            @if($service->requires_patch_test)
                                                <span class="text-amber-500/80 px-2 py-0.5 bg-amber-500/10 border border-amber-500/20 rounded">Requires Patch Test</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between sm:justify-end gap-6 border-t sm:border-t-0 border-zinc-800 pt-4 sm:pt-0">
                                        <span class="text-2xl font-black text-amber-400">{{ config('services.general.currency_symbol', '₹') }}{{ number_format($service->price, 0) }}</span>
                                        <button wire:click="selectService({{ $service->id }})" class="px-5 py-2.5 bg-zinc-800 hover:bg-amber-500 text-zinc-200 hover:text-zinc-950 rounded-xl font-bold transition-all shadow text-sm">
                                            Choose Treatment
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-zinc-500 text-center py-6">No treatments available in this category.</p>
                        @endif
                    </div>
                </div>
            @endif

            <!-- STEP 3: STAFF SELECTION -->
            @if($currentStep === 3)
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <button wire:click="goToStep(2)" class="text-zinc-400 hover:text-zinc-200 text-sm flex items-center gap-2">
                            ← Back to Treatments
                        </button>
                        <h2 class="text-2xl font-bold text-zinc-100 flex items-center gap-3">
                            👩💼 Select a Therapist
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        <!-- Any Therapist Option -->
                        <button wire:click="selectStaff('any')" class="group text-center p-6 bg-zinc-950/40 hover:bg-zinc-850/50 border border-zinc-800 hover:border-indigo-500/40 rounded-2xl transition-all shadow-md">
                            <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-tr from-amber-500 to-indigo-500 flex items-center justify-center text-3xl mb-4 group-hover:scale-105 transition-transform shadow">
                                🎲
                            </div>
                            <h3 class="text-lg font-bold text-zinc-100 group-hover:text-amber-300">Any Therapist</h3>
                            <p class="text-zinc-500 text-xs mt-1">Select for maximum availability</p>
                        </button>

                        @foreach($staffList as $staff)
                            <button wire:click="selectStaff({{ $staff->id }})" class="group text-center p-6 bg-zinc-950/40 hover:bg-zinc-850/50 border border-zinc-800 hover:border-amber-500/40 rounded-2xl transition-all shadow-md">
                                <div class="w-20 h-20 mx-auto rounded-full bg-zinc-800 border-2 border-zinc-700 overflow-hidden mb-4 group-hover:scale-105 transition-transform flex items-center justify-center">
                                    @if($staff->profile_photo)
                                        <img src="{{ $staff->profile_photo }}" alt="{{ $staff->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-2xl" style="color: {{ $staff->color }}">{{ substr($staff->name, 0, 1) }}</span>
                                    @endif
                                </div>
                                <h3 class="text-lg font-bold text-zinc-100 group-hover:text-amber-300">{{ $staff->name }}</h3>
                                <p class="text-amber-400/90 text-xs uppercase tracking-wider mt-1">{{ $staff->title ?? 'Therapist' }}</p>
                                <p class="text-zinc-500 text-xs mt-2 line-clamp-2">{{ $staff->bio ?? 'Highly skilled spa professional dedicated to your well-being.' }}</p>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- STEP 4: DATE & TIME SLOTS -->
            @if($currentStep === 4)
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <button wire:click="goToStep(3)" class="text-zinc-400 hover:text-zinc-200 text-sm flex items-center gap-2">
                            ← Back to Therapist
                        </button>
                        <h2 class="text-2xl font-bold text-zinc-100 flex items-center gap-3">
                            📅 Choose Schedule
                        </h2>
                    </div>

                    <!-- Date picker bar -->
                    <div class="grid grid-cols-4 sm:grid-cols-7 gap-3 mb-8">
                        @foreach(range(0, 6) as $offset)
                            @php
                                $dt = now()->addDays($offset);
                                $dateStr = $dt->toDateString();
                                $isActive = ($selectedDate === $dateStr);
                            @endphp
                            <button wire:click="selectDate('{{ $dateStr }}')" class="p-3 rounded-xl flex flex-col items-center transition-all border {{ $isActive ? 'bg-amber-500 border-amber-500 text-zinc-950 font-bold shadow-lg' : 'bg-zinc-950/40 border-zinc-800 text-zinc-300 hover:bg-zinc-850' }}">
                                <span class="text-xs opacity-75 uppercase">{{ $dt->format('D') }}</span>
                                <span class="text-lg mt-1 font-extrabold">{{ $dt->format('d') }}</span>
                                <span class="text-[10px] uppercase opacity-75 mt-0.5">{{ $dt->format('M') }}</span>
                            </button>
                        @endforeach
                    </div>

                    <!-- Time slots grid -->
                    <h3 class="text-lg font-semibold mb-4 text-zinc-200 flex items-center gap-2">
                        <span>🕐</span> Available Time Slots
                    </h3>

                    @if($timeSlots->isNotEmpty())
                        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
                            @foreach($timeSlots as $slot)
                                <button wire:click="selectTime('{{ $slot['time'] }}')" class="p-3 bg-zinc-950/30 hover:bg-amber-500/20 border border-zinc-800 hover:border-amber-500/40 text-zinc-200 hover:text-amber-300 font-semibold rounded-xl text-center transition-all text-sm">
                                    {{ $slot['display'] }}
                                </button>
                            @endforeach
                        </div>
                    @else
                        <div class="p-8 bg-zinc-950/20 border border-zinc-800/50 rounded-2xl text-center">
                            <p class="text-zinc-500">No slots available for this day. Please try another date.</p>
                        </div>
                    @endif
                </div>
            @endif

            <!-- STEP 5: CUSTOMER DETAILS FORM -->
            @if($currentStep === 5)
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <button wire:click="goToStep(4)" class="text-zinc-400 hover:text-zinc-200 text-sm flex items-center gap-2">
                            ← Back to Schedule
                        </button>
                        <h2 class="text-2xl font-bold text-zinc-100 flex items-center gap-3">
                            📝 Guest Details
                        </h2>
                    </div>

                    <form wire:submit.prevent="submitBooking" class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-zinc-300 mb-2">First Name</label>
                                <input type="text" wire:model="firstName" class="w-full bg-zinc-950/80 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-white focus:outline-none transition-all placeholder-zinc-600" placeholder="e.g. John" required>
                                @error('firstName') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-zinc-300 mb-2">Last Name</label>
                                <input type="text" wire:model="lastName" class="w-full bg-zinc-950/80 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-white focus:outline-none transition-all placeholder-zinc-600" placeholder="e.g. Doe" required>
                                @error('lastName') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-zinc-300 mb-2">Phone Number</label>
                                <input type="tel" wire:model="phone" class="w-full bg-zinc-950/80 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-white focus:outline-none transition-all placeholder-zinc-600" placeholder="e.g. 9876543210" required>
                                @error('phone') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-zinc-300 mb-2">Email Address</label>
                                <input type="email" wire:model="email" class="w-full bg-zinc-950/80 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-white focus:outline-none transition-all placeholder-zinc-600" placeholder="e.g. john@example.com">
                                @error('email') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-zinc-300 mb-2">Special Requests / Notes</label>
                            <textarea wire:model="customerNotes" rows="3" class="w-full bg-zinc-950/80 border border-zinc-800 focus:border-amber-500 rounded-xl px-4 py-3 text-white focus:outline-none transition-all placeholder-zinc-600" placeholder="e.g. allergies, preferred therapist pressure, etc."></textarea>
                        </div>

                        <div class="space-y-3 pt-3 border-t border-zinc-800/60">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" wire:model="whatsappOptIn" class="w-4 h-4 rounded text-amber-500 focus:ring-0 bg-zinc-950 border-zinc-850">
                                <span class="text-sm text-zinc-400 group-hover:text-zinc-300 transition-colors">I consent to receive WhatsApp booking updates and appointment reminders.</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" wire:model="marketingConsent" class="w-4 h-4 rounded text-amber-500 focus:ring-0 bg-zinc-950 border-zinc-850">
                                <span class="text-sm text-zinc-400 group-hover:text-zinc-300 transition-colors">I consent to receive newsletters, promotions, and seasonal offers.</span>
                            </label>
                        </div>

                        <div class="pt-6">
                            <button type="submit" class="w-full py-4 bg-gradient-to-r from-amber-500 via-amber-400 to-yellow-400 text-zinc-950 font-black rounded-xl text-center uppercase tracking-widest hover:brightness-110 active:scale-[0.99] transition-all shadow-lg shadow-amber-500/10">
                                {{ $gatewayMode === 'off' ? 'Confirm & Book Appointment' : 'Proceed to Payment' }}
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- STEP 6: SECURE PAYMENT & CHECKOUT -->
            @if($currentStep === 6)
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <button wire:click="goToStep(5)" class="text-zinc-400 hover:text-zinc-200 text-sm flex items-center gap-2">
                            ← Back to Details
                        </button>
                        <h2 class="text-2xl font-bold text-zinc-100 flex items-center gap-3">
                            💳 Secure Payment
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <!-- Summary Card -->
                        <div class="bg-zinc-950/60 border border-zinc-800/80 rounded-2xl p-6 space-y-4">
                            <h3 class="text-sm font-bold text-zinc-400 uppercase tracking-widest">Booking Review</h3>
                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between border-b border-zinc-900 pb-2">
                                    <span class="text-zinc-500">Treatment</span>
                                    <span class="text-zinc-200 font-bold">{{ \App\Models\Service::find($selectedServiceId)->name }}</span>
                                </div>
                                <div class="flex justify-between border-b border-zinc-900 pb-2">
                                    <span class="text-zinc-500">Duration</span>
                                    <span class="text-zinc-200">{{ \App\Models\Service::find($selectedServiceId)->duration }} mins</span>
                                </div>
                                <div class="flex justify-between border-b border-zinc-900 pb-2">
                                    <span class="text-zinc-500">Therapist</span>
                                    <span class="text-zinc-200 font-bold">{{ $selectedStaffId === 'any' ? 'Any Therapist' : \App\Models\Staff::find($selectedStaffId)->name }}</span>
                                </div>
                                <div class="flex justify-between border-b border-zinc-900 pb-2">
                                    <span class="text-zinc-500">Date & Time</span>
                                    <span class="text-zinc-200 font-bold">{{ \Carbon\Carbon::parse($selectedDate)->format('D, d M Y') }} at {{ \Carbon\Carbon::parse($selectedDate . ' ' . $selectedTime)->format('g:i A') }}</span>
                                </div>
                                <div class="flex justify-between pt-2 text-lg font-black text-amber-400">
                                    <span>Total Price</span>
                                    <span>{{ config('services.general.currency_symbol', '₹') }}{{ number_format(\App\Models\Service::find($selectedServiceId)->price, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Select Gateway Card -->
                        <div class="space-y-6">
                            @if(in_array($gatewayMode, ['stripe', 'razorpay', 'both']))
                                <h3 class="text-sm font-bold text-zinc-400 uppercase tracking-widest">Select Payment Method</h3>
                                <div class="grid grid-cols-2 gap-4">
                                    @if(in_array($gatewayMode, ['stripe', 'both']))
                                        <button type="button" wire:click="selectPaymentGateway('stripe')" class="p-4 rounded-2xl border flex flex-col items-center justify-center gap-2 transition-all {{ $selectedGateway === 'stripe' ? 'bg-amber-500/10 border-amber-500 text-amber-400 font-bold' : 'bg-zinc-950/40 border-zinc-800 text-zinc-400 hover:bg-zinc-900' }}">
                                            <span class="text-2xl">💳</span>
                                            <span>Stripe</span>
                                        </button>
                                    @endif

                                    @if(in_array($gatewayMode, ['razorpay', 'both']))
                                        <button type="button" wire:click="selectPaymentGateway('razorpay')" class="p-4 rounded-2xl border flex flex-col items-center justify-center gap-2 transition-all {{ $selectedGateway === 'razorpay' ? 'bg-amber-500/10 border-amber-500 text-amber-400 font-bold' : 'bg-zinc-950/40 border-zinc-800 text-zinc-400 hover:bg-zinc-900' }}">
                                            <span class="text-2xl">📱</span>
                                            <span>Razorpay</span>
                                        </button>
                                    @endif
                                </div>
                            @endif

                            <!-- Stripe Form Mount Container -->
                            <div id="stripe-payment-form" class="hidden space-y-4 p-5 bg-zinc-950/60 border border-zinc-800 rounded-2xl">
                                <h4 class="text-xs font-bold text-zinc-400 uppercase tracking-wider">Card Details</h4>
                                <div id="stripe-card-element" class="p-3 bg-zinc-950 border border-zinc-800 rounded-xl"></div>
                                <div id="stripe-errors" class="text-xs text-red-400"></div>
                                <button type="button" onclick="submitStripePayment()" id="stripe-submit-button" class="w-full py-3.5 bg-gradient-to-r from-amber-500 to-yellow-400 text-zinc-950 font-black rounded-xl text-center uppercase tracking-widest text-sm hover:brightness-105 active:scale-[0.99] transition-all">
                                    Pay Now
                                </button>
                            </div>

                            <!-- Razorpay Trigger -->
                            @if($selectedGateway === 'razorpay')
                                <div class="p-5 bg-zinc-950/60 border border-zinc-800 rounded-2xl text-center">
                                    <p class="text-sm text-zinc-400 mb-4">Complete your payment securely with UPI, Cards, Netbanking or Wallets via Razorpay.</p>
                                    <button type="button" wire:click="selectPaymentGateway('razorpay')" class="w-full py-3.5 bg-gradient-to-r from-amber-500 to-yellow-400 text-zinc-950 font-black rounded-xl text-center uppercase tracking-widest text-sm hover:brightness-105 active:scale-[0.99] transition-all">
                                        Pay via Razorpay
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- STEP 7: BOOKING COMPLETE / CONFIRMATION SCREEN -->
            @if($currentStep === 7)
                <div class="text-center py-10">
                    <div class="w-20 h-20 bg-green-500/20 text-green-400 rounded-full border border-green-500/40 flex items-center justify-center text-4xl mx-auto mb-6 animate-bounce">
                        ✓
                    </div>
                    <h2 class="text-3xl font-black bg-gradient-to-r from-green-400 to-emerald-400 bg-clip-text text-transparent uppercase tracking-wider">
                        Booking Confirmed!
                    </h2>
                    <p class="text-zinc-400 mt-2 max-w-md mx-auto">
                        Your appointment has been successfully recorded. A confirmation notification has been dispatched to your WhatsApp number.
                    </p>

                    <div class="mt-8 p-6 bg-zinc-950/60 border border-zinc-800 rounded-2xl max-w-md mx-auto text-left space-y-3">
                        <div class="flex justify-between border-b border-zinc-850 pb-2">
                            <span class="text-zinc-500 text-xs uppercase font-medium">Guest Name</span>
                            <span class="text-zinc-200 text-sm font-bold">{{ $firstName }} {{ $lastName }}</span>
                        </div>
                        <div class="flex justify-between border-b border-zinc-850 pb-2">
                            <span class="text-zinc-500 text-xs uppercase font-medium">Treatment</span>
                            <span class="text-zinc-200 text-sm font-bold">{{ \App\Models\Service::find($selectedServiceId)->name }}</span>
                        </div>
                        <div class="flex justify-between border-b border-zinc-850 pb-2">
                            <span class="text-zinc-500 text-xs uppercase font-medium">Date & Time</span>
                            <span class="text-zinc-200 text-sm font-bold">{{ \Carbon\Carbon::parse($selectedDate)->format('D, d M Y') }} at {{ \Carbon\Carbon::parse($selectedDate . ' ' . $selectedTime)->format('g:i A') }}</span>
                        </div>
                        <div class="flex justify-between border-b border-zinc-850 pb-2">
                            <span class="text-zinc-500 text-xs uppercase font-medium">Branch</span>
                            <span class="text-zinc-200 text-sm font-bold">{{ \App\Models\Branch::find($selectedBranchId)->name }}</span>
                        </div>
                        <div class="flex justify-between pt-1">
                            <span class="text-zinc-500 text-xs uppercase font-medium">Therapist</span>
                            <span class="text-zinc-200 text-sm font-bold">{{ $selectedStaffId === 'any' ? 'Any Therapist' : \App\Models\Staff::find($selectedStaffId)->name }}</span>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="/booking" class="px-6 py-3 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-zinc-200 font-semibold rounded-xl text-sm transition-all shadow">
                            Book Another Service
                        </a>
                        {{-- 
                        <a href="{{ route('admin.appointments.index') }}" class="px-6 py-3 bg-gradient-to-r from-amber-500 to-amber-400 text-zinc-950 font-bold rounded-xl text-sm transition-all shadow hover:brightness-105">
                            Go to Admin Dashboard
                        </a>
                        --}}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Scripts for Payment Gateways -->
    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
        document.addEventListener('livewire:init', () => {
            let stripeInstance = null;
            let stripeElements = null;
            let cardElement = null;

            Livewire.on('initiate-stripe', (data) => {
                const clientSecret = data[0].clientSecret;
                const publishableKey = data[0].publishableKey;
                
                if (!stripeInstance) {
                    stripeInstance = Stripe(publishableKey);
                }
                
                stripeElements = stripeInstance.elements();
                
                // Create Card Element
                cardElement = stripeElements.create('card', {
                    style: {
                        base: {
                            color: '#f4f4f5',
                            fontFamily: '"Outfit", sans-serif',
                            fontSmoothing: 'antialiased',
                            fontSize: '16px',
                            '::placeholder': {
                                color: '#71717a'
                            }
                        },
                        invalid: {
                            color: '#f87171',
                            iconColor: '#f87171'
                        }
                    }
                });
                
                // Mount Card Element
                const mountContainer = document.getElementById('stripe-card-element');
                if (mountContainer) {
                    mountContainer.innerHTML = '';
                    cardElement.mount('#stripe-card-element');
                }
                
                document.getElementById('stripe-payment-form').classList.remove('hidden');
            });

            window.submitStripePayment = async function() {
                const btn = document.getElementById('stripe-submit-button');
                const errDiv = document.getElementById('stripe-errors');
                if (!btn) return;

                btn.disabled = true;
                btn.innerText = 'Processing...';
                errDiv.innerText = '';

                try {
                    const clientSecret = @this.stripeClientSecret;
                    const { paymentIntent, error } = await stripeInstance.confirmCardPayment(
                        clientSecret,
                        {
                            payment_method: {
                                card: cardElement,
                                billing_details: {
                                    name: @this.firstName + ' ' + @this.lastName,
                                    email: @this.email,
                                    phone: @this.phone
                                }
                            }
                        }
                    );

                    if (error) {
                        errDiv.innerText = error.message;
                        btn.disabled = false;
                        btn.innerText = 'Pay Now';
                    } else if (paymentIntent.status === 'succeeded') {
                        @this.verifyPayment('stripe', { paymentIntentId: paymentIntent.id });
                    }
                } catch (e) {
                    errDiv.innerText = 'An unexpected error occurred: ' + e.message;
                    btn.disabled = false;
                    btn.innerText = 'Pay Now';
                }
            };

            Livewire.on('initiate-razorpay', (data) => {
                const options = {
                    key: data[0].keyId,
                    amount: data[0].amount,
                    currency: data[0].currency,
                    name: data[0].name,
                    description: data[0].description,
                    order_id: data[0].orderId,
                    handler: function (response) {
                        @this.verifyPayment('razorpay', {
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_signature: response.razorpay_signature
                        });
                    },
                    prefill: data[0].prefill,
                    theme: {
                        color: "#f59e0b"
                    }
                };
                const rzp = new Razorpay(options);
                rzp.on('payment.failed', function (response){
                    alert('Payment failed: ' + response.error.description);
                });
                rzp.open();
            });
        });
    </script>
</div>
