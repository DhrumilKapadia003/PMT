<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProfileSetting\BulkDestroyProfileSetting;
use App\Http\Requests\Admin\ProfileSetting\DestroyProfileSetting;
use App\Http\Requests\Admin\ProfileSetting\IndexProfileSetting;
use App\Http\Requests\Admin\UserDocumentUpload\IndexUserDocumentUpload;
use App\Models\UserDocumentUpload;
use App\Http\Requests\Admin\ProfileSetting\StoreProfileSetting;
use App\Http\Requests\Admin\ProfileSetting\UpdateProfileSetting;
use App\Models\LocationSetting;
use App\Models\ProfileSetting;
use App\Models\Company;
use App\Models\Provider;
use App\Models\Vendor;
use App\Models\WorkingHour;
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
use Illuminate\Http\Request;
use Carbon\Carbon;

class ProfileSettingsController extends Controller
{

    public $adminUser;
    protected $guard = 'admin';
    /**
     * Get logged user before each method
     *
     * @param Request $request
     */
    protected function setUser($request)
    {
        if (empty($request->user($this->guard))) {
            abort(404, 'Admin User not found');
        }

        $this->adminUser = $request->user($this->guard);
    }

    /**
     * Display a listing of the resource.
     *
     * @param IndexProfileSetting $request
     * @return array|Factory|View
     */
    // public function index(IndexProfileSetting $request)
    // {
    //     // create and AdminListing instance for a specific model and
    //     $data = AdminListing::create(ProfileSetting::class)->processRequestAndGet(
    //         // pass the request with params
    //         $request,

    //         // set columns to query
    //         ['id', 'provider_id', 'provider_name', 'primary_phone_number', 'secondary_phone_number', 'primary_voice_number', 'secondary_voice_number', 'primary_email_address', 'secondary_email_address', 'fax_number', 'medicaid_id', 'tax_id', 'npi_number', 'logo', 'business_type'],

    //         // set columns to searchIn
    //         ['id', 'provider_name', 'primary_email_address', 'secondary_email_address', 'medicaid_id', 'tax_id', 'npi_number', 'description', 'logo', 'business_type']
    //     );

    //     if ($request->ajax()) {
    //         if ($request->has('bulk')) {
    //             return [
    //                 'bulkItems' => $data->pluck('id')
    //             ];
    //         }
    //         return ['data' => $data];
    //     }

    //     // return view('admin.profile-setting.index', ['data' => $data]);

    //     return view('admin.profile-setting.index', ['data' => $data]);

    // }

