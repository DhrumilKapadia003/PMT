@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Edit Special Assistance', ['name' => $specialAssistance->name]))

@section('body')

    <div class="container-xl">
        <div class="card">
            {{-- {{ dd($vendorrange) }} --}}
            <special-assistance-form :old-documents="{{ json_encode($oldDocuments) }}"
                :service_id="{{ json_encode($service_id ?? 0) }}" :services="{{ json_encode($services) }}"
                :special_assistant="{{ json_encode($specialAssistance->service_ids) }}" :price="{{ json_encode($price) }}"
                :vendorrange="{{ json_encode($vendorrange) }}" :action="'{{ $specialAssistance->resource_url }}'"
                :data="{{ json_encode($specialAssistance) }}"
                :olddata="{{ json_encode(['city_prices' => $vendor_price_set]) }}" v-cloak inline-template>

                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>

                    <div class="card-header">
                        <i class="fa fa-pencil"></i>
                        {{ trans('Edit Special Assistance', ['name' => $specialAssistance->name]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.special-assistance.components.form-elements')
                    </div>

                    <div class="card-footer">
                        @can('admin.special-assistance.edit')
                            <button type="submit" class="btn btn-primary" :disabled="submiting">
                                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                            </button>
                            @endcan

                            </div>

                        </form>

                    </special-assistance-form>

                </div>

            </div>

        @endsection
