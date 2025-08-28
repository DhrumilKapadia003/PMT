<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PluggableJob\BulkDestroyPluggableJob;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Requests\Admin\PluggableJob\DestroyPluggableJob;
use App\Http\Requests\Admin\PluggableJob\IndexPluggableJob;
use App\Http\Requests\Admin\PluggableJob\StorePluggableJob;
use App\Http\Requests\Admin\PluggableJob\UpdatePluggableJob;
use App\Models\Customer;
use App\Models\PluggableJob;
use App\Models\Vendor;
use Brackets\AdminListing\Facades\AdminListing;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class PluggableJobsController extends Controller
{
    public function index(IndexPluggableJob $request)
    {
        $user_id = auth()->guard('admin')->user()->id;

        // Tab 1
        $data = AdminListing::create(PluggableJob::class)
            ->processRequestAndGet(
                $request,
                ['id', 'customer_id', 'pickup_address', 'drop_address', 'notes', 'qr_svg_path', 'status'],
                ['id', 'pickup_address', 'drop_address', 'notes', 'status', 'customers.first_name', 'customers.last_name'],
                function ($query) use ($user_id, $request) {
                    $query->leftJoin('customers', 'pluggable_jobs.customer_id', '=', 'customers.id')
                        ->select('pluggable_jobs.*', 'customers.first_name as customer_first_name', 'customers.last_name as customer_last_name');

                    if ($user_id != 1) {
                        $query->where('pluggable_jobs.created_by', $user_id);
                    }

                    if ($request->has('status') && $request->status !== '') {
                        $query->where('pluggable_jobs.status', (int) $request->status);
                    }
                }
            );

        $data->load('customer', 'driver', 'scanPluggableJob');
        // tab 2
        $scannedJobs = \App\Models\ScanPluggableJob::with([
            'driver.pluggableJobs',
            'pluggableJob'
        ])
            ->whereNotNull('driver_id')
            ->latest()
            ->get();

        // tab 3

        $jobGroups = \App\Models\ScanPluggableJob::with(['driver', 'pluggableJob'])
            ->whereNotNull('scan_group_id')
            ->orderBy('scan_group_id')
            ->get()
            ->unique(function ($item) {
                // Unique by scan_group_id + job_id
                return $item->scan_group_id . '-' . $item->job_id;
            })
            ->groupBy('scan_group_id');

            // dd($jobGroups);


        // $groupCounter = 1;
        // $currentGroup = [];

        // foreach ($scannedJobs->sortBy('created_at') as $scan) {
        //     if (count($currentGroup) === 0) {
        //         $currentGroup[] = $scan;
        //         continue;
        //     }

        //     $prevScan = end($currentGroup);

        //     // Group if same driver and within 10 minutes of previous scan
        //     if (
        //         $scan->driver_id === $prevScan->driver_id &&
        //         $scan->created_at->diffInMinutes($prevScan->created_at) <= 10
        //     ) {
        //         $currentGroup[] = $scan;
        //     } else {
        //         $jobGroups[$groupCounter++] = $currentGroup;
        //         $currentGroup = [$scan];
        //     }
        // }

        // Add last group
        // if (count($currentGroup)) {
        //     $jobGroups[$groupCounter++] = $currentGroup;
        // }

        if ($request->ajax()) {
            return $request->has('bulk')
                ? ['bulkItems' => $data->pluck('id')]
                : ['data' => $data];
        }

        $scannedJobsGrouped = $scannedJobs->groupBy('driver_id');
        // dd($scannedJobsGrouped);
        return view('admin.pluggable-job.index', [
            'data' => $data,
            'scannedJobsGrouped' => $scannedJobsGrouped,
            'jobGroups' => $jobGroups,
        ]);
    }



    public function create()
    {
        $this->authorize('admin.pluggable-job.create');
        $id = auth()->guard('admin')->user()->id;

        if (auth()->user()->hasRole('Vendor')) {
            $customers = Customer::where('created_by', $id)
                ->where('status', 1)
                ->select('id', DB::raw("CONCAT(first_name, ' ', last_name) AS name"), 'first_name', 'last_name', 'address_name')
                ->get();
        } else {
            $query = Customer::query()->where('status', 1);
            if ($id != 1) {
                $query->where('created_by', $id);
            }

            $customers = $query->select('id', DB::raw("CONCAT(first_name, ' ', last_name) AS name"), 'first_name', 'last_name', 'address_name')->get();
        }

        return view('admin.pluggable-job.create', ['customers' => $customers]);
    }

    public function store(StorePluggableJob $request)
    {

        $user_id = auth()->guard('admin')->user()->id;
        $sanitized = $request->getSanitized();

        if (is_array($sanitized['customer_id'])) {
            $sanitized['customer_id'] = $sanitized['customer_id']['id'] ?? null;
        }

        $sanitized['created_by'] = $user_id;
        $sanitized['status'] = 0;

        $pluggableJob = PluggableJob::create($sanitized);

        $pluggableJob->load('customer:id,first_name,last_name,address');

        $qrData = [
            'job' => $pluggableJob->toArray(),
            'customer' => $pluggableJob->customer ? [
                'first_name' => $pluggableJob->customer->first_name,
                'last_name'  => $pluggableJob->customer->last_name,
                'address'    => $pluggableJob->customer->address,
            ] : null,
        ];

        $qrString = json_encode($qrData, JSON_UNESCAPED_UNICODE);
        $qrSvg = QrCode::format('svg')->size(300)->generate($qrString);

        $qrCodeString = 'JOB-' . $pluggableJob->id . '-' . \Str::random(6);
        $fileName = 'pluggable_job_qr_' . $pluggableJob->id . '.svg';
        $qrPath = 'qr_codes/' . now()->format('Y-m') . '/' . $fileName;

        Storage::disk('public')->put($qrPath, $qrSvg);

        $pluggableJob->update([
            'qr_code' => $qrCodeString,
            'qr_svg_path' => $qrPath,
        ]);

        return $request->ajax()
            ? ['redirect' => url('admin/pluggable-jobs'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')]
            : redirect('admin/pluggable-jobs');
    }


    public function edit(PluggableJob $pluggableJob)
    {
        $this->authorize('admin.pluggable-job.edit', $pluggableJob);
        $id = auth()->guard('admin')->user()->id;

        if (auth()->user()->hasRole('Vendor')) {
            $customers = Customer::where('created_by', $id)
                ->where('status', 1)
                ->select('id', DB::raw("CONCAT(first_name, ' ', last_name) AS name"), 'first_name', 'last_name')
                ->get();
        } else {
            $query = Customer::query()->where('status', 1);
            if ($id != 1) {
                $query->where('created_by', $id);
            }

            $customers = $query->select('id', DB::raw("CONCAT(first_name, ' ', last_name) AS name"), 'first_name', 'last_name')->get();
        }

        $pluggableJob->load('customer');

        return view('admin.pluggable-job.edit', [
            'pluggableJob' => $pluggableJob,
            'customers' => $customers,
        ]);
    }

    public function update(UpdatePluggableJob $request, PluggableJob $pluggableJob)
    {
        $sanitized = $request->getSanitized();

        if (is_array($sanitized['customer_id'])) {
            $sanitized['customer_id'] = $sanitized['customer_id']['id'] ?? null;
        }

        $pluggableJob->update($sanitized);

        return $request->ajax()
            ? ['redirect' => url('admin/pluggable-jobs'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')]
            : redirect('admin/pluggable-jobs');
    }

    public function destroy(DestroyPluggableJob $request, PluggableJob $pluggableJob)
    {
        $pluggableJob->delete();

        return $request->ajax()
            ? response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')])
            : redirect()->back();
    }

    public function bulkDestroy(BulkDestroyPluggableJob $request): Response
    {
        DB::transaction(function () use ($request) {
            collect($request->data['ids'])->chunk(1000)->each(function ($chunk) {
                PluggableJob::whereIn('id', $chunk)->delete();
            });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }

    public function downloadQrPdf($id)
    {
        $job = PluggableJob::findOrFail($id);

        if (!$job->qr_svg_path) {
            abort(404, 'QR Code not available.');
        }

        $pdf = Pdf::loadView('admin.pluggable-job.qr_pdf', ['job' => $job]);

        return $pdf->download("Job-{$job->id}-QRCode.pdf");
    }
}
