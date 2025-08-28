@extends('brackets/admin-ui::admin.layout.default')

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4&libraries=places"></script>

@section('title', trans('New City'))

@section('body')

    <div class="container-xl">

                <div class="card">

        <city-form
            :action="'{{ url('admin/cities') }}'"
            v-cloak
            inline-template>

            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>
                @csrf

                <div class="card-header">
                    <i class="fa fa-plus"></i> {{ trans('New City') }}
                </div>

                <div class="card-body">
                    @include('admin.city.components.form-elements')
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary"  :disabled="formSubmitting">
                    <i class="fa" :class="formSubmitting ? 'fa-spinner fa-spin' : 'fa-download'"></i>
                        {{ trans('brackets/admin-ui::admin.btn.save') }}
                    </button>
                </div>


            </form>

        </city-form>

        </div>

        </div>


@endsection
