@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.driver-document.actions.edit', ['name' => $driverDocument->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <driver-document-form :action="'{{ $driverDocument->resource_url }}'" :data="{{ $driverDocument->toJson() }}"
                v-cloak inline-template>

                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i>
                        {{ trans('admin.driver-document.actions.edit', ['name' => $driverDocument->document_name]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.driver-document.components.form-elements')
                    </div>


                    <div class="card-footer">
                        @can('admin.driver-document.edit')
                            @if(auth()->user()->hasRole('Administrator'))
                            <button type="submit" class="btn btn-primary" :disabled="submiting">
                                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                            </button>
                            @endif
                        @endcan
                    </div>

                </form>

            </driver-document-form>

        </div>

    </div>

@endsection
