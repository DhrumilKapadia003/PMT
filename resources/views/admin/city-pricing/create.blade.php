@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('New City Pricing'))

@section('body')

<div class="container-xl">
     <div class="card">
        <city-pricing-form
            :cityid="{{ $id }}"
            :action="'{{ url('admin/city/'.$id.'/city-pricings') }}'"
            v-cloak
            inline-template>

            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>
                
                <div class="card-header">
                    <i class="fa fa-plus"></i> {{ trans('New City Pricing') }}
                </div>

                <div class="card-body">
                    @include('admin.city-pricing.components.form-elements')
                    <div class="d-flex justify-content-end me-3 p-4">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                </div>
                                
                {{-- <div class="card-footer"> --}}
                    {{-- <button type="submit" class="btn btn-primary fixed-cta-button" :disabled="submiting">
                    <i class="fa ? 'fa-spinner' : 'fa-save'"></i>{{ trans('brackets/admin-ui::admin.btn.save') }}
                    </button> --}}
                {{-- </div> --}}
                
            </form>

        </city-pricing-form>

        </div>

        </div>

    
@endsection