@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.vehicle.actions.create'))
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4&libraries=places">
</script>


@section('body')

    <div class="container-xl">

        <div class="card">

            <vehicle-form :providerid="{{ $providerid ?? 'null' }}" :action="'{{ url('admin/vehicles') }}'"
                :geo_locations='@json($geo_locations)' v-cloak inline-template>

                <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>

                    <div class="card-header">
                        <i class="fa fa-plus"></i> {{ trans('admin.vehicle.actions.create') }}
                    </div>

                    <div class="card-body">
                        @include('admin.vehicle.components.form-elements')
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>

                </form>

            </vehicle-form>

        </div>

    </div>


@endsection
