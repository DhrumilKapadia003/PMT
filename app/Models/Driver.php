<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditableTrait;
use Laravel\Passport\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Spatie\MediaLibrary\HasMedia;
use Brackets\Media\HasMedia\HasMediaThumbsTrait;
use Brackets\Media\HasMedia\AutoProcessMediaTrait;
use Brackets\Media\HasMedia\HasMediaCollectionsTrait;
use Brackets\Media\HasMedia\ProcessMediaTrait;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\MediaLibrary\MediaCollections\Models\Media;


class Driver extends Authenticatable implements Auditable, HasMedia
{
    use AuditableTrait;
    use SoftDeletes;
    use ProcessMediaTrait;
    use AutoProcessMediaTrait;
    use HasMediaCollectionsTrait;
    use HasMediaThumbsTrait;
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'employee_type',
        'first_name',
        'last_name',
        'middle_name',
        'business_name',
        'business_address',
        'main_line_phone',
        'business_tdlr',
        'business_ein',
        'agent_contact_info',
        'hear_about_tug',
        'request_territory',
        'dispatch_system',
        'year_business',
        'electronic_signature',
        'social_type',
        'email',
        'country_code',
        'phone_number',
        'birth_date',
        'gender',
        'driver_certificate',
        'phone_verified',
        'email_verified',
        'service_ids',
        'availble_slots',
        'address',
        'city',
        'state_id',
        'country_id',
        'postal_code',
        'device_type',
        'language',
        'service_description',
        'currency',
        'last_seen',
        'payment_email',
        'account_holder_name',
        'bank_name',
        'bank_location',
        'bank_code',
        'bank_account_number',
        'profile_description',
        'status',
        'check_all',
        'bank_state_id',
        'referral_code',
        'invite_code',
        'age',
        'license_number',
        'expiry_date',
        'contract_start_date',
        'contract_end_date',
        'working_hours',
        'salary',
        'service_id',
        'service_ids',
        'is_service_kids',
        'salary_type',
        'special_assistant_id',
        'provider_id',
        'role_id',
        'is_driver_online',
        'latitude',
        'longitude',
        'is_on_special_assistance',
        'is_created_from',
        'special_assistant_ids',
        'geo_location_id',
        'is_job_applicant',
        'is_applicant',
        'prefer_type'
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'device_token',
        'login_token',
        'reset_pass_token',
        'salt',
        'otp',
        'ssn',
        'token',
        'fcm_token',
        'social_id'
    ];

    protected $guarded = [
        'id',
        'password',
        'device_token',
        'login_token',
        'reset_pass_token',
        'salt',
        'otp',
        'ssn',
        'token',
        'fcm_token',
        'social_id',
        'wallet_balance',
        'login_status',
        'driver_pin',
        'payroll_number',
        'created_by',
        'assistant_pin'
    ];

    protected $dates = [
        'birth_date',
        'last_seen',
        'created_at',
        'updated_at',
    ];
    protected $casts = [
        'is_applicant' => 'boolean',
    ];

    protected $appends = ['resource_url', 'manage_document', 'manage_bankdetails', 'driver_availiblity', 'driverattendanceon_url', 'driver_geolocation'];


    /* ************************ ACCESSOR ************************* */

    /**
     * Get the resource URL for admin panel
     *
     * @return string
     */
    public function getResourceUrlAttribute()
    {
        return url('/admin/drivers/' . $this->getKey());
    }

    /**
     * Get the manage document URL
     *
     * @return string
     */
    public function getManageDocumentAttribute()
    {
        return url('/admin/drivers/' . $this->getKey() . '/driver-proofs');
    }

    /**
     * Get the manage bank details URL
     *
     * @return string
     */
    public function getManageBankdetailsAttribute()
    {
        return url('/admin/bank-details/' . $this->getKey() . '/edit');
    }

    public function getDriverAvailiblityAttribute()
    {
        return url('/admin/driver/' . $this->getKey() . '/driver-availiblities');
    }

    // Images
    public function getImageUrlAttribute()
    {
        if (isset($this->getThumbs200ForCollection('image')[0]['url']))
            return $this->getThumbs200ForCollection('image')[0]['url'];
        else
            return '';
    }
    public function registerMediaCollections(): void
    {
        // $this->addMediaCollection('image')->accepts('image/jpg', 'image/png');
        $this->addMediaCollection('image')
            ->acceptsMimeTypes(['image/jpeg','image/png','image/gif','image/webp'])
            ->maxFilesize(5*1024*1024);
    }
    public function registerMediaConversions(Media $media = null): void
    {
        $this->autoRegisterThumb200();
        $this->addMediaConversion('detail_hd')
            ->width(1000)
            ->height(500)
            ->performOnCollections('image');
    }

    // Images Over

    public function specialAssistantId()
    {
        return $this->belongsTo(SpecialAssistance::class, 'special_assistant_ids');
    }

    public function serviceIds()
    {
        return $this->belongsTo(Service::class, 'service_ids');
    }

    public function getServiceNamesAttribute()
    {
        if (!$this->service_ids) return [];

        $ids = explode(',', $this->service_ids);
        return Service::whereIn('id', $ids)->pluck('service_name')->toArray();
    }

    // Accessor for special assistant names
    public function getSpecialAssistantNamesAttribute()
    {
        if (!$this->special_assistant_ids) return [];

        $ids = explode(',', $this->special_assistant_ids);
        return SpecialAssistance::whereIn('id', $ids)
            ->pluck('name')
            ->toArray();
    }


    public function toArray()
    {
        $array = parent::toArray();
        array_walk_recursive($array, function (&$value) {
            $value = $value ?? '';
        });
        return $array;
    }


    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
    public function attendances()
    {
        return $this->hasMany(DailyAttendance::class, 'driver_id');
    }

    public function getDriverAttendanceonUrlAttribute()
    {
        $date = request()->get('date'); // Get the 'date' parameter from the query string
        return url('/admin/drivers/' . $this->getKey() . '/punch-reports' . ($date ? '?date=' . $date : ''));
    }
    public function getDriverGeolocationAttribute()
    { // Get the 'date' parameter from the query string
        return url('/admin/driver/' . $this->getKey() . '/geo-locations/create');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }

    public function driverProofs()
    {
        return $this->hasMany(\App\Models\DriverProof::class, 'driver_id');
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class, 'provider_id');
    }

    public function scannedJobs()
    {
        return $this->hasMany(PluggableJob::class, 'driver_id');
    }

    public function pluggableJobs()
    {
        return $this->hasMany(PluggableJob::class, 'driver_id');
    }
}
