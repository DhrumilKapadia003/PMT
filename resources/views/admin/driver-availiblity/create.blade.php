@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('New Driver Availiblity'))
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
                :driver-id="{{ $id }}"
                :action="'{{ url('admin/driver/'.$id.'/driver-availiblities') }}'" 
                v-cloak inline-template>

                <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>

                    <div class="card-header">
                        <i class="fa fa-plus"></i> {{ trans('New Driver Availiblity') }}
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