    public function index()
    {
        return redirect()->route('admin/profile-settings/create');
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
    //     $isProvider = $user->hasRole('Provider');

    //     $providerId = $isProvider ? $user->id : null;

    //     // Fetch existing profile setting if it exists
    //     $profileSetting = ProfileSetting::where('provider_id', $providerId)->first();

    //     // Pass an empty array if no profile setting exists
    //     $profileSettingData = $profileSetting ? $profileSetting->toArray() : [];

    //     return view('admin.profile-setting.create', [
    //         'profileSetting' => $profileSettingData,
    //     ]);
    // }



    // /**
    //  * Store a newly created resource in storage.
    //  *
    //  * @param StoreProfileSetting $request
    //  * @return array|RedirectResponse|Redirector
    //  */
    // public function store(StoreProfileSetting $request)
    // {
    //     $user = auth()->user();
    //     $isProvider = $user->hasRole('Provider');
    //     $providerId = $isProvider ? $user->id : null;
    //     // dd($providerId);
    //     $sanitized = $request->getSanitized();

    //     $profileSetting = ProfileSetting::where('provider_id', $providerId)->first();

    //     if ($profileSetting) {
    //         $profileSetting->update($sanitized);
    //     } else {
    //         $profileSetting = ProfileSetting::create(array_merge($sanitized, ['provider_id' => $providerId]));
    //     }

    //     if ($request->ajax()) {
    //         return [
    //             'redirect' => url('admin/profile-settings'),
    //             'message' => trans('brackets/admin-ui::admin.operation.succeeded')
    //         ];
    //     }

    //     return redirect('admin/profile-settings');
    // }

    public function create(IndexUserDocumentUpload $request) // Ensure $id is passed as a parameter
    {
        // dd("sd");
        $this->authorize('admin.working-hour.create');

        $user = auth()->user();
        $user_id = $user->id;
        $user_profile_setting = ProfileSetting::where('admin_id', $user_id)->first();
        // dd( $user_profile_setting);
        // dd($user_id);
        $first_name = $user->first_name . ' ' . $user->last_name;
        $company = Company::where('provider_id', $user->id)->first();
        // dd( $company);


        $adminid = auth()->guard('admin')->user()->id;


        $provider = Provider::where('admin_id', $user->id)->first();
        $vendor = Vendor::where('admin_id', $user->id)->first();
        // dd($user->id,$vendor);

        $roles = auth()->user()->getRoleNames()->first();
        // dd($roles);

        if (!in_array($roles, ['Vendor', 'Provider'])) {
            session()->flash('alert', 'Please Do Provider Login');
            auth()->logout();
            return redirect('admin/login');
        }

        // Determine if user is a provider or vendor
        $relation = $provider ? 'provider' : 'vendor';
        $entity = $provider ?: $vendor;
        // dd($relation,$entity);

        // Fetch associated data
        $workingHours = WorkingHour::where("{$relation}_id", $entity->id)->first(); // (if needed separately)

        $workingHour = WorkingHour::where("{$relation}_id", $entity->id)->get();

        $user_timezone = $user_profile_setting->time_zone ?? 'UTC';
        $user_timeformat = $user_profile_setting->time_format ?? 'HH:mm'; // 'HH:mm' or 'hh:mm A'

        $workingHour->transform(function ($hour) use ($user_timezone, $user_timeformat) {
            // Convert time format string
            $formatMap = [
                'HH:mm' => 'H:i',
                'hh:mm A' => 'h:i A',
            ];
            $carbonFormat = $formatMap[$user_timeformat] ?? 'H:i'; // default fallback

            $start = Carbon::parse($hour->start_time, 'UTC')->setTimezone($user_timezone);
            $end = Carbon::parse($hour->end_time, 'UTC')->setTimezone($user_timezone);

            $hour->start_time = $start->format($carbonFormat);
            $hour->end_time = $end->format($carbonFormat);

            return $hour;
        });


        // dd($workingHour);
        $profileSetting = ProfileSetting::where("{$relation}_id", $entity->id)->first();
        $profileSettingData = $profileSetting ? $profileSetting->toArray() : [];
        $location_setting = LocationSetting::where("{$relation}_id", $entity->id)->first();

        // Fetch vendors and providers
        $vendors = Vendor::where('status', 1)->get();
        // $providers = $id ? Provider::find($id) : null; // Fetch provider if $id is provided

        // Fetch existing company details if $id is provided
        // $company = $id ? Company::where('provider_id', $id)->first() : null;

        $documents = UserDocumentUpload::with('media')->get();

        $role = auth()->user()?->getRoleNames()->first();

        if (!$role || !in_array($role, ['Vendor', 'Provider'])) {
            session()->flash('alert', 'Please do a Provider or Vendor login.');
            auth()->logout();
            return redirect('admin/login');
        }


        $data = AdminListing::create(UserDocumentUpload::class)
            ->processRequestAndGet(
                $request,
                ['id', 'document_name', 'role', 'admin_id'],
                ['id', 'document_name', 'role'],
                function ($query) use ($user, $role) {
                    $query->where('admin_id', $user->id)
                        ->where('role', $role);
                }
            );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return ['bulkItems' => $data->pluck('id')];
            }
            return ['data' => $data];
        }

        // Return view with data
        return view('admin.profile-setting.create', [
            'profileSetting' => $profileSettingData,
            'workingHours' => $workingHours,
            'workingHour' => $workingHour,
            'user_timeformat' => $user_timeformat,
            'user_timezone' => $user_timezone,
            'location_setting' => $location_setting,
            'first_name' => $first_name,
            'adminUser' => $user,
            'documents' => $documents,
            'vendors' => $vendors,
            'adminid' => $adminid,
            'company' => $company,
            'user' => $user,

            // 'providers' => $providers,
            // 'company' => $company,
        ]);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param StoreProfileSetting $request
     * @return array|RedirectResponse|Redirector
     */
    // public function store(StoreProfileSetting $request)
    // {
    //     $user = auth()->user();

