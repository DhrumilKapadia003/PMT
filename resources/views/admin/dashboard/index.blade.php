@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Dashboard'))

@section('body')

    <dashboard-listing :data="{{ $data->toJson() }}" :url="'{{ url('admin/dashboard') }}'" inline-template>


        <div>

            <div class="row">
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                    <a style="text-decoration: none; " href="{{ url('admin/drivers?active=1') }}">
                        <div class="card"
                            style="background: linear-gradient(to right, #5E72E4, #825EE4); box-shadow: 0px 2px 4px rgba(238, 231, 231, 0.1);border-radius: 15px;">
                            <div class="card-body text-white">
                                <div class="media d-flex justify-content-center align-items-center">
                                    <div class="align-self-center text-warning">
                                        <img src="/images/driver.png" alt="Icon" width="100" height="100">
                                    </div>
                                    <div class="media-body text-right">
                                        <h4 class="text-bold-500">Total Active Driver</h4>
                                        <h3 class="text-bold-600">{{ $activedrivers }}</h3>
                                        {{-- <h3 class="text-bold-600">1</h3> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                    <a style=" text-decoration: none; " href="{{ url('admin/drivers?pending=0') }}">
                        <div class="card bg-info"
                            style="background: linear-gradient(to right,#D63384,#FF8B99); box-shadow: 0px 2px 4px rgba(238, 231, 231, 0.1);border-radius: 15px;">
                            <div class="card-body text-dark">
                                <div class="media d-flex justify-content-center align-items-center">
                                    <div class="align-self-center text-danger">
                                        <img src="/images/driver.png" alt="Icon" width="100" height="100">
                                    </div>
                                    <div class="media-body text-right" style="color: white;">
                                        <h4 class="text-bold-500">Total Pending Drivers</h4>
                                        <h3 class="text-bold-600">{{ $pendingdrivers }}</h3>
                                        {{-- <h3 class="text-bold-600">2</h3> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                    <a style=" text-decoration: none; " href="{{ url('admin/customers') }}">
                        <div class="card"
                            style="background: linear-gradient(to left,#198754,#20C997); box-shadow: 0px 2px 4px rgba(238, 231, 231, 0.1);border-radius: 15px;">
                            <div class="card-body text-dark">
                                <div class="media d-flex justify-content-center align-items-center">
                                    <div class="align-self-center text-danger">
                                        <img src="/images/customers.png" alt="Icon" width="100" height="100">
                                    </div>
                                    <div class="media-body text-right" style="color: white;">
                                        <h4 class="text-bold-500">Total Customers</h4>
                                        <h3 class="text-bold-600">{{ $totalcustomers }}</h3>
                                        {{-- <h3 class="text-bold-600">2</h3> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                    <a style=" text-decoration: none; " href="{{ url('admin/jobs') }}">
                        <div class="card"
                            style="background: linear-gradient(to right,#172B4D,#8291A0); box-shadow: 0px 2px 4px rgba(238, 231, 231, 0.1);border-radius: 15px;">
                            <div class="card-body text-white">
                                <div class="media d-flex justify-content-center align-items-center">
                                    <div class="align-self-center text-danger">
                                        <img src="/images/jobs.png" alt="Icon" width="130" height="100">
                                        {{-- <h3 class="text-bold-600">{{ $carstotal }}</h3> --}}
                                    </div>
                                    <div class="media-body text-right">
                                        <h4 class="text-bold-500">Total Jobs</h4>
                                        <h3 class="text-bold-600">{{ $totaljobs }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                    <a style="text-decoration: none; " href="{{ url('admin/jobs?status=Pending') }}">
                        <div class="card"
                            style="background: linear-gradient(to right, #0dd9c1, #097682); box-shadow: 0px 2px 4px rgba(238, 231, 231, 0.1);border-radius: 15px;">
                            <div class="card-body text-white">
                                <div class="media d-flex justify-content-center align-items-center">
                                    <div class="align-self-center text-warning">
                                        <img src="/images/jobspending.png" alt="Icon" width="100" height="100">
                                    </div>
                                    <div class="media-body text-right">
                                        <h4 class="text-bold-500">Total Pending Job</h4>
                                        <h3 class="text-bold-600">{{ $pendingjob }}</h3>
                                        {{-- <h3 class="text-bold-600">1</h3> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                    <a style=" text-decoration: none; " href="{{ url('admin/jobs?process=2') }}">
                        <div class="card bg-info"
                            style="background: linear-gradient(to right,#df53dc,#93058c); box-shadow: 0px 2px 4px rgba(238, 231, 231, 0.1);border-radius: 15px;">
                            <div class="card-body text-dark">
                                <div class="media d-flex justify-content-center align-items-center">
                                    <div class="align-self-center text-danger">
                                        <img src="/images/jobprocessing.png" alt="Icon" width="100" height="100">
                                    </div>
                                    <div class="media-body text-right" style="color: white;">
                                        <h4 class="text-bold-500">Total Processing Job</h4>
                                        <h3 class="text-bold-600">{{ $processingjob }}</h3>
                                        {{-- <h3 class="text-bold-600">2</h3> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                    <a style=" text-decoration: none; " href="{{ url('admin/jobs?completed=8') }}">
                        <div class="card"
                            style="background: linear-gradient(to left,#8b0930,#e4507d); box-shadow: 0px 2px 4px rgba(238, 231, 231, 0.1);border-radius: 15px;">
                            <div class="card-body text-dark">
                                <div class="media d-flex justify-content-center align-items-center">
                                    <div class="align-self-center text-danger">
                                        <img src="/images/jobscompleted.png" alt="Icon" width="100"
                                            height="100">
                                    </div>
                                    <div class="media-body text-right" style="color: white;">
                                        <h4 class="text-bold-500">Total Completed Job</h4>
                                        <h3 class="text-bold-600">{{ $completedjob }}</h3>
                                        {{-- <h3 class="text-bold-600">2</h3> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                    <a style=" text-decoration: none; " href="{{ url('admin/vendors') }}">
                        <div class="card"
                            style="background: linear-gradient(to right,#045aed,#125a89); box-shadow: 0px 2px 4px rgba(238, 231, 231, 0.1);border-radius: 15px;">
                            <div class="card-body text-white">
                                <div class="media d-flex justify-content-center align-items-center">
                                    <div class="align-self-center text-danger">
                                        <img src="/images/vendors.png" alt="Icon" width="130" height="100">
                                        {{-- <h3 class="text-bold-600">{{ $carstotal }}</h3> --}}
                                    </div>
                                    <div class="media-body text-right">
                                        <h4 class="text-bold-500">Total Vendors</h4>
                                        <h3 class="text-bold-600">{{ $totalvendors }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @if (auth()->user()->hasRole('Provider'))
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card"
                            style="background: linear-gradient(to right,#ff9800,#ff5722); border-radius: 15px;">
                            <div class="card-body text-white">
                                <div class="media d-flex justify-content-center align-items-center">
                                    <div class="align-self-center text-warning">
                                        <img src="/images/hand-holding-a-japanese-yen-coin.png" alt="Icon"
                                            width="100" height="100">
                                    </div>
                                    <div class="media-body text-right">
                                        <h4 class="text-bold-500">Provider Charge (Monthly)</h4>
                                        <h3 class="text-bold-600">{{ $providerCommission }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                @if (auth()->user()->hasRole('Vendor'))
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card"
                            style="background: linear-gradient(to right,#ff9800,#ff5722); border-radius: 15px;">
                            <div class="card-body text-white">
                                <div class="media d-flex justify-content-center align-items-center">
                                    <div class="align-self-center text-warning">
                                        <img src="/images/hand-holding-a-japanese-yen-coin.png" alt="Icon"
                                            width="100" height="100">
                                    </div>
                                    <div class="media-body text-right">
                                        <h4 class="text-bold-500">Vendor Charge (Monthly)</h4>
                                        <h3 class="text-bold-600">{{ $providerCommission }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                @if (auth()->user()->hasRole('Administrator'))
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card"
                            style="background: linear-gradient(to right,#ff9800,#ff5722); border-radius: 15px;">
                            <div class="card-body text-white">
                                <div class="media d-flex justify-content-center align-items-center">
                                    <div class="align-self-center text-warning">
                                        <img src="/images/hand-holding-a-japanese-yen-coin.png" alt="Icon"
                                            width="100" height="100">
                                    </div>
                                    <div class="media-body text-right">
                                        <h4 class="text-bold-500">Total Earnings</h4>
                                        <h3 class="text-bold-600">{{ $providerCommission }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <i class="fa fa-align-justify"></i> {{ trans('Recent Request ') }}
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>{{ trans('No') }}</th>
                                            <th>{{ trans('Route Name') }}</th>
                                            <th>{{ trans('Request Date') }}</th>
                                            <th>{{ trans('Driver') }}</th>
                                            <th>{{ trans('status') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1; ?>
                                        {{-- {{ dd($vendor) }} --}}
                                        @if ($recentrequestjob && count($recentrequestjob) > 0)
                                            @foreach ($recentrequestjob as $job)
                                                <tr>
                                                    <td>{{ $no++ }}</td>
                                                    <td> {{ $job->route->name ?? 'No Route Select' }} </td>
                                                    @php

                                                        $profileSettings = DB::table('profile_settings')
                                                            ->where('admin_id', auth()->guard('admin')->user()->id)
                                                            ->first();

                                                        // Map custom format strings to PHP format strings
                                                        $customDateFormat =
                                                            $profileSettings->date_format ?? 'DD/MM/YYYY';
                                                        $customTimeFormat = $profileSettings->time_format ?? 'HH:MM:SS';

                                                        // Replace custom format tokens with PHP format tokens
                                                        $phpDateFormat = str_replace(
                                                            ['DD', 'MM', 'YYYY'],
                                                            ['d', 'm', 'Y'],
                                                            $customDateFormat,
                                                        );
                                                        $phpTimeFormat = str_replace(
                                                            ['HH', 'MM', 'SS'],
                                                            ['H', 'i', 's'],
                                                            $customTimeFormat,
                                                        );

                                                        // Timezone
                                                        $timeZone = $profileSettings->time_zone ?? 'UTC';

                                                        // Format the created_at timestamp
                                                        $formattedDate = $job->created_at
                                                            ? $job->created_at
                                                                ->timezone($timeZone)
                                                                ->format("$phpDateFormat $phpTimeFormat")
                                                            : '';
                                                    @endphp

                                                    <!-- <td>{{ $formattedDate }}</td>     -->
                                                    <td v-text="formatGlobalTime('{{ $job->formatted_created_at }}')">
                                                    </td>
                                                    <td> {{ $job->route->driver->first_name ?? 'No Driver Found' }}
                                                        {{ $job->route->driver->middle_name ?? '' }}
                                                        {{ $job->route->driver->last_name ?? '' }}</td>

                                                    <td>{{ $statuss[$job->status] ?? '' }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="12" class="text-center">Record Not Found!!</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>

                                @if ($recentrequestjob->count() > 1)
                                    <div class="d-flex justify-content-end">
                                        <a href="{{ url('admin/jobs?latest=1') }}" class="btn btn-primary"
                                            data-page="2">{{ trans('Load More') }}</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </dashboard-listing>


@endsection
