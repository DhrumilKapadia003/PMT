<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserDocumentUpload\BulkDestroyUserDocumentUpload;
use App\Http\Requests\Admin\UserDocumentUpload\DestroyUserDocumentUpload;
use App\Http\Requests\Admin\UserDocumentUpload\IndexUserDocumentUpload;
use App\Http\Requests\Admin\UserDocumentUpload\StoreUserDocumentUpload;
use App\Http\Requests\Admin\UserDocumentUpload\UpdateUserDocumentUpload;
use App\Models\UserDocumentUpload;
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

class UserDocumentUploadController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexUserDocumentUpload $request
     * @return array|Factory|View
     */
    public function index(IndexUserDocumentUpload $request)
    {
        $user = auth()->user();
        $role = $user->roles->first()?->name;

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

        return view('admin.user-document-upload.index', ['data' => $data]);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create(IndexUserDocumentUpload $request)
    {
        $this->authorize('admin.user-document-upload.create');

        $documents = UserDocumentUpload::with('media')->get();

        $user = auth()->user();
        $role = $user->roles->first()?->name;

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

        return view('admin.user-document-upload.create', compact('documents'));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param StoreUserDocumentUpload $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreUserDocumentUpload $request)
{
    // Sanitize input
    $sanitized = $request->getSanitized();

    // Store the UserDocumentUpload
    $userDocumentUpload = UserDocumentUpload::create($sanitized);

    if ($request->ajax()) {
        return ['redirect' => url('admin/profile-settings/create'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
    }

    return redirect('admin/user-document-uploads');
}

    /**
     * Display the specified resource.
     *
     * @param UserDocumentUpload $userDocumentUpload
     * @throws AuthorizationException
     * @return void
     */
    public function show(UserDocumentUpload $userDocumentUpload)
    {
        $this->authorize('admin.user-document-upload.show', $userDocumentUpload);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param UserDocumentUpload $userDocumentUpload
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(UserDocumentUpload $userDocumentUpload)
    {
        $this->authorize('admin.user-document-upload.edit', $userDocumentUpload);

        $documents = UserDocumentUpload::with('media')->get();


        return view('admin.user-document-upload.edit', [
            'userDocumentUpload' => $userDocumentUpload,
            'documents'=> $documents
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateUserDocumentUpload $request
     * @param UserDocumentUpload $userDocumentUpload
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateUserDocumentUpload $request, UserDocumentUpload $userDocumentUpload)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values UserDocumentUpload
        $userDocumentUpload->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/profile-settings/create'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/user-document-uploads');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyUserDocumentUpload $request
     * @param UserDocumentUpload $userDocumentUpload
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyUserDocumentUpload $request, UserDocumentUpload $userDocumentUpload)
    {
        $userDocumentUpload->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyUserDocumentUpload $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyUserDocumentUpload $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    UserDocumentUpload::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
