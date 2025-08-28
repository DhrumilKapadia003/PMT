@extends('brackets/admin-ui::admin.layout.default')

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4&libraries=places">
</script>

@section('title', trans('admin.geo-location.actions.edit', ['name' => $geoLocation->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <geo-location-form :action="'{{ $geoLocation->resource_url }}'" :data="{{ $geoLocation->toJson() }}" v-cloak
                inline-template>

                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i>
                        {{ trans('admin.geo-location.actions.edit', ['name' => $geoLocation->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.geo-location.components.form-elements')
                    </div>


                    <div class="card-footer">
                        @can('admin.geo-location.edit')
                            <button type="submit" class="btn btn-primary" :disabled="submiting">
                                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                            </button>
                            @endcan
                        </div>

                    </form>

                </geo-location-form>

            </div>

        </div>

    @endsection
