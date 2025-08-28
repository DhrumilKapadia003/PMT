<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewNotificationSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'recipients',
        'send_time',
        'is_active',
    ];

    protected $casts = [
        'recipients' => 'array',
    ];
}
