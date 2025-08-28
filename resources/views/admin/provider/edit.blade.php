@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Edit Provider', ['name' => $provider->name]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <provider-form :action="'{{ $provider->resource_url }}'" :data="{{ $provider->toJson() }}" v-cloak
                inline-template>

                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('Edit Provider', ['name' => $provider->name]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.provider.components.form-elements')
                    </div>


                    <div class="card-footer">
                        @can('admin.provider.edit')
                            <button type="submit" class="btn btn-primary" :disabled="submiting">
                                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                            </button>
                        @endcan
                    </div>

                </form>

            </provider-form>

        </div>

    </div>

@endsection
