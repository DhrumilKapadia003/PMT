@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.pluggable-job.actions.create'))

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4&libraries=places">
</script>

<style>
    button.gm-ui-hover-effect {
        display: none !important;
    }
</style>

@section('body')
    <div class="container-xl">
        <div class="card">

            <pluggable-job-form :action="'{{ url('admin/pluggable-jobs') }}'" :customers="{{ $customers->toJson() }}"
                :data="{}" v-cloak inline-template>
                <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>
                    <div class="card-header">
                        <i class="fa fa-plus"></i> {{ trans('admin.pluggable-job.actions.create') }}
                    </div>

                    <div class="card-body">
                        @include('admin.pluggable-job.components.form-elements')
                    </div>

                    <div class="card-footer">
                        <center><button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button></center>
                    </div>
                </form>
            </pluggable-job-form>

        </div>
    </div>
@endsection
