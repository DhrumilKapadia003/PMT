@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('New Assistant Availibility'))

@section('body')

    <div class="container-xl">

        <div class="card">
            <assistant-availbility-form
                :assistantid="{{ $id }}"
                :action="'{{ url('admin/assistant/'.$id.'/assistant-availbilities') }}'"
                v-cloak
                inline-template>

                <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

                    <div class="card-header">
                        <i class="fa fa-plus"></i> {{ trans('New Assistant Availibility') }}
                    </div>

                    <div class="card-body">
                        @include('admin.assistant-availbility.components.form-elements')
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" :disabled="submiting">
                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                        </button>
                    </div>
                </form>
            </assistant-availbility-form>
        </div>
    </div>
@endsection
