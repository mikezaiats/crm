@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} {{__('content.educational_material_categories') }} @else {{__('content.update') }} {{__('content.educational_material_categories') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$educational_category"/>
            </div>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('educational-material-categories.update', $educational_category->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <input name="locale" type="hidden" value="{{ $educational_category->locale }}">

                        @if(in_array('name', $translatable_fields) || $educational_category->locale == 'en')
                            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')) ?: $educational_category->name }}" class="form-control">
                                    @if ($errors->has('name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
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
