<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Brackets\Media\HasMedia\ProcessMediaTrait;
use Brackets\Media\HasMedia\AutoProcessMediaTrait;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Arr;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

// use Illuminate\Database\Eloquent\Model;
// use Brackets\Media\HasMedia\ProcessMediaTrait;
// use Brackets\Media\HasMedia\AutoProcessMediaTrait;
// use Brackets\Media\HasMedia\HasMediaCollectionsTrait;
// use Spatie\MediaLibrary\HasMedia;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Brackets\Media\HasMedia\HasMediaCollectionsTrait;
use Brackets\Media\HasMedia\HasMediaThumbsTrait;

class Assistant extends Authenticatable implements Auditable, HasMedia
{
    use ProcessMediaTrait;
    use AutoProcessMediaTrait;
    use HasMediaCollectionsTrait;
    use HasMediaThumbsTrait;
    use AuditableTrait;

    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'assistant';

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'dob',
        'age',
        'driver_license_number',
        'home_address',
        'phone_number',
        'email',
        'contract_start_date',
        'contract_end_date',
        'salary_type',
        'salary',
        'services_provided',
        'schedule',
        'special_assistant_id',
        'role_id',
        'country_code',
        'is_on_special_assistance',
        'account_holder_name',
        'bank_name',
        'bank_code',
        'bank_account_number',
        'is_assistant_online',
        'longitude',
        'latitude',
        'bank_location',
        'special_assistant_ids'
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'ssn',
        'fcm_token',
        'otp',
        'token'
    ];

    protected $guarded = [
        'id',
        'password',
        'ssn',
        'fcm_token',
        'otp',
        'token',
        'assistant_pin',
        'payroll_number',
        'created_by'
    ];

    protected $dates = [
        'dob',
        'contract_start_date',
        'contract_end_date',
        'created_at',
        'updated_at',
    ];

    protected $appends = ['resource_url', 'assistancecertification_url', 'assistant_availiblity', 'image_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/assistants/' . $this->getKey());
    }

    public function getAssistantAvailiblityAttribute()
    {
        return url('/admin/assistant/' . $this->getKey() . '/assistant-availbilities');
    }

    public function getAssistanceCertificationUrlAttribute()
    {
        return url('/admin/assistants/' . $this->getKey() . '/assistant-certificates');
    }

    public function getImageUrlAttribute()
    {
        if (isset($this->getThumbs200ForCollection('assistant_image')[0]['url']))
            return $this->getThumbs200ForCollection('assistant_image')[0]['url'];
        else
            return '';
    }

    public function registerMediaCollections(): void
    {
        //avatar assistant_image
        // dd($this->addMediaCollection('assistant_image')->accepts('image/*'));
        $this->addMediaCollection('assistant_image')
            ->acceptsMimeTypes(['image/jpeg','image/png','image/gif','image/webp'])
            ->maxFilesize(1*1024*1024);
        $this->addMediaCollection('contract_document')->acceptsMimeTypes(['application/*',]);
        $this->addMediaCollection('hr_document')->acceptsMimeTypes(['application/*']);
    }

    public function registerMediaConversions(Media $media = null): void
    {
        // dd($media); avatar assistant_image
        $this->autoRegisterThumb200();

        $this->addMediaConversion('detail_hd')
            ->width(1000)
            ->height(500)
            ->performOnCollections('assistant_image');
    }

    public function specialAssistantId()
    {
        return $this->belongsTo(SpecialAssistance::class, 'special_assistant_id');
    }

    public function servicesProvided()
    {
        return $this->belongsTo(ServiceCategory::class, 'services_provided');
    }

    public function toArray()
    {
        $array = parent::toArray();
        array_walk_recursive($array, function (&$value) {
            $value = $value ?? '';
        });
        return $array;
    }

    //multiselect
    // public function getServicesProvidedAttribute($value)
    // {
    //     return array_map('intval', explode(',', $value));
    // }

    // public function setServicesProvidedAttribute($value)
    // {
    //     $this->attributes['services_provided'] = implode(',', Arr::wrap($value));
    // }

    // public function servicecategories()
    // {
    //     return $this->belongsToMany(ServiceCategory::class, 'services_provided');
    // }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function availabilities()
    {
        return $this->hasMany(AssistantAvailbility::class, 'assistant_id');
    }
    public function specialAssistantIds()
    {
        return $this->belongsTo(SpecialAssistance::class, 'special_assistant_ids');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
