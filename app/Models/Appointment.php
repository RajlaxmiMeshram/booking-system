<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reference','branch_id','customer_id','staff_id','service_id',
        'starts_at','ends_at','status','price','discount','total',
        'customer_notes','staff_notes','cancellation_reason',
        'cancelled_by','cancelled_at','confirmed_at','rescheduled_from',
        'reminder_24h_sent','reminder_1h_sent','followup_sent',
        'payment_status','payment_gateway','payment_transaction_id','payment_amount'
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'confirmed_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($appointment) {
            $appointment->reference = self::generateReference();
        });
    }

    public static function generateReference(): string
    {
        $prefix = 'SPA-' . date('Y') . '-';
        $last = self::where('reference', 'like', $prefix . '%')
            ->orderByDesc('id')->first();
        $number = $last ? (int)substr($last->reference, -5) + 1 : 1;
        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    public function branch()   { return $this->belongsTo(Branch::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function staff()    { return $this->belongsTo(Staff::class); }
    public function service()  { return $this->belongsTo(Service::class); }

    public function scopeForBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('starts_at', today());
    }

    public function scopeUpcoming($query)
    {
        return $query->where('starts_at', '>', now())
            ->whereIn('status', ['pending','confirmed']);
    }
}
