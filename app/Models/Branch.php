<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Branch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name','slug','address','phone','whatsapp_number','email',
        'timezone','working_hours','logo','is_active','slot_duration',
        'booking_advance_days','cancellation_hours'
    ];

    protected $casts = [
        'working_hours' => 'array',
        'is_active' => 'boolean',
    ];

    public function services()
    {
        return $this->belongsToMany(Service::class, 'branch_service')
            ->withPivot('price_override','is_active')
            ->wherePivot('is_active', true);
    }

    public function staff()
    {
        return $this->hasMany(Staff::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function getWorkingHoursForDay(string $day): ?array
    {
        $hours = $this->working_hours ?? [];
        return $hours[strtolower(substr($day, 0, 3))] ?? null;
    }
}
