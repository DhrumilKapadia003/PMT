@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.overall-pricing.actions.create'))

@section('body')

    <div class="container-xl">

                <div class="card">

        <overall-pricing-form
            :action="'{{ url('admin/overall-pricings') }}'"
            :cities="{{ $cities->toJson() }}"
            :services="{{ $services->toJson() }}"
            v-cloak
            inline-template>

            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

                <div class="card-header">
                    <i class="fa fa-plus"></i> {{ trans('admin.overall-pricing.actions.create') }}
                </div>

                <div class="card-body">
                    @include('admin.overall-pricing.components.form-elements')
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary" :disabled="submiting">
                        <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                        {{ trans('brackets/admin-ui::admin.btn.save') }}
                    </button>
                </div>

            </form>

        </overall-pricing-form>

        </div>

        </div>


@endsection
