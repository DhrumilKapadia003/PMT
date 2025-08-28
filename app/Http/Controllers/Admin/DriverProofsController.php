<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DriverProof\BulkDestroyDriverProof;
use App\Http\Requests\Admin\DriverProof\DestroyDriverProof;
use App\Http\Requests\Admin\DriverProof\IndexDriverProof;
use App\Http\Requests\Admin\DriverProof\StoreDriverProof;
use App\Http\Requests\Admin\DriverProof\UpdateDriverProof;
use App\Models\Provider;
use Carbon\Carbon;
use App\Models\DriverProof;
use App\Models\Driver;
use App\Models\DriverDocument;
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
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminNotification;
use App\Models\NewNotificationSetting;
use App\Services\FCMService;
use Illuminate\Support\Facades\Log;

class DriverProofsController extends Controller
{

    protected $fcmService;

    public function __construct(FCMService $fcmService)
    {
        $this->fcmService = $fcmService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param IndexDriverProof $request
     * @return array|Factory|View
     */
    public function index($id, IndexDriverProof $request)
    {
        $admin = auth()->guard('admin')->user()->id;
        $data = AdminListing::create(DriverProof::class)->processRequestAndGet(
            $request,
            ['id', 'driver_id', 'document_id', 'expiry_date', 'status', 'created_by', 'issue_date'],
            ['id', 'drivers.first_name', 'drivers.middle_name', 'drivers.last_name', 'driver_documents.document_name'],
            function ($query) use ($id, $admin) {
                $query->join('drivers', 'drivers.id', '=', 'driver_proofs.driver_id')
                    ->join('driver_documents', 'driver_documents.id', '=', 'driver_proofs.document_id');

                if ($admin == 1) {
                    $query->where('driver_id', $id);
                } else {
                    $query->where('driver_id', $id);
                }
            }
        );


        $data->each(function ($item) {
            $punchIn = $item->expiry_date ? Carbon::parse($item->expiry_date) : null;
            $item->formatted_expiry_date = $punchIn ? $punchIn->format('n/j/Y, g:i:s A') : '';
            $document = $item->document;

            if ($document && $document->expire_date_check == 1 && $item->expiry_date) {
                $expiryDate = \Carbon\Carbon::parse($item->expiry_date);
                $daysUntilExpiry = now()->diffInDays($expiryDate, false);

                if ($daysUntilExpiry <= 15) {
                    $item->notify_expiry = true;
                    $item->days_until_expiry = $daysUntilExpiry;
                } else {
                    $item->notify_expiry = false;
                }
            }
        });


        $data->load('driver', 'document');
        // dd($data);

        if ($request->ajax() && !$request->headers->get('referer')) {
            abort(403, 'Direct access to this endpoint is not allowed');
        }

        return view('admin.driver-proof.index', ['data' => $data, 'id' => $id]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create($id)
    {
        $admin = auth()->guard('admin')->user()->id;

        $driver = Driver::findOrFail($id);

        // $documents=DriverDocument::where('status',1)->get();

        // if ($admin != 1) {

        //     $documents = DriverDocument::where('status', 1)
        //         ->where('created_by', $admin)
        //         ->whereNotIn('id', function ($query) use ($id) {
        //             $query->select('document_id')
        //                 ->from('driver_proofs')
        //                 ->where('driver_id', $id);
        //         })
        //         ->get();
        // } else {
        // $documents = DriverDocument::where('status', 1)
        //     ->get(['id', 'document_name', 'expire_date_check']);
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $doc_ids = $provider ? explode(',', $provider->provider_selected_certificates) : [];
            $documents = DriverDocument::whereIn('id', $doc_ids)->where('status', 1)
                ->get(['id', 'document_name', 'expire_date_check']);
        } else {
            $documents = DriverDocument::where('status', 1)
                ->get(['id', 'document_name', 'expire_date_check']);
        }
        // }
        // dd($documents);
        $this->authorize('admin.driver-proof.create');

        return view('admin.driver-proof.create', ['driver' => $driver, 'documents' => $documents, 'id' => $id]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreDriverProof $request
     * @return array|RedirectResponse|Redirector
     */
    // public function store($id,StoreDriverProof $request)
    // {
    //     dd($request->all());
    //     $admin=auth()->guard('admin')->user()->id;
    //     // dd($id);
    //     // Sanitize input
    //     $sanitized = $request->getSanitized();
    //     $sanitized['driver_id']=$id;
    //     $sanitized['created_by']=$admin;
    //     // Store the DriverProof
    //     $driverProof = DriverProof::create($sanitized);

    //     if ($request->ajax()) {
    //         return ['redirect' => url('admin/drivers/'.$id.'/driver-proofs'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
    //     }

    //     return redirect('admin/drivers/'.$id.'/driver-proofs');
    // }

    public function store($id, StoreDriverProof $request)
    {
        // dd($request->all());
        $admin = auth()->guard('admin')->user()->id;
        // Sanitize input
        $sanitized = $request->getSanitized();
        $sanitized['driver_id'] = $id;
        $sanitized['created_by'] = $admin;


        $issue_date = $sanitized['issue_date'] ?? null;

        if ($issue_date) {
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $issue_date)) {
                $parts = explode('/', $issue_date);
                if ((int)$parts[0] > 12) {
                    $sanitized['issue_date'] = Carbon::createFromFormat('d/m/Y', $issue_date)->format('Y-m-d');
                } else {
                    $sanitized['issue_date'] = Carbon::createFromFormat('m/d/Y', $issue_date)->format('Y-m-d');
                }
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $issue_date)) {
                // Already in correct format
                $sanitized['issue_date'] = $issue_date;
            } else {
                $sanitized['issue_date'] = null;
            }
        }

        $expiry_date = $sanitized['expiry_date'] ?? null;

        if ($expiry_date) {
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $expiry_date)) {
                $parts = explode('/', $expiry_date);
                if ((int)$parts[0] > 12) {
                    $sanitized['expiry_date'] = Carbon::createFromFormat('d/m/Y', $expiry_date)->format('Y-m-d');
                } else {
                    $sanitized['expiry_date'] = Carbon::createFromFormat('m/d/Y', $expiry_date)->format('Y-m-d');
                }
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiry_date)) {
                // Already in correct format
                $sanitized['expiry_date'] = $expiry_date;
            } else {
                $sanitized['expiry_date'] = null;
            }
        }

        $driverProof = DriverProof::create($sanitized);
        $driver = Driver::where('id', $id)->first();
        if (isset($driver) && $driver->is_job_applicant == 1) {
            $totalProofs = DB::table('driver_proofs')->where('driver_id', $id)->count();
            $approvedProofs = DB::table('driver_proofs')->where('driver_id', $id)->where('status', 1)->count();

            // If all proofs are approved, update the driver status
            if ($totalProofs > 0 && $totalProofs == $approvedProofs) {
                DB::table('drivers')->where('id', $id)->update(['status' => 1]);
                $preferType = DB::table('drivers')->where('id', $id)->value('prefer_type');
                if (!empty($preferType)) {
                    DB::table('drivers')->where('id', $id)->update(['employee_type' => $preferType]);
                }
            } else {
                DB::table('drivers')->where('id', $id)->update(['status' => 0]);
            }
        }

        $notificationSetting = NewNotificationSetting::where('title', 'Document Added')->where('is_active', true)->first();

        if ($notificationSetting) {
            // Get recipients from the notification setting
            $recipients = DB::table('admin_users')
                ->whereIn('type', json_decode($notificationSetting->recipients))
                ->get();

            if ($recipients->count() > 0) {
                // Send notification to recipients
                Notification::send($recipients, new AdminNotification(
                    $notificationSetting->title,
                    'A new document has been added for Driver ID: ' . $id
                ));
            }
        }

        if ($request->ajax()) {
            return ['redirect' => url('admin/drivers/' . $id . '/driver-proofs'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/drivers/' . $id . '/driver-proofs');
    }


    /**
     * Display the specified resource.
     *
     * @param DriverProof $driverProof
     * @throws AuthorizationException
     * @return void
     */
    public function show(DriverProof $driverProof)
    {
        $this->authorize('admin.driver-proof.show', $driverProof);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param DriverProof $driverProof
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit($id, DriverProof $driverProof)
    {

        $admin = auth()->guard('admin')->user()->id;

        $driver = Driver::findOrFail($id);

        // if ($admin != 1) {
        //     $documents = DriverDocument::where('status', 1)
        //         ->where('created_by', $admin)
        //         // ->where('id',$driverProof->document_id)
        //         ->get();
        // }

        // $driverProof->expiry_date = Carbon::parse($driverProof->expiry_date)->format('d.m.Y');
        // $driverProof->issue_date = Carbon::parse($driverProof->issue_date)->format('d.m.Y');

        // if ($admin == 1) {
        // $documents = DriverDocument::where('status', 1)
        //     ->get(['id', 'document_name', 'expire_date_check']);
        // }
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $doc_ids = $provider ? explode(',', $provider->provider_selected_certificates) : [];
            $documents = DriverDocument::whereIn('id', $doc_ids)->where('status', 1)
                ->get(['id', 'document_name', 'expire_date_check']);
        } else {
            $documents = DriverDocument::where('status', 1)
                ->get(['id', 'document_name', 'expire_date_check']);
        }
        // $this->authorize('admin.driver-proof.edit', $driverProof);

        return view('admin.driver-proof.edit', [
            'driverProof' => $driverProof,
            'driver' => $driver,
            'documents' => $documents,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateDriverProof $request
     * @param DriverProof $driverProof
     * @return array|RedirectResponse|Redirector
     */
    // public function update($id,UpdateDriverProof $request, DriverProof $driverProof)
    // {
    //     $admin=auth()->guard('admin')->user()->id;

    //     $sanitized = $request->getSanitized();

    //     $sanitized['driver_id']=$id;

    //     $driverProof->update($sanitized);

    //     if ($request->ajax()) {
    //         return [
    //             'redirect' => url('admin/drivers/'.$id.'/driver-proofs'),
    //             'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
    //         ];
    //     }

    //     return redirect('admin/drivers/'.$id.'/driver-proofs');
    // }

    public function update($id, UpdateDriverProof $request, DriverProof $driverProof)
    {
        // dd($request->all());
        // $driverProof = DriverProof::findOrFail($id);
        $admin = auth()->guard('admin')->user()->id;

        $sanitized = $request->getSanitized();

        foreach (['issue_date', 'expiry_date'] as $field) {
            if (!empty($sanitized[$field])) {
                try {
                    $newDate = \Carbon\Carbon::parse($sanitized[$field])->startOfDay();
                    $oldDate = optional($driverProof->{$field})->startOfDay();

                    if ($oldDate && $newDate->equalTo($oldDate)) {
                        $newDate->addDay(); // Only add if unchanged
                    }

                    $sanitized[$field] = $newDate->toDateString();
                } catch (\Exception $e) {
                    $sanitized[$field] = null;
                }
            }
        }

        $sanitized['driver_id'] = $id;

        // dd($request->all(), $sanitized);

        $driverProof->update($sanitized);

        $document = DB::table('driver_documents')->find($sanitized['document_id']);
        $documentName = $document->document_name ?? 'Unknown Document';
        $driver = Driver::find($id);
        $adminName = auth()->guard('admin')->user()->first_name . ' ' . auth()->guard('admin')->user()->last_name;

        // Check if status is 1 (Accepted) or 2 (Rejected)
        if (in_array($sanitized['status'], [1, 2]) && $driver && $driver->fcm_token) {
            $title = $sanitized['status'] == 1 ? 'Proof Accepted' : 'Proof Rejected';
            $body = "Your proof document '{$documentName}' has been ";
            $body .= $sanitized['status'] == 1 ? "approved" : "rejected";
            $body .= " by {$adminName}.";

            if ($sanitized['status'] == 2 && !empty($sanitized['remark'])) {
                $body .= " Remark: {$sanitized['remark']}";
            }

            // Prepare payload (optional: add driver_proof_id or document_id)
            $notificationData = [
                'driver_proof_id'   => $driverProof->id,
                'document_name'     => $documentName,
                'admin_name'        => $adminName,
                'status'            => $sanitized['status'],
                'notification_type' => 'driver_proof_status',
            ];

            // Send notification
            Log::info("📤 Sending proof status notification to driver ID: {$driver->id}");
            $response = $this->fcmService->sendNotification($driver->fcm_token, $title, $body, $notificationData);

            if ($response) {
                Log::info("✅ Notification sent to driver ID: {$driver->id}, Response: " . json_encode($response));
            } else {
                Log::error("❌ Failed to send proof status notification to driver ID: {$driver->id}");
            }
        }

        $driver = Driver::where('id', $id)->first();
        // if (isset($driver) && $driver->is_job_applicant == 1) {
        // Check if all proofs for this driver are approved
        $totalProofs = DB::table('driver_proofs')->where('driver_id', $id)->count();
        $approvedProofs = DB::table('driver_proofs')->where('driver_id', $id)->where('status', 1)->count();

        // If all proofs are approved, update the driver status
        if ($totalProofs > 0 && $totalProofs == $approvedProofs) {
            DB::table('drivers')->where('id', $id)->update(['status' => 1]);
            $preferType = DB::table('drivers')->where('id', $id)->value('prefer_type');
            if (!is_null($preferType)) {
                DB::table('drivers')->where('id', $id)->update(['employee_type' => $preferType]);
            }
        } else {
            DB::table('drivers')->where('id', $id)->update(['status' => 0]);
        }
        // }


        if ($request->ajax()) {
            return [
                'redirect' => url('admin/drivers/' . $id . '/driver-proofs'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/drivers/' . $id . '/driver-proofs');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyDriverProof $request
     * @param DriverProof $driverProof
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy($id, DestroyDriverProof $request, DriverProof $driverProof)
    {
        $driverProof->delete();

        $totalProofs = DB::table('driver_proofs')->where('driver_id', $id)->count();
        $approvedProofs = DB::table('driver_proofs')->where('driver_id', $id)->where('status', 1)->count();
        if ($totalProofs === 0) {
            DB::table('drivers')->where('id', $id)->update(['status' => 0]);
        } else if ($totalProofs == $approvedProofs) {
            DB::table('drivers')->where('id', $id)->update(['status' => 1]);
        } else {
            DB::table('drivers')->where('id', $id)->update(['status' => 0]);
        }

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyDriverProof $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyDriverProof $request): Response
    {
        DB::transaction(static function () use ($request) {
            $driverIds = DriverProof::whereIn('id', $request->data['ids'])->pluck('driver_id')->unique();
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    DriverProof::whereIn('id', $bulkChunk)->delete();
                });

            foreach ($driverIds as $driverId) {
                $totalProofs = DB::table('driver_proofs')->where('driver_id', $driverId)->count();
                $approvedProofs = DB::table('driver_proofs')->where('driver_id', $driverId)->where('status', 1)->count();

                if ($totalProofs === 0) {
                    DB::table('drivers')->where('id', $driverId)->update(['status' => 0]);
                } elseif ($totalProofs == $approvedProofs) {
                    DB::table('drivers')->where('id', $driverId)->update(['status' => 1]);
                } else {
                    DB::table('drivers')->where('id', $driverId)->update(['status' => 0]);
                }
            }
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
