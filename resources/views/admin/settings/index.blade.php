@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.settings.actions.index'))

@section('body')
<div class="row justify-content-center">
    <div class="col-12">

        <!-- 🔹 Heading Section -->
        <div class="mb-4">
            <h2 class="fw-bold">
                {{ __('System Settings') }}
            </h2>
            <p class="text-muted mb-0">Manage platform-wide configurations and contact details.</p>
        </div>

        <!-- 🔹 Card with Two Independent Forms -->
        <div class="card">
            <div class="card-body" v-cloak>
                <div class="card-block">
                    <div class="row">

                        <!-- System Configurations Form (col-md-8) -->
                        <div class="col-md-8">
                            <system-configuration-form
                                :action="'{{ url('admin/settings') }}'"
                                :saved_settings="{{ json_encode($settings) }}"
                                inline-template
                            >
                                <form class="form-horizontal form-create mb-4" method="post" @submit.prevent="onSubmit" :action="action" novalidate>
                                    <div class="card shadow-sm border rounded mb-3">
                                        <div class="card-header bg-light">
                                            <strong><i class="fa fa-sliders me-2"></i>System Configurations</strong>
                                        </div>
                                        <div class="card-body">
                                            @include('admin.settings.components.form-elements')
                                        </div>
                                        <div class="card-footer text-end text-center">
                                            <button type="submit" class="btn btn-primary px-4" :disabled="submiting">
                                                <i class="fa" :class="submiting ? 'fa-spinner fa-spin' : 'fa-save'"></i>
                                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </system-configuration-form>
                        </div>

                        <!-- Contact Us Form (col-md-4) -->
                        <div class="col-md-4">
                            <system-configuration-form
                                :action="'{{ url('admin/settings') }}'"
                                :saved_settings="{{ json_encode($settings) }}"
                                inline-template
                            >
                                <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>
                                    <div class="card shadow-sm border rounded">
                                        <div class="card-header bg-light">
                                            <strong><i class="fa fa-address-book me-2"></i>Contact Us</strong>
                                        </div>
                                        <div class="card-body">
                                            @include('admin.settings.components.contact-us')
                                        </div>
                                        <div class="card-footer text-end text-center">
                                            <button type="submit" class="btn btn-primary px-4" :disabled="submiting">
                                                <i class="fa" :class="submiting ? 'fa-spinner fa-spin' : 'fa-save'"></i>
                                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </system-configuration-form>
                        </div>
                    </div>

                    <notifications group="admin" position="bottom right"/>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<style>
.invalid-feedback {
    display: block !important;
    color: red !important;
    font-weight: 500;
}
</style>
