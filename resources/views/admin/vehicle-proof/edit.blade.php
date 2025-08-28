@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.vehicle-proof.actions.edit', ['name' => $vehicleProof->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <vehicle-proof-form
                :action="'{{ $vehicleProof->resource_url }}'"
                  :document_id="'{{ $vehicleProof->document_id }}'"
                :expiry_date="'{{ $vehicleProof->expiry_date }}'"
                :data="{{ $vehicleProof->toJson() }}"
                v-cloak
                inline-template>

                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.vehicle-proof.actions.edit', ['name' => $vehicleProof->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.vehicle-proof.components.form-elements')
                    </div>


                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>

                </form>

        </vehicle-proof-form>

        </div>

</div>

@endsection
