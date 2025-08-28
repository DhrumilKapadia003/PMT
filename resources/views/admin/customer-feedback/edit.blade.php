@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.customer-feedback.actions.edit', ['name' => $customerFeedback->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <customer-feedback-form
                :action="'{{ $customerFeedback->resource_url }}'"
                :data="{{ $customerFeedback->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.customer-feedback.actions.edit', ['name' => $customerFeedback->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.customer-feedback.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </customer-feedback-form>

        </div>
    
</div>

@endsection