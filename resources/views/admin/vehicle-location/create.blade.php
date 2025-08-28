@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.vehicle-location.actions.create'))

@section('body')

    <div class="container-xl">

                <div class="card">
        
        <vehicle-location-form
            :action="'{{ url('admin/vehicle-locations') }}'"
            v-cloak
            inline-template>

            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>
                
                <div class="card-header">
                    <i class="fa fa-plus"></i> {{ trans('admin.vehicle-location.actions.create') }}
                </div>

                <div class="card-body">
                    @include('admin.vehicle-location.components.form-elements')
                </div>
                                
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary" :disabled="submiting">
                        <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                        {{ trans('brackets/admin-ui::admin.btn.save') }}
                    </button>
                </div>
                
            </form>

        </vehicle-location-form>

        </div>

        </div>

    
@endsection