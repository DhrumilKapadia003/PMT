@extends('brackets/admin-ui::admin.layout.default')

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4&libraries=places">
</script>

@section('title', trans('Edit City', ['name' => $city->name]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <city-form :action="'{{ $city->resource_url }}'" :data="{{ $city->toJson() }}" v-cloak inline-template>

                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('Edit City', ['name' => $city->name]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.city.components.form-elements')
                    </div>


                    <div class="card-footer">
                        @can('admin.city.edit')
                            <button type="submit" class="btn btn-primary" :disabled="submiting">
                                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                            </button>
                        @endcan
                    </div>

                </form>

            </city-form>

        </div>

    </div>

@endsection
