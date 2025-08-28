<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class ServiceDocuments extends Model implements Auditable
{
    use AuditableTrait;
    use HasFactory;

    protected $fillable = ['service_id', 'document_id', 'document_need_for'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function document()
    {
        return $this->belongsTo(DriverDocument::class);
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
