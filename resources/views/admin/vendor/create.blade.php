@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.vendor.actions.create'))

<style>
    .data {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .data .col-md-4 {
        flex: 1;
        padding-right: 10px;
    }
</style>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@section('body')

<div class="container-xl">
    <div class="card">
        <div class="card-header">
            <i class="fa fa-plus"></i> {{ trans('admin.vendor.actions.create') }}
        </div>

        <div class="card-body">

            <!-- Tabs Navigation -->
            {{-- <ul class="nav nav-tabs" id="vendorTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="vendor-form-tab" data-bs-toggle="tab" data-bs-target="#vendor-form" type="button" role="tab" aria-controls="vendor-form" aria-selected="true">
                        Vendor Form
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="cancellation-policy-tab" data-bs-toggle="tab" data-bs-target="#cancellation-policy" type="button" role="tab" aria-controls="cancellation-policy" aria-selected="false">
                        Cancellation Policy
                    </button>
                </li>
            </ul> --}}

            <!-- Tabs Content -->
            {{-- <div class="tab-content mt-3" id="vendorTabContent"> --}}

                <!-- Vendor Form Tab -->
                {{-- <div class="tab-pane fade show active" id="vendor-form" role="tabpanel" aria-labelledby="vendor-form-tab"> --}}
                    <vendor-form :action="'{{ url('admin/vendors') }}'" :services="{{ $services->toJson() }}"
                        :admin_vendors='{{ !empty($admin_vendors) ? $admin_vendors->toJson() : '[]' }}'
                        v-cloak inline-template>

                        <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action"
                            novalidate>

                            <div class="card-body">
                                @include('admin.vendor.components.form-elements')

                                <button type="submit" class="btn btn-primary" :disabled="submiting">
                                    <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                    {{ trans('brackets/admin-ui::admin.btn.save') }}
                                </button>
                            </div>

                        </form>
                    </vendor-form>
                </div>

                <!-- Cancellation Policy Tab -->
                {{-- <div class="tab-pane fade" id="cancellation-policy" role="tabpanel" aria-labelledby="cancellation-policy-tab">

                    <cancellation-policy-form
                        :cancellation_policy="{{ $cancelation_policy ? $cancelation_policy->toJson() : '{}' }}"
                        :provider="{{ $provider->id }}"
                        :services="{{ $services->toJson() }}"
                        :cancelation_policys="{}"
                        :action="'{{ url('admin/cancellation-policies/') }}'"
                        v-cloak inline-template>

                        <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit"
                            :action="action" novalidate>

                            <div class="card-body">
                                @include('admin.cancellation-policy.components.form-elements')

                                <button type="submit" class="btn btn-primary" :disabled="submiting">
                                    <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                    {{ trans('brackets/admin-ui::admin.btn.save') }}
                                </button>
                            </div>

                        </form>

                    </cancellation-policy-form>
                </div> --}}

            </div>
        </div>
    </div>
</div>

@endsection
