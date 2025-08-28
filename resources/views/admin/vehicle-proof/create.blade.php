@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.vehicle-proof.actions.create'))

@section('body')

    <div class="container-xl">

        <div class="card">

            <vehicle-proof-form :action="'{{ url('admin/vehicles/' . $id . '/vehicle-proof') }}'" :id="{{ $id }}"
                :vehicle="'{{ $vehicle }}'" v-cloak inline-template>

                <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action"
                novalidate>
                {{-- @csrf --}}

                    <div class="card-header">
                        <i class="fa fa-plus"></i> {{ trans('admin.vehicle-proof.actions.create') }}
                    </div>

                    <div class="card-body">
                        @include('admin.vehicle-proof.components.form-elements')
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa"  :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>

                </form>

            </vehicle-proof-form>

        </div>

    </div>


@endsection
