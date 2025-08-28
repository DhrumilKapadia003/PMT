@extends('brackets/admin-ui::admin.layout.default')

@section('title', 'Route Details')

@section('body')
    <div class="container-xxl">


        <div class="card">
            <div class="card-header">
                <i class="fa fa-align-justify"></i> {{ trans('Vehicle Details') }}
            </div>
            <div class="card-bodyx" v-cloak>
                <div class="card-block">

                    <div class="cardx">
                        <div class="card-headerx bg-primaryx">
                            <div class="card">
                                <div class="card-header ">
                                    <h5 class="mb-0" style="color: gray;font-weight:500;">Basic Information</h5>
                                    <hr>
                                </div>
                                <div class="card-body">
                                    <table class="table table-hover table-bordered">
                                        <tbody>
                                            <tr>
                                                <th scope="row" style="width: 15%;">Vehicle Name </th>
                                                <td colspan="3">{{ $vehicle->name ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th scope="row" style="width: 15%;">Services </th>
                                                <td>
                                                    {{-- @if (!empty($vehicle->service_names))
                                                        {{ implode(',', $vehicle->service_names) }}
                                                    @else
                                                        -
                                                    @endif --}}

                                                    {{ $serviceString }}
                                                </td>
                                                <th scope="row" style="width: 15%;">Transport Capacity </th>
                                                <td>{{ $vehicle->transport_capacity ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th scope="row" style="width: 15%;">Service Capacity </th>
                                                <td>{{ $vehicle->service_capacity ?? '-' }}</td>
                                                <th scope="row" style="width: 15%;">Model </th>
                                                <td>
                                                    {{ $vehicle->model ?? '-' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row" style="width: 15%;">License Plate Number </th>
                                                <td>{{ $vehicle->license_plate_number ?? '-' }}</td>
                                                {{-- <th scope="row" style="width: 15%;">Expire Date </th>
                                                <td>
                                                    {{ $vehicle->license_expiry_date ?? '-' }}
                                                </td> --}}
                                            </tr>
                                            {{-- <tr>
                                                <th scope="row" style="width: 15%;">Garaging Site </th>
                                                <td>{{ $vehicle->garaging_site ?? '-' }}</td>
                                                <th scope="row" style="width: 15%;">Active Time </th>
                                                <td>
                                                    {{ $vehicle->active_time ?? '-' }}
                                                </td>
                                            </tr> --}}
                                        </tbody>
                                    </table>

                                </div>
                                <div class="card-header ">
                                    <h5 class="mt-4" style="color: gray;font-weight:500;">Document</h5>
                                    <hr>

                                    <vehicle-listing :id="{{ $id }}" :data="{{ $data->toJson() }}"
                                        :media-files="{{ $mediaFiles->toJson() }}" :url="'{{ url('admin/vehicle/') }}'"
                                        inline-template>

                                        <div class="container">
                                            <div class="row">
                                                <div v-for="(file, index) in mediaFiles" :key="index" class="col-4 mb-3">
                                                    <div class="border p-2 text-center">
                                                        <template v-if="file.mime_type?.startsWith('image/')">
                                                            <a :href="file.url" target="_blank">
                                                                <img :src="file.url" alt="Image File" style="width: 100%; max-width: 200px; height: auto;">
                                                            </a>
                                                        </template>

                                                        <template v-else-if="file.mime_type === 'application/pdf'">
                                                            <a :href="file.url" target="_blank">
                                                                <i class="fa fa-file-pdf-o text-danger" style="font-size:32px;"></i>
                                                            </a>
                                                        </template>

                                                        <template v-else-if="file.mime_type?.includes('word')">
                                                            <a :href="file.url" target="_blank">
                                                                <i class="fa fa-file-word-o text-primary" style="font-size:32px;"></i>
                                                            </a>
                                                        </template>

                                                        <template v-else-if="file.mime_type?.includes('excel')">
                                                            <a :href="file.url" target="_blank">
                                                                <i class="fa fa-file-excel-o text-success" style="font-size:32px;"></i>
                                                            </a>
                                                        </template>

                                                        <template v-else>
                                                            <span style="font-size: 14px;">Unsupported file type</span>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </vehicle-listing>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="m-4">
                <form action="{{ route('admin/vehicles/vehicle.approve', $vehicle->id) }}" method="POST"
                    style="display: inline;">
                    @csrf
                    @if (str_contains($vehicle->approve_vendor_id, strval(auth()->user()->id)))
                        <h4 class="text-success ">Accepted Successfully</h4>
                    @else
                        <button type="submit" class="btn btn-success mb-4 mt-3">Accept</button>
                    @endif
                </form>
                <form action="{{ route('admin/vehicles/vehicle.reject', $vehicle->id) }}" method="POST"
                    style="display: inline;">
                    @csrf
                    @if (str_contains($vehicle->reject_vendor_id, strval(auth()->user()->id)))
                        <h4 class="text-danger">Rejected Successfully</h4>
                    @else
                        <button type="submit" class="btn btn-danger  mb-4 mt-3  ">Reject</button>
                    @endif
                </form>
            </div>
        </div>
    </div>
    </div>
@endsection
