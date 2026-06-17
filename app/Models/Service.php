<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'service_category_id','name','description','duration',
        'price','image','is_active','requires_patch_test','buffer_time'
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function branches()
    {
        return $this->belongsToMany(Branch::class, 'branch_service')
            ->withPivot('price_override','is_active');
    }

    public function staff()
    {
        return $this->belongsToMany(Staff::class, 'staff_service');
    }

    public function getTotalDuration(): int
    {
        return $this->duration + $this->buffer_time;
    }
}
