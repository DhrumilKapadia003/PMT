<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Vendor\BulkDestroyVendor;
use App\Http\Requests\Admin\Vendor\DestroyVendor;
use App\Http\Requests\Admin\Vendor\IndexVendor;
use App\Http\Requests\Admin\Vendor\StoreVendor;
use App\Http\Requests\Admin\Vendor\UpdateVendor;
use App\Models\Provider;
use App\Models\Vendor;
use Carbon\Carbon;
use App\Models\City;
use App\Models\CancellationPolicy;
use App\Models\Service;
use App\Models\VendorSetPricing;
use Brackets\AdminAuth\Models\AdminUser;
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
use OwenIt\Auditing\Models\Audit;

class VendorsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param IndexVendor $request
     * @return array|Factory|View
     */
    public function index(IndexVendor $request)
    {
        $id = auth()->guard('admin')->user()->id;

        $is_archive = $request->query('is_archive');
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(Vendor::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            [
                'id',
                'name',
                'email',
                'number',
                'status',
                'code',
                'agency',
                'contract_start_date',
                'contract_end_date',
                'admin_id',
                'created_by',
                'city_id',
                'service_id',
                'price',
                'price_type',
                'base_price',
                'visit_price',
                'price_per_mile'
            ],

            // set columns to searchIn
            ['id', 'name', 'email', 'number', 'address', 'city_id', 'service_id', 'price'],

            function ($query) use ($id, $is_archive) {
                if ($id == 1) {
                    $query;
                } else {
                    $query->where('created_by', $id);
                }
                if ($is_archive) {
                    if ($is_archive == 'archive') {
                        $query->where('is_archive', 1);
                    } else {
                        $query->where('is_archive', 0);
                    }
                } else {
                    $query->where('is_archive', 0);
                }
            }
        );

        $data->load(['city', 'service']);
        $data->load(['cities', 'services']);

        // Format the results to include comma-separated values
        $data->transform(function ($vendor) {
            $vendor->city_names = $vendor->cities->pluck('name')->implode(', ');
            $vendor->service_names = $vendor->services->pluck('service_name')->implode(', ');
            return $vendor;
        });


        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.vendor.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $id = auth()->guard('admin')->user()->id;

        if ($id == 1) {
            $cities = City::all();
            $admin_vendors = '';
        } else {
            $admin_vendors = Vendor::where('status', 1)->where('created_by', 1)->get();
            $cities = City::where('created_by', $id)->get();
        }



        // if ($id == 1) {
        // $services = Service::where('status', 1)->get();
        // dd($services);
        // } else {
        //     $services = Service::where('created_by', $id)->where('status', 1)->get();
        // }

        $provider = Provider::where('admin_id', auth()->user()->id)->first();

        if ($provider) {
            $cancelation_policy = CancellationPolicy::where('provider_id', $provider->id)->first();
        } else {
            // Handle the case when $provider is null
            $cancelation_policy = null;
        }

        // $cancelation_policy = CancellationPolicy::where('provider_id', $provider->id)->first();
        // dd($cancelation_policy);
        if (auth()->user()->hasRole('Provider')) {

            $this->authorize('admin.cancellation-policy.create');
        }
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $service_ids = $provider ? explode(',', $provider->provider_selected_services) : [];
            $services = Service::whereIn('id', $service_ids)->where('status', 1)->get();
        } else {
            $services = Service::where('status', 1)->get();
        }

        $vendor = "";

        $this->authorize('admin.vendor.create');

        return view('admin.vendor.create', [
            'id' => $id,
            'cities' => $cities,
            'services' => $services,
            'vendor' => $vendor,
            'pricetypes' => Vendor::getPriceTypes(),
            'admin_vendors' => $admin_vendors,
            'provider' => $provider,
            'cancelation_policy' => $cancelation_policy
        ]);
    }

    public function createVendor()
    {
        $id = auth()->guard('admin')->user()->id;

        if ($id == 1) {
            $cities = City::all();
        } else {
            $cities = City::where('created_by', $id)->get();
        }

        // if ($id == 1) {
        $services = Service::all();
        // } else {
        //     $services = Service::where('created_by', $id)->get();
        // }

        $vendor = "";

        $this->authorize('admin.vendor.create');

        return view('admin.vendor.create_vendor', ['id' => $id, 'cities' => $cities, 'services' => $services, 'vendor' => $vendor, 'pricetypes' => Vendor::getpricetypes()]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreVendor $request
     * @return array|RedirectResponse|Redirector
     */
    // public function store(StoreVendor $request)
    // {
    //     $adminid = auth()->guard('admin')->user()->id;
    //     $sanitized = $request->getSanitized();
    //     $sanitized['created_by'] = $adminid;

    //     if (isset($request->city_prices) && is_array($request->city_prices)) {
    //         foreach ($request->city_prices as $city_price) {
    //             // Determine price based on type
    //             $priceValue = ($city_price['price_type'] == '3') ? null : (is_array($city_price['price']) ? current($city_price['price']) : $city_price['price']);
    //             // dd('sadsf');
    //             // Handle the primary vendor details
    //             $newVendor = new Vendor();
    //             $newVendor->fill([
    //                 'name' => $sanitized['name'],
    //                 'email' => $sanitized['email'] ?? null,
    //                 'number' => $sanitized['number'] ?? '',
    //                 'address' => $sanitized['address'] ?? '',
    //                 'status' => $sanitized['status'] ?? false,
    //                 'code' => $sanitized['code'] ?? '',
    //                 'agency' => $sanitized['agency'] ?? '',
    //                 'contract_start_date' => $sanitized['contract_start_date'],
    //                 'contract_end_date' => $sanitized['contract_end_date'],
    //                 'created_by' => $adminid,
    //                 'city_id' => $city_price['city_id'],
    //                 'service_id' => $city_price['service_id'],
    //                 'price_type' => $city_price['price_type'],
    //                 'price' => isset($request->price) ? $request->price : $priceValue,
    //                 'base_price' => $city_price['base_price'] ?? 0,
    //                 'visit_price' => $city_price['visit_price'] ?? 0,
    //                 'price_per_mile' => $city_price['price_per_mile'] ?? 0
    //             ]);

    //             $newVendor->save();

    //             // Handle range pricing if price_type is '3'
    //             if ($city_price['price_type'] == '3') {
    //                 for ($i = 0; $i < 15; $i++) {
    //                     if (!empty($city_price['from'][$i]) && !empty($city_price['to'][$i]) && !empty($city_price['price'][$i])) {
    //                         DB::table('vendor_range_pricing')->insert([
    //                             'vendor_id' => $newVendor->id,
    //                             'from' => $city_price['from'][$i],
    //                             'to' => $city_price['to'][$i],
    //                             'price' => $city_price['price'][$i],
    //                             'created_at' => now(),
    //                             'updated_at' => now(),
    //                         ]);
    //                     }
    //                 }
    //             }
    //         }
    //     }



    //     // Handle admin user creation if needed
    //     if ($adminid == 1) {
    //         $data = [
    //             'first_name' => $sanitized['name'],
    //             'email' => $sanitized['email'],
    //             'password' => password_hash($request->password, PASSWORD_BCRYPT),
    //             'activated' => 1,
    //             'type'=>'vendor',
    //         ];
    //         // dd($data);

    //         $adminUser = AdminUser::create($data);
    //         $newVendor->admin_id = $adminUser->id;
    //         $newVendor->save();

    //         $vendorRoleId = 3;
    //         $adminUser->roles()->sync([$vendorRoleId]);
    //     }

    //     // Respond based on the request type
    //     if ($request->ajax()) {
    //         return ['redirect' => url('admin/vendors'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
    //     }

    //     return redirect('admin/vendors');
    // }


    public function store(StoreVendor $request)
    {
        $adminId = auth()->guard('admin')->user()->id;
        $createdBy = $adminId;
        $sanitized = $request->getSanitized();

        $provider = Provider::where('admin_id', $adminId)->first();

        // $contract_start_date_format = $sanitized['contract_start_date'] = \Carbon\Carbon::createFromFormat('d/m/Y', $sanitized['contract_start_date'])->format('Y-m-d');
        // $contract_end_date_format = $sanitized['contract_end_date'] = \Carbon\Carbon::createFromFormat('d/m/Y', $sanitized['contract_end_date'])->format('Y-m-d');

        $contract_start_date = $sanitized['contract_start_date'] ?? null;

        if ($contract_start_date) {
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $contract_start_date)) {
                $parts = explode('/', $contract_start_date);
                if ((int)$parts[0] > 12) {
                    $sanitized['contract_start_date'] = Carbon::createFromFormat('d/m/Y', $contract_start_date)->format('Y-m-d');
                } else {
                    $sanitized['contract_start_date'] = Carbon::createFromFormat('m/d/Y', $contract_start_date)->format('Y-m-d');
                }
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $contract_start_date)) {
                // Already in correct format
                $sanitized['contract_start_date'] = $contract_start_date;
            } else {
                $sanitized['contract_start_date'] = null;
            }
        }

        $contract_end_date = $sanitized['contract_end_date'] ?? null;

        if ($contract_end_date) {
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $contract_end_date)) {
                $parts = explode('/', $contract_end_date);
                if ((int)$parts[0] > 12) {
                    $sanitized['contract_end_date'] = Carbon::createFromFormat('d/m/Y', $contract_end_date)->format('Y-m-d');
                } else {
                    $sanitized['contract_end_date'] = Carbon::createFromFormat('m/d/Y', $contract_end_date)->format('Y-m-d');
                }
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $contract_end_date)) {
                // Already in correct format
                $sanitized['contract_end_date'] = $contract_end_date;
            } else {
                $sanitized['contract_end_date'] = null;
            }
        }
        // dd($sanitized);
        // dd($request->all(),$contract_start_date,$contract_end_date,$sanitized['contract_start_date'],$sanitized['contract_end_date']);
        // Super Admin Case (user id = 1)
        if ($adminId == 1) {
            // 1. Create admin user for vendor
            $adminUser = AdminUser::create([
                'first_name' => $sanitized['name'],
                'email' => $sanitized['email'],
                'password' => bcrypt($request->password),
                'activated' => 1,
                'type' => 'vendor',
            ]);

            // 2. Create vendor and link with admin user
            $newVendor = Vendor::create([
                'name' => $sanitized['name'],
                'email' => $sanitized['email'] ?? null,
                'number' => $sanitized['number'] ?? '',
                'address' => $sanitized['address'] ?? '',
                'status' => $sanitized['status'] ?? false,
                'code' => $sanitized['code'] ?? '',
                'agency' => $sanitized['agency'] ?? '',
                'contract_start_date' => $sanitized['contract_start_date'] ?? '',
                'contract_end_date' => $sanitized['contract_end_date'] ?? '',
                'created_by' => $adminId,
                'country_code' => $sanitized['country_code'] ?? '',
                'admin_id' => $adminUser->id, // Link admin user
            ]);

            // 3. Assign "vendor" role
            $vendorRoleId = 3; // Assuming 3 is the vendor role
            $adminUser->roles()->sync([$vendorRoleId]);
        } else {
            $vendor_id = null;
            // Normal Admin Case (user id != 1)
            $vendorName = $sanitized['name'] ?? null;
            if (($sanitized['vendor_type'] ?? 'external') === 'system' && !empty($sanitized['admin_vendor_id'])) {
                $vendor = Vendor::find($sanitized['admin_vendor_id']);
                $vendorName = $vendor ? $vendor->name : null;
                $vendor_id = $sanitized['admin_vendor_id'];
            }

            // dd($contract_start_date_format,$contract_end_date_format);
            // 1. Create vendor
            $newVendor = Vendor::create([
                'name' => $vendorName,
                'email' => $sanitized['email'] ?? null,
                'number' => $sanitized['number'] ?? '',
                'address' => $sanitized['address'] ?? '',
                'status' => $sanitized['status'] ?? false,
                'code' => $sanitized['code'] ?? '',
                'agency' => $sanitized['agency'] ?? '',
                'country_code' => $sanitized['country_code'] ?? '',
                'contract_start_date' => $sanitized['contract_start_date'] ?? '',
                'contract_end_date' => $sanitized['contract_end_date'] ?? '',
                'created_by' => $adminId,
                'vendor_type' => $sanitized['vendor_type'],
                'admin_vendor_id' => $sanitized['admin_vendor_id'] ?? null,
            ]);
        }

        // ✅ Add Vendor Pricing if provided
        if (isset($request->city_prices) && is_array($request->city_prices) && !empty($request->city_prices)) {
            $cityPrices = $request->city_prices;

            foreach ($cityPrices as $data) {
                if ($data['price_type'] === 'Range Wise' && isset($data['ranges']) && is_array($data['ranges'])) {
                    // Range wise pricing
                    foreach ($data['ranges'] as $range) {
                        VendorSetPricing::create([
                            'provider_id' => $provider->id ?? null,
                            'created_by' => $createdBy,
                            'vendor_id' => $vendor_id ? $vendor_id : $newVendor->id,
                            'city' => $data['city'] ?? '',
                            'service_id' => $data['service_id'] ?? '',
                            'price_type' => 'Range Wise',
                            'from' => $range['from'] ?? '',
                            'to' => $range['to'] ?? '',
                            'price' => $range['price'] ?? '',
                            'base_price' => null,
                            'visit_price' => null,
                            'price_per_mile' => null,
                            'fixed_price' => null,
                        ]);
                    }
                } else {
                    // Other pricing types
                    VendorSetPricing::create([
                        'provider_id' => $provider->id ?? null,
                        'created_by' => $createdBy,
                        'vendor_id' => $vendor_id ? $vendor_id : $newVendor->id,
                        'city' => $data['city'] ?? '',
                        'service_id' => $data['service_id'] ?? '',
                        'price_type' => $data['price_type'] ?? '',
                        'fixed_price' => $data['fixed_price'] ?? null,
                        'base_price' => $data['base_price'] ?? null,
                        'visit_price' => $data['visit_price'] ?? null,
                        'price_per_mile' => $data['price_per_mile'] ?? null,
                        'from' => null,
                        'to' => null,
                        'price' => null,
                    ]);
                }
            }
        }
        // dd("ok");
        // ✅ Final Redirect
        if ($request->ajax()) {
            return [
                'redirect' => url('admin/vendors'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded')
            ];
        }

        return redirect('admin/vendors');
    }







    public function storeVendor(StoreVendor $request)
    {

        // dd('ok');
        $adminid = auth()->guard('admin')->user()->id;
        $sanitized = $request->getSanitized();
        $sanitized['created_by'] = $adminid;

        if (isset($request->city_prices) && is_array($request->city_prices)) {

            // Handle the primary vendor details
            $newVendor = new Vendor();
            $newVendor->fill([
                'name' => $sanitized['name'],
                'email' => $sanitized['email'] ?? null,
                'number' => $sanitized['number'] ?? '',
                'address' => $sanitized['address'] ?? '',
                'status' => $sanitized['status'] ?? false,
                'code' => $sanitized['code'] ?? '',
                'agency' => $sanitized['agency'] ?? '',
                'contract_start_date' => $sanitized['contract_start_date'],
                'contract_end_date' => $sanitized['contract_end_date'],
                'created_by' => $adminid,
                // 'city_id' => $city_price['city_id'],
                // 'service_id' => $city_price['service_id'],
                // 'price_type' => $city_price['price_type'],
                // 'price' => isset($request->price) ? $request->price : $priceValue,
                // 'base_price' => $city_price['base_price'] ?? 0,
                // 'visit_price' => $city_price['visit_price'] ?? 0,
                // 'price_per_mile' => $city_price['price_per_mile'] ?? 0
            ]);

            $newVendor->save();

            foreach ($request->city_prices as $city_price) {
                // Determine price based on type
                $priceValue = ($city_price['price_type'] == '3') ? null : (is_array($city_price['price']) ? current($city_price['price']) : $city_price['price']);


                // Handle range pricing if price_type is '3'
                if ($city_price['price_type'] == '1' || $city_price['price_type'] == '2') {
                    // dd($city_price);
                    DB::table('vendor_service_price')->insert([
                        'city_id' => $city_price['city_id'],
                        'service_id' => $city_price['service_id'],
                        'price_type' => $city_price['price_type'],
                        'vendor_id' => $newVendor->id,
                        'price' => isset($request->price) ? $request->price : $priceValue,
                        'base_price' => $city_price['base_price'] ?? null,
                        'visit_price' => $city_price['visit_price'] ?? null,
                        'price_per_mile' => $city_price['price_per_mile'] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // if ($city_price['price_type'] == '3') {

                //     for ($i = 0; $i < 15; $i++) {

                //         // print_r($city_price);
                //         if (!empty($city_price['from'][$i]) && !empty($city_price['to'][$i]) && !empty($city_price['price'][$i])) {

                //             $data_test = DB::table('vendor_service_price')->insert([
                //                 'city_id' => $city_price['city_id'],
                //                 'service_id' => $city_price['service_id'],
                //                 'price_type' => $city_price['price_type'],
                //                 'vendor_id' => $newVendor->id,
                //                 'from' => $city_price['from'][$i],
                //                 'to' => $city_price['to'][$i],
                //                 'price' => $city_price['price'][$i],
                //                 'created_at' => now(),
                //                 'updated_at' => now(),
                //             ]);

                //             // dd($data_test);
                //         }
                //     }
                // }
                // dd($city_price);
                if ($city_price['price_type'] == '3') {
                    $i = 0;
                    $data_range_price = DB::table('vendor_service_price')->insertGetId([
                        'vendor_id' => $newVendor->id,
                        'city_id' => $city_price['city_id'],
                        'service_id' => $city_price['service_id'],
                        'price_type' => $city_price['price_type'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    //dd($data_range_price);
                    for ($i = 0; $i < 15; $i++) {
                        if (!empty($city_price['from'][$i]) && !empty($city_price['to'][$i]) && !empty($city_price['price'][$i])) {
                            DB::table('vendor_range_pricing')->insert([
                                'vendor_id' => $newVendor->id,
                                'vendor_service_price_id' => $data_range_price,
                                'from' => $city_price['from'][$i],
                                'to' => $city_price['to'][$i],
                                'price' => $city_price['price'][$i],
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }
        }

        dd('ok');

        // Handle admin user creation if needed
        if ($adminid == 1) {
            $data = [
                'first_name' => $sanitized['name'],
                'email' => $sanitized['email'],
                'password' => password_hash($request->password, PASSWORD_BCRYPT),
                'activated' => 1,
            ];

            $adminUser = AdminUser::create($data);
            $newVendor->admin_id = $adminUser->id;
            $newVendor->save();

            $vendorRoleId = 3;
            $adminUser->roles()->sync([$vendorRoleId]);
        }
        // dd('1');
        // Respond based on the request type
        if ($request->ajax()) {
            return ['redirect' => url('admin/vendors'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/vendors');
    }
    public function storeVendorBackup(StoreVendor $request)
    {

        // dd('ok');
        $adminid = auth()->guard('admin')->user()->id;
        $sanitized = $request->getSanitized();
        $sanitized['created_by'] = $adminid;

        if (isset($request->city_prices) && is_array($request->city_prices)) {

            // Handle the primary vendor details
            $newVendor = new Vendor();
            $newVendor->fill([
                'name' => $sanitized['name'],
                'email' => $sanitized['email'] ?? null,
                'number' => $sanitized['number'] ?? '',
                'address' => $sanitized['address'] ?? '',
                'status' => $sanitized['status'] ?? false,
                'code' => $sanitized['code'] ?? '',
                'agency' => $sanitized['agency'] ?? '',
                'contract_start_date' => $sanitized['contract_start_date'],
                'contract_end_date' => $sanitized['contract_end_date'],
                'created_by' => $adminid,
                // 'city_id' => $city_price['city_id'],
                // 'service_id' => $city_price['service_id'],
                // 'price_type' => $city_price['price_type'],
                // 'price' => isset($request->price) ? $request->price : $priceValue,
                // 'base_price' => $city_price['base_price'] ?? 0,
                // 'visit_price' => $city_price['visit_price'] ?? 0,
                // 'price_per_mile' => $city_price['price_per_mile'] ?? 0
            ]);

            $newVendor->save();

            foreach ($request->city_prices as $city_price) {
                // Determine price based on type
                $priceValue = ($city_price['price_type'] == '3') ? null : (is_array($city_price['price']) ? current($city_price['price']) : $city_price['price']);


                // Handle range pricing if price_type is '3'
                if ($city_price['price_type'] == '1' || $city_price['price_type'] == '2') {
                    // dd($city_price);
                    DB::table('vendor_service_price')->insert([
                        'city_id' => $city_price['city_id'],
                        'service_id' => $city_price['service_id'],
                        'price_type' => $city_price['price_type'],
                        'vendor_id' => $newVendor->id,
                        'price' => isset($request->price) ? $request->price : $priceValue,
                        'base_price' => $city_price['base_price'] ?? null,
                        'visit_price' => $city_price['visit_price'] ?? null,
                        'price_per_mile' => $city_price['price_per_mile'] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                if ($city_price['price_type'] == '3') {

                    for ($i = 0; $i < 15; $i++) {

                        // print_r($city_price);
                        if (!empty($city_price['from'][$i]) && !empty($city_price['to'][$i]) && !empty($city_price['price'][$i])) {

                            $data_test = DB::table('vendor_service_price')->insert([
                                'city_id' => $city_price['city_id'],
                                'service_id' => $city_price['service_id'],
                                'price_type' => $city_price['price_type'],
                                'vendor_id' => $newVendor->id,
                                'from' => $city_price['from'][$i],
                                'to' => $city_price['to'][$i],
                                'price' => $city_price['price'][$i],
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);

                            // dd($data_test);
                        }
                    }
                }
                // if ($city_price['price_type'] == '3') {
                //     for ($i = 0; $i < 15; $i++) {
                //         if (!empty($city_price['from'][$i]) && !empty($city_price['to'][$i]) && !empty($city_price['price'][$i])) {
                //             DB::table('vendor_range_pricing')->insert([
                //                 'vendor_id' => $newVendor->id,
                //                 'from' => $city_price['from'][$i],
                //                 'to' => $city_price['to'][$i],
                //                 'price' => $city_price['price'][$i],
                //                 'created_at' => now(),
                //                 'updated_at' => now(),
                //             ]);
                //         }
                //     }
                // }
            }
        }

        // Handle admin user creation if needed
        if ($adminid == 1) {
            $data = [
                'first_name' => $sanitized['name'],
                'email' => $sanitized['email'],
                'password' => password_hash($request->password, PASSWORD_BCRYPT),
                'activated' => 1,
            ];

            $adminUser = AdminUser::create($data);
            $newVendor->admin_id = $adminUser->id;
            $newVendor->save();

            $vendorRoleId = 3;
            $adminUser->roles()->sync([$vendorRoleId]);
        }
        // dd('1');
        // Respond based on the request type
        if ($request->ajax()) {
            return ['redirect' => url('admin/vendors'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/vendors');
    }



    /**
     * Display the specified resource.
     *
     * @param Vendor $vendor
     * @throws AuthorizationException
     * @return void
     */
    public function show(Vendor $vendor)
    {
        $this->authorize('admin.vendor.show', $vendor);
        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Vendor $vendor
     * @throws AuthorizationException
     * @return Factory|View
     */

    public function edit(Vendor $vendor)
    {
        $id = auth()->guard('admin')->user()->id;

        $vendor->load('city_id');
        // dd($vendor);


        if ($id == 1) {
            $admin_vendors = '';
            $cities = City::all();
        } else {
            $admin_vendors = Vendor::where('status', 1)->where('created_by', 1)->get();
            $cities = City::where('created_by', $id)->get();
        }

        if ($id != 1) {
            $cityid = $vendor->city_id;
        }


        // if ($id == 1) {
        // $services = Service::where('status', 1)->get();
        // } else {
        //     $services = Service::where('created_by', $id)->where('status', 1)->get();
        // }
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $service_ids = $provider ? explode(',', $provider->provider_selected_services) : [];
            $services = Service::whereIn('id', $service_ids)->where('status', 1)->get();
        } else {
            $services = Service::where('status', 1)->get();
        }
        // dd($services);
        if ($vendor->admin_vendor_id) {
            $vendor_price_set = VendorSetPricing::where('vendor_id', $vendor->admin_vendor_id)->get();
        } else {
            $vendor_price_set = VendorSetPricing::where('vendor_id', $vendor->id)->get();
        }

        $vendorrange = DB::table('vendor_range_pricing')->where('vendor_id', $vendor->id)->get();

        // dd($vendorrange);

        // dd($vendor);
        // $this->authorize('admin.vendor.edit', $vendor);
        // dd($vendor->resource_url);

        return view('admin.vendor.edit', [
            'vendor' => $vendor,
            'cities' => $cities,
            'services' => $services,
            'baseprice' => $vendor->base_price,
            'visitprice' => $vendor->visit_price,
            'pricepermile' => $vendor->price_per_mile,
            'cityid' => $id != 1 ? $cityid : 0,
            // 'from' => $vendorrange->pluck('from')->toArray() ?? '',
            // 'to' => $vendorrange->pluck('to')->toArray() ?? '',
            'vendorrange' => $vendorrange,
            'vendorServices' => $vendor,
            'vendor_price_set' => $vendor_price_set,
            'pricetypes' => Vendor::getPriceTypes(),
            'admin_vendors' => $admin_vendors
        ]);
    }

    public function editVendor(Vendor $vendor)
    {

        $id = auth()->guard('admin')->user()->id;

        $vendor->load('city_id');


        if ($id == 1) {
            $cities = City::all();
        } else {
            $cities = City::where('created_by', $id)->get();
        }

        if ($id != 1) {
            $cityid = $vendor->city_id;
        }


        // if ($id == 1) {
        $services = Service::all();
        // } else {
        //     $services = Service::where('created_by', $id)->get();
        // }

        // dd($services);

        $vendorrange = DB::table('vendor_service_price')->where('vendor_id', $vendor->id)->get();

        $vendorrange = $vendorrange->map(function ($item) {
            // Only attach range_pricing if price_type is 3
            if ($item->price_type == 3) {
                $item->range_pricing = DB::table('vendor_range_pricing')
                    ->where('vendor_service_price_id', $item->id)
                    ->get();
            } else {
                $item->range_pricing = []; // Empty array if price_type is not 3
            }

            return $item;
        });

        // $vendorrange = DB::table('vendor_service_price')
        //                 ->join('vendor_range_pricing', 'vendor_service_price.id', '=', 'vendor_range_pricing.vendor_service_price_id')
        //                 ->where('vendor_service_price.vendor_id', $vendor->id)
        //                 ->get();

        // dd($vendorrange[0]->range_pricing);

        // $vendorServicePrices = DB::table('vendor_service_price')
        //     ->where('vendor_id', $vendor->id)
        //     ->get();

        // $vendorRangePrices = DB::table('vendor_range_pricing')
        //     ->where('vendor_id', $vendor->id)
        //     ->get();

        // Merge the two collections
        // $vendorrange = $vendorServicePrices->concat($vendorRangePrices);



        // dd($vendorrange);

        // dd($vendor);
        $this->authorize('admin.vendor.edit', $vendor);
        // dd($vendor->resource_url);

        return view('admin.vendor.edit_vendor', [
            'vendor' => $vendor,
            'cities' => $id != 1 ? $cities : [],
            'services' => $services,
            'baseprice' => $vendor->base_price,
            'visitprice' => $vendor->visit_price,
            'pricepermile' => $vendor->price_per_mile,
            'cityid' => $id != 1 ? $cityid : 0,
            // 'from' => $vendorrange->pluck('from')->toArray() ?? '',
            // 'to' => $vendorrange->pluck('to')->toArray() ?? '',
            'vendorrange' => $vendorrange,
            'vendorServices' => $vendor,
            'pricetypes' => Vendor::getPriceTypes()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateVendor $request
     * @param Vendor $vendor
     * @return array|RedirectResponse|Redirector
     */
    // public function update(UpdateVendor $request, Vendor $vendor)
    // {
    //     dd($request->all());
    //     $adminid = auth()->guard('admin')->user()->id;
    //     $sanitized = $request->getSanitized();
    //     if($adminid==1){
    //         $vendor->update([
    //             'name' => $sanitized['name'],
    //             'email' => $sanitized['email'] ?? null,
    //             'number' => $sanitized['number'] ?? '',
    //             'address' => $sanitized['address'] ?? '',
    //             'status' => $sanitized['status'] ?? false,
    //             'code' => $sanitized['code'] ?? '',
    //             'agency' => $sanitized['agency'] ?? '',
    //             'contract_start_date' => $sanitized['contract_start_date'],
    //             'contract_end_date' => $sanitized['contract_end_date']
    //         ]);

    //     }else{
    //         $vendor->update([
    //             'name' => $sanitized['name'],
    //             'email' => $sanitized['email'] ?? null,
    //             'number' => $sanitized['number'] ?? '',
    //             'address' => $sanitized['address'] ?? '',
    //             'status' => $sanitized['status'] ?? false,
    //             'code' => $sanitized['code'] ?? '',
    //             'agency' => $sanitized['agency'] ?? '',
    //             'contract_start_date' => $sanitized['contract_start_date'],
    //             'contract_end_date' => $sanitized['contract_end_date'],
    //             'city_id' => $sanitized['city_id'],
    //             'service_id' => $sanitized['service_id'],
    //             'price_type' => $sanitized['price_type'] ?? 1,
    //             'price' => $sanitized['price'] ?? 0.00,
    //             'base_price' => $sanitized['base_price'] ?? 0,
    //             'visit_price' => $sanitized['visit_price'] ?? 0,
    //             'price_per_mile' => $sanitized['price_per_mile'] ?? 0
    //         ]);

    //     }
    //     // Update primary vendor details

    //     // dd($request->city_prices);
    //     // Handle city prices
    //     if (isset($request->city_prices) && is_array($request->city_prices)) {
    //         foreach ($request->city_prices as $city_price) {
    //             if ($request['price_type'] == '3') {
    //                 // Fetch existing records
    //                 $existingRangePricings = DB::table('vendor_range_pricing')
    //                     ->where('vendor_id', $vendor->id)
    //                     ->pluck('id', DB::raw("CONCAT(`from`, '-', `to`)"));


    //                 for ($i = 0; $i < 15; $i++) {
    //                     if (!empty($city_price['from'][$i]) && !empty($city_price['to'][$i]) && !empty($city_price['price'][$i])) {
    //                         $key = $city_price['from'][$i] . '-' . $city_price['to'][$i];

    //                         if ($existingRangePricings->has($key)) {
    //                             // Update existing record
    //                             DB::table('vendor_range_pricing')
    //                                 ->where('id', $existingRangePricings[$key])
    //                                 ->update([
    //                                     'price' => $city_price['price'][$i],
    //                                     'updated_at' => now()
    //                                 ]);
    //                         } else {
    //                             // Insert new record
    //                             DB::table('vendor_range_pricing')->insert([
    //                                 'vendor_id' => $vendor->id,
    //                                 'from' => $city_price['from'][$i],
    //                                 'to' => $city_price['to'][$i],
    //                                 'price' => $city_price['price'][$i],
    //                                 'created_at' => now(),
    //                                 'updated_at' => now()
    //                             ]);
    //                         }
    //                     }
    //                 }
    //             }
    //         }
    //     }

    //     // Handle admin user update if needed
    //     if ($adminid == 1) {
    //         $adminUser = AdminUser::find($vendor->admin_id);
    //         if ($adminUser) {
    //             $adminUser->update([
    //                 'first_name' => $sanitized['name'],
    //                 'email' => $sanitized['email'],
    //                 'password' => password_hash($request->password, PASSWORD_BCRYPT),
    //                 'activated' => 1,
    //             ]);

    //             $vendorRoleId = 3;
    //             $adminUser->roles()->sync([$vendorRoleId]);
    //         }
    //     }

    //     // Respond based on the request type
    //     if ($request->ajax()) {
    //         return ['redirect' => url('admin/vendors'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
    //     }

    //     return redirect('admin/vendors');
    // }

    public function update(UpdateVendor $request, Vendor $vendor)
    {
        $adminId = auth()->guard('admin')->user()->id;
        $created_by = auth()->user()->id;
        $sanitized = $request->getSanitized();
        $provider = Provider::where('admin_id', $adminId)->first();

        // Initialize vendor_id with current vendor's id by default
        $vendor_id = $vendor->id;

        if ($adminId == 1) {
            $vendorData = [
                'name' => $sanitized['name'],
                'email' => $sanitized['email'] ?? null,
                'number' => $sanitized['number'] ?? '',
                'address' => $sanitized['address'] ?? '',
                'status' => $sanitized['status'] ?? false,
                'code' => $sanitized['code'] ?? '',
                'agency' => $sanitized['agency'] ?? '',
                'country_code' => $sanitized['country_code'] ?? '',
                'contract_start_date' => $sanitized['contract_start_date'],
                'contract_end_date' => $sanitized['contract_end_date'],
            ];
        } else {
            $vendorName = $sanitized['name'] ?? null;

            if (($sanitized['vendor_type'] ?? 'external') === 'system' && !empty($sanitized['admin_vendor_id'])) {
                $vendor = Vendor::find($sanitized['admin_vendor_id']);
                $vendorName = $vendor ? $vendor->name : null;
                $vendor_id = $sanitized['admin_vendor_id']; // override if system vendor
            }

            $vendorData = [
                'name' => $vendorName,
                'email' => $sanitized['email'] ?? null,
                'number' => $sanitized['number'] ?? '',
                'address' => $sanitized['address'] ?? '',
                'status' => $sanitized['status'] ?? false,
                'code' => $sanitized['code'] ?? '',
                'agency' => $sanitized['agency'] ?? '',
                'contract_start_date' => $sanitized['contract_start_date'],
                'contract_end_date' => $sanitized['contract_end_date'],
                'vendor_type' => $sanitized['vendor_type'] ?? 'external',
                'country_code' => $sanitized['country_code'] ?? '',
                'admin_vendor_id' => $sanitized['admin_vendor_id'] ?? null,
            ];
        }

        // Update vendor data
        $vendor->update($vendorData);

        VendorSetPricing::where('vendor_id', $vendor->id)->delete();

        if (isset($request->city_prices) && is_array($request->city_prices) && !empty($request->city_prices)) {
            $cityPrices = $request->city_prices;

            foreach ($cityPrices as $data) {
                if ($data['price_type'] === 'Range Wise' && isset($data['ranges']) && is_array($data['ranges'])) {
                    foreach ($data['ranges'] as $range) {
                        VendorSetPricing::create([
                            'provider_id' => $provider->id ?? null,
                            'created_by' => $created_by,
                            'vendor_id' => $vendor_id,
                            'city' => $data['city'] ?? '',
                            'service_id' => $data['service_id'] ?? '',
                            'price_type' => 'Range Wise',
                            'from' => $range['from'] ?? '',
                            'to' => $range['to'] ?? '',
                            'price' => $range['price'] ?? '',
                            'base_price' => null,
                            'visit_price' => null,
                            'price_per_mile' => null,
                            'fixed_price' => null,
                        ]);
                    }
                } else {
                    VendorSetPricing::create([
                        'provider_id' => $provider->id ?? null,
                        'created_by' => $created_by,
                        'vendor_id' => $vendor_id,
                        'city' => $data['city'] ?? '',
                        'service_id' => $data['service_id'] ?? '',
                        'price_type' => $data['price_type'] ?? '',
                        'fixed_price' => $data['fixed_price'] ?? null,
                        'base_price' => $data['base_price'] ?? null,
                        'visit_price' => $data['visit_price'] ?? null,
                        'price_per_mile' => $data['price_per_mile'] ?? null,
                        'from' => null,
                        'to' => null,
                        'price' => null,
                    ]);
                }
            }
        }

        return $request->ajax()
            ? ['redirect' => url('admin/vendors'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')]
            : redirect('admin/vendors');
    }

    public function updateVendor(UpdateVendor $request, Vendor $vendor)
    {

        die('ok ok');
        $adminId = auth()->guard('admin')->user()->id;

        // Sanitize request data
        $sanitized = $request->getSanitized();
        // echo 'ok';
        //         dd($request->city_prices);

        // Basic vendor data to update
        $vendorData = [
            'name' => $sanitized['name'],
            'email' => $sanitized['email'] ?? null,
            'number' => $sanitized['number'] ?? '',
            'address' => $sanitized['address'] ?? '',
            'status' => $sanitized['status'] ?? false,
            'code' => $sanitized['code'] ?? '',
            'agency' => $sanitized['agency'] ?? '',
            'contract_start_date' => $sanitized['contract_start_date'],
            'contract_end_date' => $sanitized['contract_end_date'],
        ];

        // Update vendor data
        $vendor->update($vendorData);

        // Prepare city prices data
        $cityPricesData = [];

        if (isset($request->city_prices) && is_array($request->city_prices)) {
            foreach ($request->city_prices as $city_price) {


                if ($adminId !== 1) {
                    // dd('1');
                    $cityPricesData[] = [
                        'city_id' => $city_price['city_id'],
                        'service_id' => $city_price['service_id'],
                        'price_type' => $city_price['price_type'] ?? 1,
                        'price' => $city_price['price'] ?? 0.00,
                        'base_price' => $city_price['base_price'] ?? 0,
                        'visit_price' => $city_price['visit_price'] ?? 0,
                        'price_per_mile' => $city_price['price_per_mile'] ?? 0,
                    ];
                }
                // dd('2');
            }
        }


        return $request->ajax()
            ? ['redirect' => url('admin/vendors'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')]
            : redirect('admin/vendors');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyVendor $request
     * @param Vendor $vendor
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyVendor $request, Vendor $vendor)
    {
        try {
            $original = $vendor->getOriginal();
            // $vendor->delete();
            DB::table('vendors')
                ->where('id', $vendor->id)
                ->update(['is_archive' => 1, 'status' => 0]);
            Audit::create([
                'user_id'        => auth()->id(),
                'event'          => 'deleted',
                'auditable_type' => get_class($vendor),
                'auditable_id'   => $vendor->id,
                'old_values'     => $original,
                'new_values'     => ['is_archive' => 1, 'status' => 0],
                'url'            => request()->fullUrl(),
                'ip_address'     => request()->ip(),
                'user_agent'     => request()->userAgent(),
                'tags'           => 'manual-archive-as-delete',
            ]);
            if ($request->ajax()) {
                return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
            }

            return redirect()->back()->with('success', trans('brackets/admin-ui::admin.operation.succeeded'));
        } catch (\Illuminate\Database\QueryException $e) {
            // Check for foreign key constraint violation
            if ($e->getCode() == '23000') {
                $errorMessage = 'This vendor is associated with other data and cannot be deleted.';

                if ($request->ajax()) {
                    return response(['message' => $errorMessage], 400);
                }

                return redirect()->back()->with('error', $errorMessage);
            }

            // For other SQL errors, rethrow the exception
            throw $e;
        }
    }


    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyVendor $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyVendor $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    // Vendor::whereIn('id', $bulkChunk)->delete();
                    // $ids = $bulkChunk->toArray();
                    // DB::table('vendors')->whereIn('id', $ids)->update(['is_archive' => 1, 'status' => 0]);
                    $vendors = Vendor::whereIn('id', $bulkChunk)->get();
                    foreach ($vendors as $vendor) {
                        $original = $vendor->getOriginal();

                        // Archive the vendor
                        $vendor->update([
                            'is_archive' => 1,
                            'status' => 0,
                        ]);

                        // Manual audit log for delete
                        Audit::create([
                            'user_id'        => auth()->id(),
                            'event'          => 'deleted',
                            'auditable_type' => get_class($vendor),
                            'auditable_id'   => $vendor->id,
                            'old_values'     => $original,
                            'new_values'     => ['is_archive' => 1, 'status' => 0],
                            'url'            => request()->fullUrl(),
                            'ip_address'     => request()->ip(),
                            'user_agent'     => request()->userAgent(),
                            'tags'           => 'manual-archive-as-delete',
                        ]);
                    }
                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }

    public function unarchive(Vendor $vendor)
    {
        $original = $vendor->getOriginal();

        DB::table('vendors')
            ->where('id', $vendor->id)
            ->update(['is_archive' => 0, 'status' => 1]);
        $updatedVendor = Vendor::find($vendor->id);
        Audit::create([
            'user_id'        => auth()->id(),
            'event'          => 'restored', // or 'unarchived'
            'auditable_type' => Vendor::class,
            'auditable_id'   => $vendor->id,
            'old_values'     => ['is_archive' => $original['is_archive'], 'status' => $original['status']],
            'new_values'     => ['is_archive' => 0, 'status' => 1],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'tags'           => 'manual-unarchive',
        ]);

        return redirect()->back();
    }
}
