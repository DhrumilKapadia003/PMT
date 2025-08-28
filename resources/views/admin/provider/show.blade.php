@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Provider'))

@section('body')

    <div class="container-xxl">


        <div class="card">
            <div class="card-header">
                <i class="fa fa-align-justify"></i> {{ trans('Provider Details') }}
            </div>
            <div class="card-body" v-cloak>
                <div class="card-block">

                    <div class="card">
                        <div class="card-header bg-primary">
                            <!-- Bootstrap Tabs -->
                            <ul class="nav nav-tabs card-header-tabs" id="profileSettingTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="tab1-tab" data-toggle="tab" href="#tab1"
                                        role="tab" aria-controls="tab1" aria-selected="true"><span
                                            class="text-dark">Profile</span></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab2-tab" data-toggle="tab" href="#tab2" role="tab"
                                        aria-controls="tab2" aria-selected="false"><span class="text-dark">Contact
                                            Details</span></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab3-tab" data-toggle="tab" href="#tab3" role="tab"
                                        aria-controls="tab3" aria-selected="false"><span class="text-dark">
                                            Service & Pricing</span></a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" id="tab4-tab" data-toggle="tab" href="#tab4" role="tab"
                                        aria-controls="tab4" aria-selected="false"><span class="text-dark">
                                            Driver</span></a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" id="tab5-tab" data-toggle="tab" href="#tab5" role="tab"
                                        aria-controls="tab5" aria-selected="false"><span class="text-dark">
                                            Assistant</span></a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" id="tab6-tab" data-toggle="tab" href="#tab6" role="tab"
                                        aria-controls="tab6" aria-selected="false"><span class="text-dark">
                                            Vehicle</span></a>
                                </li>


                                <li class="nav-item">
                                    <a class="nav-link" id="tab7-tab" data-toggle="tab" href="#tab7" role="tab"
                                        aria-controls="tab7" aria-selected="false"><span class="text-dark">
                                            Set Price</span></a>
                                </li>


                                {{-- <li class="nav-item">
                                    <a class="nav-link" id="tab4-tab" data-toggle="tab" href="#tab4" role="tab"
                                        aria-controls="tab4" aria-selected="false"><span class="text-dark">
                                            Pricing</span></a>
                                </li> --}}

                                {{-- <li class="nav-item">
                                    <a class="nav-link" id="tab5-tab" data-toggle="tab" href="#tab5" role="tab"
                                        aria-controls="tab5" aria-selected="false"><span class="text-dark"> Contract
                                            Terms</span></a> --}}



                            </ul>
                        </div>

                        <div class="tab-content" id="profileSettingTabsContent">
                            <div class="tab-pane fade show active" id="tab1" role="tabpanel"
                                aria-labelledby="tab1-tab">
                                <div class="mt-3">
                                    <h4>Basic Information</h4>
                                    <hr>
                                    <table class="table table-bordered table-hover">
                                        <tr>
                                            <th style="width:30%">Name</th>
                                            <td>{{ $provider_details->provider_name ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="width:30%">Primary Email</th>
                                            <td>{{ $provider_details->primary_email_address ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="width:30%">Secondary Email</th>
                                            <td>{{ $provider_details->secondary_email_address ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="width:30%">Primary Phone</th>
                                            <td>{{ $provider_details->primary_phone_number ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="width:30%">Secondary Phone</th>
                                            <td>{{ $provider_details->secondary_phone_number ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="width:30%">Primary Voice Number</th>
                                            <td>{{ $provider_details->primary_voice_number ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="width:30%">Secondary Voice Number</th>
                                            <td>{{ $provider_details->secondary_voice_number ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="width:30%">Fax Number</th>
                                            <td>{{ $provider_details->fax_number ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="width:30%">Medicaid</th>
                                            <td>{{ $provider_details->medicaid_id ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="width:30%">Tax</th>
                                            <td>{{ $provider_details->tax_id ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="width:30%">NPI</th>
                                            <td>{{ $provider_details->npi_number ?? '-' }}</td>
                                        </tr>

                                        <tr>
                                            <th style="width:30%">Description</th>
                                            <td>{{ strip_tags($provider_details->description) ?? '-' }}</td>
                                        </tr>


                                    </table>
                                </div>
                                <div class="provider-services-wrapper my-4 p-4 border rounded shadow-sm bg-white">
                                    <h5 class="mb-3">Services</h5>
                                    @if ($provider_services_new->isNotEmpty())
                                        <div class="d-flex flex-wrap">
                                            @foreach ($provider_services_new as $srv)
                                                <span
                                                    class="badge bg-primary service-badge">{{ $srv->service_name }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-muted fst-italic">No services available.</p>
                                    @endif
                                </div>


                                <div class="mt-5">
                                    <h4>Document</h4>
                                    <hr>
                                    <div class="row">
                                        @forelse ($documents as $document)
                                            <div class="col-md-4 mb-4">
                                                <div class="card h-100">
                                                    <div class="card-body">
                                                        <h5 class="card-title text-center">{{ $document->document_name }}
                                                        </h5>
                                                        <div class="row">
                                                            @foreach ($document->getMedia('image') as $media)
                                                                <div class="col-md-12 text-center mb-2">
                                                                    <img src="{{ $media->getUrl() }}"
                                                                        class="img-fluid img-thumbnail"
                                                                        alt="Uploaded Image">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        @empty
                                            <div class="col-12 text-center">
                                                {{-- <span class="text-secondary fw-bold fs-5">No documents available.</span> --}}
                                                <h3 class="text-center text-secondary">No documents Found.
                                                </h3>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>

                                <hr>

                                <div>
                                    <form action="{{ route('admin/providers/approve', $provider->id) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        @if (str_contains($provider->approve_vendor_id, strval(auth()->user()->id)))
                                            <h4 class="text-success">Accepted Successfully</h4>
                                        @else
                                            <button type="submit" class="btn btn-success mb-4 mt-3">Accept</button>
                                        @endif
                                    </form>

                                    <form action="{{ route('admin/providers/reject', $provider->id) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        @if (str_contains($provider->reject_vendor_id, strval(auth()->user()->id)))
                                            <h4 class="text-danger">Rejected Successfully</h4>
                                        @else
                                            <button type="submit" class="btn btn-danger mb-4 mt-3">Reject</button>
                                        @endif
                                    </form>
                                </div>
                            </div>


                            <div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab2-tab">
                                <div class="card-body">
                                    <div class="mt-3">
                                        <div class="mt-3">
                                            <h4>Contact Information</h4>
                                            <hr>
                                            <table class="table table-bordered table-hover">
                                                <tr>
                                                    <th style="width:30%">Name</th>
                                                    <td>{{ $provider->name ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width:30%">Email</th>
                                                    <td>{{ $provider->email ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width:30%">Phone</th>
                                                    <td>{{ $provider->phone ?? '-' }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="tab3-tab">
                                <div class="card-body">
                                    <div class="mt-3">
                                        <div class="mt-3">
                                            <h4>Service And Pricing Information</h4>
                                            <hr>
                                            @if ($service->isNotEmpty())
                                                @foreach ($service as $srv)
                                                    <table class="table table-bordered table-hover">
                                                        <tr>
                                                            <th style="width:30%">Service Name</th>
                                                            <td>{{ $srv->service_name ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th style="width:30%">Category Name</th>
                                                            <td>{{ $srv->category->category_name ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th style="width:30%">Fixed Fare</th>
                                                            <td>{{ $srv->fixed_fare ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th style="width:30%">Base Fare</th>
                                                            <td>{{ $srv->base_fare ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th style="width:30%">Visit Fare</th>
                                                            <td>{{ $srv->visit_fare ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th style="width:30%">Admin Commission</th>
                                                            <td>{{ $srv->admin_commission ?? '-' }}</td>
                                                        </tr>
                                                    </table><br><br>
                                                @endforeach
                                            @else
                                                <h3 class="text-center text-secondary">This Provider Has Not Set Any
                                                    Pricing
                                                </h3>
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="tab4" role="tabpanel" aria-labelledby="tab4-tab">
                                <div class="card-bodyx">
                                    <div class="mt-3">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Phone</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($drivers as $driver)
                                                    <tr>
                                                        <td>{{ $loop->iteration ?? '-' }}</td>
                                                        <td>{{ $driver->first_name ?? '-' }}
                                                            {{ $driver->last_name ?? '-' }}</td>
                                                        <td>{{ $driver->email ?? '-' }}</td>
                                                        <td>{{ $driver->phone_number ?? '-' }}</td>
                                                        <td>
                                                            @php
                                                                $approvedIds = explode(',', $driver->vendor_approve_id);
                                                                $rejectedIds = explode(',', $driver->vendor_reject_id);
                                                            @endphp

                                                            @if (in_array($user->id, $approvedIds))
                                                                <span class="badge badge-success">Accepted</span>
                                                            @elseif (in_array($user->id, $rejectedIds))
                                                                <span class="badge badge-danger">Rejected</span>
                                                            @else
                                                                <span class="badge badge-secondary">Pending</span>
                                                            @endif
                                                        </td>
                                                        <td>

                                                            </a>
                                                            <div class="col-auto">
                                                                <a class="btn btn-sm btn-info" title="View Details"
                                                                    href="{{ route('admin/drivers/show', $driver->id) }}"
                                                                    role="button"><i class="nav-icon fa fa-eye"></i></a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center">No Drivers Found</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                        <!-- <h3 class="text-center text-secondary">No Driver Found
                                            </h3> -->
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="tab5" role="tabpanel" aria-labelledby="tab6-tab">
                                <div class="card-body">
                                    <div class="mt-3">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Phone</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($assistances as $assistance)
                                                    <tr>
                                                        <td>{{ $loop->iteration ?? '-' }}</td>
                                                        <td>{{ $assistance->first_name ?? '-' }}
                                                            {{ $assistance->last_name ?? '-' }}
                                                        </td>
                                                        <td>{{ $assistance->email ?? '-' }}</td>
                                                        <td>{{ $assistance->phone_number ?? '-' }}</td>
                                                        <td>
                                                            @php
                                                                $approvedIds = explode(
                                                                    ',',
                                                                    $assistance->vendor_approve_id,
                                                                );
                                                                $rejectedIds = explode(
                                                                    ',',
                                                                    $assistance->vendor_reject_id,
                                                                );
                                                            @endphp

                                                            @if (in_array($user->id, $approvedIds))
                                                                <span class="badge badge-success">Accepted</span>
                                                            @elseif (in_array($user->id, $rejectedIds))
                                                                <span class="badge badge-danger">Rejected</span>
                                                            @else
                                                                <span class="badge badge-secondary">Pending</span>
                                                            @endif
                                                        </td>
                                                        <td>

                                                            </a>

                                                            <div class="col-auto">
                                                                <a class="btn btn-sm btn-info" title="View Details"
                                                                    href="{{ route('admin/drivers/show', $assistance->id) }}"
                                                                    role="button"><i class="nav-icon fa fa-eye"></i></a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center">No Assistance Found</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                        <!-- <h3 class="text-center text-secondary">No Assistant Found
                                                    </h3> -->
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="tab6" role="tabpanel" aria-labelledby="tab6-tab">
                                <div class="card-body">
                                    <div class="mt-3">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Service</th>
                                                    <th>Transport Capacity</th>
                                                    <th>Service Capacity</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($vehicle as $vehicles)
                                                    <tr>
                                                        <td>{{ $loop->iteration ?? '-' }}</td>
                                                        <td>{{ $vehicles->name ?? '-' }}</td>
                                                        <td>{{ $vehicles->service->service_name ?? '-' }}</td>
                                                        <td>{{ $vehicles->transport_capacity ?? '-' }}</td>
                                                        <td>{{ $vehicles->service_capacity ?? '-' }}</td>
                                                        <td>
                                                            @php
                                                                $approvedIds = explode(
                                                                    ',',
                                                                    $vehicles->approve_vendor_id,
                                                                );
                                                                $rejectedIds = explode(
                                                                    ',',
                                                                    $vehicles->reject_vendor_id,
                                                                );
                                                            @endphp

                                                            @if (in_array($user->id, $approvedIds))
                                                                <span class="badge badge-success">Accepted</span>
                                                            @elseif (in_array($user->id, $rejectedIds))
                                                                <span class="badge badge-danger">Rejected</span>
                                                            @else
                                                                <span class="badge badge-secondary">Pending</span>
                                                            @endif
                                                        </td>

                                                        <td>
                                                            <div class="col-auto">
                                                                <a class="btn btn-sm btn-info" title="View Details"
                                                                    href="{{ route('admin/vehicles/show', $vehicles->id) }}"
                                                                    role="button"><i class="nav-icon fa fa-eye"></i></a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center">No Vehicles Found</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                        <!-- <h3 class="text-center text-secondary">No Vehicles Found
                                            </h3> -->

                                    </div>
                                </div>
                            </div>


                            <div class="tab-pane fade" id="tab7" role="tabpanel">
                                <vendor-set-pricing-form action="{{ route('vendor_pricing_save', $provider->id) }}"
                                    :olddata="{{ json_encode(['city_prices' => $vendor_price_set]) }}" v-cloak
                                    inline-template>

                                    <form action="{{ route('vendor_pricing_save', $provider->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="provider_id" value="{{ $provider->id }}">
                                        <input type="hidden" name="created_by" value="{{ $user->id }}">
                                        <input type="hidden" name="city_prices"
                                            :value="JSON.stringify(form.city_prices)">

                                        <div v-for="(city, index) in form.city_prices" :key="index"
                                            class="mt-4 border p-3">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label class="form-label">City</label>
                                                    <select class="form-control" v-model="city.city" required>
                                                        <option value="">Select City</option>
                                                        @foreach ($cities as $city)
                                                            <option value="{{ $city->id }}">{{ $city->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label">Service</label>
                                                    <select class="form-control" v-model="city.service_id" required>
                                                        <option value="">Select Service</option>
                                                        @foreach ($provider_services as $services)
                                                            <option value="{{ $services->id }}">
                                                                {{ $services->service_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Price Type</label>
                                                    <select class="form-control" v-model="city.price_type" required>
                                                        <option value="">Select Price Type</option>
                                                        <option value="Fixed">Fixed</option>
                                                        <option value="Time & Distance">Time & Distance</option>
                                                        <option value="Range Wise">Range Wise</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div v-if="city.price_type === 'Fixed'" class="mt-3">
                                                <label class="form-label">Fixed Price</label>
                                                <input type="number" class="form-control" v-model="city.fixed_price"
                                                    required>
                                            </div>

                                            <div v-if="city.price_type === 'Time & Distance'" class="mt-3 row">
                                                <div class="col-md-4">
                                                    <label class="form-label">Base Price</label>
                                                    <input type="number" class="form-control" v-model="city.base_price"
                                                        required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Visit Price</label>
                                                    <input type="number" class="form-control" v-model="city.visit_price"
                                                        required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Price Per Mile</label>
                                                    <input type="number" class="form-control"
                                                        v-model="city.price_per_mile" required>
                                                </div>
                                            </div>
                                            <p v-for="(city, index) in form.city_prices" :key="'city-' + index">
                                                {{-- Debug: {{ city.price_type }} --}}
                                            </p>

                                            <div v-if="city.price_type === 'Range Wise'" class="mt-3">
                                                <div v-for="(range, rangeIndex) in city.ranges" :key="rangeIndex"
                                                    class="row align-items-end mb-2">
                                                    <div class="col-md-3">
                                                        <label class="form-label">From</label>
                                                        <input type="text" class="form-control" v-model="range.from" @blur="handleBlur('from', index, rangeIndex)"
                                                            required>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">To</label>
                                                        <input type="text" class="form-control" v-model="range.to"  @blur="handleBlur('to', index, rangeIndex)"
                                                            required>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Price</label>
                                                        <input type="number" class="form-control" v-model="range.price"
                                                            required>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <button type="button" class="btn btn-danger"
                                                            @click="removeRange(index, rangeIndex)">Remove</button>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn btn-warning" @click="addRange(index)">+
                                                    Add More</button>
                                            </div>


                                            <button type="button" class="btn btn-danger mt-3"
                                                @click="removeCityPrice(index)" v-if="form.city_prices.length > 1">Remove
                                                City</button>
                                        </div>

                                        <button type="button" class="btn btn-primary mt-3" @click="addCityPrice">+ Add
                                            More City Wise Pricing</button>

                                        <div class="mt-4">
                                            <button type="submit" class="btn btn-primary">Save Pricing</button>
                                        </div>
                                    </form>
                                </vendor-set-pricing-form>
                            </div>



                        </div>
                    </div>
                </div>
            </div>
        </div>


    @endsection
    <style>
        .provider-services-wrapper .service-badge {
            font-size: 0.9rem;
            padding: 0.4em 0.75em;
            cursor: default;
            user-select: none;
            transition: background-color 0.3s ease;
            margin-right: 0.5rem;
            /* Add horizontal spacing */
            margin-bottom: 0.5rem;
            /* Add vertical spacing for wrapping lines */
        }

        .provider-services-wrapper .service-badge:hover {
            background-color: #0056b3;
        }
    </style>
