@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.working-hour.actions.create'))

@section('body')

    <div class="container-xl">

        <div class="card">

            <working-hour-form
                :action="'{{ url('admin/working-hours') }}'"
                :existing-working-hour="{{ json_encode($workingHours) }}"
                v-cloak
                inline-template>

                <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

                    <div class="card-header">
                       {{--  </i> {{ trans('admin.working-hour.actions.create') }}  --}}
                    </div>

                    <div class="card-body">
                        @include('admin.working-hour.components.form-elements')
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>

                </form>

            </working-hour-form>

        </div>

    </div>

@endsection
