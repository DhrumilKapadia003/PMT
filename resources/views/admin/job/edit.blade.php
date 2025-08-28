@extends('brackets/admin-ui::admin.layout.default')


<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4&libraries=places">
</script>

@section('title', trans('Job', ['name' => $job->id]))

<style>
    .day-selector {
        display: flex;
        justify-content: space-around;
        gap: 10px;
        padding: 10px;
        border: 2px solid #ddd;
        border-radius: 10px;
        background-color: #f9f9f9;
        /* background-color:rgb(44, 43, 43); */
        max-width: 400px;
        margin: auto;
    }

    /* .day-selector label {
        display: inline-block;
        width: 40px;
        height: 40px;
        line-height: 40px;
        text-align: center;
        font-weight: bold;
        font-size: 14px;
        color: #555;
        border: 1px solid #ddd;
        border-radius: 8px;
        cursor: pointer;
        background-color: #fff;
        transition: all 0.3s;
    } */

    .day-selector input[type="checkbox"] {
        display: none;
    }

    .day-selector input[type="checkbox"]:checked+label {
        /* background-color: #0d6efd;
        color: #fff;
        border-color: #0d6efd; */
    }
</style>

@section('body')

    <div class="container-xl">
        {{-- {{ dd($job->special_assistant_id) }} --}}
        <div class="card">
            <job-form :provider_ids="{{ $job->provider_ids ?? 0 }}" :vendor_id="{{ $job->vendor_id ?? 0 }}"
                :customer_id="{{ $job->customer_id ?? 0 }}" :service_id="{{ $job->service_id ?? 0 }}"
                :customers="{{ $customers->toJson() }}" :route_id="{{ $job->route_id ?? 0 }}"
                :time_format="'{{ $time_format }}'" :special_assistant_id='@json($job->special_assistant_id)'
                :specialassistants_new="{{ $specialassistants->toJson() }}"
                :specialassistants="{{ $specialassistants->toJson() }}" :action="'{{ url('admin/jobs') }}'"
                :selectedproviderids="{{ $selectedproviderids ?? 0 }}" :joblocations="{{ json_encode($joblocations) }}"
                :action="'{{ $job->resource_url }}'" :data="{{ $job->toJson() }}" :job="{{ $job->toJson() }}" v-cloak
                inline-template>

                <form class="form-horizontal form-edit" @keydown="disableEnterKey" method="post" @submit.prevent="onSubmit"
                    :action="action" novalidate>

                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ 'Job - ' . $job->job_date }}
                    </div>

                    <div class="card-body">
                        @include('admin.job.components.form-elements')
                    </div>


                    {{-- <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div> --}}

                    <div class="card-footer">
                        @if (!$is_editable)
                            <a class="btn btn-primary" href="{{ url()->previous() }}" class="btn btn-secondary">
                                {{-- <i class="fa fa-arrow-left"></i> --}}
                                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-arrow-left'"></i>
                                {{ trans('Go Back') }}
                            </a>
                        @else
                            @can('admin.job.edit')
                                <button type="submit" class="btn btn-primary" :disabled="submiting">
                                    <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                    {{ trans('brackets/admin-ui::admin.btn.save') }}
                                </button>
                            @endcan
                        @endif
                    </div>






                </form>

            </job-form>

        </div>

    </div>

@endsection
