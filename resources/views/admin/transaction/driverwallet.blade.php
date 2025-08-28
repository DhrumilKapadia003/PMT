@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.transaction.actions.index'))

@section('body')

<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-align-justify"></i> {{ trans('Driver Wallet') }}
            </div>
            <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-listing">
                    <thead>
                        {{-- <th class="bulk-checkbox">
                            <input class="form-check-input" id="enabled" type="checkbox" v-model="isClickedAll" v-validate="''" data-vv-name="enabled"  name="enabled_fake_element" @click="onBulkItemsClickedAllWithPagination()">
                            <label class="form-check-label" for="enabled">
                                #
                            </label>
                        </th> --}}
                        <th>id</th>
                        <th>First Name</th>
                        <th>last Name</th>
                        <th>Email</th>
                        <th>View Transection</th>
                        <th></th>
                    </thead>
                    <tbody>
                        @foreach ($data as $driver)


                        <tr>
                            {{-- <td></td> --}}
                            <td>{{ $driver->id}}</td>
                            <td>{{ $driver->first_name}}</td>
                            <td>{{ $driver->last_name}}</td>
                            <td>{{ $driver->email}}</td>
                            <td style="justify-content: flex-start;">
                                <div class="col-auto">
                                    <a class="btn btn-sm btn-spinner btn-info" href={{ url('admin/transactions?driver='.$driver->id)}} title="{{ trans('brackets/admin-ui::admin.btn.edit') }}" role="button"><i class="fa fa-eye"></i></a>
                                </div>
                            </td>
                           
                        </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection
<style scoped>
.table-responsive {
    overflow-x: auto;
    white-space: nowrap; 
}

.table-listing th, .table-listing td {
    display: table-cell !important;
    white-space: nowrap;
}
.table-listing {
    min-width: 100%;
}
</style>