@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.driver-proof.actions.create'))

@section('body')

    <div class="container-xl">

        <div class="card">
            <driver-proof-form :id="{{ $id }}" :driver="'{{ $driver }}'" :document_id="{{ $id }}"
                :documents='@json($documents)' :action="'{{ url('admin/drivers/' . $id . '/driver-proofs') }}'"
                v-cloak inline-template>

                <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>

                    <div class="card-header">
                        <i class="fa fa-plus"></i> {{ trans('admin.driver-proof.actions.create') }}
                    </div>

                    <div class="card-body">
                        @include('admin.driver-proof.components.form-elements')
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>

                </form>

            </driver-proof-form>

        </div>

    </div>


@endsection
