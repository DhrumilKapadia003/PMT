@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.user-document-upload.actions.create'))

@section('body')

    <div class="container-xl">

        <div class="card">

            <user-document-upload-form :action="'{{ url('admin/user-document-uploads') }}'"
                :user-role="'{{ auth()->user()->roles->pluck('name')->first() }}'" v-cloak inline-template>

                <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action"
                    novalidate>

                    {{-- {{dd(auth()->user()->id)}} --}}

                    <div class="card-header">
                        <i class="fa fa-plus"></i> {{ trans('admin.user-document-upload.actions.create') }}
                    </div>

                    <div class="card-body">
                        @include('admin.user-document-upload.components.form-elements')
                    </div>



                </form>

            </user-document-upload-form>

            @foreach ($documents as $document)
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $document->document_name }}</h5>
                        <div class="row">
                            @foreach ($document->getMedia('image') as $media)
                                <div class="col-md-3">
                                    <img src="{{ $media->getUrl() }}" class="img-fluid img-thumbnail" alt="Uploaded Image">

                                    <div class="row no-gutters">
                                        <a href="{{ url('admin/user-document-uploads/' . $document->id . '/edit?edit=true') }}"
                                            class="btn btn-sm btn-info"
                                            title="{{ trans('brackets/admin-ui::admin.btn.edit') }}">
                                            <i class="fa fa-edit"></i>
                                        </a>


                                        <form class="col" method="POST"
                                            action="{{ route('admin/user-document-uploads/destroy', $document->id) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this document?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                title="{{ trans('brackets/admin-ui::admin.btn.delete') }}">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
                                        </form>

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

    </div>


@endsection
