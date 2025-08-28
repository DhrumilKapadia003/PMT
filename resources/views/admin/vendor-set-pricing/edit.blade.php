@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.vendor-set-pricing.actions.edit', ['name' => $vendorSetPricing->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <vendor-set-pricing-form
                :action="'{{ $vendorSetPricing->resource_url }}'"
                :data="{{ $vendorSetPricing->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.vendor-set-pricing.actions.edit', ['name' => $vendorSetPricing->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.vendor-set-pricing.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </vendor-set-pricing-form>

        </div>
    
</div>

@endsection