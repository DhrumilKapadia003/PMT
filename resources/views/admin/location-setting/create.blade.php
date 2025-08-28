@extends('brackets/admin-ui::admin.layout.default')
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4&libraries=places">
</script>


@section('title', trans('admin.location-setting.actions.create'))

@section('body')

    <div class="container-xl">

        <div class="card">

            <location-setting-form :action="'{{ url('admin/location-settings') }}'"
                :initial-data="{{ json_encode($location_setting ?? []) }}" v-cloak inline-template>

                <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>

                    <div class="card-header">
                        <i class="fa fa-plus"></i> {{ trans('admin.location-setting.actions.create') }}
                    </div>

                    <div class="card-body">
                        @include('admin.location-setting.components.form-elements')
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>

                </form>

            </location-setting-form>

        </div>

    </div>


@endsection
