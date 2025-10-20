@extends('templates.crm.layout')
@section('content')
    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_referral') }} @else {{__('content.edit_referral') }}  @endisset</h4>
                        <div class="heading-elements">
                            <x-language-translatable-switcher :model="$referral"/>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('referrals.update', $referral->id) }}" method="POST">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}

                                <input name="locale" type="hidden" value="{{ $referral->locale }}">
                                <div class="form-body">
                                    @if(in_array('name', $translatable_fields) || $referral->locale == 'en')
                                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="name">{{__('content.display_name')}}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')) ?: $referral->name }}" class="form-control">
                                                @if ($errors->has('name'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('name') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('ref_code', $translatable_fields) || $referral->locale == 'en')
                                        <div class="form-group row {{ $errors->has('ref_code') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="ref_code">{{__('content.short_name')}}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} type="text" id="ref_code" name="ref_code" value="{{ (old('ref_code')) ?: $referral->ref_code }}" class="form-control">
                                                @if ($errors->has('ref_code'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('ref_code') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('websites', $translatable_fields) || $referral->locale == 'en')
                                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                            <div class="col-md-9">
                                                @foreach($all_websites as $website)
                                                    <div class="custom-control custom-checkbox">
                                                        <input {{ $readonly ?? '' }} @if(is_array($enabled_websites) && in_array($website->id, $enabled_websites)) checked @endif name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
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
