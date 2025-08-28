@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.vendor.actions.edit', ['name' => $vendor->name]))

@section('body')

    <div class="container-xl">

        <div class="card">
            <vendor-form {{-- :from="{{ $from }}"
                :to="{{ $to }}" --}} :vendorrange="{{ json_encode($vendorrange) }}" :cityid="{{ $cityid ?? '0' }}"
                :action="'{{ $vendor->resource_url }}'" :data="{{ $vendor->toJson() }}"
                :olddata="{{ json_encode(['city_prices' => $vendor_price_set]) }}"
                :admin_vendors='{{ !empty($admin_vendors) ? $admin_vendors->toJson() : '[]' }}' v-cloak inline-template>

                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>

                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.vendor.actions.edit', ['name' => $vendor->name]) }}
                    </div>

                    <div class="card-body">

                        @include('admin.vendor.components.form-elements')

                    </div>

                    {{-- <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div> --}}
                    <div class="card-footer">
                        @can('admin.vendor.edit')
                            <button type="submit" class="btn btn-primary" :disabled="submiting">
                                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                            </button>
                        @endcan
                    </div>
                </form>

            </vendor-form>
        </div>
    </div>

@endsection
