<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Transaction\BulkDestroyTransaction;
use App\Http\Requests\Admin\Transaction\DestroyTransaction;
use App\Http\Requests\Admin\Transaction\IndexTransaction;
use App\Http\Requests\Admin\Transaction\StoreTransaction;
use App\Http\Requests\Admin\Transaction\UpdateTransaction;
use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Provider;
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

class TransactionsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexTransaction $request
     * @return array|Factory|View
     */
    public function index(IndexTransaction $request)
    {

        $id = $request->query('id');
        $driver = $request->query('driver');
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(Transaction::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'transaction_token', 'customer_id', 'driver_id', 'transaction_type', 'transaction_date', 'transaction_amount', 'transaction_mode', 'card_number', 'transaction_status', 'assistant_id'],

            // set columns to searchIn
            ['id', 'transaction_type', 'transaction_mode', 'card_number', 'transaction_notes', 'transaction_notes_ar', 'strip_response'],

            // function($query) use($driver){
            //     if ($driver !== null) {
            //         $query->where('driver_id', $driver);
            //     }
            // },
            // function($query) use($id){
            //     if ($id !== null) {
            //         $query->where('customer_id', $id);
            //     }
            // }

            function ($query) use ($id, $driver) {
                if ($id !== null) {
                    $query->where('customer_id', $id);
                }
                if ($driver !== null) {
                    $query->where('driver_id', $driver);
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

        return view('admin.transaction.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.transaction.create');

        return view('admin.transaction.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreTransaction $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreTransaction $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Store the Transaction
        $transaction = Transaction::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/transactions'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/transactions');
    }

    /**
     * Display the specified resource.
     *
     * @param Transaction $transaction
     * @throws AuthorizationException
     * @return void
     */
    public function show(Transaction $transaction)
    {
        $this->authorize('admin.transaction.show', $transaction);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Transaction $transaction
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(Transaction $transaction)
    {
        $this->authorize('admin.transaction.edit', $transaction);


        return view('admin.transaction.edit', [
            'transaction' => $transaction,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateTransaction $request
     * @param Transaction $transaction
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateTransaction $request, Transaction $transaction)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values Transaction
        $transaction->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/transactions'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/transactions');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyTransaction $request
     * @param Transaction $transaction
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyTransaction $request, Transaction $transaction)
    {
        $transaction->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyTransaction $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyTransaction $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    Transaction::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }

    public function customerWalletOld()
    {

        // Fetch all transactions
        $transactions = Transaction::all();

        $customers = [];

        foreach ($transactions as $transaction) {
            // Retrieve customer data by customer_id from the transaction
            $customer = Customer::find($transaction->customer_id);

            // dd($customer);
            if ($customer) {
                // Store the customer data in the $customers array
                $customers[] = $customer;
            }
        }

        // dd($customers);

        // Pass both transactions and customers data to the view
        return view('admin.transaction.customerwallet', ['data' => $customers]);
    }

    public function customerwallet()
    {
        $id = auth()->guard('admin')->user()->id;
        // Fetch all customers
        if ($id == 1) {
            $customers = Customer::all();
        } else {
            $customers = Customer::where('created_by', $id)->get();
        }

        foreach ($customers as $customer) {
            // Retrieve transactions data by customer_id from the transactions table
            $transactions = Transaction::where('customer_id', $customer->id)->get();

            // Add transactions data to the customer object
            $customer->transactions = $transactions;
        }

        // Pass customers data to the view
        return view('admin.transaction.customerwallet', ['data' => $customers]);
    }

    public function driverwallet()
    {
        $id = auth()->guard('admin')->user()->id;

        $provider = Provider::where('admin_id', $id)->first();
        // Fetch all customers
        if ($provider) {
            $drivers = Driver::where('employee_type', 0)->where('status', 1)->where('provider_id', $provider->id)->get();
        } else {
            $drivers = Driver::where('employee_type', 0)->where('status', 1)->get();
        }

        // dd($drivers);

        foreach ($drivers as $driver) {
            // Retrieve transactions data by customer_id from the transactions table
            $transactions = Transaction::where('driver_id', $driver->id)->get();

            // Add transactions data to the customer object
            $driver->transactions = $transactions;
        }

        // Pass customers data to the view
        return view('admin.transaction.driverwallet', ['data' => $drivers]);
    }
    public function transacionHistory(IndexTransaction $request)
    {

        $data = AdminListing::create(Transaction::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'driver_id', 'transaction_type', 'transaction_date', 'transaction_amount', 'transaction_mode', 'transaction_notes'],

            // set columns to searchIn
            ['id', 'driver_id', 'transaction_type', 'transaction_date', 'transaction_amount', 'transaction_mode', 'transaction_notes', 'drivers.first_name',  'drivers.last_name'],
            function ($query) {
                $query->leftJoin('drivers', 'transactions.driver_id', '=', 'drivers.id');
            }
        );
        $data->load('driver');
        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.transaction.transaction_history', ['data' => $data]);
    }
}
