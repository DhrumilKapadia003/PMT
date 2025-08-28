<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class InspectionAnswer extends Model implements Auditable
{
    use AuditableTrait;
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'inspection_form_id',
        'job_id',
        'answers',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function inspectionForm()
    {
        return $this->belongsTo(InspectionForm::class);
    }

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
