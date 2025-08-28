<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssistantCertificate\BulkDestroyAssistantCertificate;
use App\Http\Requests\Admin\AssistantCertificate\DestroyAssistantCertificate;
use App\Http\Requests\Admin\AssistantCertificate\IndexAssistantCertificate;
use App\Http\Requests\Admin\AssistantCertificate\StoreAssistantCertificate;
use App\Http\Requests\Admin\AssistantCertificate\UpdateAssistantCertificate;
use App\Models\AssistantCertificate;
use Brackets\AdminListing\Facades\AdminListing;
use Carbon\Carbon;
use App\Models\DriverDocument;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AssistantCertificatesController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexAssistantCertificate $request
     * @return array|Factory|View
     */
    public function index(IndexAssistantCertificate $request, $id)
    {

        $adminid = auth()->guard('admin')->user()->id;

        // Create an AdminListing instance for a specific model and process the request
        $data = AdminListing::create(AssistantCertificate::class)->processRequestAndGet(
            // Pass the request with params
            $request,

            // Set columns to query
            ['id', 'assistant_id', 'name', 'issue_date', 'expiry_date', 'created_by', 'certificate_id'],

            // Set columns to search in
            ['id', 'name', 'assistant.first_name', 'assistant.middle_name', 'assistant.last_name'],

            // Define the query
            function ($query) use ($id, $adminid) {
                $query->join('assistant', 'assistant.id', '=', 'assistant_certificates.assistant_id');

                if ($adminid == 1) {
                    $query->where('assistant_certificates.assistant_id', $id);
                } else {
                    $query->where('assistant_certificates.assistant_id', $id)
                          ->where('assistant_certificates.created_by', $adminid);
                }
            }
        );

        $data->load('assistant','document');

        // dd($data);

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.assistant-certificate.index', ['data' => $data, 'id' => $id]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create($id)
    {
        $assistant_id = $id;
        $this->authorize('admin.assistant-certificate.create');
        $id=auth()->guard('admin')->user()->id;

        // if($id == 1){
            $documents=DriverDocument::where('status',1)->get();
        // }else{
        //     $documents=DriverDocument::where('status',1) ->where('created_by', $id)->get();
        // }

        return view('admin.assistant-certificate.create',['id'=>$id,'documents'=>$documents,'assistant_id'=>$assistant_id]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreAssistantCertificate $request
     * @return array|RedirectResponse|Redirector
     */
    public function store($id,StoreAssistantCertificate $request)
    {
        // dd($id);
        $adminid=auth()->guard('admin')->user()->id;
        // Sanitize input
        $sanitized = $request->getSanitized();
        $sanitized['assistant_id']=$id;
        $sanitized['created_by']=$adminid;


        // Store the AssistantCertificate
        $assistantCertificate = AssistantCertificate::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/assistants/'.$id.'/assistant-certificates'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/assistants/'.$id.'/assistant-certificates');
    }

    /**
     * Display the specified resource.
     *
     * @param AssistantCertificate $assistantCertificate
     * @throws AuthorizationException
     * @return void
     */
    public function show(AssistantCertificate $assistantCertificate)
    {
        $this->authorize('admin.assistant-certificate.show', $assistantCertificate);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param AssistantCertificate $assistantCertificate
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit($id,AssistantCertificate $assistantCertificate)
    {
        $admin=auth()->guard('admin')->user()->id;
        $this->authorize('admin.assistant-certificate.edit', $assistantCertificate);

        // if($admin != 1){
        //     $documents = DriverDocument::where('status', 1)
        //                             ->where('created_by',$admin)
        //                             // ->where('id',$driverProof->document_id)
        //                             ->get();
        // }

        // if($admin == 1){
            $documents =DriverDocument::where('status', 1)->get();
        // }
        // dd($documents);

        return view('admin.assistant-certificate.edit', [
            'assistantCertificate' => $assistantCertificate,
            'id'=>$id,
            'documents'=>$documents
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateAssistantCertificate $request
     * @param AssistantCertificate $assistantCertificate
     * @return array|RedirectResponse|Redirector
     */
    public function update($id,UpdateAssistantCertificate $request, AssistantCertificate $assistantCertificate)
    {
        // dd($request->all());
        $adminid=auth()->guard('admin')->user()->id;
        // Sanitize input
        $sanitized = $request->getSanitized();
        $sanitized['assistant_id']=$id;
        // $sanitized['created_by']=$adminid;
        // dd($sanitized);
        // Update changed values AssistantCertificate
        $assistantCertificate->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/assistants/'.$id.'/assistant-certificates'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/assistants/'.$id.'/assistant-certificates');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyAssistantCertificate $request
     * @param AssistantCertificate $assistantCertificate
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy($id,DestroyAssistantCertificate $request, AssistantCertificate $assistantCertificate)
    {
        $assistantCertificate->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyAssistantCertificate $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy($id,BulkDestroyAssistantCertificate $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    DB::table('assistantCertificates')->whereIn('id', $bulkChunk)
                        ->update([
                            'deleted_at' => Carbon::now()->format('Y-m-d H:i:s')
                    ]);

                });
        });

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

}
