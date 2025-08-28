@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Edit Assistant Availbility', ['name' => $assistantAvailbility->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <assistant-availbility-form
                :action="'{{ $assistantAvailbility->resource_url }}'"
                :data="{{ $assistantAvailbility->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('Edit Assistant Availbility', ['name' => $assistantAvailbility->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.assistant-availbility.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </assistant-availbility-form>

        </div>
    
</div>

@endsection