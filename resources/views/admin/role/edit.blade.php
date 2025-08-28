@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Edit Role', ['name' => $role->name]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <role-form
                :action="'{{ $role->resource_url }}'"
                :data="{{ $role->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('Edit Role', ['name' => $role->name]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.role.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </role-form>

        </div>
    
</div>

@endsection