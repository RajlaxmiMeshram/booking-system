<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffAvailability extends Model
{
    protected $table = 'staff_availabilities';

    protected $fillable = ['staff_id', 'day_of_week', 'start_time', 'end_time', 'is_available'];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
