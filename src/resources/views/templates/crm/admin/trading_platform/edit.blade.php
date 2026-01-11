@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_trading_platform') }} @else {{__('content.edit_trading_platform') }}  @endisset</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form id="edit-trading-platform" class="form-horizontal" action="{{ route('trading-platforms.update', $trading_platform->id) }}" method="POST">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}

                                <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                    <div class="col-md-9">
                                        <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')) ?: $trading_platform->name }}" class="form-control">
                                        @if ($errors->has('name'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                    <div class="col-md-9">
                                        @foreach($all_websites as $website)
                                            <div class="custom-control custom-checkbox">
                                                <input {{ $readonly ?? '' }} @if(is_array($enabled_websites) && in_array($website->id, $enabled_websites)) checked @endif name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
                                                <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->name}}</label>
                                            </div>
                                        @endforeach
                                        @if ($errors->has('websites'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('websites') }}</strong>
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
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
