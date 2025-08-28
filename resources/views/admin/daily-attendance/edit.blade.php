@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.daily-attendance.actions.edit', ['name' => $dailyAttendance->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <daily-attendance-form
                :action="'{{ $dailyAttendance->resource_url }}'"
                :data="{{ $dailyAttendance->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.daily-attendance.actions.edit', ['name' => $dailyAttendance->id]) }}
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