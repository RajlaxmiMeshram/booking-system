<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappBotSession extends Model
{
    protected $table = 'whatsapp_bot_sessions';

    protected $fillable = ['phone_number', 'step', 'data', 'last_message_at'];

    protected $casts = [
        'data' => 'array',
        'last_message_at' => 'datetime',
    ];
}
