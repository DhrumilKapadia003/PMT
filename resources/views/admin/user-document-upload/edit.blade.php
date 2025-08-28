@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.user-document-upload.actions.edit', ['name' => $userDocumentUpload->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <user-document-upload-form :action="'{{ $userDocumentUpload->resource_url }}'"
                :data="{{ $userDocumentUpload->toJson() }}" :is-edit-mode="{{ request()->has('edit') ? 'true' : 'false' }}"
                v-cloak inline-template>
                
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i>
                        {{ trans('admin.user-document-upload.actions.edit', ['name' => $userDocumentUpload->document_name]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.user-document-upload.components.form-elements')
                    </div>

                </form>

            </user-document-upload-form>

        </div>

    </div>
    <script>
        var profileSettingsCreateRoute = "{{ route('admin/profile-settings/create') }}";
    </script>
@endsection
