<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Company\BulkDestroyCompany;
use App\Http\Requests\Admin\Company\DestroyCompany;
use App\Http\Requests\Admin\Company\IndexCompany;
use App\Http\Requests\Admin\Company\StoreCompany;
use App\Http\Requests\Admin\Company\UpdateCompany;
use App\Models\Company;
use App\Models\Vendor;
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

class CompaniesController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexCompany $request
     * @return array|Factory|View
     */
    public function index($id, IndexCompany $request)
    {
        $admin = auth()->guard('admin')->user()->id;
        // Create an AdminListing instance for the Company model
        $data = AdminListing::create(Company::class)->processRequestAndGet(
            $request,
            // Set columns to query
            ['id', 'vendor_id', 'provider_id', 'address_for_the_business', 'address_line_2', 'phone_number', 'vendor_account_manager', 'email_address', 'fax_number', 'state_of_operation', 'status'],

            // Set columns to searchIn
            ['id', 'address_for_the_business', 'address_line_2', 'phone_number', 'vendor_account_manager', 'email_address', 'fax_number', 'state_of_operation', 'status'],

            function ($query) use ($id, $admin) {

                $query->join('provider', 'provider.id', '=', 'companies.provider_id');
                //   ->join('companies', 'companies.id', '=', 'companies.provider_id');

                if ($admin == 1) {
                    $query->where('provider_id', $id);
                } else {
                    $query->where('provider_id', $id);
                }
            }
        );

        // Eager load relationships
        $data->load(['vendor', 'provider']);

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.company.index', ['data' => $data, 'id' => $id]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create($id = null)
    {
        $this->authorize('admin.company.create');

        $adminid = auth()->guard('admin')->user()->id;

        // Fetch vendors and providers
        $vendors = Vendor::where('status', 1)->get();
        $providers = Provider::where('id', $id)->first();

        // Fetch existing company details if $id is provided
        $company = $id ? Company::where('provider_id', $id)->first() : null;

        return view('admin.company.create', [
            'providers' => $providers,
            'vendors' => $vendors,
            'id' => $id,
            'adminid' => $adminid,
            'company' => $company
        ]);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param StoreCompany $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreCompany $request)
    {
        $user = auth()->user();
        // dd($user);

        if ($user->hasRole('Provider')) {
            $column = 'provider_id';
        } elseif ($user->hasRole('Vendor')) {
            $column = 'vendor_id';
        } else {
            return redirect()->back()->withErrors(['error' => 'Unauthorized role']);
        }

        $sanitized = $request->getSanitized();
        $sanitized[$column] = $user->id;

        if ($column === 'provider_id') {
            $sanitized['vendor_id'] = null;
        } else {
            $sanitized['provider_id'] = null;
        }

        $company = Company::updateOrCreate(
            [$column => $user->id],
            $sanitized
        );

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/profile-settings/create'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded')
            ];
        }

        return redirect('admin/profile-settings/create');
    }



    /**
     * Display the specified resource.
     *
     * @param Company $company
     * @throws AuthorizationException
     * @return void
     */
    public function show(Company $company)
    {
        $this->authorize('admin.company.show', $company);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Company $company
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit($id, Company $company)
    {
        $this->authorize('admin.company.edit', $company);

        $vendors = Vendor::all();
        $providers = Provider::all();

        return view('admin.company.edit', [
            'company' => $company,
            'vendors' => $vendors,
            'providers' => $providers,
            'id' => $id,
        ]);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param UpdateCompany $request
     * @param Company $company
     * @return array|RedirectResponse|Redirector
     */
    public function update($id, UpdateCompany $request, Company $company)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();
        $sanitized['provider_id'] = $id;

        // Check if provider_id exists in the Provider table
        $providerExists = Provider::where('provider_id', $id)->exists();

        if ($providerExists) {
            // Update changed values in Company
            $company->update($sanitized);
        } else {
            // Add new provider to the Provider table
            Provider::create(['provider_id' => $id]);

            // Save the sanitized data to the Company table
            $company->update($sanitized);
        }

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/companies/' . $id . '/add'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/companies/' . $id . '/add');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyCompany $request
     * @param Company $company
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy($id, DestroyCompany $request, Company $company)
    {
        $company->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyCompany $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyCompany $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    Company::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
