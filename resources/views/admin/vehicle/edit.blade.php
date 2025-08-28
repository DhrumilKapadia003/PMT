    @extends('brackets/admin-ui::admin.layout.default')

    @section('title', trans('admin.vehicle.actions.edit', ['name' => $vehicle->name]))
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4&libraries=places">
    </script>


    @section('body')

        <div class="container-xl">
            <div class="card">

                <vehicle-form :action="'{{ $vehicle->resource_url }}'" :data="{{ $vehicle->toJson() }}"
                    :servicecategories="{{ $servicecategories->toJson() }}" :services="{{ $services->toJson() }}"
                    :categories="{{ $categories->toJson() }}" :vendors="{{ $vendors->toJson() }}"
                    :providers="{{ $providers->toJson() }}" :geo_locations="{{ $geo_locations }}"
                    :garaging_site="{{ $garaging_site ?? 'null' }}" :providerid="{{ $providerid }}" v-cloak
                    inline-template>

                    <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action"
                        novalidate>


                        <div class="card-header">
                            <i class="fa fa-pencil"></i>
                            {{ trans('admin.vehicle.actions.edit', ['name' => $vehicle->name]) }}
                        </div>

                        <div class="card-body">
                            @include('admin.vehicle.components.form-elements')
                        </div>


                        <div class="card-footer">
                            @can('admin.vehicle.edit')
                                <button type="submit" class="btn btn-primary" :disabled="submiting">
                                    <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                    {{ trans('brackets/admin-ui::admin.btn.save') }}
                                </button>
                            @endcan
                        </div>

                    </form>

                </vehicle-form>

            </div>

        </div>

    @endsection
