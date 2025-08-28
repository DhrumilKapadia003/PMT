@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.driver-feedback.actions.edit', ['name' => $driverFeedback->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <driver-feedback-form
                :action="'{{ $driverFeedback->resource_url }}'"
                :data="{{ $driverFeedback->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.driver-feedback.actions.edit', ['name' => $driverFeedback->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.driver-feedback.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </driver-feedback-form>

        </div>
    
</div>

@endsection