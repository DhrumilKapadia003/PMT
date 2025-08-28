@extends('brackets/admin-ui::admin.layout.default')

@section('title', 'Driver Details')

@section('body')
    <div class="container-xxl">


        <div class="card">
            <div class="card-header">
                @if ($driver->employee_type === '0')
                    <i class="fa fa-align-justify"></i> {{ trans('Details') }}
                @else
                    <i class="fa fa-align-justify"></i> {{ trans('Details') }}
                @endif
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
                                                <th scope="row" style="width: 15%;">Name :-</th>
                                                <td>{{ $driver->first_name ?? '-' }} {{ $driver->middle_name ?? '-' }}
                                                    {{ $driver->last_name ?? '-' }}</td>

                                                {{-- <th scope="row"  style="width: 15%;">Email :-</th>
                                                <td>{{ $driver->email }}</td> --}}

                                                <th scope="row" style="width: 15%;">Phone :-</th>
                                                <td>{{ $driver->phone_number ?? '-' }}</td>

                                            </tr>

                                            <tr>

                                                <th scope="row" style="width: 15%;">Email :-</th>
                                                <td>{{ $driver->email ?? '-' }}</td>

                                                <th scope="row" style="width: 15%;">Date Of Birth :-</th>
                                                <td>{{ $driver->birth_date ?? '-' }}</td>

                                            </tr>

                                            <tr>

                                                <th scope="row" style="width: 15%;">SSN :-</th>
                                                <td>{{ $driver->ssn ?? '-' }}</td>

                                                <th scope="row" style="width: 15%;">Age :-</th>
                                                <td>{{ $driver->age ?? '-' }}</td>

                                            </tr>

                                            <tr>
                                                <th scope="row" style="width: 15%;">Services :-</th>
                                                <td>
                                                    {{ $driver->service_names ? implode(', ', $driver->service_names) : '-' }}
                                                </td>

                                                <th scope="row" style="width: 15%;">Special Assistant :-</th>
                                                <td>
                                                    {{ $driver->special_assistant_names ? implode(', ', $driver->special_assistant_names) : '-' }}
                                                </td>
                                            </tr>


                                            <tr>

                                                {{-- <th scope="row" style="width: 15%;">Working Hours :-</th>
                                                <td>{{ $driver->working_hours ?? '-'}}</td>

                                                <th scope="row" style="width: 15%;">Salary :-</th>
                                                <td>{{ $driver->salary ?? '-'}}</td> --}}

                                            </tr>
                                        </tbody>

                                    </table>
                                </div>
                                <div class="card-header hiddenx">
                                    <h5 class="mt-4" style="color: gray;font-weight:500;"> Document</h5>
                                    <hr>

                                    <driver-listing :id="{{ $id }}" :data="{{ $data->toJson() }}"
                                        :media-files="{{ $mediaFiles->toJson() }}" :url="'{{ url('admin/drivers/') }}'"
                                        :driver-proofs="{{ $driverProofs->toJson() }}" inline-template>

                                        <div class="row">
                                            <div class="col-12">
                                                <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                                                    <div v-for="(file, index) in mediaFiles" :key="index"
                                                        style="width: 32%;">
                                                        <div style="font-weight: 900;margin-bottom: 5px;font-size:20px;text-align: center;">
                                                            <span>@{{ file.document_name }}</span>
                                                        </div>
                                                        <div style="font-size: 14px; color: #444;text-align: center;display:flex;justify-content: space-between;margin-bottom:30px">
                                                            <strong>Issue Date:</strong> @{{ file.issue_date ?? '--' }}<br>
                                                            <strong>Expiry Date:</strong> @{{ file.expiry_date ?? '--' }}
                                                        </div>

                                                        <template v-if="file.mime_type?.startsWith('image/')">
                                                            <img :src="file.url" alt="Image File"
                                                                style="width: 100%; height: auto;">
                                                        </template>

                                                        <template v-else-if="file.mime_type === 'application/pdf'">
                                                            <a :href="file.url" target="_blank">
                                                                <i class="fa fa-file-pdf-o" style="font-size:40px;"></i>
                                                            </a>
                                                        </template>

                                                        <template v-else-if="file.mime_type?.includes('word')">
                                                            <a :href="file.url" target="_blank">
                                                                <i class="fa fa-file-word-o" style="font-size:40px;"></i>
                                                            </a>
                                                        </template>

                                                        <template v-else-if="file.mime_type?.includes('excel')">
                                                            <a :href="file.url" target="_blank">
                                                                <i class="fa fa-file-excel-o" style="font-size:40px;"></i>
                                                            </a>
                                                        </template>

                                                        <template v-else>
                                                            <span>Unsupported file type</span>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </driver-listing>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-4">
                    <form action="{{ route('admin/drivers/driver.approve', $driver->id) }}" method="POST"
                        style="display: inline;">
                        @csrf
                        @if (str_contains($driver->vendor_approve_id, strval(auth()->user()->id)))
                            <h4 class="text-success ">Accepted Successfully</h4>
                        @else
                            <button type="submit" class="btn btn-success mb-4 mt-3  ">Accept</button>
                        @endif
                    </form>
                    <form action="{{ route('admin/drivers/driver.reject', $driver->id) }}" method="POST"
                        style="display: inline;">
                        @csrf
                        @if (str_contains($driver->vendor_reject_id, strval(auth()->user()->id)))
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
