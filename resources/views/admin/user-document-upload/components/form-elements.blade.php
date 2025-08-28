<button type="button" class="btn btn-primary mb-5" data-toggle="modal" data-target="#addDocumentModal">
    Add Document
</button>

{{-- @{{ errors }} --}}

<div class="modal fade" id="addDocumentModal" tabindex="-1" role="dialog" aria-labelledby="addDocumentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document" style="max-width:64%">
        <div class="modal-content">
            <div class="modal-header">
                <div class="card-header" style="border-bottom: none">
                    <i class="fa fa-plus"></i> {{ trans('admin.user-document-upload.actions.create') }}
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="form-group row align-items-center"
                    :class="{
                        'has-danger': errors.has('document_name'),
                        'has-success': fields.document_name && fields.document_name.valid
                    }">
                    <label for="document_name" class="col-form-label text-md-right"
                        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">
                        {{ trans('admin.user-document-upload.columns.document_name') }}
                    </label>
                    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                        <input type="text" v-model="form.document_name" v-validate="''" @input="validate($event)"
                            class="form-control"
                            :class="{
                                'form-control-danger': errors.has('document_name'),
                                'form-control-success': fields.document_name && fields.document_name.valid
                            }"
                            id="document_name" name="document_name"
                            placeholder="{{ trans('admin.user-document-upload.columns.document_name') }}">
                        <div v-if="errors.has('document_name')" class="form-control-feedback form-text" v-cloak>
                            @{{ errors.first('document_name') }}
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    {{-- @include('brackets/admin-ui::admin.includes.media-uploader', [
                        'mediaCollection' => app(App\Models\UserDocumentUpload::class)->getMediaCollection(
                            'image'),
                        'label' => 'Image',
                    ])
                    <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2"
                        v-cloak>
                        @{{ errors.first('image') }}
                    </div> --}}


                    @if (isset($userDocumentUpload->id))
                        @include('brackets/admin-ui::admin.includes.media-uploader', [
                            'mediaCollection' => app(App\Models\UserDocumentUpload::class)->getMediaCollection(
                                'image'),
                            'media' => $userDocumentUpload->getThumbs200ForCollection('image'),
                            'label' => 'Image',
                        ])
                        <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2"
                            v-cloak>@{{ errors.first('image') }}</div>
                    @else
                        @include('brackets/admin-ui::admin.includes.media-uploader', [
                            'mediaCollection' => app(App\Models\UserDocumentUpload::class)->getMediaCollection(
                                'image'),
                            'label' => 'Image',
                        ])
                        <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2"
                            v-cloak>@{{ errors.first('image') }}</div>
                    @endif
                </div>
            </div>


            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" :disabled="submiting">
                    <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                    {{ trans('brackets/admin-ui::admin.btn.save') }}
                </button>
            </div>
        </div>
    </div>
</div>


