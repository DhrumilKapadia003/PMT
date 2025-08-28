<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobCustomerDriverNotification extends Model
{
    use HasFactory;
    protected $table = 'job_customer_driver_notifications';

    protected $fillable = [
        'job_id',
        'driver_id',
        'sent_at',
        'status',
        'fcm_response',
    ];

    // Relationships
    public function jobs()
    {
        return $this->belongsTo(Job::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function servicecategory()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function route()
    {
        return $this->belongsTo(Route::class, 'route_id');
    }

    public function jobLocations()
    {
        return $this->hasMany(JobLocation::class);
    }

    public static function getstatus()
    {
        return self::$status;
    }

    public function getStatusNameAttribute()
    {
        return self::$status[$this->status] ?? 'Unknown Status';
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class, 'provider_ids');
    }

    public function jobLocation()
    {
        return $this->hasOne(JobLocation::class, 'job_id');
    }

    // Define the relationship to SpecialAssistance
    public function specialAssistance()
    {
        return $this->belongsTo(SpecialAssistance::class, 'special_assistant_id');
    }

    public function specialAssistantId()
    {
        return $this->belongsTo(SpecialAssistance::class, 'special_assistant_id');
    }

    public function customerId()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function providerIds()
    {
        return $this->belongsTo(provider::class, 'provider_ids');
    }

    public function categoryId()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function specialAssistant()
    {
        return $this->belongsTo(SpecialAssistance::class, 'special_assistant_id');
    }



    public function serviceId()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function routeId()
    {
        return $this->belongsTo(Route::class, 'route_id');
    }

    public function vendorId()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }


    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function getCancelPolicyAttribute()
    {
        return url('admin/cancellation-policies/' . $this->getKey() . '/create');
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'job_id', 'id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }

    // public function vendor_set_pricing

    public function invoice()
    {
        return $this->hasOne(Invoice::class, 'job_id');
    }
}
