@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.assistant.actions.edit', ['name' => $assistant->first_name]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <assistant-form 
                :servicecategories="'{{ $servicecategories }}'"
                :service = "{{ $service }}"
                :assistant="{{ json_encode($assistant->services_provided) }}"
                :special_assistant_ids="{{ $specialassistants->toJson() }}"
                :specialassistants="{{ $specialassistants->toJson() }}"
                :specialassistances="{{ $specialassistances }}"
                {{-- :selectedIds="'{{ $selectedIds }}'" --}}
                :action="'{{ $assistant->resource_url }}'"
                :data="{{ $assistant->toJson() }}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.assistant.actions.edit', ['name' => $assistant->first_name]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.assistant.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </assistant-form>

        </div>
    
</div>

@endsection


{{-- <script>
    var serviceCategories = {!! json_encode($servicecategories->pluck('category_name')) !!};

    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('services_provided');
        
        // Convert object into array of values
        var filteredServiceCategories = Object.values(serviceCategories);

        new Tagify(input, {
            whitelist: filteredServiceCategories,
            userInput: false
        });
    });

</script> --}}