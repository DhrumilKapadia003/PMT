<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DriverDocument\BulkDestroyDriverDocument;
use App\Http\Requests\Admin\DriverDocument\DestroyDriverDocument;
use App\Http\Requests\Admin\DriverDocument\IndexDriverDocument;
use App\Http\Requests\Admin\DriverDocument\StoreDriverDocument;
use App\Http\Requests\Admin\DriverDocument\UpdateDriverDocument;
use App\Models\DriverDocument;
use App\Models\Provider;
use App\Models\Vendor;
use Brackets\AdminListing\Facades\AdminListing;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DriverDocumentsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexDriverDocument $request
     * @return array|Factory|View
     */
    public function index(IndexDriverDocument $request)
    {
        $id = auth()->guard('admin')->user()->id;
        $admin = auth()->guard('admin')->user();
        $id = $admin->id;
        $role = $admin->roles->first();
        $dateRange = $request->query('date_range');
        $status = $request->query('status');
        $selectedSertificates = [];
        if ($role->name === 'Provider' && $role->id == 2) {
            $provider = \App\Models\Provider::where('admin_id', $id)->first();
            if ($provider && $provider->provider_selected_certificates) {
                $selectedSertificates = explode(',', $provider->provider_selected_certificates);
            }
        }

        if ($role->name === 'Vendor' && $role->id == 3) {
            $vendor = \App\Models\Vendor::where('admin_id', $id)->first();
            if ($vendor && $vendor->vendor_selected_certificates) {
                $selectedSertificates = explode(',', $vendor->vendor_selected_certificates);
            }
        }
        // dd($id);
        // $provider=Provider::where('admin_id',$id)->first();
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(DriverDocument::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'document_name', 'status', 'created_by'],

            // set columns to searchIn
            ['id', 'document_name'],

            function ($query) use ($id, $dateRange, $status,$selectedSertificates,$role) {
                // if($id ==1){
                $query;
                // }else{
                //     $query->where('created_by',$id);
                // }
                 if (($role->name === 'Provider' && $role->id == 2) || ($role->name === 'Vendor' && $role->id == 3)) {
                    if ($selectedSertificates !== null) {
                        if (count($selectedSertificates) > 0) {
                            $query->whereIn('id', $selectedSertificates);
                        } else {
                            $query->whereRaw('1=0'); // No categories to show
                        }
                    }
                }
                if ($dateRange) {
                    [$startDate, $endDate] = explode(' to ', $dateRange);
                    $startDate = \Carbon\Carbon::parse($startDate)->startOfDay();
                    $endDate = \Carbon\Carbon::parse($endDate)->endOfDay();
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                }
                if ($status != '') {
                    $query->where('status', $status);
                }
            }
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.driver-document.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.driver-document.create');

        return view('admin.driver-document.create');
    }

    public function getDocumentById($id)
    {
        $document = DriverDocument::find($id);

        if (!$document) {
            return response()->json(['error' => 'Document not found'], 404);
        }

        return response()->json([
            'expire_date_check' => $document->expire_date_check,
        ]);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param StoreDriverDocument $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreDriverDocument $request)
    {
        $id = auth()->guard('admin')->user()->id;

        // Sanitize input
        $sanitized = $request->getSanitized();
        $sanitized['created_by'] = $id;
        $sanitized['expire_date_check'] = (int) $sanitized['expire_date_check'];
        $sanitized['is_general'] = (int) $sanitized['is_general'];
        // $sanitized['is_general'] = $request->has('is_general') ? 1 : 0;
        // dd($sanitized);

        $driverDocument = DriverDocument::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/driver-documents'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/driver-documents');
    }

    /**
     * Display the specified resource.
     *
     * @param DriverDocument $driverDocument
     * @throws AuthorizationException
     * @return void
     */
    public function show(DriverDocument $driverDocument)
    {
        $this->authorize('admin.driver-document.show', $driverDocument);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param DriverDocument $driverDocument
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(DriverDocument $driverDocument)
    {
        $this->authorize('admin.driver-document.edit', $driverDocument);


        return view('admin.driver-document.edit', [
            'driverDocument' => $driverDocument,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateDriverDocument $request
     * @param DriverDocument $driverDocument
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateDriverDocument $request, DriverDocument $driverDocument)
    {
        $sanitized = $request->getSanitized();
        $sanitized['expire_date_check'] = (int) $sanitized['expire_date_check'];
        $sanitized['is_general'] = (int) $sanitized['is_general'];

        $driverDocument->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/driver-documents'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/driver-documents');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyDriverDocument $request
     * @param DriverDocument $driverDocument
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyDriverDocument $request, DriverDocument $driverDocument)
    {
        $driverDocument->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyDriverDocument $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyDriverDocument $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    DriverDocument::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
    public function driverDocumentAll(){
        $data = DriverDocument::all();
        return response(['data' => $data]);
    }
    public function getSelectedDriverDocumentIds()
    {
        $user = auth()->user();
        $role = $user->roles->first();

        if ($role->name === 'Provider' && $role->id == 2) {
            $provider = Provider::where('admin_id', $user->id)->first();
            $ids = $provider ? explode(',', $provider->provider_selected_certificates) : [];
        } elseif ($role->name === 'Vendor' && $role->id == 3) {
            $vendor = Vendor::where('admin_id', $user->id)->first();
            $ids = $vendor ? explode(',', $vendor->vendor_selected_certificates) : [];
        } else {
            $ids = [];
        }

        return response()->json(['ids' => $ids]);
    }

    public function bulkDriverDocument(Request $request) : Response
    {
        $ids = array_filter($request->input('data.ids', []));
        $commaSeparatedIds = implode(',', $ids);

        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        
        if($login_user_detail->name == 'Provider' && $login_user_detail->id == 2){
            $provider_id = Provider::where('admin_id', $login_user->id)->value('id');
            Provider::where('id',$provider_id)->update(['provider_selected_certificates' => $commaSeparatedIds]);
        }
        if($login_user_detail->name == 'Vendor' && $login_user_detail->id == 3){
            $vendor_id = Vendor::where('admin_id', $login_user->id)->value('id');
            Vendor::where('id',$vendor_id)->update(['vendor_selected_certificates' => $commaSeparatedIds]);
        }
            
        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
