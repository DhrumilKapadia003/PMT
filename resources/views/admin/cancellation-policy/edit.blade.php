@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.cancellation-policy.actions.edit'))

@section('body')

    <div class="container-xl">
        <div class="card">

            <cancellation-policy-form
                :action="'{{ $cancellationPolicy->resource_url }}'"
                :data="{{ $cancellationPolicy->toJson() }}"
                :services="{{ $services->toJson() }}"
                :cancellation_services="{{ json_encode($cancellation_services ?? 0) }}"
                v-cloak
                inline-template>

                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header" style="display: flex;justify-content: space-between;">
                        <i class="fa fa-pencil"></i> <span style="margin-left: -90%">{{ trans('admin.cancellation-policy.actions.edit', ['name' => $cancellationPolicy->id]) }}</span>

                        <a href="{{ route('admin/cancellation-policies/create') }}"><i class="fa fa-arrow-left" title="Back"></i></a>
                    </div>

                    <div class="card-body">
                        @include('admin.cancellation-policy.components.form-elements')
                    </div>


                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>

                </form>

        </cancellation-policy-form>

        </div>

</div>

@endsection
