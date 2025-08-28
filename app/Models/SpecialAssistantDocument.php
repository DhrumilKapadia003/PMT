<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialAssistantDocument extends Model
{
    use HasFactory;

    protected $fillable = ['special_assistant_id', 'document_id', 'document_need_for'];
    protected $table = "special_assistant_document";

    public function specialAssistant()
    {
        return $this->belongsTo(SpecialAssistance::class);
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
