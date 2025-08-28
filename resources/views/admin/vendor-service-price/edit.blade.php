@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.vendor-service-price.actions.edit', ['name' => $vendorServicePrice->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <vendor-service-price-form
                :action="'{{ $vendorServicePrice->resource_url }}'"
                :data="{{ $vendorServicePrice->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.vendor-service-price.actions.edit', ['name' => $vendorServicePrice->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.vendor-service-price.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </vendor-service-price-form>

        </div>
    
</div>

@endsection