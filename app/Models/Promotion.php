<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'branch_id', 'title', 'message', 'type', 'discount_percent',
        'discount_amount', 'code', 'is_active', 'birthday_days_before',
        'send_at', 'sent_at'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'send_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
