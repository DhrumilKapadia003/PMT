@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Provider'))

@section('body')

    <div class="container-xxl">
        <div class="card">
            <div class="card-header ">
                <i class="fa fa-align-justify"></i> {{ trans('Provider Details') }}
            </div>
        </div>
        <div class="card">
            <div class="card-bodyx" v-cloak>
                <div class="cardx">
                    <div class="p-4">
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
                                <td>{{ $provider_details->primary_voice_number ?? '-' }}</td>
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
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>

@endsection
