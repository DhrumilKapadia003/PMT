@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.job-location.actions.edit', ['name' => $jobLocation->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <job-location-form
                :action="'{{ $jobLocation->resource_url }}'"
                :data="{{ $jobLocation->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.job-location.actions.edit', ['name' => $jobLocation->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.job-location.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </job-location-form>

        </div>
    
</div>

@endsection