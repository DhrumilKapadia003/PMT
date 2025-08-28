<?php

namespace App\Exports;

use App\Models\Job;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class ReportExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        // Start with the base Job query
        $query = Job::query();

        // Apply the same filters that were used for the table

        if ($this->request->filled('date_start')) {
            $dateStart = Carbon::parse($this->request->input('date_start'))->startOfDay();
            $query->where('created_at', '>=', $dateStart);
        }

        if ($this->request->filled('date_end')) {
            $dateEnd = Carbon::parse($this->request->input('date_end'))->endOfDay();
            $query->where('created_at', '<=', $dateEnd);
        }

        if ($this->request->filled('vendor_id')) {
            $query->where('vendor_id', $this->request->input('vendor_id'));
        }

        if ($this->request->filled('driver_id')) {
            $query->where('driver_id', $this->request->input('driver_id'));
        }

        if ($this->request->filled('status')) {
            $query->where('status', $this->request->input('status'));
        }

        if ($this->request->filled('job_date')) {
            $jobDate = \Carbon\Carbon::parse($this->request->input('job_date'))->format('Y-m-d H:i:s');
            $query->where('job_date', $jobDate);
        }
        // dd($query->get());

        return $query->with(['route', 'driver'])
            ->get(['id', 'route_id', 'created_at', 'driver_id', 'status']);
    }

    public function headings(): array
    {
        return ['ID', 'Route Name', 'Request Date', 'Driver', 'Status'];
    }
}
