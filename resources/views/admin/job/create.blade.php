@extends('brackets/admin-ui::admin.layout.default')

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4&libraries=places">
</script>

@section('title', trans('admin.job.actions.create'))

<style scoped>
    input#subscription_scheduled_time {
        width: 350px !important;
        margin-left: -15px
    }
</style>

<style>
    .day-selector {
        display: flex;
        justify-content: space-around;
        gap: 10px;
        padding: 10px;
        border: 2px solid #ddd;
        border-radius: 10px;
        background-color: #f9f9f9;
        /* background-color:rgb(44, 43, 43); */
        max-width: 400px;
        margin: auto;
    }



    /* .day-selector label {
        display: inline-block;
        width: 40px;
        height: 40px;
        line-height: 40px;
        text-align: center;
        font-weight: bold;
        font-size: 14px;
        color: #555;
        border: 1px solid #ddd;
        border-radius: 8px;
        cursor: pointer;
        background-color: #fff;
        transition: all 0.3s;
    } */

    .day-selector input[type="checkbox"] {
        display: none;
    }

    .day-selector input[type="checkbox"]:checked+label {
        /* background-color: #0d6efd;
        color: #fff;
        border-color: #0d6efd; */
    }
</style>

@section('body')

    <div class="container-xl">

        <div class="card">

            <job-form {{-- :vendors="{{ $vendors->toJson() }}"
            :services="{{ $services->toJson() }}" --}} {{-- :="{{ $services->toJson() }}" --}} :providerid="{{ $providerid ?? '' }}"
                :providers="{{ $providers->toJson() }}" :vendors="{{ $vendors->toJson() }}"
                :vendor_id="{{ $vendor_id ?? 'null' }}" :today_date='@json($today_date)'
                :customers="{{ $customers->toJson() }}" :time_format="'{{ $time_format }}'"
                :specialassistants="{{ $specialassistants->toJson() }}" :action="'{{ url('admin/jobs') }}'"
                :vendor_login_id="{{ $vendor_login_id }}" v-cloak inline-template>
                {{-- {{ dd($today_date) }} --}}
                <form class="form-horizontal form-create" ref="form" @keydown="disableEnterKey" method="post"
                    @submit.prevent="onSubmit" :action="action" novalidate>

                    <div class="card-header">
                        <i class="fa fa-plus"></i> {{ trans('admin.job.actions.create') }}
                    </div>

                    <div class="card-body">
                        <div id="app"></div>
                        @include('admin.job.components.form-elements')
                    </div>

                    <div class="card-footer float-left  ">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>

                </form>

            </job-form>

        </div>

    </div>


@endsection
