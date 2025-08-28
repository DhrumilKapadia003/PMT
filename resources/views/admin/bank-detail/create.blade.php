@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.bank-detail.actions.create'))

@section('body')

    <div class="container-xl">

                <div class="card">
        
        <bank-detail-form
            :id="{{$id}}"
            :action="'{{ url('admin/bank-details/'.$id) }}'"
            v-cloak
            inline-template>

            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>
                
                <div class="card-header">
                    <i class="fa fa-plus"></i> {{ trans('admin.bank-detail.actions.create') }}
                </div>

                <div class="card-body">
                    @include('admin.bank-detail.components.form-elements')
                </div>
                                
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary" :disabled="submiting">
                        <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                        {{ trans('brackets/admin-ui::admin.btn.save') }}
                    </button>
                </div>
                
            </form>

        </bank-detail-form>

        </div>

        </div>

    
@endsection