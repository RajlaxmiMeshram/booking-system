<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class AdminLogin extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();
            
            // Check if user is admin or therapist
            if (Auth::user()->hasRole('admin')) {
                return redirect()->intended(route('admin.appointments.index'));
            } elseif (Auth::user()->hasRole('therapist')) {
                return redirect()->intended(route('therapist.dashboard'));
            }

            Auth::logout();
            session()->flash('error', 'Access denied. You do not have the required permissions.');
            return;
        }

        session()->flash('error', 'Invalid email or password credentials.');
    }

    public function render()
    {
        return view('livewire.admin-login')
            ->layout('components.layouts.app');
    }
}
