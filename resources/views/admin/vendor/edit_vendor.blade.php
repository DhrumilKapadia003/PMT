@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.vendor.actions.edit', ['name' => $vendor->name]))
<script>
    window.vendorRangeData = @json($vendorrange);
</script>

@section('body')

    <div class="container-xl">
    


        
        <div class="card">
            <vendor-form
                {{-- :from="{{ $from }}"
                :to="{{ $to }}" --}}
                :vendorrange="{{ json_encode($vendorrange) }}"
                :cityid="{{ $cityid ?? '0' }}"
                :action="'{{ $vendor->resource_url.'/update' }}'"
                :data="{{ $vendor->toJson() }}"
                v-cloak
                inline-template>



               
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>
                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.vendor.actions.edit', ['name' => $vendor->name]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.vendor.components.form-elements_vendor')
                    </div>
                    {{-- {{$vendorrange}} --}}
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

  
            </vendor-form>
        </div>
    </div>

@endsection

