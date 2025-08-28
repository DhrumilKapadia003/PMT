@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.new-driver.actions.create'))

@section('body')

    <div class="container-xl">

                <div class="card">
        
        <new-driver-form
            :action="'{{ url('admin/new-drivers') }}'"
            :locales="{{ json_encode($locales) }}"
            :send-empty-locales="false"
            v-cloak
            inline-template>

            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>
                
                <div class="card-header">
                    <i class="fa fa-plus"></i> {{ trans('admin.new-driver.actions.create') }}
                </div>

                <div class="card-body">
                    @include('admin.new-driver.components.form-elements')
                </div>
                                
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary" :disabled="submiting">
                        <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                        {{ trans('brackets/admin-ui::admin.btn.save') }}
                    </button>
                </div>
                
            </form>

        </new-driver-form>

        </div>

        </div>

    
@endsection