@extends('templates.crm.layout')
@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">@isset($readonly) {{__('content.show') }} {{__('content.document_type') }} @else {{__('content.update') }} {{__('content.document_type') }} @endisset</h4>
                    <div class="heading-elements">
                        <x-language-translatable-switcher :model="$document_type"/>
                    </div>
                </div>

                <div class="card-content">
                    <div class="card-body">
                        <form id="edit-document-type" class="form-horizontal" action="{{ route('document-types.update',  $document_type->id) }}"
                              method="POST">
                            @csrf
                            @method('put')

                            <input name="locale" type="hidden" value="{{ $document_type->locale }}">

                            <div class="form-body">

                                {{-- Name --}}
                                @if(in_array('name', $translatable_fields) || $document_type->locale == 'en')
                                    <div class="form-group row @error('name') has-error @enderror">
                                        <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="name" name="name"
                                                   value="{{old('name' , $document_type->name)}}"
                                                   class="form-control">
                                            @error('name')
                                            <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                            @enderror
                                        </div>
                                    </div>
                                @endif
                            </div>

                            @if (!$readonly)
                                <div class="form-actions">
                                    <div class="row">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit" form="edit-document-type"
                                                    class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
