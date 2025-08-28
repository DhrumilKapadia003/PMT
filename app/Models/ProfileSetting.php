<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Brackets\Translatable\Traits\HasTranslations;
use Brackets\Media\HasMedia\ProcessMediaTrait;
use Brackets\Media\HasMedia\AutoProcessMediaTrait;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Brackets\Media\HasMedia\HasMediaCollectionsTrait;
use Brackets\Media\HasMedia\HasMediaThumbsTrait;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;
use Brackets\AdminAuth\Models\AdminUser;


class ProfileSetting extends Model implements HasMedia, Auditable
{
    use AuditableTrait;
    use HasTranslations;
    use ProcessMediaTrait;
    use AutoProcessMediaTrait;
    use HasMediaCollectionsTrait;
    use HasMediaThumbsTrait;
    protected $fillable = [
        'provider_id',
        'vendor_id',
        'admin_id',
        'provider_name',
        'primary_phone_number',
        'secondary_phone_number',
        'primary_voice_number',
        'secondary_voice_number',
        'primary_email_address',
        'secondary_email_address',
        'fax_number',
        'medicaid_id',
        'tax_id',
        'npi_number',
        'description',
        'logo',
        'business_type',
        'payment_method',
        'currency_format',
        'tax_rate',
        'billing_address',
        'language',
        'date_format',
        'time_format',
        'time_zone',
        'zipcode',

    ];


    protected $dates = [
        'created_at',
        'updated_at',

    ];
    // these attributes are translatable
    public $translatable = [
        'business_type',

    ];

    protected $appends = ['resource_url', 'image_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/profile-settings/' . $this->getKey());
    }
    public function getImageUrlAttribute()
    {
        if (isset($this->getThumbs200ForCollection('image')[0]['url']))
            return $this->getThumbs200ForCollection('image')[0]['url'];
        else
            return '';
    }

    public function getAvatarThumbUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('avatar', 'thumb_150') ?: null;
    }

    public function registerMediaCollections(): void
    {
        // $this->addMediaCollection('image')->accepts('image/jpg', 'image/png');
        $this->addMediaCollection('image')
            ->acceptsMimeTypes(['image/jpeg','image/png','image/gif','image/webp'])
            ->maxFilesize(5*1024*1024);
        // $this->addMediaCollection('image')->maxNumberOfFiles(10);
    }
    public function registerMediaConversions(Media $media = null): void
    {
        $this->autoRegisterThumb200();
        $this->addMediaConversion('detail_hd')
            ->width(1000)
            ->height(500)
            ->performOnCollections('image');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class, 'provider_id');
    }

    public function admin()
    {
        return $this->belongsTo(AdminUser::class, 'admin_id');
    }
}
