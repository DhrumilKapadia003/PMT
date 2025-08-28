@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.profile-setting.actions.create'))
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4&libraries=places">
</script>

<style>
    .pac-container {
        z-index: 99999 !important;
    }

    .btn:hover,
    .btn:active,
    .btn:focus,
    .btn:visited {
        color: black !important;
        box-shadow: none;
    }
</style>
@section('body')

    <div class="container-xl">

        <div class="card">
            <div class="card-header bg-primary">
                <!-- Bootstrap Tabs -->
                <ul class="nav nav-tabs card-header-tabs" id="profileSettingTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab1-tab" data-toggle="tab" href="#tab1" role="tab"
                            aria-controls="tab1" aria-selected="true"><span class="text-dark">Account Setting</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab2-tab" data-toggle="tab" href="#tab2" role="tab"
                            aria-controls="tab2" aria-selected="false"><span class="text-dark">Web Setting</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab3-tab" data-toggle="tab" href="#tab3" role="tab"
                            aria-controls="tab3" aria-selected="false"><span class="text-dark">Working Hours</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab4-tab" data-toggle="tab" href="#tab4" role="tab"
                            aria-controls="tab4" aria-selected="false"><span class="text-dark">Location Setting</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab5-tab" data-toggle="tab" href="#tab5" role="tab"
                            aria-controls="tab5" aria-selected="false"><span class="text-dark">Document Upload</span></a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link" id="tab6-tab" data-toggle="tab" href="#tab6" role="tab"
                            aria-controls="tab6" aria-selected="false"><span class="text-dark">Company</span></a>
                    </li> --}}
                </ul>
            </div>

            <div class="tab-content" id="profileSettingTabsContent">
                <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab1-tab">
                    <profile-setting-form :action="'{{ url('admin/profile-settings') }}'"
                        :locales="{{ json_encode($locales) }}" :initial-data='@json($profileSetting)'
                        :user="{{ $user->toJson() }}" :initial-data="{{ json_encode($profileSetting) }}"
                        :send-empty-locales="false" v-cloak inline-template>

                        <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit"
                            :action="action" novalidate>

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

                <div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab2-tab">
                    <profile-setting-form :action="'{{ url('admin/profile-settings') }}'"
                        :locales="{{ json_encode($locales) }}" :initial-data='@json($profileSetting)'
                        :send-empty-locales="false" v-cloak inline-template>
                        <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit"
                            :action="action" novalidate>
                            <div class="card-body">
                                @include('admin.profile-setting.components.form-elements-websettings')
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

                <div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="tab3-tab">
                    <!-- Content for Tab 3 -->

                    <working-hour-form :action="'{{ url('admin/working-hours') }}'"
                        :existing-working-hour="{{ json_encode($workingHours) }}"
                        :user_timezone="{{ json_encode($user_timezone) }}"
                        :user_timeformat="{{ json_encode($user_timeformat) }}" v-cloak inline-template>

                        <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit"
                            :action="action" novalidate>

                            {{--  <div class="card-header">  --}}
                            {{--  </i> {{ trans('admin.working-hour.actions.create') }}  --}}
                            {{--  </div>  --}}

                            <div class="card-body">
                                @include('admin.working-hour.components.form-elements')
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary" :disabled="submiting">
                                    <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                    {{ trans('brackets/admin-ui::admin.btn.save') }}
                                </button>
                            </div>

                        </form>

                    </working-hour-form>

                    {{--  @include('admin.working-hour.components.form-elements')  --}}
                </div>

                <div class="tab-pane fade" id="tab4" role="tabpanel" aria-labelledby="tab4-tab">
                    <div class="card-body">
                        <location-setting-form :action="'{{ url('admin/location-settings') }}'"
                            :initial-data="{{ json_encode($location_setting ?? []) }}" v-cloak inline-template>

                            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit"
                                :action="action" novalidate>

                                <div class="card-body" style="margin-left: -20px; margin-top: -15;">
                                    <h2 class="mb-3 ml-3 mb-4">Location Setting</h2>
                                    <hr>
                                </div>
                                <div class="card-body">
                                    @include('admin.location-setting.components.form-elements')
                                </div>

                                <div class="row">
                                    <div class="card-footer d-none col-6">
                                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                                        </button>
                                    </div>
                                </div>

                            </form>

                        </location-setting-form>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab5" role="tabpanel" aria-labelledby="tab5-tab">
                    <!-- Upload Form -->
                    <user-document-upload-form :action="'{{ url('admin/user-document-uploads') }}'"
                        :user-role="'{{ auth()->user()->roles->pluck('name')->first() }}'"
                        :user-id="'{{ auth()->user()->id }}'" v-cloak inline-template>
                        <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit"
                            :action="action" novalidate>
                            <div class="card-body">
                                <h2>{{ trans('admin.user-document-upload.actions.create') }}</h2>
                                <hr>
                            </div>

                            <div class="card-body">
                                @include('admin.user-document-upload.components.form-elements')
                            </div>
                        </form>
                    </user-document-upload-form>

                    <!-- Uploaded Documents -->
                    @if (!empty($documents) && $documents->count())
                        <div class="row mt-4">
                            @foreach ($documents as $document)
                                <div class="col-md-12 mb-4">
                                    <div class="card shadow-sm">
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $document->document_name }}</h5>
                                            <div class="row">
                                                @foreach ($document->getMedia('image') as $media)
                                                    <div class="col-md-3 col-sm-6 text-center mb-3">
                                                        @if (Str::startsWith($media->mime_type, 'image/'))
                                                            {{-- Show image --}}
                                                            <a href="{{ $media->getUrl() }}" target="_blank">
                                                                <img src="{{ $media->getUrl() }}"
                                                                    class="img-fluid img-thumbnail" alt="Uploaded Image">
                                                            </a>
                                                        @else
                                                            {{-- Show icon + file name for non-image (PDF, doc, etc.) --}}
                                                            <a href="{{ $media->getUrl() }}" target="_blank"
                                                                style="text-decoration: none;">
                                                                <div
                                                                    class="p-3 border rounded bg-light d-flex flex-column align-items-center">
                                                                    <i class="fa fa-file-pdf-o fa-3x text-danger mb-2"></i>
                                                                    <div class="text-truncate" style="max-width: 100%;">
                                                                        {{ $media->getCustomProperty('name') ?? $media->file_name }}
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        @endif

                                                        <div class="d-flex justify-content-center mt-2">
                                                            <!-- Edit -->
                                                            <a href="{{ url('admin/user-document-uploads/' . $document->id . '/edit?edit=true') }}"
                                                                class="btn btn-warning btn-sm d-flex align-items-center mx-1"
                                                                title="{{ trans('brackets/admin-ui::admin.btn.edit') }}"
                                                                style="width: 64px;height: 29px">
                                                                <i class="fa fa-edit" style="color: black"></i> <span
                                                                    class="ml-1">Edit</span>
                                                            </a>

                                                            <!-- Delete -->
                                                            <form method="POST"
                                                                action="{{ route('admin/user-document-uploads/destroy', $document->id) }}"
                                                                onsubmit="return confirm('Are you sure you want to delete this document?')"
                                                                class="mx-1">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-danger btn-sm d-flex align-items-center"
                                                                    title="{{ trans('brackets/admin-ui::admin.btn.delete') }}">
                                                                    <i class="fa fa-trash-o text-dark"></i> <span
                                                                        class="ml-2">Delete</span>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div> <!-- ← closes the inner .row properly -->
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>


            </div>
        </div>
        {{-- @endforeach --}}
        {{-- @endif --}}

    </div>

    {{-- <div class="tab-pane fade" id="tab6" role="tabpanel" aria-labelledby="tab6-tab">
                    <div class="card-body">
                        <company-form :action="'{{ url('admin/companies/add') }}'"
                            :vendors="{{ json_encode($vendors) }}" :company="{{ json_encode($company) }}"
                            :admin="{{ $adminid }}" v-cloak inline-template>
                            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit"
                                :action="action" novalidate>
                                <h2 class="mb-3 ml-3 mt-0">{{ trans('Add Company') }}</h2>
                                <hr>

                                <div class="card-body">
                                    @include('admin.company.components.form-elements')
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary" :disabled="submiting">
                                        <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                        {{ trans('brackets/admin-ui::admin.btn.save') }}
                                    </button>
                                </div>
                            </form>
                        </company-form>
                    </div>
                </div> --}}

    </div>
    </div>

    </div>


@endsection
<style>
    .btn-outline-danger {
        margin-top: 15px;
    }
</style>
