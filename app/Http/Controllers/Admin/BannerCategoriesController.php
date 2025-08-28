<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerCategory\BulkDestroyBannerCategory;
use App\Http\Requests\Admin\BannerCategory\DestroyBannerCategory;
use App\Http\Requests\Admin\BannerCategory\IndexBannerCategory;
use App\Http\Requests\Admin\BannerCategory\StoreBannerCategory;
use App\Http\Requests\Admin\BannerCategory\UpdateBannerCategory;
use App\Models\BannerCategory;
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

class BannerCategoriesController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexBannerCategory $request
     * @return array|Factory|View
     */
    public function index(IndexBannerCategory $request)
    {
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(BannerCategory::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'category_name', 'status'],

            // set columns to searchIn
            ['id', 'category_name']
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.banner-category.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.banner-category.create');

        return view('admin.banner-category.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreBannerCategory $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreBannerCategory $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Store the BannerCategory
        $bannerCategory = BannerCategory::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/banner-categories'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/banner-categories');
    }

    /**
     * Display the specified resource.
     *
     * @param BannerCategory $bannerCategory
     * @throws AuthorizationException
     * @return void
     */
    public function show(BannerCategory $bannerCategory)
    {
        $this->authorize('admin.banner-category.show', $bannerCategory);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param BannerCategory $bannerCategory
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(BannerCategory $bannerCategory)
    {
        $this->authorize('admin.banner-category.edit', $bannerCategory);


        return view('admin.banner-category.edit', [
            'bannerCategory' => $bannerCategory,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateBannerCategory $request
     * @param BannerCategory $bannerCategory
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateBannerCategory $request, BannerCategory $bannerCategory)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values BannerCategory
        $bannerCategory->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/banner-categories'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/banner-categories');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyBannerCategory $request
     * @param BannerCategory $bannerCategory
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyBannerCategory $request, BannerCategory $bannerCategory)
    {
        $bannerCategory->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyBannerCategory $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyBannerCategory $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    BannerCategory::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
