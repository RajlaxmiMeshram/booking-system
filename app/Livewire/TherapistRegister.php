<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Staff;
use App\Models\Branch;
use App\Models\Service;
use App\Models\StaffAvailability;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;

class TherapistRegister extends Component
{
    public $name = '';
    public $email = '';
    public $password = '';
    public $branchId = null;
    public $title = '';
    public $bio = '';
    public $color = '#3b82f6';
    public $selectedServices = [];

    public function register()
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'branchId' => 'required|exists:branches,id',
            'title' => 'required|string|max:100',
            'bio' => 'nullable|string',
            'color' => 'required|string|size:7',
            'selectedServices' => 'required|array|min:1',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => bcrypt($this->password),
        ]);

        $role = Role::firstOrCreate(['name' => 'therapist', 'guard_name' => 'web']);
        $user->assignRole($role);

        $staff = Staff::create([
            'user_id' => $user->id,
            'branch_id' => $this->branchId,
            'title' => $this->title,
            'bio' => $this->bio,
            'color' => $this->color,
            'is_active' => true,
            'accepts_online_booking' => true,
        ]);

        $staff->services()->sync($this->selectedServices);

        // Seed default weekly availability template (Monday to Sunday)
        for ($day = 0; $day <= 6; $day++) {
            StaffAvailability::create([
                'staff_id' => $staff->id,
                'day_of_week' => $day,
                'start_time' => '09:00:00',
                'end_time' => '20:00:00',
                'is_available' => true,
            ]);
        }

        Auth::login($user);
        session()->regenerate();

        return redirect()->route('therapist.dashboard');
    }

    public function render()
    {
        return view('livewire.therapist-register', [
            'branches' => Branch::all(),
            'services' => Service::all(),
        ])->layout('components.layouts.app');
    }
}
