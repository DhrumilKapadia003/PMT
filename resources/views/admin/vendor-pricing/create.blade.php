@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Vendor Pricing Create'))

@section('body')

    <div class="container-xl">

                <div class="card">
        
        <vendor-pricing-form

            :action="'{{ url('admin/vendors/'.$id.'/vendor-pricings') }}'"
            v-cloak
            inline-template>

            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>
                
                <div class="card-header">
                    <i class="fa fa-plus"></i> {{ trans('Vendor Pricing Create') }}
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