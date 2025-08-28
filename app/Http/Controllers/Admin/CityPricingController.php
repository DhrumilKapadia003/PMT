<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CityPricing\BulkDestroyCityPricing;
use App\Http\Requests\Admin\CityPricing\DestroyCityPricing;
use App\Http\Requests\Admin\CityPricing\IndexCityPricing;
use App\Http\Requests\Admin\CityPricing\StoreCityPricing;
use App\Http\Requests\Admin\CityPricing\UpdateCityPricing;
use App\Models\CityPricing;
use App\Models\City;
use App\Models\Service;
use Brackets\AdminListing\Facades\AdminListing;
use Carbon\Carbon;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\Request;

class CityPricingController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexCityPricing $request
     * @return array|Factory|View
     */
    public function index(IndexCityPricing $request, $id)
    {
        $admin = auth()->guard('admin')->user()->id;
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(CityPricing::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'city_id', 'service_id', 'price', 'created_by'],

            // set columns to searchIn
            ['id'],

            function ($query) use ($id, $admin) {
                if ($admin == 1) {
                    $query->where('city_id', $id);
                } else {
                    $query->where('city_id', $id)->where('created_by', $admin);
                }
            }
        );

        $data->load(['city', 'service']);

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.city-pricing.index', ['data' => $data, 'id' => $id]);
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
        if ($admin == 1) {
            $cities = City::all();
        } else {
            $cities = City::where('created_by', $admin)->get();
        }

        $services = Service::all();
        $this->authorize('admin.city-pricing.create');

        return view('admin.city-pricing.create', ['id' => $id, 'cities' => $cities, 'services' => $services]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreCityPricing $request
     * @return array|RedirectResponse|Redirector
     */
    // public function store($id,StoreCityPricing $request)
    // {
    //     dd($request->all());
    //     // Sanitize input
    //     $sanitized = $request->getSanitized();

    //     // Store the CityPricing
    //     $cityPricing = CityPricing::create($sanitized);

    //     if ($request->ajax()) {
    //         return ['redirect' => url('admin/city/'.$id.'/city-pricings'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
    //     }

    //     return redirect('admin/city/'.$id.'city-pricings');
    // }
    public function store($id, StoreCityPricing $request)
    {
        $admin = auth()->guard('admin')->user()->id;
        // Get all data from the request
        $requestData = $request->all();

        foreach ($requestData as $data) {
            // Create a new CityPricing instance with the data
            $cityPricing = new CityPricing();
            $cityPricing->city_id = $data['city_id'];
            $cityPricing->service_id = $data['service_id'];
            $cityPricing->price = $data['price'];
            $cityPricing->created_by = $admin;
            // Save the CityPricing instance
            $cityPricing->save();
        }

        if ($request->ajax()) {
            return ['redirect' => url('admin/city/' . $id . '/city-pricings'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/city/' . $id . '/city-pricings');
    }

    /**
     * Display the specified resource.
     *
     * @param CityPricing $cityPricing
     * @throws AuthorizationException
     * @return void
     */
    public function show(CityPricing $cityPricing)
    {
        $this->authorize('admin.city-pricing.show', $cityPricing);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param CityPricing $cityPricing
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit($id, CityPricing $cityPricing)
    {
        $admin = auth()->guard('admin')->user()->id;

        // dd($id);
        // if($admin==1){
        $cities = City::all();
        // }else{
        //     $cities=City::where('created_by',$admin);
        // }

        $services = Service::all();
        $this->authorize('admin.city-pricing.edit', $cityPricing);

        // dd( $cityPricing);
        // dd($cityPricing);
        return view('admin.city-pricing.edit', [
            'cityPricing' => $cityPricing,
            'id' => $id,
            'cities' => $cities,
            'services' => $services
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateCityPricing $request
     * @param CityPricing $cityPricing
     * @return array|RedirectResponse|Redirector
     */
    // public function update($id,UpdateCityPricing $request, CityPricing $cityPricing)
    // {
    //     dd($request->all());
    //     // Sanitize input
    //     $sanitized = $request->getSanitized();
    //     // Update changed values CityPricing
    //     $cityPricing->update($sanitized);

    //     if ($request->ajax()) {
    //         return [
    //             'redirect' => url('admin/city/'.$id.'/city-pricings'),
    //             'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
    //         ];
    //     }

    //     return redirect('admin/city/'.$id.'/city-pricings');
    // }
    public function update($id, UpdateCityPricing $request, CityPricing $cityPricing)
    {
        $admin = auth()->guard('admin')->user()->id;

        $cityPricing = CityPricing::findOrFail($request['id']);

        // Only allow specific fields to prevent mass assignment vulnerabilities
        $sanitized = $request->only([
            'city_id',
            'service_id',
            'price'
        ]);
        // $sanitized['created_by']=$admin;
        $cityPricing->update($sanitized);

        // Check if the request is AJAX
        if ($request->ajax()) {
            return [
                'redirect' => url('admin/city/' . $id . '/city-pricings'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }
        // Redirect back to the listing page for City Pricing
        return redirect('admin/city/' . $id . '/city-pricings');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyCityPricing $request
     * @param CityPricing $cityPricing
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy($id, DestroyCityPricing $request, CityPricing $cityPricing)
    {
        $cityPricing->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyCityPricing $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyCityPricing $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    DB::table('cityPricings')->whereIn('id', $bulkChunk)
                        ->update([
                            'deleted_at' => Carbon::now()->format('Y-m-d H:i:s')
                        ]);

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
