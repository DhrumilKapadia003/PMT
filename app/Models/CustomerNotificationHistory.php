<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerNotificationHistory extends Model
{
    use HasFactory;

    protected $table = 'customer_notification_history';

    protected $fillable = [
        'customer_id',
        'job_id',
        'title',
        'message',
        'status',
        'notified_at'
    ];

    public $timestamps = true;

    // Relationships
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function job()
    {
        return $this->belongsTo(Job::class);
    }
}
