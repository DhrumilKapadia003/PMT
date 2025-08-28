@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Edit Driver Availiblity', ['name' => $driverAvailiblity->id]))
<style>
    select:disabled {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-color: #e9ecef;
    pointer-events: none;
    position: relative;
}

select:disabled::after {
    content: '▼';
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
}

</style>
@section('body')

    <div class="container-xl">
        <div class="card">

            <driver-availiblity-form
                :action="'{{ $driverAvailiblity->resource_url }}'"
                :data="{{ $driverAvailiblity->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('Edit Driver Availiblity', ['name' => $driverAvailiblity->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.driver-availiblity.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </driver-availiblity-form>

        </div>
    
</div>

@endsection