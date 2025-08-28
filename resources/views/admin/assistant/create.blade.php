@extends('brackets/admin-ui::admin.layout.default')

<style>
    .tagify{
  width: 100%;
  max-width: 700px;
}
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
@section('title', trans('admin.assistant.actions.create'))

@section('body')



    <div class="container-xl">

                <div class="card">

        <assistant-form
            :special_assistant_ids="{{ $specialassistants->toJson() }}"
            {{-- :special_assistant_id="{{ $specialassistants->toJson() }}" --}}
            :action="'{{ url('admin/assistants') }}'"
            v-cloak
            inline-template>

            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

                <div class="card-header">
                    <i class="fa fa-plus"></i> {{ trans('admin.assistant.actions.create') }}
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
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}


{{-- <script>
   var serviceCategories = {!! json_encode($servicecategories->pluck('id')) !!};

    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('services_provided');

        // Convert object into array of values
        var filteredServiceCategories = Object.values(serviceCategories);

        console.log(filteredServiceCategories);

        new Tagify(input, {
            whitelist: filteredServiceCategories,
            userInput: false
        });
    });

</script> --}}
{{--
<script>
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

