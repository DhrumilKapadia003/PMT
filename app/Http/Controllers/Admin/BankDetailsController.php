<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BankDetail\BulkDestroyBankDetail;
use App\Http\Requests\Admin\BankDetail\DestroyBankDetail;
use App\Http\Requests\Admin\BankDetail\IndexBankDetail;
use App\Http\Requests\Admin\BankDetail\StoreBankDetail;
use App\Http\Requests\Admin\BankDetail\UpdateBankDetail;
use App\Models\BankDetail;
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

class BankDetailsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexBankDetail $request
     * @return array|Factory|View
     */
    public function index(IndexBankDetail $request)
    {
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(BankDetail::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'account_holder_name', 'bank_name', 'bank_location', 'bank_code', 'bank_account_number'],

            // set columns to searchIn
            ['id', 'account_holder_name', 'bank_name', 'bank_location', 'bank_code', 'bank_account_number']
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.bank-detail.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create($id)
    {
        $this->authorize('admin.bank-detail.create');

        return view('admin.bank-detail.create',['id' => $id]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreBankDetail $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreBankDetail $request,$id)
    {

        // dd($id);
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Store the BankDetail
        $bankDetail =DB::table('drivers')->where('id', $id)->update($sanitized);

        // dd($bankDetail);
        // $bankDetail = BankDetail::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/bank-details/'.$id), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/bank-details/'.$id);
    }

    /**
     * Display the specified resource.
     *
     * @param BankDetail $bankDetail
     * @throws AuthorizationException
     * @return void
     */
    public function show(BankDetail $bankDetail)
    {
        $this->authorize('admin.bank-detail.show', $bankDetail);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param BankDetail $bankDetail
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit($id ,BankDetail $bankDetail)
    {
        $bankDetail =DB::table('drivers')->where('id', $id)->first();

        // dd($bankDetail);
        $this->authorize('admin.bank-detail.edit', $bankDetail ,$id);

        // dd('caledd');
        return view('admin.bank-detail.edit', [
            'bankDetail' => $bankDetail,
            'id'=>$id
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateBankDetail $request
     * @param BankDetail $bankDetail
     * @return array|RedirectResponse|Redirector
     */
    public function update($id,UpdateBankDetail $request, BankDetail $bankDetail)
    {
        // dd('called');
        // Sanitize input
        $sanitized = $request->getSanitized();

        // dd($id);
        // $bankDetail =DB::table('drivers')->where('id', $id)->first();
        $bankDetail =DB::table('drivers')->where('id', $id)->update($sanitized);
        // $bankDetail->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/drivers'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/drivers');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyBankDetail $request
     * @param BankDetail $bankDetail
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyBankDetail $request, BankDetail $bankDetail)
    {
        $bankDetail->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyBankDetail $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyBankDetail $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    BankDetail::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
