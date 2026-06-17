<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Customer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id','first_name','last_name','email','phone',
        'whatsapp_number','date_of_birth','gender','notes',
        'allergies','preferred_language','marketing_consent','whatsapp_opt_in'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'marketing_consent' => 'boolean',
        'whatsapp_opt_in' => 'boolean',
    ];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function isBirthdayToday(): bool
    {
        return $this->date_of_birth &&
            $this->date_of_birth->format('m-d') === now()->format('m-d');
    }

    public function isBirthdayInDays(int $days): bool
    {
        if (!$this->date_of_birth) return false;
        $upcoming = now()->addDays($days)->format('m-d');
        return $this->date_of_birth->format('m-d') === $upcoming;
    }
}
