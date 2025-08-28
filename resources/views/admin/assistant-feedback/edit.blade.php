@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.assistant-feedback.actions.edit', ['name' => $assistantFeedback->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <assistant-feedback-form
                :action="'{{ $assistantFeedback->resource_url }}'"
                :data="{{ $assistantFeedback->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.assistant-feedback.actions.edit', ['name' => $assistantFeedback->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.assistant-feedback.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </assistant-feedback-form>

        </div>
    
</div>

@endsection