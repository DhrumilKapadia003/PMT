@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Vendor Pricing Edit', ['name' => $vendorPricing->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <vendor-pricing-form
                :action="'{{ $vendorPricing->resource_url }}'"
                :data="{{ $vendorPricing->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('Vendor Pricing Edit', ['name' => $vendorPricing->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.vendor-pricing.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </vendor-pricing-form>

        </div>
    
</div>

@endsection