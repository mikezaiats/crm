@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_document') }} @else {{__('content.edit_document') }} @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="edit-user-document" class="form-horizontal" action="{{ route('user-documents.update', $user_document->id) }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        @include('templates.crm.admin.user_document.document_fields')
                    </div>

                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
