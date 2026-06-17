<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffTimeOff extends Model
{
    protected $table = 'staff_time_offs';

    protected $fillable = ['staff_id', 'date', 'start_time', 'end_time', 'reason'];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
