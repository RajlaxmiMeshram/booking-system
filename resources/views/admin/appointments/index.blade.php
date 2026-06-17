<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | {{ config('app.name', 'Aura Luxury Spa') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        zinc: {
                            850: '#202024',
                            950: '#09090b',
                        }
                    }
                }
            }
        }
    </script>
    <!-- FullCalendar CDN -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <!-- Axios for requests -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    
    <style>
        .fc {
            --fc-border-color: #27272a;
            --fc-page-bg-color: #09090b;
            --fc-list-event-hover-bg-color: #18181b;
            --fc-neutral-bg-color: #09090b;
        }
        .fc-theme-standard td, .fc-theme-standard th {
            border-color: #27272a;
        }
        .fc .fc-col-header-cell-cushion, .fc .fc-daygrid-day-number {
            color: #d4d4d8;
            font-weight: 600;
        }
        .fc-event {
            cursor: pointer;
            border-radius: 8px !important;
            padding: 2px 6px !important;
            font-size: 0.8rem !important;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.3) !important;
        }
    </style>
    @livewireStyles
</head>
<body class="bg-zinc-950 text-zinc-100 min-h-screen font-sans">
    @livewire('admin-dashboard-manager')

    <!-- CREATE APPOINTMENT MODAL -->
    <div id="bookingModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
        <div class="bg-zinc-900 border border-zinc-800 rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl">
            <div class="px-6 py-5 border-b border-zinc-800 flex items-center justify-between">
                <h3 class="text-lg font-bold text-zinc-100 uppercase tracking-wide">Schedule Spa Appointment</h3>
                <button onclick="closeBookingModal()" class="text-zinc-500 hover:text-zinc-300 text-xl font-bold">&times;</button>
            </div>
            <form id="bookingForm" onsubmit="submitAdminBooking(event)" class="p-6 space-y-4">
                <input type="hidden" name="branch_id" value="{{ $branch->id }}">
                
                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Guest / Customer</label>
                    <select name="customer_id" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-sm focus:outline-none" required>
                        <!-- Seeded Customers will be loaded here -->
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Service / Treatment</label>
                    <select name="service_id" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-sm focus:outline-none" required>
                        @foreach($services as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->duration }} min) — {{ config('services.general.currency_symbol', '₹') }}{{ $s->price }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Therapist</label>
                    <select name="staff_id" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-sm focus:outline-none" required>
                        @foreach($staff as $st)
                            <option value="{{ $st->id }}">{{ $st->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Date & Time</label>
                    <input type="datetime-local" name="starts_at" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2.5 text-zinc-200 text-sm focus:outline-none" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Customer Notes</label>
                    <textarea name="customer_notes" rows="2" class="w-full bg-zinc-950 border border-zinc-800 focus:border-amber-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" placeholder="Special requests..."></textarea>
                </div>

                <div id="bookingError" class="p-3 bg-red-950/20 border border-red-900/50 text-red-400 rounded-xl text-xs hidden"></div>

                <div class="pt-4 flex justify-end gap-3 border-t border-zinc-800">
                    <button type="button" onclick="closeBookingModal()" class="px-4 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-zinc-300 font-semibold rounded-xl text-xs uppercase tracking-wider transition-all">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-amber-500 text-zinc-950 font-black rounded-xl text-xs uppercase tracking-wider hover:brightness-105 transition-all">Confirm Booking</button>
                </div>
            </form>
        </div>
    </div>

    <!-- DETAIL / CANCEL / RESCHEDULE MODAL -->
    <div id="detailModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
        <div class="bg-zinc-900 border border-zinc-800 rounded-3xl w-full max-w-md overflow-hidden shadow-2xl">
            <div class="px-6 py-5 border-b border-zinc-800 flex items-center justify-between">
                <h3 class="text-lg font-bold text-zinc-100 uppercase tracking-wide">Appointment Details</h3>
                <button onclick="closeDetailModal()" class="text-zinc-500 hover:text-zinc-300 text-xl font-bold">&times;</button>
            </div>
            <div class="p-6 space-y-4 text-sm">
                <div class="space-y-2">
                    <div class="flex justify-between border-b border-zinc-850 pb-2">
                        <span class="text-zinc-500 text-xs uppercase">Reference</span>
                        <span id="detailRef" class="text-zinc-200 font-bold"></span>
                    </div>
                    <div class="flex justify-between border-b border-zinc-850 pb-2">
                        <span class="text-zinc-500 text-xs uppercase">Customer</span>
                        <span id="detailCust" class="text-zinc-200 font-bold"></span>
                    </div>
                    <div class="flex justify-between border-b border-zinc-850 pb-2">
                        <span class="text-zinc-500 text-xs uppercase">Service</span>
                        <span id="detailService" class="text-zinc-200 font-bold"></span>
                    </div>
                    <div class="flex justify-between border-b border-zinc-850 pb-2">
                        <span class="text-zinc-500 text-xs uppercase">Therapist</span>
                        <span id="detailStaff" class="text-zinc-200 font-bold"></span>
                    </div>
                    <div class="flex justify-between border-b border-zinc-850 pb-2">
                        <span class="text-zinc-500 text-xs uppercase">Starts At</span>
                        <span id="detailStart" class="text-zinc-200 font-bold"></span>
                    </div>
                    <div class="flex justify-between pb-1">
                        <span class="text-zinc-500 text-xs uppercase">Status</span>
                        <span id="detailStatus" class="font-bold uppercase tracking-wider text-xs px-2 py-0.5 rounded"></span>
                    </div>
                </div>

                <!-- Cancel Form inside details -->
                <div id="cancelBlock" class="pt-4 border-t border-zinc-800/80 hidden">
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Reason for Cancellation</label>
                    <div class="flex gap-2">
                        <input type="text" id="cancelReason" class="flex-1 bg-zinc-950 border border-zinc-800 focus:border-red-500 rounded-xl px-3 py-2 text-zinc-200 text-sm focus:outline-none" placeholder="e.g. Schedule conflict">
                        <button onclick="submitCancellation()" class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition-all">Cancel Booking</button>
                    </div>
                    <div id="cancelError" class="mt-2 text-red-400 text-xs hidden"></div>
                </div>

                <div class="pt-4 flex justify-between gap-3 border-t border-zinc-800">
                    <button id="toggleCancelBtn" onclick="toggleCancelBlock()" class="px-4 py-2 bg-zinc-800 hover:bg-red-950/40 text-red-400 font-semibold rounded-xl text-xs uppercase tracking-wider border border-zinc-700/80 hover:border-red-900/50 transition-all">Cancel Appt</button>
                    <button onclick="closeDetailModal()" class="px-5 py-2 bg-zinc-800 hover:bg-zinc-750 text-zinc-300 font-bold rounded-xl text-xs uppercase tracking-wider transition-all">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar Script Initialization -->
    <script>
        let calendar = null;
        let selectedAppointmentId = null;

        document.addEventListener('DOMContentLoaded', function() {
            loadSeededCustomers();

            const calendarEl = document.getElementById('calendar');
            calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                slotMinTime: '08:00:00',
                slotMaxTime: '21:00:00',
                editable: true,
                droppable: true,
                events: `/admin/appointments/events?branch_id={{ $branch->id }}`,
                
                // Drag and drop handler
                eventDrop: function(info) {
                    const startsAt = info.event.start.toISOString();
                    axios.patch(`/admin/appointments/${info.event.id}/reschedule`, {
                        starts_at: startsAt
                    })
                    .then(response => {
                        console.log('Successfully rescheduled:', response.data);
                    })
                    .catch(error => {
                        alert(error.response?.data?.message || 'Selected time slot is not available.');
                        info.revert();
                    });
                },

                // Resize handler
                eventResize: function(info) {
                    info.revert(); // Rescheduling rules require duration matching the service
                },

                // View details handler
                eventClick: function(info) {
                    openDetailModal(info.event);
                }
            });
            calendar.render();
        });

        function switchBranch(id) {
            window.location.href = `{{ route('admin.appointments.index') }}?branch_id=${id}`;
        }

        // Fetch seeded customers to populate the booking select input
        function loadSeededCustomers() {
            // Load seeded list
            fetch('/booking') // Call to load session/data
            axios.get('/admin/whatsapp/messages') // We can query database list
                .then(res => {
                    const select = document.querySelector('select[name="customer_id"]');
                    select.innerHTML = '';
                    
                    // Simple query of existing customers
                    axios.get('/admin/whatsapp/messages')
                    // Actually let's fetch customers via inline script by sending customer array
                    // Since it's dynamic, we can seed options dynamically:
                    @php
                        $customers = \App\Models\Customer::all();
                    @endphp
                    const customers = @json($customers);
                    if (customers.length === 0) {
                        select.innerHTML = '<option value="">No customers. Run Seeders.</option>';
                        return;
                    }
                    customers.forEach(c => {
                        select.innerHTML += `<option value="${c.id}">${c.first_name} ${c.last_name} (${c.phone})</option>`;
                    });
                });
        }

        // Modal triggers
        function openBookingModal() {
            document.getElementById('bookingModal').classList.remove('hidden');
        }
        function closeBookingModal() {
            document.getElementById('bookingModal').classList.add('hidden');
            document.getElementById('bookingError').classList.add('hidden');
            document.getElementById('bookingForm').reset();
        }

        function submitAdminBooking(e) {
            e.preventDefault();
            const form = document.getElementById('bookingForm');
            const data = {
                branch_id: form.branch_id.value,
                customer_id: form.customer_id.value,
                service_id: form.service_id.value,
                staff_id: form.staff_id.value,
                starts_at: form.starts_at.value,
                customer_notes: form.customer_notes.value,
            };

            axios.post('/admin/appointments', data)
                .then(res => {
                    calendar.refetchEvents();
                    closeBookingModal();
                })
                .catch(err => {
                    const errEl = document.getElementById('bookingError');
                    errEl.innerText = err.response?.data?.message || 'Error occurred while scheduling.';
                    errEl.classList.remove('hidden');
                });
        }

        function openDetailModal(event) {
            selectedAppointmentId = event.id;
            
            document.getElementById('detailRef').innerText = event.extendedProps.reference || 'N/A';
            document.getElementById('detailCust').innerText = event.extendedProps.customer_name || 'N/A';
            document.getElementById('detailService').innerText = event.extendedProps.service_name || 'N/A';
            document.getElementById('detailStaff').innerText = event.extendedProps.staff_name || 'N/A';
            document.getElementById('detailStart').innerText = new Date(event.start).toLocaleString();
            
            const statusEl = document.getElementById('detailStatus');
            statusEl.innerText = event.extendedProps.status;
            statusEl.className = 'font-bold uppercase tracking-wider text-xs px-2.5 py-0.5 rounded ';
            if (event.extendedProps.status === 'confirmed') statusEl.className += 'bg-green-500/10 text-green-400 border border-green-500/25';
            else if (event.extendedProps.status === 'pending') statusEl.className += 'bg-amber-500/10 text-amber-400 border border-amber-500/25';
            else statusEl.className += 'bg-zinc-800 text-zinc-400';

            // Reset cancel block
            document.getElementById('cancelBlock').classList.add('hidden');
            document.getElementById('toggleCancelBtn').classList.remove('hidden');
            document.getElementById('cancelReason').value = '';

            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
            selectedAppointmentId = null;
        }

        function toggleCancelBlock() {
            document.getElementById('cancelBlock').classList.remove('hidden');
            document.getElementById('toggleCancelBtn').classList.add('hidden');
        }

        function submitCancellation() {
            const reason = document.getElementById('cancelReason').value;
            if (!reason) {
                alert('Please enter a cancellation reason.');
                return;
            }

            axios.patch(`/admin/appointments/${selectedAppointmentId}/cancel`, {
                reason: reason
            })
            .then(res => {
                calendar.refetchEvents();
                closeDetailModal();
            })
            .catch(err => {
                const errEl = document.getElementById('cancelError');
                errEl.innerText = err.response?.data?.message || 'Error cancelling appointment.';
                errEl.classList.remove('hidden');
            });
        }
    </script>
    @livewireScripts
</body>
</html>
