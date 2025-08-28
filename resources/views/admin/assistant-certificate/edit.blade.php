@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Edit assistant-certificate', ['name' => $assistantCertificate->name]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <assistant-certificate-form
                :action="'{{ $assistantCertificate->resource_url }}'"
                :data="{{ $assistantCertificate->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('Edit', ['name' => $assistantCertificate->name]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.assistant-certificate.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </assistant-certificate-form>

        </div>
    
</div>

@endsection