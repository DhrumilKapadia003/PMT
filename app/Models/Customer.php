<?php

namespace App\Models;
//image
use Illuminate\Database\Eloquent\Model;
use Brackets\Media\HasMedia\ProcessMediaTrait;
use Laravel\Sanctum\HasApiTokens;
use Brackets\Media\HasMedia\AutoProcessMediaTrait;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Brackets\Media\HasMedia\HasMediaCollectionsTrait;
use Brackets\Media\HasMedia\HasMediaThumbsTrait;
use Illuminate\Support\Arr;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Customer extends Model implements HasMedia, Auditable
{
    use AuditableTrait;
    use HasApiTokens;
    //image
    use ProcessMediaTrait;
    use AutoProcessMediaTrait;
    use HasMediaCollectionsTrait;
    use HasMediaThumbsTrait;

    protected $fillable = [
        'first_name',
        'last_name',
        'country_code',
        'phone_number',
        'birth_date',
        'gender',
        'address',
        'city',
        'state_id',
        'country_id',
        'postal_code',
        'device_type',
        'language',
        'specialaistantName',
        'currency',
        'last_seen',
        'status',
        'referral_code',
        'invite_code',
        'special_assistant_id',
        'excluded_driver_id',
        'special_assistant_ids',
        'address_name',
        'dob',
        'insurance_plan',
        'notes',
        'user_name',
        'user_email',
        'user_profile_photo',
        'latitude',
        'longitude',
        'special_assistance_id',
        'weight'
    ];

    protected $hidden = ['password', 'remember_token', 'token', 'device_token', 'login_token', 'reset_pass_token', 'salt', 'otp', 'strip_id', 'fcm_token'];
    protected $guarded = [
        'id',
        'password',
        'device_token',
        'login_token',
        'reset_pass_token',
        'salt',
        'otp',
        'strip_id',
        'social_id',
        'fcm_token',
        'wallet_balance',
        'login_status',
        'delete_status',
        'created_by',
        'ssn',
        'user_type',
        'login_type',
        'uid'
    ];
    protected $dates = [
        'birth_date',
        'last_seen',
        'created_at',
        'updated_at',

    ];

    //image -> 'image_url'
    protected $appends = ['resource_url', 'image_url', 'toggle'];

    /* ************************ ACCESSOR ************************* */

    /**
     * Get the resource URL for admin panel
     *
     * @return string
     */
    public function getResourceUrlAttribute()
    {
        return url('/admin/customers/update/' . $this->getKey());
    }

    /**
     * Get the toggle URL for status updates
     *
     * @return string
     */
    public function getToggleAttribute()
    {
        return url('/admin/customers/togglestatusupdate/' . $this->getKey());
    }





    //image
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

    public function specialAssistantIds()
    {
        return $this->belongsTo(SpecialAssistance::class, 'special_assistant_ids');
    }

    public function excludeDriverIds()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class, 'provider_id'); // Adjust foreign key if needed
    }


    // public function findForToken($token)
    // {
    //     return $this->where('token', $token)->first();
    // }

}
