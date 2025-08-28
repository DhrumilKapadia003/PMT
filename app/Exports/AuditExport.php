<?php

namespace App\Exports;

use OwenIt\Auditing\Models\Audit;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class AuditExport implements FromCollection, WithHeadings, WithMapping
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $authUserId = auth()->user()->id;

        $query = Audit::with('user');

        if ($authUserId != 1) {
            $query->where('user_id', $authUserId);
        }

        // Apply filters from request
        $allowedEvents = ['created', 'updated', 'deleted', 'restored'];

        if ($this->request->filled('event') && in_array($this->request->event, $allowedEvents)) {
            $query->where('event', $this->request->event);
        } else {
            $query->whereIn('event', $allowedEvents);
        }

        if ($this->request->filled('user_name')) {
            $query->whereHas('user', function ($q) {
                $q->where('first_name', 'LIKE', '%' . $this->request->user_name . '%');
            });
        }

        if ($this->request->filled('role')) {
            $query->whereHas('user.roles', function ($q) {
                $q->where('name', $this->request->role);
            });
        }

        if ($this->request->filled('date')) {
            $query->whereDate('created_at', $this->request->date);
        }

        return $query->latest()->get();
    }



    public function map($audit): array
    {
        return [
            $audit->id,
            $audit->user?->first_name ?? '-',
            $this->getUserRoles($audit->user),
            ucfirst($audit->event ?? '-'),
            class_basename($audit->auditable_type ?? '-') ?? '-',
            $this->formatJson($audit->old_values),
            $this->formatJson($audit->new_values),
            $audit->ip_address ?? '-',
            $audit->created_at ? Carbon::parse($audit->created_at)->format('d-m-Y H:i:s') : '-',
        ];
    }

    public function headings(): array
    {
        return ['ID', 'User', 'Role', 'Event', 'Model', 'Old Values', 'New Values', 'IP Address', 'Date'];
    }

    private function formatJson($jsonData)
    {
        if (empty($jsonData) || !is_array($jsonData)) {
            return '-';
        }

        return collect($jsonData)
            ->map(fn($value, $key) => "{$key}: " . ($value === null || $value === '' ? '-' : $value))
            ->implode(', ');
    }


    private function getUserRoles($user)
    {
        if (!$user || $user->roles->isEmpty()) {
            return 'N/A';
        }

        return $user->roles->pluck('name')->implode(', ');
    }
}
