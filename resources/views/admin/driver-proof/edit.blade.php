@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.driver-proof.actions.edit', ['name' => $driverProof->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <driver-proof-form :document_id="'{{ $driverProof->document_id }}'"
                :expiry_date="'{{ $driverProof->expiry_date }}'" :issue_date="'{{ $driverProof->issue_date }}'"
                :action="'{{ $driverProof->resource_url }}'" :data="{{ $driverProof->toJson() }}" v-cloak inline-template>

                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i>
                        {{ trans('admin.driver-proof.actions.edit', ['name' => $driverProof->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.driver-proof.components.form-elements')
                    </div>

                    @can('admin.driver-proof.create')
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary" :disabled="submiting">
                                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                            </button>
                        </div>
                    @endcan

                </form>

            </driver-proof-form>
        </div>
    </div>

@endsection
