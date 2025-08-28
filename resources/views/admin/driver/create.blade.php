@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.driver.actions.create'))
<style>
    .masked-password {
        font-family: monospace;
        color: #333;
    }
</style>
{{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}

@section('body')

    <div class="container-xl">

        <div class="card">

            <driver-form :specialassistants="{{ $specialassistants }}" :geo_locations="{{ $geo_locations }}"
                :servicecategories="{{ $servicecategories }}" :providerid="{{ $providerid }}"
                :service="{{ $service }}" :action="'{{ url('admin/drivers') }}'" v-cloak inline-template>

                <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>

                    <div class="card-header">
                        <i class="fa fa-plus"></i> {{ trans('admin.driver.actions.create') }}
                    </div>

                    <div class="card-body">
                        @include('admin.driver.components.form-elements')
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>

                </form>

            </driver-form>

        </div>

    </div>


@endsection
