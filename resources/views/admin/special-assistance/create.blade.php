@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('New Special Assistance'))
<style>
    .data {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: 0px;
        margin-right: 0px;
    }

    .data .col-md-4 {
        flex: 1;
        padding-right: 10px;
    }

    .spacing {
        margin-left: 15px;
    }
</style>

@section('body')

    <div class="container-xl">

        <div class="card">

            <special-assistance-form :action="'{{ url('admin/special-assistances') }}'" :documents="{{ $documents }}"
                :old-documents="{{ json_encode([]) }}" :services="{{ $services->toJson() }}" v-cloak inline-template>

                <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>

                    <div class="card-header">
                        <i class="fa fa-plus"></i> {{ trans('New Special Assistance') }}
                    </div>

                    <div class="card-body">
                        @include('admin.special-assistance.components.form-elements')
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>

                </form>

            </special-assistance-form>

        </div>

    </div>


@endsection
