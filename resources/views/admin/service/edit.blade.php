@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.service.actions.edit', ['name' => $service->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <service-form :action="'{{ $service->resource_url }}'" :data="{{ $service->toJson() }}"
                :old-documents="{{ $service->documents->toJson() }}" :available-documents="{{ $documents->toJson() }}"
                v-cloak inline-template>


                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>

                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.service.actions.edit', ['name' => $service->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.service.components.form-elements')
                    </div>

                    <div class="card-footer">
                        @can('admin.service.edit')
                            <button type="submit" class="btn btn-primary fixed-cta-btn" :disabled="submiting">
                                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                            </button>
                        @endcan
                    </div>

                </form>

            </service-form>

        </div>
    </div>

@endsection
