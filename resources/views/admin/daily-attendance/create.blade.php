@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.daily-attendance.actions.create'))

@section('body')

    <div class="container-xl">

                <div class="card">
        
        <daily-attendance-form
            :action="'{{ url('admin/daily-attendances') }}'"
            v-cloak
            inline-template>

            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>
                
                <div class="card-header">
                    <i class="fa fa-plus"></i> {{ trans('admin.daily-attendance.actions.create') }}
                </div>

                <div class="card-body">
                    @include('admin.daily-attendance.components.form-elements')
                </div>
                                
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary" :disabled="submiting">
                        <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                        {{ trans('brackets/admin-ui::admin.btn.save') }}
                    </button>
                </div>
                
            </form>

        </daily-attendance-form>

        </div>

        </div>

    
@endsection