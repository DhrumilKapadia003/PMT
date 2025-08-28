<?php

namespace App\Models;

use Brackets\Media\HasMedia\ProcessMediaTrait;
use Brackets\Media\HasMedia\AutoProcessMediaTrait;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Brackets\Media\HasMedia\HasMediaCollectionsTrait;
use Brackets\Media\HasMedia\HasMediaThumbsTrait;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Support\Facades\DB;

/**
 * Job Model
 * 
 * Represents a job or service request in the platform with
 * customer details, driver assignments, pricing, and status tracking.
 * Supports media handling and audit logging for tracking changes.
 * 
 * @package App\Models
 * @author PMT Development Team
 * @version 1.0
 */
class Job extends Model implements HasMedia, Auditable
{
    use AuditableTrait;
    use ProcessMediaTrait;
    use AutoProcessMediaTrait;
    use HasMediaCollectionsTrait;
    use HasMediaThumbsTrait;

    protected $fillable = [
        'job_number',
        'job_date',
        'surge_status',
        'surge_value',
        'surge_type',
        'customer_id',
        'service_id',
        'customer_location',
        'customer_lat',
        'customer_lon',
        'category_id',
        'paid_id',
        'paid_status',
        'request_status',
        'request_type',
        'contact_name',
        'contact_email',
        'contact_phone_number',
        'est_amount',
        'est_distance',
        'est_duration',
        'est_amount_driver',
        'car_brand',
        'car_damage',
        'comments_notes',
        'location_details',
        'vehicle_id',
        'location_type',
        'drop_lat',
        'drop_lon',
        'drop_location',
        'request_date',
        'request_time',
        'accept_time',
        'start_time',
        'reach_time',
        'service_start_time',
        'service_end_time',
        'service_status',
        'cancel_service_status',
        'driver_id',
        'total_distance',
        'total_amount',
        'unit_price',
        'level_type',
        'main_level_amount',
        'sub_level_amount',
        'visit_fare',
        'price_per_km',
        'site_commission',
        'extra_charge',
        'misc_charge',
        'driver_discount',
        'distance_rate',
        'cancel_reason',
        'current_satus',
        'cancel_job_satus',
        'payment_satus',
        'currency',
        'payment_type',
        'balance_amount',
        'strip_name',
        'language',
        'provider_ids',
        'sub_service',
        'sub_service_ar',
        'bank_state_id',
        'status',
        'customer_signature',
        'coupon_id',
        'promo_discount',
        'admin_cash',
        'special_instruction',
        'cancellation_amount',
        'cancellation_percentage',
        'refund_status',
        'additional_amount',
        'mark_paid',
        'price',
        'is_it_subscription',
        'start_date_time',
        'end_date_time',
        'vendor_id',
        'priority',
        'priority_time',
        'requsted_pu_time',
        'pickup_address',
        'special_assistant_id',
        'route_id',
        'is_payment_recieved',
        'total_ride_time',
        'ride_end_time',
        'ride_arrived_time',
        'ride_start_time',
        'scheduled_time',
        'subscription_scheduled_time',
        'city_longitude',
        'city_latitude',
        'description',
        'customer_address_checked',
        'enter_price',
        'notes',
        'calculated_base_price',
        'final_price',
        'special_assistant_price',
        'pricing_type',
        'from',
        'to',
        'price_per_mile',
        'fixed_price',
        'visit_price',
        'base_price_raw',
        'range_wise_price',
    ];

    protected $guarded = [
        'id',
        'card_number',
        'strip_id',
        'stripe_token',
        'created_by',
        'otp'
    ];

    protected static $status = [1 => "Pending", 2 => "In Progress", 3 => "Accepted", 4 => "Active", 5 => "Arriving", 6 => "Arrived", 7 => "Canceled", 8 => "Completed", 9 => "upcoming", 10 => "New Ride Requested", 11 => "Scheduled", 12 => "On Hold", 13 => "Rejected",];

    protected $dates = [
        'job_date',
        'created_at',
        'updated_at',
    ];

    protected $appends = ['resource_url', 'route_url', 'signature_url', 'status_name', 'signature_driver_url', 'document_url', 'documentapp_url', 'canceljob_url', 'completejob_url', 'cancel_policy', 'original_job_id'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/jobs/' . $this->getKey());
    }

    public function getCancelJobUrlAttribute()
    {
        return url('/admin/jobs/' . $this->getKey() . '/cancel/job');
    }

    public function getCompleteJobUrlAttribute()
    {
        return url('/admin/jobs/' . $this->getKey() . '/cancel/job');
    }

