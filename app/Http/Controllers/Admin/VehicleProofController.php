<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VehicleProof\BulkDestroyVehicleProof;
use App\Http\Requests\Admin\VehicleProof\DestroyVehicleProof;
use App\Http\Requests\Admin\VehicleProof\IndexVehicleProof;
use App\Http\Requests\Admin\VehicleProof\StoreVehicleProof;
use App\Http\Requests\Admin\VehicleProof\UpdateVehicleProof;
use App\Models\Provider;
use App\Models\VehicleProof;
use App\Models\DriverDocument;
use App\Models\Vehicle;
use Carbon\Carbon;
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

class VehicleProofController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexVehicleProof $request
     * @return array|Factory|View
     */


    public function index($id, IndexVehicleProof $request)
    {
        // dd("sdf");
        $admin = auth()->guard('admin')->user()->id;
        $data = AdminListing::create(VehicleProof::class)->processRequestAndGet(
            $request,
            ['id', 'vehicle_id', 'document_id', 'expiry_date', 'status', 'created_by', 'issue_date'],
            ['id', 'vehicle.name', 'driver_documents.document_name'],
            function ($query) use ($id, $admin) {
                $query->join('vehicle', 'vehicle.id', '=', 'vehicle_proof.vehicle_id')
                    ->join('driver_documents', 'driver_documents.id', '=', 'vehicle_proof.document_id');

                if ($admin == 1) {
                    $query->where('vehicle_id', $id);
                } else {
                    $query->where('vehicle_id', $id);
                }
            }
        );

        $data->each(function ($item) {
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


        $data->load('vehicle', 'document');

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.vehicle-proof.index', ['data' => $data, 'id' => $id]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create($id)
    {
        // dd("asdxfcgv");
        $admin = auth()->guard('admin')->user()->id;
        $vehicle = Vehicle::findOrFail($id);

        // if ($admin != 1) {

        //     $documents = DriverDocument::where('status', 1)
        //         ->where('created_by', $admin)
        //         ->whereNotIn('id', function ($query) use ($id) {
        //             $query->select('document_id')
        //                 ->from('vehicle_proof')
        //                 ->where('vehicle_id', $id);
        //         })
        //         ->get();
        // } else {
        // $documents = DriverDocument::where('status', 1)
        //     // ->where('created_by',$admin)
        //     ->get();
        // }
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if($login_user_detail->name == 'Provider' && $login_user_detail->id == 2){
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $doc_ids = $provider ? explode(',', $provider->provider_selected_certificates) : [];
            $documents = DriverDocument::whereIn('id', $doc_ids)->where('status', 1)->get();
        }else {
             $documents = DriverDocument::where('status', 1)
            ->get(['id', 'document_name', 'expire_date_check']);
        }

        $this->authorize('admin.vehicle-proof.create');

        return view('admin.vehicle-proof.create', ['vehicle' => $vehicle, 'documents' => $documents, 'id' => $id]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreVehicleProof $request
     * @return array|RedirectResponse|Redirector
     */
    public function store($id, StoreVehicleProof $request)
{
    // dd($request->all());
    $admin = auth()->guard('admin')->user()->id;
    $sanitized = $request->getSanitized();
    $sanitized['vehicle_id'] = $id;
    $sanitized['created_by'] = $admin;

    // Convert issue_date
    $issue_date = $sanitized['issue_date'] ?? null;
    if ($issue_date) {
        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $issue_date)) {
            $parts = explode('/', $issue_date);
            if ((int) $parts[0] > 12) {
                $sanitized['issue_date'] = \Carbon\Carbon::createFromFormat('d/m/Y', $issue_date)->format('Y-m-d');
            } else {
                $sanitized['issue_date'] = \Carbon\Carbon::createFromFormat('m/d/Y', $issue_date)->format('Y-m-d');
            }
        }
    }

    // Convert expiry_date
    $expiry_date = $sanitized['expiry_date'] ?? null;
    if ($expiry_date) {
        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $expiry_date)) {
            $parts = explode('/', $expiry_date);
            if ((int) $parts[0] > 12) {
                $sanitized['expiry_date'] = \Carbon\Carbon::createFromFormat('d/m/Y', $expiry_date)->format('Y-m-d');
            } else {
                $sanitized['expiry_date'] = \Carbon\Carbon::createFromFormat('m/d/Y', $expiry_date)->format('Y-m-d');
            }
        }
    }

    $vehicleProof = VehicleProof::create($sanitized);

    // Update vehicle status based on proofs
    $totalProofs = \DB::table('vehicle_proof')->where('vehicle_id', $id)->count();
    $approvedProofs = \DB::table('vehicle_proof')->where('vehicle_id', $id)->where('status', 1)->count();

    if ($totalProofs > 0 && $totalProofs == $approvedProofs) {
        \DB::table('vehicle')->where('id', $id)->update(['status' => 1]);
    } else {
        \DB::table('vehicle')->where('id', $id)->update(['status' => 0]);
    }

    if ($request->ajax()) {
        return [
            'redirect' => url('admin/vehicles/' . $id . '/vehicle-proof'),
            'message' => trans('brackets/admin-ui::admin.operation.succeeded')
        ];
    }

    return redirect('admin/vehicles/' . $id . '/vehicle-proof');
}


    /**
     * Display the specified resource.
     *
     * @param VehicleProof $vehicleProof
     * @throws AuthorizationException
     * @return void
     */
    public function show(VehicleProof $vehicleProof)
    {
        $this->authorize('admin.vehicle-proof.show', $vehicleProof);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param VehicleProof $vehicleProof
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit($id, VehicleProof $vehicleProof)
    {
        $admin = auth()->guard('admin')->user()->id;

        $vehicle = Vehicle::findOrFail($id);

        // if ($admin != 1) {
        //     $documents = DriverDocument::where('status', 1)
        //         ->where('created_by', $admin)
        //         // ->where('id',$vehicleProof->document_id)
        //         ->get();
        // }

        // $vehicleProof->expiry_date = Carbon::parse($vehicleProof->expiry_date)->format('d.m.Y');
        // $vehicleProof->issue_date = Carbon::parse($vehicleProof->issue_date)->format('d.m.Y');

        // if ($admin == 1) {
            // $documents = DriverDocument::where('status', 1)
            // ->get(['id', 'document_name', 'expire_date_check']);
        // }
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if($login_user_detail->name == 'Provider' && $login_user_detail->id == 2){
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $doc_ids = $provider ? explode(',', $provider->provider_selected_certificates) : [];
            $documents = DriverDocument::whereIn('id', $doc_ids)->where('status', 1)->get();
        }else {
             $documents = DriverDocument::where('status', 1)
            ->get(['id', 'document_name', 'expire_date_check']);
        }

        $this->authorize('admin.vehicle-proof.edit', $vehicleProof);

        return view('admin.vehicle-proof.edit', [
            'vehicleProof' => $vehicleProof,
            'vehicle' => $vehicle,
            'documents' => $documents,
        ]);
    }
    /**
     * Update the specified resource in storage.
     *
     * @param UpdateVehicleProof $request
     * @param VehicleProof $vehicleProof
     * @return array|RedirectResponse|Redirector
     */
    public function update($id, UpdateVehicleProof $request, VehicleProof $vehicleProof)
    {
        $admin = auth()->guard('admin')->user()->id;

        $sanitized = $request->getSanitized();

        foreach (['issue_date', 'expiry_date'] as $field) {
            if (!empty($sanitized[$field])) {
                try {
                    $newDate = \Carbon\Carbon::parse($sanitized[$field])->startOfDay();
                    $oldDate = optional($vehicleProof->{$field})->startOfDay();

                    if ($oldDate && $newDate->equalTo($oldDate)) {
                        $newDate->addDay(); // Only add if unchanged
                    }

                    $sanitized[$field] = $newDate->toDateString();
                } catch (\Exception $e) {
                    $sanitized[$field] = null;
                }
            }
        }



        $sanitized['vehicle_id'] = $id;

        $vehicleProof->update($sanitized);

        // Check if all proofs for this driver are approved
        $totalProofs = DB::table('vehicle_proof')->where('vehicle_id', $id)->count();
        $approvedProofs = DB::table('vehicle_proof')->where('vehicle_id', $id)->where('status', 1)->count();

        // If all proofs are approved, update the driver status
        if ($totalProofs > 0 && $totalProofs == $approvedProofs) {
            DB::table('vehicle')->where('id', $id)->update(['status' => 1]);
        } else {
            DB::table('vehicle')->where('id', $id)->update(['status' => 0]);
        }

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/vehicles/' . $id . '/vehicle-proof'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/vehicles/' . $id . '/vehicle-proof');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyVehicleProof $request
     * @param VehicleProof $vehicleProof
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy($id, DestroyVehicleProof $request, VehicleProof $vehicleProof)
    {
        $vehicleProof->delete();

        $totalProofs = DB::table('vehicle_proof')->where('vehicle_id', $id)->count();
        $approvedProofs = DB::table('vehicle_proof')->where('vehicle_id', $id)->where('status', 1)->count();
        if ($totalProofs === 0) {
            DB::table('vehicle')->where('id', $id)->update(['status' => 0]);
        } else if ($totalProofs == $approvedProofs) {
            DB::table('vehicle')->where('id', $id)->update(['status' => 1]);
        } else {
            DB::table('vehicle')->where('id', $id)->update(['status' => 0]);
        }

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }
    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyVehicleProof $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyVehicleProof $request): Response
    {
        DB::transaction(static function () use ($request) {
            $vehicleIds = VehicleProof::whereIn('id', $request->data['ids'])->pluck('vehicle_id')->unique();
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    VehicleProof::whereIn('id', $bulkChunk)->delete();
                });

            foreach ($vehicleIds as $vehicleId) {
                $totalProofs = DB::table('vehicle_proof')->where('vehicle_id', $vehicleId)->count();
                $approvedProofs = DB::table('vehicle_proof')->where('vehicle_id', $vehicleId)->where('status', 1)->count();

                if ($totalProofs === 0) {
                    DB::table('vehicle')->where('id', $vehicleId)->update(['status' => 0]);
                } elseif ($totalProofs == $approvedProofs) {
                    DB::table('vehicle')->where('id', $vehicleId)->update(['status' => 1]);
                } else {
                    DB::table('vehicle')->where('id', $vehicleId)->update(['status' => 0]);
                }
            }
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
