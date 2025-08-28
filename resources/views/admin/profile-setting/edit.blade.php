@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.profile-setting.actions.edit', ['name' => $profileSetting->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <profile-setting-form
                :action="'{{ $profileSetting->resource_url }}'"
                :data="{{ $profileSetting->toJsonAllLocales() }}"
                :locales="{{ json_encode($locales) }}"
                :send-empty-locales="false"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> {{ trans('admin.profile-setting.actions.edit', ['name' => $profileSetting->id]) }}
                    </div>

                    <div class="card-body">
                        @include('admin.profile-setting.components.form-elements')
                    </div>
                    
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                    
                </form>

        </profile-setting-form>

        </div>
    
</div>

@endsection