@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.company.actions.create'))

@section('body')

    <div class="container-xl">
        <div class="card">
            <company-form :id="{{ $id }}" :action="'{{ url('admin/companies/' . $id . '/add') }}'"
                :vendors="{{ $vendors }}" :providers="{{ $providers }}" :company="{{ json_encode($company) }}"
                :admin="{{ $adminid }}" v-cloak inline-template>
                <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>
                    <div class="card-header">
                        <i class="fa fa-plus"></i> {{ trans('admin.company.actions.create') }}
                        {{ trans('admin.driver-proof.actions.create') }}
                    </div>

                    <div class="card-body">
                        @include('admin.company.components.form-elements')
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                </form>
            </company-form>
        </div>
    </div>

@endsection
