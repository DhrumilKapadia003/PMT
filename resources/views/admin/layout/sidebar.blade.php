<div class="sidebar">
    <nav class="sidebar-nav">
        <ul class="nav">


            @can('admin.dashboard')
                <li class="nav-title">{{ trans('brackets/admin-ui::admin.sidebar.content') }}</li>
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/dashboard') }}"><i
                            class="nav-icon icon-book-open"></i> {{ trans('Dashboard') }}</a></li>
            @endcan

            @can('admin.service-category')
                <li class="nav-title">Manage Services</li>
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/service-categories') }}"><i
                            class="nav-icon icon-globe"></i> {{ trans('admin.service-category.title') }}</a></li>
            @endcan


            @can('admin.geo-location')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/geo-locations') }}">
                        <i class="nav-icon icon-globe"></i> {{ trans('admin.geo-location.title2') }}</a></li>
            @endcan

            @can('admin.service')
                @if (auth()->user()->hasRole('Vendor'))
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/services') }}"><i
                                class="nav-icon icon-compass"></i> {{ trans('admin.service.title') }}</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/services') }}"><i
                                class="nav-icon icon-compass"></i> {{ trans('admin.service.title') }}</a></li>
                @endif
                {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/driver-proofs') }}"><i class="nav-icon icon-flag"></i> {{ trans('admin.driver-proof.title') }}</a></li> --}}

            @endcan

            @can('admin.driver-document')

                @if (auth()->user()->hasRole('Vendor'))
                    {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/translations') }}"><i class="nav-icon icon-location-pin"></i> {{ __('Translations') }}</a></li> --}}
                    <li class="nav-item d-none"><a class="nav-link" href="{{ url('admin/driver-documents') }}"><i
                                class="nav-icon icon-flag"></i> {{ trans('Certificates') }}</a></li>
                @else
                    <li class="nav-item d-nonex"><a class="nav-link" href="{{ url('admin/driver-documents') }}"><i
                                class="nav-icon icon-flag"></i> {{ trans('Certificates') }}</a></li>
                @endif
            @endcan

            @can('admin.vendor')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/vendors') }}"><i
                            class="nav-icon icon-flag"></i> {{ trans('admin.vendor.title') }}</a></li>
            @endcan

            @can('admin.provider')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/providers') }}"><i
                            class="nav-icon icon-flag"></i> {{ trans('Provider') }}</a></li>
            @endcan

            {{-- @can('admin.customers') --}}

            @can('admin.special-assistance')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/special-assistances') }}"><i
                            class="nav-icon icon-diamond"></i> {{ trans('Special Assistance') }}</a></li>
            @endcan

            @can('admin.customer')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/customers') }}"><i
                            class="nav-icon icon-energy"></i> {{ trans('admin.customer.title') }}</a></li>
            @endcan

            {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/events') }}"><i class="nav-icon icon-graduation"></i> {{ trans('admin.event.title') }}</a></li> --}}
            @can('admin.assistant')
                <li class="nav-item d-none"><a class="nav-link" href="{{ url('admin/assistants') }}"><i
                            class="nav-icon icon-star"></i> {{ trans('admin.assistant.title') }}</a></li>
            @endcan

            @can('admin.driver')
                @if (auth()->user()->hasRole('Vendor'))
                    <li class="nav-item"><a class="nav-link d-none" href="{{ url('admin/drivers') }}"><i
                                class="nav-icon icon-drop"></i> {{ trans('admin.driver.title') }}</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/drivers') }}"><i
                                class="nav-icon icon-drop"></i> {{ trans('admin.driver.title') }}</a></li>
                @endif
            @endcan
            @can('admin.overall-pricing')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/overall-pricings') }}"><i
                            class="nav-icon icon-puzzle"></i> {{ trans('admin.overall-pricing.title') }}</a></li>
            @endcan
            {{-- {{ dd(auth()->guard('admin')->user()->id) }} --}}
            {{-- @if (auth()->guard('admin')->user()->id == '1') --}}
            @can('admin.route')
                @if (auth()->user()->hasRole('Vendor'))
                    <li class="nav-item d-none"><a class="nav-link" href="{{ url('admin/routes') }}"><i
                                class="nav-icon icon-star"></i> {{ trans('Routes') }}</a></li>
                @else
                    <li class="nav-item d-nonex"><a class="nav-link" href="{{ url('admin/routes') }}"><i
                                class="nav-icon icon-star"></i> {{ trans('Routes') }}</a></li>
                @endif
            @endcan
            {{-- @endif --}}

            @can('admin.job')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/jobs') }}"><i class="nav-icon icon-ghost"></i>
                        {{ trans('admin.job.title') }}</a></li>
            @endcan

             @can('admin.pluggable-job')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/pluggable-jobs') }}"><i class="nav-icon icon-star"></i>
                        {{ trans('Pluggable Job') }}</a></li>
            @endcan

            @can('admin.daily-attendance')
                <li class="nav-title-2">Attendance</li>
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/daily-attendances') }}"><i
                            class="nav-icon icon-calendar"></i> {{ trans('admin.daily-attendance.title') }}</a></li>
            @endcan

            {{-- {{dd( (auth()->user()->hasRole('Vendor')))}} --}}

            @if (auth()->user()->hasRole('Vendor'))
                <li class="nav-title d-none">Vehicles & City</li>
            @else
                <li class="nav-title d-nonex">Vehicles & City</li>
            @endif
            {{-- @can('admin.vehicle-category')
            <li class="nav-item"><a class="nav-link" href="{{ url('admin/vehicle-categories') }}"><i class="nav-icon icon-drop"></i> {{ trans('admin.vehicle-category.title') }}</a></li>
            @endcan --}}

            @can('admin.vehicle')
                @if (auth()->user()->hasRole('Vendor'))
                    <li class="nav-item d-none"><a class="nav-link" href="{{ url('admin/vehicles') }}"><i
                                class="nav-icon icon-star"></i> {{ trans('admin.vehicle.title') }}</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/vehicles') }}"><i
                                class="nav-icon icon-star"></i> {{ trans('admin.vehicle.title') }}</a></li>
                @endif
            @endcan

            @can('admin.city')
                {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/bank-details') }}"><i class="nav-icon icon-flag"></i> {{ trans('admin.bank-detail.title') }}</a></li> --}}
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/cities') }}"><i
                            class="nav-icon icon-puzzle"></i> {{ trans('City') }}</a></li>
            @endcan

            @can('admin.customer')
                @if (auth()->guard('admin')->user()->id == '1')
                    <li class="nav-title">Wallet Transaction</li>
                    {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/transactions') }}"><i class="nav-icon icon-diamond"></i> {{ trans('admin.transaction.title') }}</a></li> --}}
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/transactions/customerwallet') }}"><i
                                class="nav-icon icon-diamond"></i> {{ trans('customer wallet') }}</a></li>
                @endif
            @endcan

            @can('admin.driver')
                @if (auth()->guard('admin')->user()->id == '1')
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/transactions/driverwallet') }}"><i
                                class="nav-icon icon-diamond"></i> {{ trans('Driver wallet') }}</a></li>
                @endif
            @endcan

            @can('admin.customer-feedback')
                <li class="nav-title">Feedbacks</li>
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/customer-feedbacks') }}"><i
                            class="nav-icon icon-book-open"></i> {{ trans('admin.customer-feedback.title') }}</a></li>
            @endcan

            @can('admin.driver-feedback')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/driver-feedbacks') }}"><i
                            class="nav-icon icon-puzzle"></i> {{ trans('admin.driver-feedback.title') }}</a></li>
            @endcan

            @can('admin.assistant-feedback')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/assistant-feedbacks') }}"><i
                            class="nav-icon icon-book-open"></i> {{ trans('Assistant Feedback') }}</a></li>
            @endcan
            {{-- @if (auth()->user()->hasRole('Vendor'))
                <li class="nav-item d-none"><a class="nav-link" href="{{ url('admin/reports') }}"><i
                            class="nav-icon icon-puzzle"></i> {{ trans('Reports') }}</a></li>
            @else
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/reports') }}"><i
                            class="nav-icon icon-puzzle"></i> {{ trans('Reports') }}</a></li>
            @endif --}}

            <li class="nav-item"><a class="nav-link" href="{{ url('admin/reports') }}"><i
                        class="nav-icon icon-puzzle"></i> {{ trans('Reports') }}</a></li>


            @can('admin.page')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/pages') }}"><i
                            class="nav-icon icon-plane"></i> {{ trans('admin.page.title') }}</a></li>
            @endcan
            {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/emergency-contacts') }}"><i class="nav-icon icon-book-open"></i> {{ trans('admin.emergency-contact.title') }}</a></li> --}}
            {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/assistant-certificates') }}"><i class="nav-icon icon-graduation"></i> {{ trans('admin.assistant-certificate.title') }}</a></li> --}}

            {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/vendor-pricings') }}"><i class="nav-icon icon-book-open"></i> {{ trans('admin.vendor-pricing.title') }}</a></li> --}}

            @can('admin.role')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/roles') }}"><i
                            class="nav-icon icon-ghost"></i> {{ trans('Roles') }}</a></li>
            @endcan

            @can('admin.permission')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/permissions') }}"><i
                            class="nav-icon icon-diamond"></i> {{ trans('Permission') }}</a></li>
            @endcan

            @can('admin.driver-location')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/driver-locations') }}"><i
                            class="nav-icon icon-map"></i> {{ trans('Driver Location') }}</a></li>
            @endcan

            @can('admin.vehicle-location')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/vehicle-locations') }}"><i class="nav-icon icon-magnet"></i>  {{ trans('Vehicle Location') }}</a></li>
            @endcan

            @can('admin.user-document-upload')
                <li class="nav-item d-none"><a class="nav-link" href="{{ url('admin/user-document-uploads') }}"><i
                            class="nav-icon icon-energy"></i> {{ trans('admin.user-document-upload.title') }}</a></li>
            @endcan

            @can('admin.promocode')
                {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/driver-availiblities') }}"><i class="nav-icon icon-diamond"></i> {{ trans('admin.driver-availiblity.title') }}</a></li> --}}
                {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/city-pricings') }}"><i class="nav-icon icon-graduation"></i> {{ trans('admin.city-pricing.title') }}</a></li> --}}
                {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/assistant-availbilities') }}"><i class="nav-icon icon-drop"></i> {{ trans('admin.assistant-availbility.title') }}</a></li> --}}
                {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/job-locations') }}"><i class="nav-icon icon-plane"></i> {{ trans('admin.job-location.title') }}</a></li> --}}

                {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/dashboards') }}"><i class="nav-icon icon-book-open"></i> {{ trans('admin.dashboard.title') }}</a></li> --}}
                {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/vendor-service-prices') }}"><i class="nav-icon icon-star"></i> {{ trans('admin.vendor-service-price.title') }}</a></li> --}}

                {{--  <li class="nav-item"><a class="nav-link" href="{{ url('admin/profiles') }}"><i class="nav-icon icon-plane"></i> {{ trans('admin.profile.title') }}</a></li>  --}}
                <!-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/punch-reports') }}"><i class="nav-icon icon-puzzle"></i> {{ trans('admin.punch-report.title') }}</a></li> -->
                <!-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/geo-locations') }}"><i class="nav-icon icon-magnet"></i> {{ trans('admin.geo-location.title') }}</a></li> -->
                {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/vehicle-proof') }}"><i class="nav-icon icon-drop"></i> {{ trans('admin.vehicle-proof.title') }}</a></li> --}}

                {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/new-drivers') }}"><i class="nav-icon icon-star"></i> {{ trans('admin.new-driver.title') }}</a></li> --}}

           <li class="nav-item"><a class="nav-link" href="{{ url('admin/pluggable-jobs') }}"><i class="nav-icon icon-flag"></i> {{ trans('admin.pluggable-job.title') }}</a></li>
           {{-- Do not delete me :) I'm used for auto-generation menu items --}}
                <li class="nav-title">Others</li>
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/promocodes') }}"><i
                            class="nav-icon icon-magnet"></i> {{ trans('admin.promocode.title') }}</a></li>
            @endcan




            @can('admin.vendor-set-pricing')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/vendor-set-pricings') }}"><i
                            class="nav-icon icon-graduation"></i> {{ trans('admin.vendor-set-pricing.title') }}</a></li>
            @endcan

            {{-- @can('admin.company') --}}
                {{-- {{dd(auth()->user()->hasRole('Provider'))}} --}}

                {{-- @if (auth()->user()->hasRole('Provider')) --}}
                    {{-- @php --}}
                        {{-- // Fetch the provider record where admin_id matches the current user's ID --}}
{{-- $provider = \App\Models\Provider::where('admin_id', auth()->user()->id)->first(); --}}
                    {{-- @endphp --}}

                    {{-- @if ($provider)
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('admin/companies/' . $provider->id . '/add') }}">
                                <i class="nav-icon icon-diamond"></i> {{ trans('admin.company.title') }}
                            </a>
                        </li>
                    @endif
                @endif
            @endcan --}}


            @can('admin.working-hour')
                <li class="nav-item d-none"><a class="nav-link" href="{{ url('admin/working-hours') }}"><i
                            class="nav-icon icon-graduation"></i> {{ trans('admin.working-hour.title') }}</a></li>
            @endcan

            <li class="nav-item"><a class="nav-link d-none" href="{{ url('admin/location-settings') }}"><i
                        class="nav-icon icon-plane"></i> {{ trans('admin.location-setting.title') }}</a></li>

            @can('admin.profile-setting')

                @if (auth()->user()->hasRole('Provider'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('admin/profile-settings/create') }}">
                            <i class="nav-icon icon-puzzle"></i> {{ trans('admin.profile-setting.title') }}
                        </a>
                    </li>
                @endif
            @endcan

            @can('admin.inspection-form')

                @if (auth()->user()->hasRole('Administrator'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('admin/inspection-forms') }}">
                            <i class="nav-icon icon-compass"></i> {{ trans('admin.inspection-form.title') }}
                        </a>
                    </li>
                @endif

            @endcan

            {{-- @can('admin.cancellation-policy')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/cancellation-policies') }}"><i
                            class="nav-icon icon-graduation"></i> {{ trans('admin.cancellation-policy.title') }}</a>
                </li>
            @endcan --}}

            @can('admin.banner-category')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/banner-categories') }}"><i
                            class="nav-icon icon-magnet"></i> {{ trans('admin.banner-category.title') }}</a></li>
            @endcan


            @can('admin.banner')
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/banners') }}"><i
                            class="nav-icon icon-star"></i> {{ trans('admin.banner.title') }}</a></li>
            @endcan

            @can('admin.inspection-form')

            @endcan

            <li class="nav-item"><a class="nav-link" href="{{ url('audit-logs') }}"><i
                        class="nav-icon icon-graduation"></i> {{ trans('Audit Logs') }}</a></li>

            {{-- {{ dd(auth()->guard('admin')->user()->type =='admin') }} --}}
            @if (auth()->guard('admin')->user()->id == '1')
                <li class="nav-title">{{ trans('brackets/admin-ui::admin.sidebar.settings') }}</li>
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/admin-users') }}"><i
                            class="nav-icon icon-user"></i> {{ __('Manage access') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/settings') }}">
                        <i class="fa fa-cogs me-2"></i> {{ __('System Configurations') }}</a></li>
                <li class="nav-item"><a class="nav-link"
                        href="{{ url('admin/transactions/transaction_history') }}">
                        <i class="fa fa-history me-2"></i> {{ __('Transaction History') }}</a></li>
            @endif

            {{-- Do not delete me :) I'm also used for auto-generation menu items --}}
            {{-- <li class="nav-item"><a class="nav-link" href="{{ url('admin/configuration') }}"><i class="nav-icon icon-settings"></i> {{ __('Configuration') }}</a></li> --}}
        </ul>
    </nav>
    <button class="sidebar-minimizer brand-minimizer" type="button"></button>
</div>
<style>
    .sidebar .nav-title-2 {
        padding: 0.75rem 1rem;
        font-size: 80%;
        font-weight: 700;
        color: #e4e7ea;
        text-transform: uppercase;
    }

    .sidebar-compact .sidebar .nav-title-2 {
        text-align: center;
    }

    .fa {
        display: inline-block;
        width: 1.09375rem;
        margin: 0 0.5rem 0 0;
        font-size: 0.875rem;
        color: #73818f;
        text-align: center;
    }
</style>
