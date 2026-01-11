@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset {{__('content.offer_terms')}}</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$offer_term"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('offer-terms.update', $offer_term->id) }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input name="locale" type="hidden" value="{{ $offer_term->locale }}">

                        @if(in_array('key', $translatable_fields) || $offer_term->locale == 'en')
                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="name" name="name" value="{{ old('name') ?? ($offer_term->name) }}" class="form-control" placeholder="{{ __('content.name') }}">
                                </div>
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        @endif

                        @if(in_array('text', $translatable_fields) || $offer_term->locale == 'en')
                        <div class="form-group row {{ $errors->has('text') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="text">{{ __('content.contents') }}</label>
                            <div class="col-md-9">
                                <textarea id="text" name="text" class="form-control wysiwyg-no-tool" rows="5">{{ old('text') ?? ($offer_term->text) }}</textarea>
                                @if ($errors->has('text'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('text') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        @endif

                        <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="status">{{ __('content.status') }}</label>
                            <div class="col-md-9">
                                @foreach($statuses as $status_id=>$status_name)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="{{ $status_name }}" class="custom-control-input" type="radio" name="status" value="{{$status_id}}" @if(old('status')=="$status_id" || empty(old('status')) && $offer_term->status == $status_id) checked @endif>
                                        <label class="custom-control-label" for="{{ $status_name }}"> {{$status_name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('status'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('status') }}</strong>
                                    </span>
                                @endif
                            </div>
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
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


