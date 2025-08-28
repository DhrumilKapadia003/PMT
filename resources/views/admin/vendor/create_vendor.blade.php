@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.vendor.actions.create'))
<style>
    .data {
    display: flex;
    align-items: center;
    justify-content: center;
}

.data .col-md-4 {
    flex: 1;
    padding-right: 10px;
}

</style>
@section('body')

    <div class="container-xl">

        <div class="card">
        
        <vendor-form
            :action="'{{ url('admin/vendors/store_vendor') }}'"
            v-cloak
            inline-template>

            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>
                
                <div class="card-header">
                    <i class="fa fa-plus"></i> {{ trans('admin.vendor.actions.create') }}
                </div>

                <div class="card-body">
                    @include('admin.vendor.components.form-elements_vendor')
                </div>
                                
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary" :disabled="submiting">
                        <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                        {{ trans('brackets/admin-ui::admin.btn.save') }}
                    </button>
                </div>
                
            </form>

        </vendor-form>

        </div>

        </div>

    
@endsection