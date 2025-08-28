@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Invoice'))

@section('body')
    @if ($invoice)
        <div class="container-xl my-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="mb-0">Invoice #{{ $invoice->invoice_number ?? '' }}</h2>
                        <span class="badge bg-white text-primary fs-6">
                            @if ($invoice->invoice_date && $invoice->invoice_date instanceof \DateTime)
                                {{ $invoice->invoice_date->format('M d, Y') }}
                            @elseif(is_string($invoice->invoice_date))
                                {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('M d, Y') }}
                            @else
                                -
                            @endif
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Header Section -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fa fa-briefcase me-2 text-primary"></i>
                                <h4 class="mb-0">Job Details</h4>
                            </div>
                            <div class="ps-4">
                                <p><strong>Job Number:</strong> {{ $invoice->job->id ?? '-' }}</p>
                                <p><strong>Job Date:</strong> {{ $job_date ?? '-' }}</p>
                                <p><strong>Service:</strong> {{ $invoice->job->service->service_name ?? '-' }}</p>
                                <p><strong>Total Distance:</strong>
                                    {{ number_format($invoice->job->total_distance ?? 0, 2) }} miles</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fa fa-users me-2 text-primary"></i>
                                <h4 class="mb-0">Parties</h4>
                            </div>
                            <div class="ps-4">
                                <p><strong>Provider:</strong> {{ $invoice->provider->name ?? '-' }}</p>
                                <p><strong>Vendor:</strong> {{ $invoice->job->vendor->name ?? '-' }}</p>
                                <p><strong>Customer:</strong> {{ $invoice->job->customer->first_name ?? '-' }}</p>
                                {{-- <p><strong>Special Assistants:</strong> {{ $invoice->job->special_assistant->first_name ?? '-' }}</p> --}}
                                @if ($invoice->job->special_assistant_id)
                                    <p><strong>Special Assistant:</strong>
                                        {{ $invoice->job->special_assistant->name ?? '-' }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Pricing Calculation Section -->
                    <div class="pricing-calculation mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fa fa-calculator me-2 text-primary"></i>
                            <h4 class="mb-0">Price Calculation Breakdown</h4>
                        </div>

                        <div class="card border-0 shadow-none bg-light">
                            <div class="card-body">
                                @php
                                    $vendor_set_price = $invoice->vendor_set_price;
                                @endphp

                                @if ($vendor_set_price)
                                    <!-- Vendor Specific Pricing -->
                                    <div class="vendor-pricing mb-4">
                                        <h5 class="text-primary mb-3">
                                            <i class="fa fa-check-circle text-success me-2"></i>
                                            Default Pricing Applied
                                        </h5>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><strong>Price Type:</strong> {{ $invoice->price_type }}</p>
                                                <p><strong>Provider:</strong> {{ $invoice->provider->name ?? '-' }}</p>
                                                <p><strong>Vendor:</strong> {{ $invoice->job->vendor->name ?? '-' }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                @if ($invoice->price_type == 'Range Wise')
                                                    <p><strong>Distance Range:</strong> {{ $invoice->from }} -
                                                        {{ $invoice->to }} miles</p>
                                                    <p><strong>Your Distance:</strong>
                                                        {{ number_format($invoice->job->total_distance ?? 0, 2) }}
                                                        miles</p>
                                                    <p><strong>Price For This Range:</strong>
                                                        ${{ number_format($invoice->price, 2) }}</p>
                                                @elseif($invoice->price_type == 'Time & Distance')
                                                    <p><strong>Base Price:</strong>
                                                        ${{ number_format($invoice->base_price, 2) }}</p>
                                                    <p><strong>Visit Price:</strong>
                                                        ${{ number_format($invoice->visit_price, 2) }}</p>
                                                    <p><strong>Price Per Mile:</strong>
                                                        ${{ number_format($invoice->price_per_mile, 2) }}</p>
                                                    <p><strong>Distance:</strong>
                                                        {{ number_format($invoice->job->total_distance ?? 0, 2) }} miles
                                                    </p>
                                                @elseif($invoice->price_type == 'Fixed')
                                                    <p><strong>Fixed Price:</strong>
                                                        ${{ number_format($invoice->fixed_price, 2) }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        @if ($invoice->price_type == 'Time & Distance')
                                            <div class="calculation-formula bg-white p-3 mt-3 rounded">
                                                <h6 class="text-primary">Calculation Formula:</h6>
                                                <p class="mb-1">Total = (Base Price + Visit Price) + (Distance × Price Per
                                                    Mile)</p>
                                                <p class="mb-0 text-end">
                                                    = (${{ $invoice->base_price }} +
                                                    ${{ $invoice->visit_price }})
                                                    + ({{ number_format($invoice->job->total_distance ?? 0, 2) }} ×
                                                    ${{ $invoice->price_per_mile }})
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                @elseif($invoice)
                                    {{-- {{ dd('sdfg') }} --}}
                                    <!-- Fallback Pricing -->
                                    <div class="fallback-pricing mb-4">
                                        <h5 class="text-warning mb-3">
                                            <i class="fa fa-info-circle text-warning me-2"></i>
                                            Standard Pricing Applied (No Vendor-Provider Contract Pricing Found)
                                        </h5>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><strong>Price Type:</strong> {{ $invoice->price_type }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                @if ($invoice->price_type == 'Range Wise')
                                                    <p><strong>Distance Range:</strong> {{ $invoice->from }} -
                                                        {{ $invoice->to }} miles</p>
                                                    <p><strong>Your Distance:</strong>
                                                        {{ number_format($invoice->job->total_distance ?? 0, 2) }}
                                                        miles</p>
                                                    <p><strong>Price For This Range:</strong>
                                                        ${{ number_format($invoice->price, 2) }}</p>
                                                @elseif($invoice->price_type == 'Time & Distance')
                                                    <p><strong>Base Price:</strong>
                                                        ${{ number_format($invoice->base_price, 2) }}</p>
                                                    <p><strong>Visit Price:</strong>
                                                        ${{ number_format($invoice->visit_price, 2) }}</p>
                                                    <p><strong>Price Per Mile:</strong>
                                                        ${{ number_format($invoice->price_per_mile, 2) }}</p>
                                                    <p><strong>Distance:</strong>
                                                        {{ number_format($invoice->job->total_distance ?? 0, 2) }} miles
                                                    </p>
                                                @elseif($invoice->price_type == 'Fixed')
                                                    <p><strong>Fixed Price:</strong>
                                                        ${{ number_format($invoice->fixed_price, 2) }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        @if ($invoice->price_type == 'Time & Distance')
                                            <div class="calculation-formula bg-white p-3 mt-3 rounded">
                                                <h6 class="text-primary">Calculation Formula:</h6>
                                                <p class="mb-1">Total = (Base Price + Visit Price) + (Distance × Price Per
                                                    Mile)</p>
                                                <p class="mb-0 text-end">
                                                    = (${{ $invoice->base_price }} +
                                                    ${{ $invoice->visit_price }})
                                                    + ({{ number_format($invoice->job->total_distance ?? 0, 2) }} ×
                                                    ${{ $invoice->price_per_mile }})
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                {{-- {{ dd($invoice->job->special_assistant_id) }} --}}
                                <!-- Special Assistant Pricing -->
                                @if ($invoice->special_assistant_charge)
                                    {{-- {{ dd("sa") }} --}}
                                    <div class="special-assistant-pricing border-top pt-3 mt-3">
                                        <h5 class="text-info mb-3">
                                            <i class="fa fa-user text-info me-2"></i>
                                            Special Assistant Fee
                                        </h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><strong>Special Assistant:</strong>
                                                    {{ $invoice->job->special_assistant->name ?? '-' }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                @php
                                                    $baseAmount = $vendor_set_price
                                                        ? ($vendor_set_price->price_type == 'Fixed'
                                                            ? $vendor_set_price->fixed_price
                                                            : ($vendor_set_price->price_type == 'Range Wise'
                                                                ? $vendor_set_price->price
                                                                : $vendor_set_price->base_price +
                                                                    $vendor_set_price->visit_price +
                                                                    $invoice->job->total_distance *
                                                                        $vendor_set_price->price_per_mile))
                                                        : ($invoice
                                                            ? ($invoice->price_type == 'Fixed'
                                                                ? $invoice->fixed_price
                                                                : ($invoice->price_type == 'Range Wise'
                                                                    ? $invoice->price
                                                                    : $invoice->base_price +
                                                                        $invoice->visit_price +
                                                                        $invoice->job->total_distance *
                                                                            $invoice->price_per_mile))
                                                            : $invoice->total_amount);

                                                    $specialFee = $invoice->special_assistant_charge;
                                                @endphp
                                                <p><strong>Additional Fee:</strong> ${{ number_format($specialFee, 2) }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Total Amount Section -->
                    <div class="total-amount-section bg-primary-soft p-4 rounded">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h4 class="mb-0">Invoice Summary</h4>
                                <p class="text-muted mb-0 mt-2">
                                    @if ($vendor_set_price)
                                        Vendor-Provider Contract Pricing Applied
                                    @else
                                        Default Admin Pricing Applied
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <h2 class="text-primary mb-0">${{ number_format($invoice->total_amount, 2) }}</h2>
                                <p class="text-muted mb-0">Total Amount Due</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer with Download Button -->
                <div class="card-footer bg-transparent border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0"><small>Thank you for your business!</small></p>
                        </div>
                        <div>
                            <a href="{{ url('admin/invoices/' . $invoice->id . '/download-invoice') }}"
                                class="btn btn-primary btn-lg px-4">
                                <i class="fa fa-download me-2"></i>Download Invoice
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="container-xl my-5">
            <div class="alert alert-danger">
                Invoice data not found.
            </div>
        </div>
    @endif
@endsection
<style>
    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    .card-header {
        border-radius: 12px 12px 0 0 !important;
    }

    .bg-primary-soft {
        background-color: rgba(13, 110, 253, 0.1);
    }

    hr {
        opacity: 0.15;
    }

    .calculation-formula {
        border-left: 3px solid #0d6efd;
    }

    .vendor-pricing,
    .fallback-pricing,
    .admin-pricing {
        padding: 15px;
        border-radius: 8px;
    }

    .vendor-pricing {
        background-color: rgba(25, 135, 84, 0.1);
    }

    .fallback-pricing {
        background-color: rgba(255, 193, 7, 0.1);
    }

    .admin-pricing {
        background-color: rgba(220, 53, 69, 0.1);
    }
</style>
