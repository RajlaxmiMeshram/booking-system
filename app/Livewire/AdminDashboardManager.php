<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Branch;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\Staff;
use App\Models\User;
use App\Models\Customer;
use App\Models\Setting;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class AdminDashboardManager extends Component
{
    public $activeTab = 'scheduler';

    // Modal control
    public $showModal = false;
    public $modalType = ''; // 'branch', 'service', 'category', 'staff', 'customer'
    public $editMode = false;
    public $selectedId = null;

    // --- Branch Form Properties ---
    public $branchName, $branchAddress, $branchPhone, $branchWhatsapp, $branchEmail;
    public $branchWorkingHours = [];

    // --- Category Form Properties ---
    public $catName, $catColor = '#6366f1', $catSort = 0;

    // --- Service Form Properties ---
    public $serviceCatId, $serviceName, $serviceDescription, $serviceDuration = 60, $servicePrice, $serviceBuffer = 0, $servicePatchTest = false;

    // --- Therapist Form Properties ---
    public $staffName, $staffEmail, $staffPassword, $staffBranchId, $staffTitle, $staffBio, $staffColor = '#3b82f6';
    public $staffSelectedServices = [];

    // --- Therapist Availability & Holiday Properties ---
    public $showAvailabilityModal = false;
    public $selectedStaffIdForAvailability = null;
    public $staffAvailabilityData = [];
    public $newHolidayDate;
    public $newHolidayStartTime;
    public $newHolidayEndTime;
    public $newHolidayReason;
    public $staffHolidays = [];

    // --- Customer Form Properties ---
    public $custFirst, $custLast, $custEmail, $custPhone, $custDob, $custGender = 'prefer_not_to_say', $custNotes;

    // --- WhatsApp Config Form Properties ---
    public $whatsappTokenInput;
    public $whatsappPhoneIdInput;
    public $whatsappVerifyTokenInput;

    // --- General Settings Properties ---
    public $spaName;
    public $currencySymbol;
    public $timezone;
    public $contactEmail;
    public $contactPhone;

    // --- Third Party API Keys ---
    public $googleMapsKey;
    public $twilioSid;
    public $twilioAuthToken;
    public $twilioPhoneNumber;

    // --- Mail SMTP Configuration ---
    public $mailHost;
    public $mailPort;
    public $mailUsername;
    public $mailPassword;
    public $mailEncryption;
    public $mailFromAddress;
    public $mailFromName;

    // --- Payment Config Properties ---
    public $stripeKey;
    public $stripeSecret;
    public $razorpayKey;
    public $razorpaySecret;
    public $gatewayMode;

    // --- Settings Template Properties ---
    public $selectedTemplateName;
    public $templateValue;

    protected $listeners = ['refreshComponent' => '$refresh'];

    public function mount()
    {
        $this->resetBranchWorkingHours();
        $this->loadAllSettings();
    }

    public function loadAllSettings()
    {
        $this->loadWhatsAppCredentials();

        // General
        $this->spaName = $this->getSettingValue('general_config', 'spa_name', config('app.name', 'Aura Luxury Spa'));
        $this->currencySymbol = $this->getSettingValue('general_config', 'currency_symbol', '₹');
        $this->timezone = $this->getSettingValue('general_config', 'timezone', config('app.timezone', 'Asia/Kolkata'));
        $this->contactEmail = $this->getSettingValue('general_config', 'contact_email', '');
        $this->contactPhone = $this->getSettingValue('general_config', 'contact_phone', '');

        // Third Party
        $this->googleMapsKey = $this->getSettingValue('third_party_config', 'google_maps_key', '');
        $this->twilioSid = $this->getSettingValue('twilio_config', 'twilio_sid', '');
        $this->twilioAuthToken = $this->getSettingValue('twilio_config', 'twilio_auth_token', '');
        $this->twilioPhoneNumber = $this->getSettingValue('twilio_config', 'twilio_phone_number', '');

        // Mail SMTP
        $this->mailHost = $this->getSettingValue('mail_config', 'host', config('mail.mailers.smtp.host', ''));
        $this->mailPort = $this->getSettingValue('mail_config', 'port', config('mail.mailers.smtp.port', ''));
        $this->mailUsername = $this->getSettingValue('mail_config', 'username', config('mail.mailers.smtp.username', ''));
        $this->mailPassword = $this->getSettingValue('mail_config', 'password', config('mail.mailers.smtp.password', ''));
        $this->mailEncryption = $this->getSettingValue('mail_config', 'encryption', config('mail.mailers.smtp.encryption', 'tls'));
        $this->mailFromAddress = $this->getSettingValue('mail_config', 'from_address', config('mail.from.address', ''));
        $this->mailFromName = $this->getSettingValue('mail_config', 'from_name', config('mail.from.name', ''));

        // Payment Gateway Settings
        $this->stripeKey = $this->getSettingValue('payment_config', 'stripe_key', config('services.stripe.key', ''));
        $this->stripeSecret = $this->getSettingValue('payment_config', 'stripe_secret', config('services.stripe.secret', ''));
        $this->razorpayKey = $this->getSettingValue('payment_config', 'razorpay_key', config('services.razorpay.key', ''));
        $this->razorpaySecret = $this->getSettingValue('payment_config', 'razorpay_secret', config('services.razorpay.secret', ''));
        $this->gatewayMode = $this->getSettingValue('payment_config', 'gateway_mode', 'both');
    }

    private function getSettingValue($group, $name, $default = '')
    {
        $s = Setting::where('group', $group)->where('name', $name)->first();
        return $s ? data_get($s->payload, 'value') : $default;
    }

    private function saveSetting($group, $name, $value)
    {
        Setting::updateOrCreate(
            ['group' => $group, 'name' => $name],
            ['payload' => ['value' => $value], 'locked' => false]
        );
    }

    public function loadWhatsAppCredentials()
    {
        $this->whatsappTokenInput = $this->getSettingValue('whatsapp_config', 'token', config('services.whatsapp.token'));
        $this->whatsappPhoneIdInput = $this->getSettingValue('whatsapp_config', 'phone_id', config('services.whatsapp.phone_id'));
        $this->whatsappVerifyTokenInput = $this->getSettingValue('whatsapp_config', 'verify_token', config('services.whatsapp.verify_token'));
    }

    public function saveWhatsAppCredentials()
    {
        $this->saveSetting('whatsapp_config', 'token', $this->whatsappTokenInput);
        $this->saveSetting('whatsapp_config', 'phone_id', $this->whatsappPhoneIdInput);
        $this->saveSetting('whatsapp_config', 'verify_token', $this->whatsappVerifyTokenInput);

        session()->flash('whatsapp_credentials_saved', 'API credentials updated successfully!');
    }

    public function saveGeneralSettings()
    {
        $this->saveSetting('general_config', 'spa_name', $this->spaName);
        $this->saveSetting('general_config', 'currency_symbol', $this->currencySymbol);
        $this->saveSetting('general_config', 'timezone', $this->timezone);
        $this->saveSetting('general_config', 'contact_email', $this->contactEmail);
        $this->saveSetting('general_config', 'contact_phone', $this->contactPhone);

        session()->flash('general_settings_saved', 'General settings updated successfully!');
    }

    public function saveThirdPartySettings()
    {
        $this->saveSetting('third_party_config', 'google_maps_key', $this->googleMapsKey);
        $this->saveSetting('twilio_config', 'twilio_sid', $this->twilioSid);
        $this->saveSetting('twilio_config', 'twilio_auth_token', $this->twilioAuthToken);
        $this->saveSetting('twilio_config', 'twilio_phone_number', $this->twilioPhoneNumber);

        session()->flash('third_party_settings_saved', 'API configurations updated successfully!');
    }

    public function saveMailSettings()
    {
        $this->saveSetting('mail_config', 'host', $this->mailHost);
        $this->saveSetting('mail_config', 'port', $this->mailPort);
        $this->saveSetting('mail_config', 'username', $this->mailUsername);
        $this->saveSetting('mail_config', 'password', $this->mailPassword);
        $this->saveSetting('mail_config', 'encryption', $this->mailEncryption);
        $this->saveSetting('mail_config', 'from_address', $this->mailFromAddress);
        $this->saveSetting('mail_config', 'from_name', $this->mailFromName);

        session()->flash('mail_settings_saved', 'Mail SMTP settings updated successfully!');
    }

    public function savePaymentSettings()
    {
        $this->saveSetting('payment_config', 'stripe_key', $this->stripeKey);
        $this->saveSetting('payment_config', 'stripe_secret', $this->stripeSecret);
        $this->saveSetting('payment_config', 'razorpay_key', $this->razorpayKey);
        $this->saveSetting('payment_config', 'razorpay_secret', $this->razorpaySecret);
        $this->saveSetting('payment_config', 'gateway_mode', $this->gatewayMode);

        session()->flash('payment_settings_saved', 'Payment gateway settings updated successfully!');
    }

    public function changeTab($tab)
    {
        $this->activeTab = $tab;
        $this->showModal = false;
        $this->resetValidation();
        $this->resetFormFields();
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    private function resetBranchWorkingHours()
    {
        $this->branchWorkingHours = [
            'mon' => ['open' => '09:00', 'close' => '20:00', 'closed' => false],
            'tue' => ['open' => '09:00', 'close' => '20:00', 'closed' => false],
            'wed' => ['open' => '09:00', 'close' => '20:00', 'closed' => false],
            'thu' => ['open' => '09:00', 'close' => '20:00', 'closed' => false],
            'fri' => ['open' => '09:00', 'close' => '21:00', 'closed' => false],
            'sat' => ['open' => '09:00', 'close' => '21:00', 'closed' => false],
            'sun' => ['open' => '10:00', 'close' => '19:00', 'closed' => false],
        ];
    }

    public function resetFormFields()
    {
        $this->selectedId = null;
        $this->editMode = false;

        // Branch
        $this->branchName = '';
        $this->branchAddress = '';
        $this->branchPhone = '';
        $this->branchWhatsapp = '';
        $this->branchEmail = '';
        $this->resetBranchWorkingHours();

        // Category
        $this->catName = '';
        $this->catColor = '#6366f1';
        $this->catSort = 0;

        // Service
        $this->serviceCatId = null;
        $this->serviceName = '';
        $this->serviceDescription = '';
        $this->serviceDuration = 60;
        $this->servicePrice = '';
        $this->serviceBuffer = 0;
        $this->servicePatchTest = false;

        // Therapist
        $this->staffName = '';
        $this->staffEmail = '';
        $this->staffPassword = '';
        $this->staffBranchId = null;
        $this->staffTitle = '';
        $this->staffBio = '';
        $this->staffColor = '#3b82f6';
        $this->staffSelectedServices = [];

        // Customer
        $this->custFirst = '';
        $this->custLast = '';
        $this->custEmail = '';
        $this->custPhone = '';
        $this->custDob = '';
        $this->custGender = 'prefer_not_to_say';
        $this->custNotes = '';
    }

    public function openCreateModal($type)
    {
        $this->resetFormFields();
        $this->modalType = $type;
        $this->editMode = false;
        $this->showModal = true;
    }

    // --- BRANCH CRUD ---
    public function saveBranch()
    {
        $this->validate([
            'branchName' => 'required|string|max:100',
            'branchAddress' => 'nullable|string',
            'branchPhone' => 'nullable|string',
            'branchWhatsapp' => 'nullable|string',
            'branchEmail' => 'nullable|email',
        ]);

        $slug = Str::slug($this->branchName);

        if ($this->editMode) {
            $branch = Branch::findOrFail($this->selectedId);
            $branch->update([
                'name' => $this->branchName,
                'slug' => $slug,
                'address' => $this->branchAddress,
                'phone' => $this->branchPhone,
                'whatsapp_number' => $this->branchWhatsapp,
                'email' => $this->branchEmail,
                'working_hours' => $this->branchWorkingHours,
            ]);
        } else {
            $branch = Branch::create([
                'name' => $this->branchName,
                'slug' => $slug,
                'address' => $this->branchAddress,
                'phone' => $this->branchPhone,
                'whatsapp_number' => $this->branchWhatsapp,
                'email' => $this->branchEmail,
                'working_hours' => $this->branchWorkingHours,
                'timezone' => 'Asia/Kolkata',
            ]);
        }

        $this->showModal = false;
        $this->dispatch('refreshComponent');
    }

    public function editBranch($id)
    {
        $this->resetFormFields();
        $branch = Branch::findOrFail($id);
        $this->selectedId = $branch->id;
        $this->branchName = $branch->name;
        $this->branchAddress = $branch->address;
        $this->branchPhone = $branch->phone;
        $this->branchWhatsapp = $branch->whatsapp_number;
        $this->branchEmail = $branch->email;
        $this->branchWorkingHours = $branch->working_hours ?? $this->branchWorkingHours;

        $this->modalType = 'branch';
        $this->editMode = true;
        $this->showModal = true;
    }

    public function deleteBranch($id)
    {
        Branch::findOrFail($id)->delete();
        $this->dispatch('refreshComponent');
    }

    // --- CATEGORY & SERVICE CRUD ---
    public function saveCategory()
    {
        $this->validate([
            'catName' => 'required|string|max:100',
            'catColor' => 'required|string|size:7',
            'catSort' => 'required|integer',
        ]);

        ServiceCategory::create([
            'name' => $this->catName,
            'color' => $this->catColor,
            'sort_order' => $this->catSort,
            'is_active' => true,
        ]);

        $this->showModal = false;
        $this->dispatch('refreshComponent');
    }

    public function deleteCategory($id)
    {
        ServiceCategory::findOrFail($id)->delete();
        $this->dispatch('refreshComponent');
    }

    public function saveService()
    {
        $this->validate([
            'serviceCatId' => 'required|exists:service_categories,id',
            'serviceName' => 'required|string|max:100',
            'serviceDescription' => 'nullable|string',
            'serviceDuration' => 'required|integer|min:5',
            'servicePrice' => 'required|numeric|min:0',
            'serviceBuffer' => 'required|integer|min:0',
        ]);

        if ($this->editMode) {
            $service = Service::findOrFail($this->selectedId);
            $service->update([
                'service_category_id' => $this->serviceCatId,
                'name' => $this->serviceName,
                'description' => $this->serviceDescription,
                'duration' => $this->serviceDuration,
                'price' => $this->servicePrice,
                'buffer_time' => $this->serviceBuffer,
                'requires_patch_test' => $this->servicePatchTest,
            ]);
        } else {
            $service = Service::create([
                'service_category_id' => $this->serviceCatId,
                'name' => $this->serviceName,
                'description' => $this->serviceDescription,
                'duration' => $this->serviceDuration,
                'price' => $this->servicePrice,
                'buffer_time' => $this->serviceBuffer,
                'requires_patch_test' => $this->servicePatchTest,
                'is_active' => true,
            ]);

            // Auto-attach to all branches by default for easy demo/setup
            $branches = Branch::all();
            foreach ($branches as $b) {
                $b->services()->syncWithoutDetaching([$service->id => ['is_active' => true]]);
            }
        }

        $this->showModal = false;
        $this->dispatch('refreshComponent');
    }

    public function editService($id)
    {
        $this->resetFormFields();
        $service = Service::findOrFail($id);
        $this->selectedId = $service->id;
        $this->serviceCatId = $service->service_category_id;
        $this->serviceName = $service->name;
        $this->serviceDescription = $service->description;
        $this->serviceDuration = $service->duration;
        $this->servicePrice = $service->price;
        $this->serviceBuffer = $service->buffer_time;
        $this->servicePatchTest = $service->requires_patch_test;

        $this->modalType = 'service';
        $this->editMode = true;
        $this->showModal = true;
    }

    public function deleteService($id)
    {
        Service::findOrFail($id)->delete();
        $this->dispatch('refreshComponent');
    }

    // --- THERAPIST (STAFF) CRUD ---
    public function saveStaff()
    {
        if ($this->editMode) {
            $this->validate([
                'staffName' => 'required|string|max:100',
                'staffEmail' => 'required|email',
                'staffBranchId' => 'required|exists:branches,id',
                'staffTitle' => 'nullable|string|max:100',
                'staffBio' => 'nullable|string',
                'staffColor' => 'required|string|size:7',
            ]);

            $staff = Staff::findOrFail($this->selectedId);
            $staff->user->update([
                'name' => $this->staffName,
                'email' => $this->staffEmail,
            ]);

            if ($this->staffPassword) {
                $staff->user->update([
                    'password' => bcrypt($this->staffPassword),
                ]);
            }

            $staff->update([
                'branch_id' => $this->staffBranchId,
                'title' => $this->staffTitle,
                'bio' => $this->staffBio,
                'color' => $this->staffColor,
            ]);

            $staff->services()->sync($this->staffSelectedServices);
        } else {
            $this->validate([
                'staffName' => 'required|string|max:100',
                'staffEmail' => 'required|email|unique:users,email',
                'staffPassword' => 'required|string|min:6',
                'staffBranchId' => 'required|exists:branches,id',
                'staffTitle' => 'nullable|string|max:100',
                'staffBio' => 'nullable|string',
                'staffColor' => 'required|string|size:7',
            ]);

            $user = User::create([
                'name' => $this->staffName,
                'email' => $this->staffEmail,
                'password' => bcrypt($this->staffPassword),
            ]);

            $staff = Staff::create([
                'user_id' => $user->id,
                'branch_id' => $this->staffBranchId,
                'title' => $this->staffTitle,
                'bio' => $this->staffBio,
                'color' => $this->staffColor,
                'is_active' => true,
                'accepts_online_booking' => true,
            ]);

            $staff->services()->sync($this->staffSelectedServices);

            // Seed full availability default weekly template
            for ($day = 0; $day <= 6; $day++) {
                \App\Models\StaffAvailability::create([
                    'staff_id' => $staff->id,
                    'day_of_week' => $day,
                    'start_time' => '09:00:00',
                    'end_time' => '20:00:00',
                    'is_available' => true,
                ]);
            }
        }

        $this->showModal = false;
        $this->dispatch('refreshComponent');
    }

    public function editStaff($id)
    {
        $this->resetFormFields();
        $staff = Staff::findOrFail($id);
        $this->selectedId = $staff->id;
        $this->staffName = $staff->name;
        $this->staffEmail = $staff->user->email;
        $this->staffBranchId = $staff->branch_id;
        $this->staffTitle = $staff->title;
        $this->staffBio = $staff->bio;
        $this->staffColor = $staff->color;
        $this->staffSelectedServices = $staff->services()->pluck('services.id')->toArray();

        $this->modalType = 'staff';
        $this->editMode = true;
        $this->showModal = true;
    }

    public function deleteStaff($id)
    {
        $staff = Staff::findOrFail($id);
        $user = $staff->user;
        $staff->delete();
        $user->delete();
        $this->dispatch('refreshComponent');
    }

    // --- CUSTOMER CRUD ---
    public function saveCustomer()
    {
        $this->validate([
            'custFirst' => 'required|string|max:50',
            'custLast' => 'required|string|max:50',
            'custPhone' => 'required|string',
            'custEmail' => 'nullable|email',
        ]);

        if ($this->editMode) {
            $customer = Customer::findOrFail($this->selectedId);
            $customer->update([
                'first_name' => $this->custFirst,
                'last_name' => $this->custLast,
                'phone' => $this->custPhone,
                'whatsapp_number' => $this->custPhone,
                'email' => $this->custEmail,
                'date_of_birth' => $this->custDob ? $this->custDob : null,
                'gender' => $this->custGender,
                'notes' => $this->custNotes,
            ]);
        } else {
            Customer::create([
                'first_name' => $this->custFirst,
                'last_name' => $this->custLast,
                'phone' => $this->custPhone,
                'whatsapp_number' => $this->custPhone,
                'email' => $this->custEmail,
                'date_of_birth' => $this->custDob ? $this->custDob : null,
                'gender' => $this->custGender,
                'notes' => $this->custNotes,
                'whatsapp_opt_in' => true,
                'marketing_consent' => true,
            ]);
        }

        $this->showModal = false;
        $this->dispatch('refreshComponent');
    }

    public function editCustomer($id)
    {
        $this->resetFormFields();
        $customer = Customer::findOrFail($id);
        $this->selectedId = $customer->id;
        $this->custFirst = $customer->first_name;
        $this->custLast = $customer->last_name;
        $this->custPhone = $customer->phone;
        $this->custEmail = $customer->email;
        $this->custDob = $customer->date_of_birth ? $customer->date_of_birth->toDateString() : '';
        $this->custGender = $customer->gender ?? 'prefer_not_to_say';
        $this->custNotes = $customer->notes;

        $this->modalType = 'customer';
        $this->editMode = true;
        $this->showModal = true;
    }

    public function deleteCustomer($id)
    {
        Customer::findOrFail($id)->delete();
        $this->dispatch('refreshComponent');
    }

    // --- SETTINGS (WHATSAPP TEMPLATE) ACTIONS ---
    public function loadTemplateSetting($name)
    {
        $this->selectedTemplateName = $name;
        $setting = Setting::where('group', 'whatsapp_templates')->where('name', $name)->first();
        $this->templateValue = $setting ? data_get($setting->payload, 'value') : '';
    }

    public function saveTemplateSetting()
    {
        if (!$this->selectedTemplateName) return;

        Setting::updateOrCreate(
            ['group' => 'whatsapp_templates', 'name' => $this->selectedTemplateName],
            ['payload' => ['value' => $this->templateValue]]
        );

        session()->flash('settings_saved', 'Template updated successfully!');
    }

    public function manageAvailability($staffId)
    {
        $this->selectedStaffIdForAvailability = $staffId;
        $staff = Staff::findOrFail($staffId);
        
        // Load weekly availability
        $this->staffAvailabilityData = [];
        $days = [0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday'];
        foreach ($days as $dayNum => $dayName) {
            $av = $staff->availabilities()->where('day_of_week', $dayNum)->first();
            $this->staffAvailabilityData[$dayNum] = [
                'day_name' => $dayName,
                'is_available' => $av ? (bool)$av->is_available : false,
                'start_time' => $av ? substr($av->start_time, 0, 5) : '09:00',
                'end_time' => $av ? substr($av->end_time, 0, 5) : '20:00',
            ];
        }

        // Load holidays
        $this->staffHolidays = $staff->timeOffs()->orderBy('date', 'desc')->get()->toArray();

        // Reset holiday form
        $this->newHolidayDate = '';
        $this->newHolidayStartTime = '';
        $this->newHolidayEndTime = '';
        $this->newHolidayReason = '';

        $this->showAvailabilityModal = true;
    }

    public function saveStaffAvailability()
    {
        if (!$this->selectedStaffIdForAvailability) return;
        $staff = Staff::findOrFail($this->selectedStaffIdForAvailability);

        foreach ($this->staffAvailabilityData as $dayNum => $data) {
            $staff->availabilities()->updateOrCreate(
                ['day_of_week' => $dayNum],
                [
                    'is_available' => $data['is_available'],
                    'start_time' => $data['start_time'] . ':00',
                    'end_time' => $data['end_time'] . ':00',
                ]
            );
        }

        session()->flash('availability_saved', 'Therapist weekly availability updated successfully!');
        $this->manageAvailability($this->selectedStaffIdForAvailability);
    }

    public function addStaffHoliday()
    {
        if (!$this->selectedStaffIdForAvailability) return;
        
        $this->validate([
            'newHolidayDate' => 'required|date',
            'newHolidayReason' => 'nullable|string|max:255',
        ]);

        $staff = Staff::findOrFail($this->selectedStaffIdForAvailability);
        
        $staff->timeOffs()->create([
            'date' => $this->newHolidayDate,
            'start_time' => $this->newHolidayStartTime ? $this->newHolidayStartTime . ':00' : null,
            'end_time' => $this->newHolidayEndTime ? $this->newHolidayEndTime . ':00' : null,
            'reason' => $this->newHolidayReason,
        ]);

        session()->flash('holiday_saved', 'Holiday/Time-off added successfully!');
        $this->manageAvailability($this->selectedStaffIdForAvailability);
    }

    public function deleteStaffHoliday($id)
    {
        if (!$this->selectedStaffIdForAvailability) return;
        StaffTimeOff::findOrFail($id)->delete();
        session()->flash('holiday_saved', 'Holiday deleted successfully!');
        $this->manageAvailability($this->selectedStaffIdForAvailability);
    }

    public function render()
    {
        // Fetch fresh records for list rendering
        $branches = Branch::all();
        $categories = ServiceCategory::orderBy('sort_order')->get();
        $services = Service::with('category')->get();
        $staff = Staff::with(['user', 'branch'])->get();
        $customers = Customer::orderBy('created_at', 'desc')->get();
        $whatsappTemplates = Setting::where('group', 'whatsapp_templates')->get();

        return view('livewire.admin-dashboard-manager', [
            'branches' => $branches,
            'categories' => $categories,
            'services' => $services,
            'staffList' => $staff,
            'customers' => $customers,
            'whatsappTemplates' => $whatsappTemplates,
        ]);
    }
}