    public function getSignatureUrlAttribute()
    {
        if (isset($this->getThumbs200ForCollection('signature')[0]['url']))
            return $this->getThumbs200ForCollection('signature')[0]['url'];
        else
            return '';
    }

    public function getSignatureDriverUrlAttribute()
    {
        if (isset($this->getThumbs200ForCollection('signature_image_driver')[0]['url']))
            return $this->getThumbs200ForCollection('signature_image_driver')[0]['url'];
        else
            return '';
    }

    public function getDocumentUrlAttribute()
    {
        if (isset($this->getThumbs200ForCollection('document')[0]['url']))
            return $this->getThumbs200ForCollection('document')[0]['url'];
        else
            return '';
    }

    public function getDocumentAppUrlAttribute()
    {
        if (isset($this->getThumbs200ForCollection('documentapp')[0]['url']))
            return $this->getThumbs200ForCollection('documentapp')[0]['url'];
        else
            return '';
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('signature')->accepts('signature/*');
        $this->addMediaCollection('signature_image_driver')->accepts('signature_image_driver/*');
        $this->addMediaCollection('document');
        $this->addMediaCollection('documentapp');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb_200') // 👈 this is required
            ->width(200)
            ->height(200)
            ->performOnCollections('signature');


        $this->autoRegisterThumb200();

        $this->addMediaConversion('detail_hd')
            ->width(1000)
            ->height(500)
            ->performOnCollections('signature');

        $this->addMediaConversion('detail_hd')
            ->width(1000)
            ->height(500)
            ->performOnCollections('signature_image_driver');
    }

    public function getOriginalJobIdAttribute()
    {
        return $this->parent_job_id ?? $this->id;
    }



