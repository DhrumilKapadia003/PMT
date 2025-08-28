@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Edit City Pricing ', ['name' => $cityPricing->id]))

@section('body')

    <div class="container-xl">
        <div class="card">
            <city-pricing-form
            :action="'{{ $cityPricing->resource_url }}'"
            :data="{{ $cityPricing->toJson() }}"
            :cityid="{{ $id }}"
            v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('Edit City Pricing ', ['name' => $cityPricing->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.city-pricing.components.form-elements')
                    </div>
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

            </city-pricing-form>
        </div>
    </div>

@endsection