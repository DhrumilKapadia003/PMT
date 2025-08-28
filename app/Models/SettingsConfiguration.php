<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class SettingsConfiguration extends Model implements Auditable
{
    use AuditableTrait;
    use HasFactory;
    protected $table = 'settings_configurations';

    protected $fillable = ['type', 'value','contact_number','email'];

    public $timestamps = true;
    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
