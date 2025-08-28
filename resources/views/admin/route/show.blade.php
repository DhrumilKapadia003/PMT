@extends('brackets/admin-ui::admin.layout.default')

@section('title', 'Route Details')

@section('body')
    <div class="container-xxl">


        <div class="card">
            <div class="card-header">
                <i class="fa fa-align-justify"></i> {{ trans('Route Details') }}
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
                                                <th scope="row" style="width: 15%;">Route Name :-</th>
                                                <td colspan="3">{{ $route->name  ?? '-'}}</td>
                                            </tr>
                                            <tr>
                                                <th scope="row" style="width: 15%;">Driver Name :-</th>
                                                <td>{{ $route->driver->first_name  ?? '-'}} {{ $route->middle_name  ?? '-'}}
                                                    {{ $route->last_name  ?? '-'}}</td>
                                                <th scope="row" style="width: 15%;">Vehicle Name :-</th>
                                                <td>{{ $route->vehicle->name  ?? '-'}}</td>
                                            </tr>
                                            <tr>
                                                <th scope="row" style="width: 15%;">Provider :-</th>
                                                <td>{{ $route->provider->name  ?? '-'}}</td>
                                                <th scope="row" style="width: 15%;">Status :-</th>
                                                <td>
                                                    @if ($route->status == 1)
                                                        Active
                                                    @else
                                                        Inactive
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
                                {{-- <div class="card-header ">
                                    <h5 class="mt-4" style="color: gray;font-weight:500;">Certificate Information</h5>
                                    <hr>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-4">
                    <form action="{{ route('admin/routes/route.approve', $route->id) }}" method="POST"
                        style="display: inline;">
                        @csrf
                        @if (str_contains($route->approve_vendor_id, strval(auth()->user()->id)))
                            <h4 class="text-success ">Accepted Successfully</h4>
                        @else
                            <button type="submit" class="btn btn-success mb-4 mt-3  ">Accept</button>
                        @endif
                    </form>
                    <form action="{{ route('admin/routes/route.reject', $route->id) }}" method="POST"
                        style="display: inline;">
                        @csrf
                        @if (str_contains($route->reject_vendor_id, strval(auth()->user()->id)))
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