    public function getRouteUrlAttribute()
    {
        return url('/admin/jobs/' . $this->getKey() . '/route');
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

    public function getSpecialAssistantNamesAttribute()
    {
        if (!$this->special_assistant_id) {
            return [];
        }

        $ids = explode(',', $this->special_assistant_id);
        return SpecialAssistance::whereIn('id', $ids)->pluck('name')->toArray();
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

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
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

    // public function generateInvoice()
    // {
    //     if ($this->invoice) {
    //         return $this->invoice->load('job.service', 'job.vendor', 'job.provider', 'job.customer');
    //     }

    //     $totalAmount = (float)$this->price;
    //     // dd($totalAmount);
    //     $invoiceNumber = 'INV-' . strtoupper(uniqid());


    //     // dd($this->provider_ids);
    //     $vendor_set_price = VendorSetPricing::where('provider_id', $this->provider_ids)
    //         ->where('vendor_id', $this->vendor_id)
    //         ->where('service_id', $this->service_id)
    //         // ->where('from', '<=', (float)$this->total_distance)
    //         // ->where('to', '>=', (float)$this->total_distance)
    //         ->first();
    //         // dd($vendor_set_price);
    //     if ($vendor_set_price) {
    //         // dd("ok");
    //         $invoice = Invoice::create([
    //             'job_id' => $this->id,
    //             'provider_id' => $this->provider_ids,
    //             'vendor_id' => $this->vendor_id,
    //             'total_amount' => (float) ($totalAmount ?? 0),
    //             'invoice_number' => $invoiceNumber,
    //             'price_type' => $vendor_set_price->price_type ?? "",
    //             'from' => $vendor_set_price->from ?? "",
    //             'to' => $vendor_set_price->to ?? "",
    //             'price' => $vendor_set_price->price ?? "",
    //             'base_price' => $vendor_set_price->base_price ?? "",
    //             'visit_price' => $vendor_set_price->visit_price ?? "",
    //             'price_per_mile' => $vendor_set_price->price_per_mile ?? "",
    //             'fixed_price' => $vendor_set_price->fixed_price ?? "",
    //             'invoice_date' => now(),
    //         ]);
    //     } else {
    //         // Fallback logic
    //         $fallbackPricing = DB::table('vendor_set_pricing')
    //             ->whereNull('provider_id')
    //             ->whereNull('vendor_id')
    //             ->whereNull('special_assistant_id')
    //             ->where('created_by', 1)
    //             ->where('service_id', $this->service_id)
    //             ->first();  // Use first() instead of get() for a single record

    //         $invoice = Invoice::create([
    //             'job_id' => $this->id,
    //             'provider_id' => $this->provider_ids,
    //             'vendor_id' => $this->vendor_id,
    //             'total_amount' => (float) ($totalAmount ?? 0),
    //             'invoice_number' => $invoiceNumber,
    //             'price_type' => $fallbackPricing->price_type ?? "",
    //             'from' => $fallbackPricing->from ?? "",
    //             'to' => $fallbackPricing->to ?? "",
    //             'price' => $fallbackPricing->price ?? "",
    //             'base_price' => $fallbackPricing->base_price ?? "",
    //             'visit_price' => $fallbackPricing->visit_price ?? "",
    //             'price_per_mile' => $fallbackPricing->price_per_mile ?? "",
    //             'fixed_price' => $fallbackPricing->fixed_price ?? "",
    //             'invoice_date' => now(),
    //         ]);
    //     }


    //     $invoice->vendor_set_price = $vendor_set_price;

    //     $invoice->load('job.service', 'job.vendor', 'job.provider', 'job.customer');

    //     return $invoice;
    // }

    public function generateInvoice()
    {
        if ($this->invoice) {
            return $this->invoice->load('job.service', 'job.vendor', 'job.provider', 'job.customer');
        }

        $totalDistance = (float) filter_var($this->total_distance, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $basePrice = 0;

        // Find nearest city based on customer lat/lon
        $city = DB::table('city')
            ->select('id', 'latitude', 'longitude', 'name')
            ->orderByRaw("ST_Distance_Sphere(
                        point(longitude, latitude),
                        point(?, ?)
                    )", [$this->customer_lon, $this->customer_lat])
            ->where('created_by', $this->created_by) // Or `$this->admin_id` as per your system
            ->first();

        $cityId = $city->id ?? null;

        // Try exact vendor pricing first
        $vendorPricing = DB::table('vendor_set_pricing')
            ->where('provider_id', $this->provider_ids)
            ->where('vendor_id', $this->vendor_id)
            ->where('city', $cityId)
            ->where('service_id', $this->service_id)
            ->where('status', 1)
            ->get();

        if ($vendorPricing->isEmpty()) {
            // Fallback to default pricing
            $vendorPricing = DB::table('vendor_set_pricing')
                ->whereNull('provider_id')
                ->whereNull('vendor_id')
                ->whereNull('special_assistant_id')
                ->where('created_by', 1)
                ->where('service_id', $this->service_id)
                ->get();
        }

        // dd($vendorPricing);

        foreach ($vendorPricing as $pricing) {
            if ($pricing->price_type == 'Fixed') {
                $basePrice = $pricing->fixed_price ?? 0;
            } elseif ($pricing->price_type == 'Range Wise') {
                if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
                    $basePrice = $pricing->price;
                }
            } elseif ($pricing->price_type == 'Time & Distance') {
                $distanceInMiles = $totalDistance;
                $basePrice = ($pricing->base_price ?? 0) + ($pricing->visit_price ?? 0) + ($distanceInMiles * ($pricing->price_per_mile ?? 0));
            }
        }

        // Add special assistant pricing if applicable
        if (!empty($this->special_assistant_id)) {
            $specialPricing = DB::table('vendor_set_pricing')
                ->whereNull('provider_id')
                ->whereNull('vendor_id')
                ->whereNull('created_by')
                ->where('special_assistant_id', $this->special_assistant_id)
                ->where('service_id', $this->service_id)
                ->first();

            if ($specialPricing) {
                $basePrice += $specialPricing->fixed_price ?? 0;
            }
        }

        $invoiceNumber = 'INV-' . strtoupper(uniqid());

        $invoice = Invoice::create([
            'job_id' => $this->id,
            'provider_id' => $this->provider_ids,
            'vendor_id' => $this->vendor_id,
            'total_amount' => round($basePrice, 2),
            'invoice_number' => $invoiceNumber,
            'price_type' => $vendorPricing->first()->price_type ?? '',
            'from' => $vendorPricing->first()->from ?? null,
            'to' => $vendorPricing->first()->to ?? null,
            'price' => $vendorPricing->first()->price ?? null,
            'base_price' => $vendorPricing->first()->base_price ?? null,
            'visit_price' => $vendorPricing->first()->visit_price ?? null,
            'price_per_mile' => $vendorPricing->first()->price_per_mile ?? null,
            'fixed_price' => $vendorPricing->first()->fixed_price ?? null,
            'invoice_date' => now(),
        ]);

        return $invoice->load('job.service', 'job.vendor', 'job.provider', 'job.customer');
    }




    public function feedbacks()
    {
        return $this->hasMany(CustomerFeedback::class, 'job_id', 'id');
    }
}
