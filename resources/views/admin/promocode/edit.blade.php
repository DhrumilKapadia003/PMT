@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.promocode.actions.edit', ['name' => $promocode->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <promocode-form
                :action="'{{ $promocode->resource_url }}'"
                :data="{{ $promocode->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.promocode.actions.edit', ['name' => $promocode->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.promocode.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </promocode-form>

        </div>
    
</div>

@endsection