    //     // Check if the user is a provider and get the provider ID from the 'provider' table
    //     $provider = Provider::where('admin_id', $user->id)->first();
    //     $providerId = $provider ? $provider->id : null;

    //     if (!$providerId) {
    //         return redirect('admin/profile-settings')->withErrors(['message' => 'Provider not found']);
    //     }

    //     $sanitized = $request->getSanitized();

    //     // Check for an existing profile setting for the provider
    //     $profileSetting = ProfileSetting::where('provider_id', $providerId)->first();

    //     if ($profileSetting) {
    //         // Update the existing profile setting
    //         $profileSetting->update($sanitized);
    //     } else {
    //         // Create a new profile setting
    //         $profileSetting = ProfileSetting::create(array_merge($sanitized, ['provider_id' => $providerId]));
    //     }

    //     if ($request->ajax()) {
    //         return [
    //             'redirect' => url('admin/profile-settings'),
    //             'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
    //         ];
    //     }

    //     return redirect('admin/profile-settings')->with('message', 'Profile setting saved successfully');
    // }

    // public function store(StoreProfileSetting $request)
    // {
    //     $user = auth()->user();

    //     $provider = Provider::where('admin_id', $user->id)->first();
    //     $providerId = $provider ? $provider->id : null;

    //     if (!$providerId) {
    //         return redirect('admin/profile-settings')->withErrors(['message' => 'Provider not found']);
    //     }

    //     $sanitized = $request->getSanitized();

    //     $profileSetting = ProfileSetting::updateOrCreate(
    //         ['provider_id' => $providerId],
    //         array_merge($sanitized, ['provider_id' => $providerId])
    //     );

    //     if ($request->ajax()) {
    //         return [
    //             'redirect' => url('admin/profile-settings'),
    //             'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
    //         ];
    //     }

    //     return redirect('admin/profile-settings')->with('message', 'Profile setting saved successfully');
    // }

    public function store(StoreProfileSetting $request)
    {
        $this->setUser($request);

        $user = auth()->user();
        $user_role = $user->roles->first()?->name;

        $provider = Provider::where('admin_id', $user->id)->first();
        $vendor = Vendor::where('admin_id', $user->id)->first();

        $entityId = null;
        $relationKey = null;

        if ($user_role === 'Provider' && $provider) {
            $entityId = $provider->id;
            $relationKey = 'provider_id';
        } elseif ($user_role === 'Vendor' && $vendor) {
            $entityId = $vendor->id;
            $relationKey = 'vendor_id';
        }

        if (!$entityId || !$relationKey) {
            return redirect('admin/profile-settings')->withErrors(['message' => 'User role not found or unauthorized']);
        }

        $sanitized = $request->getSanitized();

        // Update if record exists for the authenticated user, otherwise create new
        ProfileSetting::updateOrCreate(
            [$relationKey => $entityId],
            array_merge($sanitized, [$relationKey => $entityId, 'admin_id' => $user->id,])

        );

        $this->adminUser->update();

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/profile-settings/create'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/profile-settings/create')->with('message', 'Profile setting saved successfully');
    }






    /**
     * Display the specified resource.
     *
     * @param ProfileSetting $profileSetting
     * @throws AuthorizationException
     * @return void
     */
    public function show(ProfileSetting $profileSetting)
    {
        $this->authorize('admin.profile-setting.show', $profileSetting);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param ProfileSetting $profileSetting
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(ProfileSetting $profileSetting)
    {
        $this->authorize('admin.profile-setting.edit', $profileSetting);


        return view('admin.profile-setting.edit', [
            'profileSetting' => $profileSetting,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateProfileSetting $request
     * @param ProfileSetting $profileSetting
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateProfileSetting $request, ProfileSetting $profileSetting)
    {
        // Sanitize input
        // dd("Sd");
        $sanitized = $request->getSanitized();

        // Update changed values ProfileSetting
        $profileSetting->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/profile-settings'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/profile-settings');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyProfileSetting $request
     * @param ProfileSetting $profileSetting
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyProfileSetting $request, ProfileSetting $profileSetting)
    {
        $profileSetting->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyProfileSetting $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyProfileSetting $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    ProfileSetting::whereIn('id', $bulkChunk)->delete();
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
