@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.pluggable-job.actions.edit', ['name' => $pluggableJob->id]))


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

            <pluggable-job-form :action="'{{ $pluggableJob->resource_url }}'" :data="{{ $pluggableJob->toJson() }}"
                :customers="{{ $customers->toJson() }}" v-cloak inline-template>
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>
                    <div class="card-header">
                        <i class="fa fa-pencil"></i>
                        {{ trans('admin.pluggable-job.actions.edit', ['name' => $pluggableJob->id]) }}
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
