@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.driver-document.actions.create'))

@section('body')

    <div class="container-xl">

                <div class="card">
        
        <driver-document-form
            :action="'{{ url('admin/driver-documents') }}'"
            v-cloak
            inline-template>

            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>
                
                <div class="card-header">
                    <i class="fa fa-plus"></i> {{ trans('New Certificate') }}
                </div>

                <div class="card-body">
                    @include('admin.driver-document.components.form-elements')
                </div>
                
                <div class="card-footer">
                    @if(auth()->user()->hasRole('Administrator'))
                    <button type="submit" class="btn btn-primary" :disabled="submiting">
                        <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                        {{ trans('brackets/admin-ui::admin.btn.save') }}
                    </button>
                    @endif
                </div>
                
            </form>

        </driver-document-form>

        </div>

        </div>

    
@endsection