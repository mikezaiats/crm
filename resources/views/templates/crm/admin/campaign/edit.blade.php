@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.edit') }} {{ __('content.campaign') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('campaigns.update' , $campaign->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.slug') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="name" name="name" value="{{ old('name') ?? $campaign->name }}" class="form-control" placeholder="{{ __('content.slug') }}">
                                </div>
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('display_name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="display_name" name="display_name" value="{{ old('display_name') ?? $campaign->display_name}}" class="form-control" placeholder="{{ __('content.name') }}">
                                </div>
                                @if ($errors->has('display_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('display_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('referral_id.*') || $errors->has('referral_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="referral_id">{{ __('content.channels') }}</label>
                            <div class="col-md-9">
                                <select  name="referral_id[]" class="form-control selectpicker referral_id"
                                    multiple data-actions-box="true" data-live-search="true" data-live-search-placeholder="{{ __('content.channels') }}" title="{{ __('content.channels') }}">
                                    @foreach($referrals as $referral)
                                        <option label='{{ $referral->ref_code }}' @if ((in_array($referral->id , old('referral_id') ?? $campaign->referral->pluck('id')->toArray()) ) ) selected @endif value="{{$referral->id}}">
                                            {{ $referral->ref_code}}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('referral_id.*') || $errors->has('referral_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('referral_id') ?? $errors->first('referral_id.*') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.description') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <textarea type="text" id="description" name="description" rows="8" class="form-control" placeholder="{{ __('content.description') }}">{{ old('description') ?? $campaign->description}}</textarea>
                                </div>
                                @if ($errors->has('description'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('description') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div id="referral_hash" class="form-group row {{ $errors->has('referral_hash') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.referral_hash') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text"  name="referral_hash" value="{{ old('referral_hash') ?? $referral_hash }}" class="form-control" placeholder="{{ __('content.referral_hash') }}">
                                </div>
                                @if ($errors->has('referral_hash'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('referral_hash') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div id="agent_id" class="form-group row {{ $errors->has('agent_hash') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.agent_hash') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="agent_hash" name="agent_hash" value="{{ old('agent_hash') ?? $agent_hash}}" class="form-control" placeholder="{{ __('content.agent_hash') }}">
                                </div>
                                @if ($errors->has('agent_hash'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('agent_hash') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('user_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="user_id">{{ __('content.assign') }}</label>
                            <div class="col-md-9">
                                <select  name="user_id" class="form-control selectpicker"  data-live-search="true" data-live-search-placeholder="{{ __('content.assign') }}" title="{{ __('content.assign') }}">
                                    <option > {{ __('content.assign') }}</option>
                                    @foreach($users as $user)
                                        <option @if (old('user_id') == $user->id || (empty(old('user_id')) && ($campaign->user_id == $user->id) )) selected @endif value="{{$user->id}}">
                                            {{ $user->first_name }} {{ $user->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('user_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('user_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('start_at') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="start_at">{{ __('content.start_at') }}</label>
                            <div class="col-md-9">
                                <input type="date" id="start_at" name="start_at" value="{{ old('start_at') ?? $campaign->start_at}}" class="form-control">
                                @if ($errors->has('start_at'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('start_at') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('end_at') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="end_at">{{ __('content.end_at') }}</label>
                            <div class="col-md-9">
                                <input type="date" id="end_at" name="end_at" value="{{ old('end_at') ?? $campaign->end_at}}" class="form-control">
                                @if ($errors->has('end_at'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('end_at') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('with_crypto') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.with_cryptocurrencies') }}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input  id="crypto_yes" class="custom-control-input" type="radio" name="with_crypto" value="1"
                                        @if ((old('with_crypto') == 1) || (empty(old('with_crypto')) && $campaign->with_crypto == 1) )
                                        checked
                                        @endif
                                    />
                                    <label class="custom-control-label" for="crypto_yes"> {{ __('content.yes') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input  id="crypto_no" class="custom-control-input" type="radio" name="with_crypto" value="0"
                                        @if ((old('with_crypto') == '0') || (empty(old('with_crypto')) && $campaign->with_crypto == '0') )
                                         checked
                                        @endif
                                    />
                                    <label class="custom-control-label" for="crypto_no"> {{ __('content.no') }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                            <div class="col-md-9">
                                @foreach($websites as $website)
                                    <div class="custom-control custom-checkbox">
                                        <input name="websites[]" value="{{$website->id}}" type="checkbox"
                                               class="custom-control-input" id="websites_{{$website->id}}"
                                               @if (in_array($website->id, old('websites', (array) $campaign->websites)))
                                                   checked
                                            @endif
                                        >
                                        <label class="custom-control-label"
                                               for="websites_{{$website->id}}">{{$website->site_name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('websites'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('websites') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('campaign_template_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="campaign_template_id">{{ __('content.template') }}</label>
                            <div class="col-md-9 p-0">
                                    <select name="campaign_template_id" class="form-control selectpicker">
                                        <option value="">{{ __('content.template') }}</option>
                                        @foreach ($templates as $template)
                                            <option value="{{$template->id}}"
                                                @if($campaign->campaign_template_id == $template->id) selected  @endif
                                                >{{ $template->name }}</option>
                                        @endforeach
                                    </select>
                                @if ($errors->has('campaign_template_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('campaign_template_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
