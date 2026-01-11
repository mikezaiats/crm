@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.show_material_categories')}}</h4>
                        <div class="heading-elements">
                            <x-language-translatable-switcher :model="$data"/>
                        </div>
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            <form id="edit-material-category" class="form-horizontal" action="{{ route('material-categories.update', $data->id) }}" method="POST">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}
                                <input name="locale" type="hidden" value="{{ $data->locale }}">

                                <div class="form-body">
                                    @if(in_array('name', $translatable_fields) || $data->locale == 'en')
                                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')) ?: $data->name }}" class="form-control">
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
            </div>
        </div>
    </section>

@endsection
