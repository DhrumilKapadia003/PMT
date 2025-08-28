<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class InspectionForm extends Model implements Auditable
{
    use AuditableTrait;
    protected $table = 'inspection_form';

    protected $fillable = [
        'service_id',
        'questions',
        'questions_type',
        'status',
        'checkbox_question',
        'status_type',
        'critical_checkbox_options',
        'is_critical'
    ];


    protected $dates = [
        'created_at',
        'updated_at',

    ];

    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/inspection-forms/'.$this->getKey());
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }


}
