@extends('brackets/admin-ui::admin.layout.default')

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4&libraries=places"></script>

@section('title', trans('admin.customer.actions.create'))

@section('body')

    <div class="container-xl">

        <div class="card">

        <customer-form
            :special_assistant_ids="{{ $specialassistants->toJson() }}"
            :action="'{{ url('admin/customers')  }}'"
            :provider="{{ $provider !== '' ? json_encode($provider) : 'null' }}"
            v-cloak
            inline-template>

            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

                <div class="card-header">
                    <i class="fa fa-plus"></i> {{ trans('admin.customer.actions.create') }}
                </div>

                <div class="card-body">
                    @include('admin.customer.components.form-elements')
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary" :disabled="submiting">
                        <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                        {{ trans('brackets/admin-ui::admin.btn.save') }}
                    </button>
                </div>

            </form>

        </customer-form>

        </div>

        </div>


@endsection
