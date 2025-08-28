@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.driver.actions.edit', ['name' => $driver->first_name]))

@section('body')

    <div class="container-xl">

        {{-- <div class="card"> --}}
        <div class="row">


            <div class="col-md-12">
                <div class="card">

                    <driver-form :specialassistants="{{ $specialassistants }}" :servicecategories="{{ $servicecategories }}"
                        :service="{{ $service }}" :action="'{{ $driver->resource_url }}'"
                        :data="{{ $driver->toJson() }}" :driver="{{ json_encode($driver->service_ids) }}"
                        :geo_location_id="{{ $geo_location_id ?? 'null' }}" :geo_locations="{{ $geo_locations }}" v-cloak
                        inline-template>

                        <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit"
                            :action="action" novalidate>

                            <div class="card-header">
                                <i class="fa fa-pencil"></i>
                                {{ trans('admin.driver.actions.edit', ['name' => $driver->first_name]) }}
                            </div>

                            <div class="card-body">
                                @include('admin.driver.components.form-elements')
                            </div>

                            <div class="card-footer">
                                @can('admin.driver.edit')
                                    <button type="submit" class="btn btn-primary" :disabled="submiting">
                                        <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                        {{ trans('brackets/admin-ui::admin.btn.save') }}
                                    </button>
                                @endcan
                            </div>

                        </form>

                    </driver-form>
                </div>



            </div>
            {{-- </div> --}}

        </div>

    @endsection
