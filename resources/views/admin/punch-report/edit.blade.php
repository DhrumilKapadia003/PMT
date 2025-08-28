@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.punch-report.actions.edit', ['name' => $punchReport->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <punch-report-form
                :action="'{{ $punchReport->resource_url }}'"
                :data="{{ $punchReport->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.punch-report.actions.edit', ['name' => $punchReport->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.punch-report.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </punch-report-form>

        </div>
    
</div>

@endsection