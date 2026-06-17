<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Branch;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\Staff;
use App\Models\Customer;
use App\Services\AppointmentService;
use Carbon\Carbon;

class CustomerBookingWizard extends Component
{
    public $currentStep = 1;

    // Selection Data
    public $selectedBranchId = null;
    public $selectedCategoryId = null;
    public $selectedServiceId = null;
    public $selectedStaffId = null;
    public $selectedDate = null;
    public $selectedTime = null;

    // Customer Form Inputs
    public $firstName = '';
    public $lastName = '';
    public $email = '';
    public $phone = '';
    public $customerNotes = '';
    public $whatsappOptIn = true;
    public $marketingConsent = false;

    // Error messages
    public $errorMessage = '';

    public function mount()
    {
        $this->selectedDate = today()->toDateString();
    }

    public function selectBranch($branchId)
    {
        $this->selectedBranchId = $branchId;
        $this->currentStep = 2;
    }

    public function selectCategory($categoryId)
    {
        $this->selectedCategoryId = $categoryId;
    }

    public function selectService($serviceId)
    {
        $this->selectedServiceId = $serviceId;
        $this->currentStep = 3;
    }

    public function selectStaff($staffId)
    {
        $this->selectedStaffId = $staffId;
        $this->currentStep = 4;
        $this->updatedSelectedDate(); // trigger slot load
    }

    public function selectDate($date)
    {
        $this->selectedDate = $date;
        $this->updatedSelectedDate();
    }

    public function selectTime($time)
    {
        $this->selectedTime = $time;
        $this->currentStep = 5;
    }

    public function goToStep($step)
    {
        if ($step < $this->currentStep) {
            $this->currentStep = $step;
            $this->errorMessage = '';
        }
    }

    public function updatedSelectedDate()
    {
        $this->selectedTime = null;
    }

    public function getAvailableSlotsProperty()
    {
        if (!$this->selectedBranchId || !$this->selectedServiceId || !$this->selectedDate) {
            return collect();
        }

        $branch = Branch::find($this->selectedBranchId);
        $service = Service::find($this->selectedServiceId);
        $date = Carbon::parse($this->selectedDate);
        $serviceInstance = app(AppointmentService::class);

        if ($this->selectedStaffId === 'any') {
            // Find all staff who perform this service at this branch
            $staffMembers = Staff::where('branch_id', $this->selectedBranchId)
                ->where('is_active', true)
                ->where('accepts_online_booking', true)
                ->whereHas('services', fn($q) => $q->where('service_id', $this->selectedServiceId))
                ->get();

            $mergedSlots = collect();
            foreach ($staffMembers as $s) {
                $slots = $serviceInstance->getAvailableSlots($branch, $service, $s, $date);
                foreach ($slots as $slot) {
                    $time = $slot['time'];
                    if (!$mergedSlots->has($time)) {
                        $mergedSlots->put($time, $slot);
                    }
                }
            }
            return $mergedSlots->sortBy('time')->values();
        } else {
            $staff = Staff::find($this->selectedStaffId);
            if (!$staff) return collect();
            return $serviceInstance->getAvailableSlots($branch, $service, $staff, $date);
        }
    }

    public function submitBooking()
    {
        $this->validate([
            'firstName' => 'required|string|max:50',
            'lastName' => 'required|string|max:50',
            'email' => 'nullable|email|max:100',
            'phone' => 'required|string|min:10|max:15',
        ]);

        try {
            // Find or create customer
            $customer = Customer::where('phone', $this->phone)->first();
            if (!$customer) {
                $customer = Customer::create([
                    'first_name' => $this->firstName,
                    'last_name' => $this->lastName,
                    'email' => $this->email,
                    'phone' => $this->phone,
                    'whatsapp_number' => $this->phone,
                    'whatsapp_opt_in' => $this->whatsappOptIn,
                    'marketing_consent' => $this->marketingConsent,
                ]);
            }

            // Book slot
            $startsAt = Carbon::parse($this->selectedDate . ' ' . $this->selectedTime);
            $service = Service::find($this->selectedServiceId);

            $staffId = $this->selectedStaffId;
            if ($staffId === 'any') {
                // Assign first available staff
                $staffMembers = Staff::where('branch_id', $this->selectedBranchId)
                    ->where('is_active', true)
                    ->whereHas('services', fn($q) => $q->where('service_id', $this->selectedServiceId))
                    ->get();
                
                $assigned = null;
                foreach ($staffMembers as $s) {
                    if ($s->isAvailableAt($startsAt, $startsAt->copy()->addMinutes($service->getTotalDuration()))) {
                        $assigned = $s;
                        break;
                    }
                }

                if (!$assigned) {
                    throw new \Exception('No therapists are available at the selected time.');
                }
                $staffId = $assigned->id;
            }

            $bookingService = app(AppointmentService::class);
            $bookingService->book([
                'branch_id' => $this->selectedBranchId,
                'customer_id' => $customer->id,
                'staff_id' => $staffId,
                'service_id' => $this->selectedServiceId,
                'starts_at' => $startsAt->toDateTimeString(),
                'customer_notes' => $this->customerNotes,
            ]);

            $this->currentStep = 6;
        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render()
    {
        $branches = Branch::where('is_active', true)->get();

        $categories = collect();
        if ($this->selectedBranchId) {
            // Get categories that have active services in this branch
            $branch = Branch::find($this->selectedBranchId);
            $serviceIds = $branch->services()->pluck('services.id');
            $categories = ServiceCategory::where('is_active', true)
                ->whereHas('services', fn($q) => $q->whereIn('id', $serviceIds))
                ->with(['services' => fn($q) => $q->whereIn('id', $serviceIds)])
                ->orderBy('sort_order')
                ->get();
        }

        $staff = collect();
        if ($this->selectedServiceId) {
            $staff = Staff::where('branch_id', $this->selectedBranchId)
                ->where('is_active', true)
                ->where('accepts_online_booking', true)
                ->whereHas('services', fn($q) => $q->where('service_id', $this->selectedServiceId))
                ->with('user')
                ->get();
        }

        return view('livewire.customer-booking-wizard', [
            'branches' => $branches,
            'categories' => $categories,
            'staffList' => $staff,
            'timeSlots' => $this->availableSlots,
        ]);
    }
}
