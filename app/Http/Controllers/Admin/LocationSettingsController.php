<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LocationSetting\BulkDestroyLocationSetting;
use App\Http\Requests\Admin\LocationSetting\DestroyLocationSetting;
use App\Http\Requests\Admin\LocationSetting\IndexLocationSetting;
use App\Http\Requests\Admin\LocationSetting\StoreLocationSetting;
use App\Http\Requests\Admin\LocationSetting\UpdateLocationSetting;
use App\Models\LocationSetting;
use App\Models\Provider;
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

class LocationSettingsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexLocationSetting $request
     * @return array|Factory|View
     */
    public function index(IndexLocationSetting $request)
    {
        // dd('sdfghvj');
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(LocationSetting::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'provider_id', 'buliding_name', 'city', 'state', 'country', 'postal_code'],

            // set columns to searchIn
            ['id', 'address', 'buliding_name', 'city', 'state', 'country', 'postal_code']
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.location-setting.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    // public function create()
    // {
    //     $user = auth()->user();
    //     // dd($user);
    //     $this->authorize('admin.location-setting.create');

    //     $location_setting = null;

    //     if ($user->type === 'provider') {
    //         $provider = Provider::where('admin_id', $user->id)->first();

    //         if ($provider) {
    //             $location_setting = LocationSetting::where('provider_id', $provider->id)->get();
    //         }
    //     }
    //     // dd($provider);
    //     // dd($location_setting);

    //     return view('admin.location-setting.create', compact('user','location_setting'));
    // }

    public function create()
    {
        // dd('sdfcgvh');
        $user = auth()->user();
        $this->authorize('admin.location-setting.create');

        $location_setting = null;
        $user_role = $user->roles->first()->name;
        // dd($user_role);

        if ($user_role === 'Provider') {
            $provider = Provider::where('admin_id', $user->id)->first();

            if ($provider) {
                $location_setting = LocationSetting::where('provider_id', $provider->id)->first();
            }
        } elseif ($user_role === 'Vendor') {
            $vendor = Vendor::where('admin_id', $user->id)->first();
            // dd($vendor);

            if ($vendor) {
                $location_setting = LocationSetting::where('vendor_id', $vendor->id)->first();
            }
        }

        return view('admin.location-setting.create', compact('user', 'location_setting'));
    }

    /**
     * Store or update a location setting.
     *
     * @param StoreLocationSetting $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreLocationSetting $request)
    {
        // dd($request->all());
        // dd("asdfghjkl");
        $sanitized = $request->getSanitized();
        $user = auth()->user();
        $user_role = $user->roles->first()->name;
        $adminId = $user->id;
        // dd($adminId);

        if ($user_role === 'Provider') {
            $provider = Provider::where('admin_id', $adminId)->first();

            if (!$provider) {
                return response()->json(['message' => 'Provider not found'], 404);
            }

            $sanitized['provider_id'] = $provider->id;

            // Update or create location setting
            LocationSetting::updateOrCreate(
                ['provider_id' => $provider->id],
                $sanitized
            );

        } elseif ($user_role === 'Vendor') {
            $vendor = Vendor::where('admin_id', $adminId)->first();
            // dd($vendor);

            if (!$vendor) {
                return response()->json(['message' => 'Vendor not found'], 404);
            }

            $sanitized['vendor_id'] = $vendor->id;

            // Update or create location setting
            LocationSetting::updateOrCreate(
                ['vendor_id' => $vendor->id],
                $sanitized
            );

        } else {
            return redirect()->back()->withErrors(['error' => 'Unauthorized']);
        }

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/profile-settings/create'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/profile-settings/create')->with('message', 'Location setting saved successfully');
    }



    /**
     * Display the specified resource.
     *
     * @param LocationSetting $locationSetting
     * @throws AuthorizationException
     * @return void
     */
    public function show(LocationSetting $locationSetting)
    {
        $this->authorize('admin.location-setting.show', $locationSetting);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param LocationSetting $locationSetting
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(LocationSetting $locationSetting)
    {
        // dd($locationSetting);
        $this->authorize('admin.location-setting.edit', $locationSetting);


        return view('admin.location-setting.edit', [
            'locationSetting' => $locationSetting,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateLocationSetting $request
     * @param LocationSetting $locationSetting
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateLocationSetting $request, LocationSetting $locationSetting)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values LocationSetting
        $locationSetting->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/location-settings'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/location-settings');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyLocationSetting $request
     * @param LocationSetting $locationSetting
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyLocationSetting $request, LocationSetting $locationSetting)
    {
        $locationSetting->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyLocationSetting $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyLocationSetting $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    LocationSetting::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
