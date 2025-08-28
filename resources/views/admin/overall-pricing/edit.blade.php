@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.overall-pricing.actions.edit', ['name' => $overallPricing->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <overall-pricing-form :action="'{{ $overallPricing->resource_url }}'" :data="{{ $overallPricing->toJson() }}"
                :cities="{{ $cities->toJson() }}" :services="{{ $services->toJson() }}" v-cloak inline-template>

                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i>
                        {{ trans('admin.overall-pricing.actions.edit', ['name' => $overallPricing->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.overall-pricing.components.form-elements')
                    </div>


                    <div class="card-footer">
                        @can('admin.overall-pricing.edit')
                            <button type="submit" class="btn btn-primary" :disabled="submiting">
                                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                            </button>
                        @endcan
                    </div>

                </form>

            </overall-pricing-form>

        </div>

    </div>

@endsection
