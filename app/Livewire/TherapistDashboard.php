<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Staff;
use App\Models\StaffAvailability;
use App\Models\StaffTimeOff;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class TherapistDashboard extends Component
{
    public $activeTab = 'scheduler';

    // --- Availability & Holidays properties ---
    public $staffAvailabilityData = [];
    public $newHolidayDate;
    public $newHolidayStartTime;
    public $newHolidayEndTime;
    public $newHolidayReason;
    public $staffHolidays = [];

    protected $listeners = ['refreshComponent' => '$refresh'];

    public function mount()
    {
        $this->loadTherapistSchedule();
    }

    public function loadTherapistSchedule()
    {
        $staff = Auth::user()->staff;
        if (!$staff) return;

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
    }

    public function saveAvailability()
    {
        $staff = Auth::user()->staff;
        if (!$staff) return;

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

        session()->flash('availability_saved', 'Weekly availability template updated successfully!');
        $this->loadTherapistSchedule();
    }

    public function addHoliday()
    {
        $staff = Auth::user()->staff;
        if (!$staff) return;

        $this->validate([
            'newHolidayDate' => 'required|date',
            'newHolidayReason' => 'nullable|string|max:255',
        ]);

        $staff->timeOffs()->create([
            'date' => $this->newHolidayDate,
            'start_time' => $this->newHolidayStartTime ? $this->newHolidayStartTime . ':00' : null,
            'end_time' => $this->newHolidayEndTime ? $this->newHolidayEndTime . ':00' : null,
            'reason' => $this->newHolidayReason,
        ]);

        session()->flash('holiday_saved', 'Holiday registered successfully!');
        $this->loadTherapistSchedule();
    }

    public function deleteHoliday($id)
    {
        $staff = Auth::user()->staff;
        if (!$staff) return;

        $staff->timeOffs()->findOrFail($id)->delete();
        session()->flash('holiday_saved', 'Holiday deleted successfully!');
        $this->loadTherapistSchedule();
    }

    public function changeTab($tab)
    {
        $this->activeTab = $tab;
        $this->loadTherapistSchedule();
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    public function render()
    {
        $staff = Auth::user()->staff;
        $appointments = $staff 
            ? Appointment::with(['customer', 'service'])
                ->where('staff_id', $staff->id)
                ->orderBy('starts_at', 'desc')
                ->get()
            : collect();

        return view('livewire.therapist-dashboard', [
            'staff' => $staff,
            'appointments' => $appointments,
        ])->layout('components.layouts.app');
    }
}
