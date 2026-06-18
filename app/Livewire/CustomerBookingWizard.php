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

    // Checkout & Payment properties
    public $tempCustomerId = null;
    public $tempStaffId = null;
    public $tempStartsAt = null;
    
    public $gatewayMode = 'off';
    public $selectedGateway = '';
    public $stripeClientSecret = null;
    public $razorpayOrderId = null;
    
    public $stripePublishableKey = '';
    public $razorpayKeyId = '';

    public function mount()
    {
        $this->selectedDate = today()->toDateString();
        $this->gatewayMode = config('services.payment.mode', 'off');
        $this->stripePublishableKey = config('services.stripe.key', '');
        $this->razorpayKeyId = config('services.razorpay.key', '');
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
            $this->tempCustomerId = $customer->id;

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
            $this->tempStaffId = $staffId;
            $this->tempStartsAt = $startsAt->toDateTimeString();

            if ($this->gatewayMode === 'off') {
                $bookingService = app(AppointmentService::class);
                $bookingService->book([
                    'branch_id' => $this->selectedBranchId,
                    'customer_id' => $this->tempCustomerId,
                    'staff_id' => $this->tempStaffId,
                    'service_id' => $this->selectedServiceId,
                    'starts_at' => $this->tempStartsAt,
                    'customer_notes' => $this->customerNotes,
                    'payment_status' => 'pending',
                ]);
                $this->currentStep = 7;
            } else {
                $this->currentStep = 6;
                // Pre-select gateway if only one is enabled
                if ($this->gatewayMode === 'stripe') {
                    $this->selectPaymentGateway('stripe');
                } elseif ($this->gatewayMode === 'razorpay') {
                    $this->selectPaymentGateway('razorpay');
                }
            }
        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function selectPaymentGateway($gateway)
    {
        $this->selectedGateway = $gateway;
        $this->errorMessage = '';
        
        $service = Service::find($this->selectedServiceId);
        $amount = $service->price;

        if ($gateway === 'stripe') {
            try {
                \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
                $intent = \Stripe\PaymentIntent::create([
                    'amount' => intval($amount * 100),
                    'currency' => 'inr',
                    'metadata' => [
                        'customer_first_name' => $this->firstName,
                        'customer_last_name' => $this->lastName,
                        'customer_phone' => $this->phone,
                        'service_id' => $this->selectedServiceId,
                        'staff_id' => $this->tempStaffId,
                    ],
                ]);
                $this->stripeClientSecret = $intent->client_secret;
                $this->dispatch('initiate-stripe', [
                    'clientSecret' => $this->stripeClientSecret,
                    'publishableKey' => $this->stripePublishableKey,
                ]);
            } catch (\Exception $e) {
                $this->errorMessage = 'Stripe initialization failed: ' . $e->getMessage();
            }
        } elseif ($gateway === 'razorpay') {
            try {
                $api = new \Razorpay\Api\Api(
                    config('services.razorpay.key'),
                    config('services.razorpay.secret')
                );
                
                $order = $api->order->create([
                    'receipt' => 'rcpt_' . uniqid(),
                    'amount' => intval($amount * 100),
                    'currency' => 'INR',
                ]);
                $this->razorpayOrderId = $order['id'];
                $this->dispatch('initiate-razorpay', [
                    'orderId' => $this->razorpayOrderId,
                    'keyId' => $this->razorpayKeyId,
                    'amount' => intval($amount * 100),
                    'currency' => 'INR',
                    'name' => config('app.name', 'Aura Luxury Spa'),
                    'description' => $service->name,
                    'prefill' => [
                        'name' => $this->firstName . ' ' . $this->lastName,
                        'email' => $this->email,
                        'contact' => $this->phone,
                    ],
                ]);
            } catch (\Exception $e) {
                $this->errorMessage = 'Razorpay initialization failed: ' . $e->getMessage();
            }
        }
    }

    public function verifyPayment($gateway, $paymentDetails)
    {
        $service = Service::find($this->selectedServiceId);
        $amount = $service->price;
        $transactionId = '';
        $verified = false;

        try {
            if ($gateway === 'stripe') {
                $paymentIntentId = $paymentDetails['paymentIntentId'] ?? '';
                \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
                $intent = \Stripe\PaymentIntent::retrieve($paymentIntentId);
                
                if ($intent->status === 'succeeded') {
                    $transactionId = $paymentIntentId;
                    $verified = true;
                } else {
                    throw new \Exception('Stripe payment has not succeeded. Status: ' . $intent->status);
                }
            } elseif ($gateway === 'razorpay') {
                $razorpayPaymentId = $paymentDetails['razorpay_payment_id'] ?? '';
                $razorpayOrderId = $paymentDetails['razorpay_order_id'] ?? '';
                $razorpaySignature = $paymentDetails['razorpay_signature'] ?? '';

                $api = new \Razorpay\Api\Api(
                    config('services.razorpay.key'),
                    config('services.razorpay.secret')
                );

                $attributes = [
                    'razorpay_order_id' => $razorpayOrderId,
                    'razorpay_payment_id' => $razorpayPaymentId,
                    'razorpay_signature' => $razorpaySignature
                ];

                $api->utility->verifyPaymentSignature($attributes);
                $transactionId = $razorpayPaymentId;
                $verified = true;
            }

            if ($verified) {
                $bookingService = app(AppointmentService::class);
                $bookingService->book([
                    'branch_id' => $this->selectedBranchId,
                    'customer_id' => $this->tempCustomerId,
                    'staff_id' => $this->tempStaffId,
                    'service_id' => $this->selectedServiceId,
                    'starts_at' => $this->tempStartsAt,
                    'customer_notes' => $this->customerNotes,
                    'payment_status' => 'paid',
                    'payment_gateway' => $gateway,
                    'payment_transaction_id' => $transactionId,
                    'payment_amount' => $amount,
                ]);

                $this->currentStep = 7;
            } else {
                throw new \Exception('Payment verification failed.');
            }
        } catch (\Exception $e) {
            $this->errorMessage = 'Payment verification failed: ' . $e->getMessage();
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
