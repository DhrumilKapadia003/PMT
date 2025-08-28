@section('title', trans('admin.driver.actions.edit'))

<div class="container-xl">
    {{-- <div class="card"> --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div id="app">
                    <driver-form
                            :specialassistants="{{ $specialassistants }}"
                            :servicecategories ="{{ $servicecategories }}"
                            :service = "{{ $service }}"
                            :action="'{{ $driver->updatelink_url }}'"
                            :data="{{ $driver->toJson() }}"
                            :driver="{{ json_encode($driver->service_ids) }}"
                            v-cloak
                            inline-template>

                            <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

                                <div class="card-header">
                                    <i class="fa fa-pencil"></i> {{ trans('admin.driver.actions.edit', ['name' => $driver->first_name]) }}
                                </div>

                                <div class="card-body">
                                    @include('admin.driver.components.form-elements-link')
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary" :disabled="submiting">
                                        <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                        {{ trans('brackets/admin-ui::admin.btn.save') }}
                                    </button>
                                </div>

                            </form>

                    </driver-form> 
                    </div>
                </div>
            </div>
        </div>
    {{-- </div> --}}

</div>
<link href="{{ asset('css/admin.css') }}" rel="stylesheet">

<script src="{{ asset('js/admin.js') }}"></script>
