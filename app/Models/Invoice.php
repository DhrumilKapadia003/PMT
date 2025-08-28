<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{

    protected $appends = ['resource_url'];
    protected $dates = [
        'invoice_date',
        'created_at',
        'updated_at'
    ];

    protected $fillable = [
        'job_id',
        'provider_id',
        'vendor_id',
        'total_amount',
        'invoice_number',
        'invoice_date',
        'special_assistant_charge',
        'price_type',
        'from',
        'to',
        'price',
        'base_price',
        'visit_price',
        'price_per_mile',
        'fixed_price',
    ];

    public function getResourceUrlAttribute()
    {
        return url('/admin/jobs/' . $this->getKey());
    }
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    // In your Job model (or relevant model)
    public function vendorPricing()
    {
        return $this->hasOne(VendorSetPricing::class, 'vendor_id', 'vendor_id')
            ->where('provider_id', $this->provider_id)
            ->where('service_id', $this->service_id);
    }

    public function getVendorSetPriceAttribute()
    {
        return VendorSetPricing::where('provider_id', $this->provider_id)
            ->where('vendor_id', $this->vendor_id)
            ->where('service_id', optional($this->job)->service_id)
            ->first();
    }
}
