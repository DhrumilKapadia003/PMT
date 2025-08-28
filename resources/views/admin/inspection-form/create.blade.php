@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.inspection-form.actions.create'))

@section('body')

    <div class="container-xl">

        <div class="card">

            <inspection-form-form :action="'{{ url('admin/inspection-forms') }}'" :services="{{ $services->toJson() }}"
                v-cloak inline-template>

                <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>

                    <div class="card-header">
                        <i class="fa fa-plus"></i> {{ trans('admin.inspection-form.actions.create') }}
                    </div>

                    <div class="card-body">
                        @include('admin.inspection-form.components.form-elements', [
                            'services' => $services,
                        ])

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>

                </form>

            </inspection-form-form>

        </div>

    </div>


@endsection
    <style>
    .form-check-input {
    position: relative !important;
    margin-left: 10px;
    width: 18px;
    height: 18px;
    vertical-align: middle;
}

    </style>