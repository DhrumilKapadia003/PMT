@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.customer.actions.edit', ['name' => $customer->first_name]))
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4&libraries=places">
</script>
@section('body')
    <div class="container-xl">
        <div class="card">

            <customer-form
                :special_assistant_ids="{{ $specialassistants->toJson() }}"
                :specialassistants="{{ $specialassistants->toJson() }}" :specialassistances="{{ $specialassistances }}"
                :exclude_drivers="{{ $exclude_drivers }}" :action="'{{ $customer->resource_url }}'"
                :data="{{ $customer->toJson() }}" :customer="{{ json_encode($customer->excluded_driver_id) }}" v-cloak
                inline-template>

                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i>
                        {{ trans('admin.customer.actions.edit', ['name' => $customer->first_name]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.customer.components.form-elements')
                    </div>


                    <div class="card-footer">
                        @can('admin.customer.edit')
                            <button type="submit" class="btn btn-primary" :disabled="submiting">
                                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                            </button>
                        @endcan
                    </div>

                </form>

            </customer-form>

        </div>

    </div>

@endsection
