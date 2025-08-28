@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.inspection-form.actions.edit', ['name' => $inspectionForm->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <inspection-form-form :action="'{{ $inspectionForm->resource_url }}'" :data="{{ json_encode($inspectionForm) }}"
                v-cloak inline-template>


                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>

                    <div class="card-header">
                        <i class="fa fa-pencil"></i>
                        {{ trans('admin.inspection-form.actions.edit', ['name' => $inspectionForm->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.inspection-form.components.form-elements')
                    </div>

                    <div class="card-footer">
                        @can('admin.inspection-form.edit')
                            <button type="submit" class="btn btn-primary" :disabled="submiting">
                                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                            </button>
                        @endcan
                    </div>

                </form>

            </inspection-form-form>

        </div>

    </div>

@endsection
