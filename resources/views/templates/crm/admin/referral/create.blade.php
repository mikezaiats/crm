@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_referrals')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('referrals.store') }}" method="POST">
                                {{ csrf_field() }}
                                <div class="form-body">

                                    <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="name">{{__('content.display_name')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control">
                                            @if ($errors->has('name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('ref_code') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="ref_code">{{__('content.short_name')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="ref_code" name="ref_code" value="{{ old('ref_code')}}" class="form-control">
                                            @if ($errors->has('ref_code'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('ref_code') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                        <div class="col-md-9">
                                            @foreach($all_websites as $website)
                                                <div class="custom-control custom-checkbox">
                                                    <input name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}"
                                                    @if (old('websites'))
                                                        @if (in_array($website->id, old('websites')))
                                                            checked
                                                        @endif
                                                    @else
                                                        checked
                                                    @endif
                                                    >
                                                    <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->site_name}}</label>
                                                </div>
                                            @endforeach
                                            @if ($errors->has('websites'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('websites') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <div class="row">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection


