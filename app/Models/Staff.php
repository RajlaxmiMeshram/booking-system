<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id','branch_id','title','bio','profile_photo',
        'color','is_active','accepts_online_booking'
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function user()    { return $this->belongsTo(User::class); }
    public function branch()  { return $this->belongsTo(Branch::class); }
    public function services(){ return $this->belongsToMany(Service::class, 'staff_service'); }
    public function availabilities() { return $this->hasMany(StaffAvailability::class); }
    public function timeOffs() { return $this->hasMany(StaffTimeOff::class); }
    public function appointments() { return $this->hasMany(Appointment::class); }

    public function getNameAttribute(): string
    {
        return $this->user->name ?? '';
    }

    public function isAvailableAt(\Carbon\Carbon $start, \Carbon\Carbon $end, ?int $excludeAppointmentId = null): bool
    {
        $dayOfWeek = $start->dayOfWeek;

        $availability = $this->availabilities()
            ->where('day_of_week', $dayOfWeek)
            ->where('is_available', true)
            ->first();

        if (!$availability) return false;
        
        $startStr = $start->format('H:i:s');
        $endStr = $end->format('H:i:s');
        
        if ($startStr < $availability->start_time) return false;
        if ($endStr > $availability->end_time) return false;

        // Check time-off
        $timeOff = $this->timeOffs()
            ->where('date', $start->toDateString())
            ->where(function ($q) use ($startStr, $endStr) {
                $q->whereNull('start_time')
                    ->orWhere(function ($q2) use ($startStr, $endStr) {
                        $q2->where('start_time', '<', $endStr)
                            ->where('end_time', '>', $startStr);
                    });
            })->exists();

        if ($timeOff) return false;

        // Check existing appointments
        $conflict = $this->appointments()
            ->where('status', '!=', 'cancelled')
            ->when($excludeAppointmentId, fn($q) => $q->where('id', '!=', $excludeAppointmentId))
            ->where('starts_at', '<', $end)
            ->where('ends_at', '>', $start)
            ->exists();

        return !$conflict;
    }
}
