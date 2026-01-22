@extends('templates.crm.layout')
@section('content')

    @if (($activities && !$activities->isEmpty()) || $comments)
        @php $class1="col-xl-9 col-lg-8"; @endphp
        @php $class2="col-xl-3 col-lg-4"; @endphp
    @endif

    <div class="row">
        <div class="{{ $class1 ?? null }} col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">@isset($readonly) {{__('content.show_mt_group') }} @else {{__('content.edit_mt_group') }}  @endisset</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <form id="mt-groups-form"  class="form-horizontal" action="{{ route('mt-groups.update', $mtGroup->id) }}" method="POST">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}

                            <div class="form-group row">
                                <div class="offset-md-3 col-md-9">
                                    <span class="font-weight-bold text-uppercase">{{ __('content.group_details') }}</span>
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('currency_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="currency_id">{{ __('content.currency') }}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="currency_id" name="currency_id" value="{{ old('currency_id')}}" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
                                        <option value="">{{ __('content.currency') }}</option>
                                        @foreach($currencies as $currency)
                                            <option value="{{$currency->id}}" @if($currency->id==$mtGroup->currency_id) selected @endif >{{$currency->currency}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('currency_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('currency_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('account_type') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="account_type">{{ __('content.account_type') }}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="account_type" name="account_type" value="{{ old('account_type')}}" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.account_type') }}" title="{{ __('content.account_type') }}">
                                        <option value="">{{ __('content.account_type') }}</option>
                                        @foreach($account_types as $account_type)
                                            <option @if($account_type==$mtGroup->account_type) selected @endif>{{$account_type}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('account_type'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('account_type') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('trading_platform_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.platform')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="trading_platform_id" name="trading_platform_id" value="{{ old('trading_platform_id')}}" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.platform')}}" title="{{__('content.platform')}}">
                                        <option value="">{{ __('content.platform') }}</option>
                                        @foreach($platform_types as $trading_platform_id=>$trading_platform)
                                            <option @if(old('trading_platform_id') == $trading_platform_id || empty(old('trading_platform_id')) && $mtGroup->trading_platform_id == $trading_platform_id) selected @endif value="{{$trading_platform_id}}">{{$trading_platform}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('trading_platform_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('trading_platform_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row @error('trading_server_id') has-error @enderror">
                                <label class="col-md-3 label-control"
                                       for="trading_server_id">{{ __('content.trading_server') }}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="trading_server_id" name="trading_server_id"
                                            value="{{ old('trading_server_id')}}" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.trading_server') }}"
                                            title="{{ __('content.trading_server') }}">
                                        <option value="">{{ __('content.trading_server') }}</option>
                                        @foreach($tradingServers as $server)
                                            <option value="{{$server->id}}"
                                                @selected(old('trading_server_id' , $mtGroup->trading_server_id) == $server->id)>
                                                {{$server->display_name}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('trading_server_id')
                                    <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('affiliate_website_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="affiliate_website_id">{{ __('content.entity') }}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="affiliate_website_id" name="affiliate_website_id" value="{{ old('affiliate_website_id')}}" class="form-control selectpicker"
                                     data-live-search="true" data-live-search-placeholder="{{ __('content.entity') }}" title="{{ __('content.entity') }}">
                                        <option value="">{{ __('content.entity') }}</option>
                                        @foreach($regulation_entities as $entity )
                                            <option value="{{$entity->affiliate_website_id}}"
                                                @if(old('affiliate_website_id') == $entity->affiliate_website_id)
                                                    selected
                                                @elseif ($mtGroup->affiliate_website_id == $entity->affiliate_website_id)
                                                    selected
                                                @endif >{{$entity->name}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('affiliate_website_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('affiliate_website_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.group_name')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')) ?: $mtGroup->name }}" class="form-control">
                                    @if ($errors->has('name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('display_name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">
                                    {{__('content.display_name')}}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.group_display_name_note') }}"></i>
                                </label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="display_name" name="display_name" value="{{ (old('display_name')) ?: $mtGroup->display_name }}" class="form-control">
                                    @if ($errors->has('display_name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('display_name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('internal_name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">
                                    {{__('content.internal_name')}}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.internal_name_tooltip') }}"></i>
                                </label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="internal_name" name="internal_name" value="{{ (old('internal_name')) ?: $mtGroup->internal_name }}" class="form-control">
                                    @if ($errors->has('internal_name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('internal_name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('mt_group_spec_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">
                                    {{__('content.group_type')}}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.group_type_specs_note') }}"></i>
                                </label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="mt_group_spec_id" name="mt_group_spec_id" value="{{ old('mt_group_spec_id')}}" class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{ __('content.mt_group_specification') }}" title="{{ __('content.mt_group_specification') }}">
                                        <option value="">{{ __('content.mt_group_specification') }}</option>
                                        @foreach($specs as $spec)
                                            <option @if(old('mt_group_spec_id') == $spec->id || empty(old('mt_group_spec_id')) && $mtGroup->mt_group_spec_id == $spec->id) selected @endif value="{{$spec->id}}">
                                                {{$spec->internal_account_name}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('mt_group_spec_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('mt_group_spec_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="real-group-container" style="display:none">
                                <div class="form-group row {{ $errors->has('mt_account_id') ? ' has-error' : '' }}" id="mt_account_id">
                                    <label class="col-md-3 label-control" for="mt_account_id">
                                        {{__('content.mt_account_id')}}
                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.group_mt_account_note') }}"></i>
                                    </label>
                                    <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="mt_account_id" name="mt_account_id" value="{{ old('mt_account_id')}}" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.mt_account') }}" title="{{ __('content.mt_account') }}">
                                            <option value="">{{ __('content.mt_account') }}</option>
                                            @foreach($mt_accounts as $mt_account)
                                                <option value="{{$mt_account->id}}"
                                                @if (old('mt_account_id') == $mt_account->id)
                                                    selected
                                                @elseif($mtGroup->mt_account_id == $mt_account->id)
                                                    selected
                                                @endif
                                                >{{$mt_account->login}}: {{$mt_account->application?->mainUser?->full_name }} </option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('mt_account_id'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('mt_account_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('default_leverage') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="leverage">
                                    {{__('content.default_leverage')}}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" data-original-title="{{ __('content.default_leverage_note') }}"></i>
                                </label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="default_leverage" name="default_leverage" class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{__('content.default_leverage')}}" title="{{__('content.default_leverage')}}">
                                        @foreach ($leverages as $l)
                                            <option value="{{ $l }}"
                                            @if (old('default_leverage') && old('default_leverage') == $l)
                                                selected
                                            @elseif ($mtGroup->default_leverage == $l)
                                                selected
                                            @endif
                                            >{{ $l }}:1</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('default_leverage'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('default_leverage') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('allow_change_leverage') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.allow_change_leverage') }}</label>
                                <div class="col-md-9">

                                    @foreach($changeLeverageOptions as $option)
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}  @if (old('allow_change_leverage') == (string)$option->value) checked @elseif ($mtGroup->allow_change_leverage == (string)$option->value) checked @endif value="{{ $option->value }}" type="radio" class="custom-control-input" id="allow_change_leverage_{{ $option->value }}" name="allow_change_leverage">
                                            <label class="custom-control-label" for="allow_change_leverage_{{ $option->value }}">{{ $option->getLabel() }}</label>
                                        </div>
                                    @endforeach

                                    @if ($errors->has('allow_change_leverage'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('allow_change_leverage') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('leverages') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="leverages">
                                    {{__('content.leverages')}}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" data-original-title="{{ __('content.leverages_list_note') }}"></i>
                                </label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="leverages" name="leverages[]" class="form-control selectpicker" multiple
                                        data-live-search="true" data-live-search-placeholder="{{__('content.leverages')}}" title="{{__('content.leverages')}}">
                                        @foreach ($leverages as $l)
                                            <option value="{{ $l }}"
                                            @if (old('leverages') && in_array($l, old('leverages')))
                                                selected
                                            @elseif (is_array($mtGroup->leverages) && in_array($l, $mtGroup->leverages))
                                                selected
                                            @endif
                                            >{{ $l }}:1</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('leverages'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('leverages') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('allow_leverage_on_reg') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.allow_leverage_on_reg') }}</label>
                                <div class="col-md-9">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }}  @if (old('allow_leverage_on_reg') == '1') checked @elseif ($mtGroup->allow_leverage_on_reg == '1') checked @endif value="1" type="radio" class="custom-control-input" id="allow_leverage_on_reg_yes" name="allow_leverage_on_reg">
                                    <label class="custom-control-label" for="allow_leverage_on_reg_yes">{{ __('content.yes') }}</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }}  @if (old('allow_leverage_on_reg') == '0') checked @elseif ($mtGroup->allow_leverage_on_reg == '0') checked @endif value="0" type="radio" class="custom-control-input" id="allow_leverage_on_reg_no" name="allow_leverage_on_reg">
                                        <label class="custom-control-label" for="allow_leverage_on_reg_no">{{ __('content.no') }}</label>
                                    </div>
                                    @if ($errors->has('allow_leverage_on_reg'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('allow_leverage_on_reg') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('execution_type') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.execution_type')}}</label>
                                <div class="col-md-9">
                                    @foreach ($execution_types as $type)
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }} @if(old('execution_type') == $type || $mtGroup->execution_type == $type) checked @endif value="{{$type}}" type="radio" class="custom-control-input" id="{{$type}}" name="execution_type" @if(old('execution_type')==$type) checked @endif>
                                            <label class="custom-control-label" for="{{$type}}">{{__('content.'.$type)}}</label>
                                        </div>
                                    @endforeach
                                    @if ($errors->has('execution_type'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('execution_type') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('upload_document') ? ' has-error' : '' }}" id="request_upload_document_id" style="display:none">
                                <label class="col-md-3 label-control">
                                    {{ __('content.request_upload_document_required') }}
                                </label>
                                <div class="col-md-9">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }}  @if (old('upload_document') == '1') checked @elseif ($mtGroup->upload_document == '1') checked @endif
                                                 value="1" type="radio" class="custom-control-input" id="upload_document_yes" name="upload_document">
                                    <label class="custom-control-label" for="upload_document_yes">{{ __('content.yes') }}</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} @if (old('upload_document') == '0') checked @elseif ($mtGroup->upload_document == '0') checked @endif
                                               value="0" type="radio" class="custom-control-input" id="upload_document_no" name="upload_document">
                                        <label class="custom-control-label" for="upload_document_no">{{ __('content.no') }}</label>
                                    </div>
                                    @if ($errors->has('upload_document'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('upload_document') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row @error('incentive') has-error @enderror">
                                <label class="col-md-3 label-control">
                                    {{ __('content.incentive') }}
                                </label>
                                <div class="col-md-9">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }}
                                               @checked(old('incentive', $mtGroup->incentive) == '1')
                                               value="1"
                                               type="radio"
                                               class="custom-control-input"
                                               id="incentive_yes"
                                               name="incentive">
                                    <label class="custom-control-label" for="incentive_yes">{{ __('content.yes') }}</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }}
                                               @checked(old('incentive', $mtGroup->incentive) == '0')
                                               value="0"
                                               type="radio"
                                               class="custom-control-input"
                                               id="incentive_no"
                                               name="incentive">
                                        <label class="custom-control-label" for="incentive_no">{{ __('content.no') }}</label>
                                    </div>

                                    @error ('incentive')
                                        <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="real-group-container" style="display:none">
                                <div class="form-group row {{ $errors->has('ib_code') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="ib_code">
                                        {{__('content.ib_code')}}
                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.ib_code_note') }}"></i>
                                    </label>
                                    <div class="col-md-9">
                                        <input {{ $readonly ?? '' }} type="text" id="ib_code" name="ib_code" value="{{ (old('ib_code')) ?: $mtGroup->ib_code }}" class="form-control">
                                        @if ($errors->has('ib_code'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('ib_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if (count($groupAllocations) > 0)
                                    <div class="form-group row {{ $errors->has('mt_group_allocation_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="mt_group_allocation_id">
                                            {{__('content.mt_group_allocation')}}
                                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" data-original-title="{{ __('content.mt_group_allocation_note') }}"></i>
                                        </label>
                                        <div class="col-md-9">
                                        <select id="mt_group_allocation_id" name="mt_group_allocation_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.mt_group_allocation') }}" title="{{ __('content.mt_group_allocation') }}">
                                                <option value="">{{ __('content.mt_group_allocation') }}</option>
                                                @foreach($groupAllocations as $allocationId => $allocationName)
                                                    <option value="{{$allocationId}}"
                                                        @if(old('mt_group_allocation_id') == $allocationId)
                                                            selected
                                                        @elseif ($mtGroup->mt_group_allocation_id == $allocationId)
                                                            selected
                                                        @endif
                                                        >
                                                        {{ $allocationName }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('mt_group_allocation_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('mt_group_allocation_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @can('change-group-settings')
                                    <div class="form-group row {{ $errors->has('cashback') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control">
                                            {{ __('content.cashback') }}
                                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" data-original-title="{{ __('content.cashback_group_note') }}"></i>
                                        </label>
                                        <div class="col-md-9">
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }}  @if (old('cashback') == '1') checked @elseif ($mtGroup->cashback == '1') checked @endif value="1" type="radio" class="custom-control-input" id="cashback_yes" name="cashback">
                                            <label class="custom-control-label" for="cashback_yes">{{ __('content.yes') }}</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }}  @if (old('cashback') == '0') checked @elseif ($mtGroup->cashback == '0') checked @endif value="0" type="radio" class="custom-control-input" id="cashback_no" name="cashback">
                                                <label class="custom-control-label" for="cashback_no">{{ __('content.no') }}</label>
                                            </div>
                                            @if ($errors->has('cashback'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('cashback') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row @error('first_free_trader') has-error @enderror">
                                        <label class="col-md-3 label-control">
                                            {{ __('content.first_free_trader') }}
                                            <i class="la la-question-circle text-info"
                                               data-title="tooltip"
                                               data-placement="top"
                                               data-original-title="{{ __('content.first_free_trader_group_note') }}"></i>
                                        </label>
                                        <div class="col-md-9">
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }}
                                                       @checked(old('first_free_trader', $mtGroup->first_free_trader) == '1')
                                                       value="1"
                                                       type="radio"
                                                       class="custom-control-input"
                                                       id="first_free_trader_yes"
                                                       name="first_free_trader">
                                            <label class="custom-control-label" for="first_free_trader_yes">{{ __('content.yes') }}</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }}
                                                       @checked(old('first_free_trader', $mtGroup->first_free_trader) == '0')
                                                       value="0"
                                                       type="radio"
                                                       class="custom-control-input"
                                                       id="first_free_trader_no"
                                                       name="first_free_trader">
                                                <label class="custom-control-label" for="first_free_trader_no">{{ __('content.no') }}</label>
                                            </div>

                                            @error ('first_free_trader')
                                                <span class="help-block">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row @error('zero_risk_free_cutoff_date') has-error @enderror" id="zero_risk_free_cutoff_date_div" style="display:none">
                                        <label class="col-md-3 label-control" for="zero_risk_free_cutoff_date">
                                            {{ __('content.zero_risk_free_cutoff_date') }}
                                            <i class="la la-question-circle text-info"
                                               data-title="tooltip"
                                               data-placement="top"
                                               data-original-title="{{ __('content.zero_risk_free_cutoff_date_note') }}"></i>
                                        </label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }}
                                                   type="date"
                                                   id="zero_risk_free_cutoff_date"
                                                   name="zero_risk_free_cutoff_date"
                                                   value="{{ old('zero_risk_free_cutoff_date' , $mtGroup->zero_risk_free_cutoff_date) }}"
                                                   class="form-control">

                                            @error('zero_risk_free_cutoff_date')
                                            <span class="help-block">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                @endcan

                                <div class="form-group row {{ $errors->has('allow_swap_free_request') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{ __('content.allow_swap_free_request') }}</label>
                                    <div class="col-md-9">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}
                                                   @if (old('allow_swap_free_request') == '1') checked
                                                   @elseif ($mtGroup->allow_swap_free_request == '1') checked
                                                   @endif
                                                   value="1" type="radio" class="custom-control-input" id="allow_swap_free_request_yes" name="allow_swap_free_request">
                                            <label class="custom-control-label" for="allow_swap_free_request_yes">{{ __('content.yes') }}</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}
                                                   @if (old('allow_swap_free_request') == '0') checked
                                                   @elseif ($mtGroup->allow_swap_free_request == '0') checked
                                                   @endif
                                                   value="0" type="radio" class="custom-control-input" id="allow_swap_free_request_no" name="allow_swap_free_request">
                                            <label class="custom-control-label" for="allow_swap_free_request_no">{{ __('content.no') }}</label>
                                        </div>
                                        @error('allow_swap_free_request')
                                            <span class="help-block">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="demo-group-container" style="display:none">
                                <div class="form-group row pt-1">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">{{ __('content.demo_group_addons') }}</span>
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('balances') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="balances">
                                        {{__('content.balances')}}
                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" data-original-title="{{ __('content.balances_list_note') }}"></i>
                                    </label>
                                    <div class="col-md-9">
                                        <select {{ $readonly ?? '' }} name="balances[]" class="form-control selectpicker" multiple
                                                data-live-search="true" data-live-search-placeholder="{{__('content.balances')}}" title="{{__('content.balances')}}">
                                            @foreach ($balances as $b)
                                                <option value="{{ $b }}"
                                                        @if (old('balances') && in_array($b, old('balances')))
                                                            selected
                                                        @elseif (is_array($mtGroup->balances) && in_array($b, $mtGroup->balances))
                                                            selected
                                                    @endif
                                                >{{ $b }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('balances'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('balances') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('default_balance') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="default_balance">
                                        {{__('content.default_balance')}}
                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                           data-original-title="{{ __('content.default_balance_note') }}"></i>
                                    </label>
                                    <div class="col-md-9">
                                        <select {{ $readonly ?? '' }} id="default_balance" name="default_balance"
                                                class="form-control selectpicker"
                                                data-live-search="true"
                                                data-live-search-placeholder="{{__('content.default_balance')}}"
                                                title="{{__('content.default_balance')}}">

                                            @foreach ($balances as $b)
                                                <option value="{{ $b }}"
                                                        @if (old('default_balance') && old('default_balance') == $b)
                                                            selected
                                                        @elseif ($mtGroup->default_balance == $b)
                                                            selected
                                                    @endif>
                                                    {{ $b }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('default_balance'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('default_balance') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="real-group-container" style="display:none">
                                <div class="form-group row pt-1">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">{{ __('content.email_notifications') }}</span>
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('notify_margin_call') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{ __('content.user_margin_call') }}</label>
                                    <div class="col-md-9">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}
                                            @if (old('notify_margin_call') == '1')
                                                checked
                                            @elseif (!old('notify_margin_call') && $mtGroup->notify_margin_call == '1')
                                                checked
                                            @endif
                                            value="1" type="radio" class="custom-control-input" id="notify_margin_call_yes" name="notify_margin_call">
                                        <label class="custom-control-label" for="notify_margin_call_yes">{{ __('content.yes') }}</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}
                                            @if (old('notify_margin_call') == '0')
                                                checked
                                            @elseif (!old('notify_margin_call') && $mtGroup->notify_margin_call == '0')
                                                checked
                                            @endif
                                            value="0" type="radio" class="custom-control-input" id="notify_margin_call_no" name="notify_margin_call">
                                            <label class="custom-control-label" for="notify_margin_call_no">{{ __('content.no') }}</label>
                                        </div>
                                        @if ($errors->has('notify_margin_call'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('notify_margin_call') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('margin_level_type') ? ' has-error' : '' }}" id="margin-level-type-div" style="display:none">
                                    <label class="col-md-3 label-control">{{ __('content.margin_level_type') }}</label>
                                    <div class="col-md-9">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}
                                                @if (old('margin_level_type') == 'percentage')
                                                    checked
                                                @elseif (!old('margin_level_type') && $mtGroup->margin_level_type == 'percentage')
                                                    checked
                                                @endif
                                                value="percentage" type="radio" class="custom-control-input" id="type_margin_call_percentage" name="margin_level_type">
                                            <label class="custom-control-label" for="type_margin_call_percentage">{{ __('content.percentage') }}</label>
                                        </div>

                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}
                                                @if (old('margin_level_type') == 'fixed')
                                                    checked
                                                @elseif (!old('margin_level_type') && $mtGroup->margin_level_type == 'fixed')
                                                    checked
                                                @endif
                                                value="fixed" type="radio" class="custom-control-input" id="type_margin_call_fixed" name="margin_level_type">
                                            <label class="custom-control-label" for="type_margin_call_fixed">{{ __('content.fixed') }}</label>
                                        </div>
                                        @if ($errors->has('margin_level_type'))
                                            <span class="help-block">
                                         <strong>{{ $errors->first('margin_level_type') }}</strong>
                                 </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row  {{ $errors->has('margin_level') ? ' has-error' : '' }}" id="margin-level-div" style="display:none">
                                    <label class="col-md-3 label-control">{{ __('content.stop_out_level') }}</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <input {{ $readonly ?? '' }} type="number" id="margin_level" name="margin_level"
                                                   value="{{  $mtGroup->margin_level_type == 'percentage' ? $mtGroup->margin_level: ((old('margin_level'))) }}"
                                                   class="form-control" min="0" max="100">
                                            <div class="input-group-append">
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </div>
                                        @if ($errors->has('margin_level'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('margin_level') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row  {{ $errors->has('margin_level_fixed') ? ' has-error' : '' }}" id="margin-fixed-div" style="display:none">
                                    <label class="col-md-3 label-control">{{ __('content.stop_out_level') }}</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <input {{ $readonly ?? '' }} type="number" id="margin_level_fixed" name="margin_level_fixed" class="form-control"
                                                   value="{{ $mtGroup->margin_level_type == 'fixed' ? $mtGroup->margin_level: ((old('margin_level_fixed'))) }}">
                                            <div class="input-group-append">
                                                <span class="input-group-text">$</span>
                                            </div>
                                        </div>
                                        @if ($errors->has('margin_level_fixed'))
                                            <span class="help-block">
                                        <strong>{{ $errors->first('margin_level_fixed') }}</strong>
                                    </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('notify_big_deposit') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{ __('content.risk_10k_deposit') }}</label>
                                    <div class="col-md-9">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }} @if (old('notify_big_deposit') == '1') checked @elseif ($mtGroup->notify_big_deposit == '1') checked @endif value="1" type="radio" class="custom-control-input" id="notify_big_deposit_yes" name="notify_big_deposit">
                                        <label class="custom-control-label" for="notify_big_deposit_yes">{{ __('content.yes') }}</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }} @if (old('notify_big_deposit') == '0') checked @elseif ($mtGroup->notify_big_deposit == '0') checked @endif value="0" type="radio" class="custom-control-input" id="notify_big_deposit_no" name="notify_big_deposit">
                                            <label class="custom-control-label" for="notify_big_deposit_no">{{ __('content.no') }}</label>
                                        </div>
                                        @if ($errors->has('notify_big_deposit'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('notify_big_deposit') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('disable_inactive') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">
                                        {{ __('content.disable_inactive_365') }}
                                        <i class="la la-question-circle text-info" data-title="tooltip"
                                        data-placement="top" title="{{ __('content.disable_inactive_365_tooltip') }}"></i>
                                    </label>
                                    <div class="col-md-9">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}
                                                @if (old('disable_inactive') == '1') checked
                                                @elseif ($mtGroup->disable_inactive == '1') checked
                                                @endif
                                                value="1" type="radio" class="custom-control-input" id="disable_inactive_yes" name="disable_inactive">
                                            <label class="custom-control-label" for="disable_inactive_yes">{{ __('content.yes') }}</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}
                                                @if (old('disable_inactive') == '0') checked
                                                @elseif ($mtGroup->disable_inactive == '0') checked
                                                @endif
                                                value="0" type="radio" class="custom-control-input" id="disable_inactive_no" name="disable_inactive">
                                            <label class="custom-control-label" for="disable_inactive_no">{{ __('content.no') }}</label>
                                        </div>
                                        @error('disable_inactive')
                                            <span class="help-block">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row pt-1">
                                <div class="offset-md-3 col-md-9">
                                    <span class="font-weight-bold text-uppercase">{{ __('content.extras') }}</span>
                                </div>
                            </div>

                            <div class="real-group-container" style="display:none">
                                <div class="form-group row {{ $errors->has('covering_login') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="leverage">
                                        {{__('content.covering_login')}}
                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" data-original-title="{{ __('content.covering_login_note') }}"></i>
                                    </label>

                                    <div class="col-md-9">
                                        <input {{ $readonly ?? '' }} type="text" id="covering_login" name="covering_login" value="{{ (old('covering_login')) ?: $mtGroup->covering_login }}" class="form-control">
                                        @if ($errors->has('covering_login'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('covering_login') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('group_tag_ids') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">
                                    {{__('content.group_tags')}}
                                </label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="group_tag_ids[]" name="group_tag_ids[]" value="{{ old('group_tag_ids[]')}}" multiple class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.group_tags') }}" title="{{ __('content.group_tags') }}">
                                        <option value="">{{ __('content.group_tags') }}</option>
                                        @foreach($tags as $tag)
                                            <option @if(old('group_tag_ids[]') == $tag->id || empty(old('group_tag_ids[]')) && in_array($tag->id, $group_tags)) selected @endif value="{{$tag->id}}">{{$tag->name}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('group_tag_ids'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('group_tag_ids') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('sync_accounts') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.sync_accounts') }}</label>
                                <div class="col-md-9">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }}  @if (old('sync_accounts') == '1') checked @elseif ($mtGroup->sync_accounts == '1') checked @endif
                                        value="1" type="radio" class="custom-control-input" id="sync_accounts_yes" name="sync_accounts">
                                        <label class="custom-control-label" for="sync_accounts_yes">{{ __('content.yes') }}</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }}  @if (old('sync_accounts') == '0') checked @elseif ($mtGroup->sync_accounts == '0') checked @endif
                                        value="0" type="radio" class="custom-control-input" id="sync_accounts_no" name="sync_accounts">
                                        <label class="custom-control-label" for="sync_accounts_no">{{ __('content.no') }}</label>
                                    </div>
                                    @if ($errors->has('sync_accounts'))
                                        <span class="help-block">
                                                <strong>{{ $errors->first('sync_accounts') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('limit_account_count') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">
                                    {{ __('content.limit_mt_opening_acount') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip"
                                    data-placement="top" title="{{ __('content.has_more_5_trading_note') }}"></i>
                                </label>
                                <div class="col-md-9">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }}
                                               @if (old('limit_account_count') == '0') checked
                                               @elseif ($mtGroup->limit_account_count == '0') checked
                                               @endif
                                               value="0" type="radio" class="custom-control-input" id="restrict_clients_default" name="limit_account_count">
                                        <label class="custom-control-label" for="restrict_clients_default">{{ __('content.default') }}</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }}
                                               @if (old('limit_account_count') == '1') checked
                                               @elseif ($mtGroup->limit_account_count == '1') checked
                                               @endif
                                               value="1" type="radio" class="custom-control-input" id="restrict_clients_limit" name="limit_account_count">
                                        <label class="custom-control-label" for="restrict_clients_limit">{{ __('content.only_one') }}</label>
                                    </div>
                                    @error('limit_account_count')
                                        <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="real-group-container" style="display:none">
                                <div class="form-group row {{ $errors->has('report_to_traction') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{ __('content.report_to_traction') }}</label>
                                    <div class="col-md-9">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}
                                                @if (old('report_to_traction') == '1') checked
                                                @elseif ($mtGroup->report_to_traction == '1') checked
                                                @endif
                                                value="1" type="radio" class="custom-control-input" id="report_to_traction_yes" name="report_to_traction">
                                            <label class="custom-control-label" for="report_to_traction_yes">{{ __('content.yes') }}</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}
                                                @if (old('report_to_traction') == '0') checked
                                                @elseif ($mtGroup->report_to_traction == '0') checked
                                                @endif
                                                value="0" type="radio" class="custom-control-input" id="report_to_traction_no" name="report_to_traction">
                                            <label class="custom-control-label" for="report_to_traction_no">{{ __('content.no') }}</label>
                                        </div>
                                        @error('report_to_traction')
                                            <span class="help-block">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                             </div>

                             <div class="form-group row {{ $errors->has('default_on_register') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">
                                    {{ __('content.default_on_register') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip"
                                    data-placement="top" title="{{ __('content.default_on_register_tooltip') }}"></i>
                                </label>
                                <div class="col-md-9">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }}  @if (old('default_on_register') == '1') checked @elseif ($mtGroup->default_on_register == '1') checked @endif value="1" type="radio" class="custom-control-input" id="default_on_register_yes" name="default_on_register">
                                        <label class="custom-control-label" for="default_on_register_yes">{{ __('content.yes') }}</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }}  @if (old('default_on_register') == '0') checked @elseif ($mtGroup->default_on_register == '0') checked @endif value="0" type="radio" class="custom-control-input" id="default_on_register_no" name="default_on_register">
                                        <label class="custom-control-label" for="default_on_register_no">{{ __('content.no') }}</label>
                                    </div>
                                    @if ($errors->has('default_on_register'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('default_on_register') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('classification') ? ' has-error' : '' }}" id="classification">
                                <label class="col-md-3 label-control" for="classification">
                                    {{__('content.classification')}}
                                </label>
                                <div class="col-md-9">
                                    <select id="classification" name="classification" value="{{ old('classification')}}" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.classification') }}" title="{{ __('content.classification') }}">
                                        <option value="">{{ __('content.classification') }}</option>
                                        @foreach($classifications as $classification)
                                            <option value="{{$classification}}"
                                                    @if($mtGroup->classification==$classification) selected @endif {{$classification}}>
                                                {{ $classification }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('classification'))
                                        <span class="help-block">
                                    <strong>{{ $errors->first('classification') }}</strong>
                                </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('enabled_for') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">
                                    {{ __('content.enabled_for') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip"
                                    data-placement="top" title="{{ __('content.enabled_for_tooltip') }}"></i>
                                </label>
                                <div class="col-md-9">
                                    @foreach ($enabled_for_statues as $id => $name)
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}
                                                @if (old('enabled_for') && old('enabled_for') == $id)
                                                    checked
                                                @elseif ($mtGroup->enabled_for == $id)
                                                    checked
                                                @endif
                                                value="{{ $id }}" type="radio" class="custom-control-input" id="enabled_for_{{ $id }}" name="enabled_for">
                                            <label class="custom-control-label" for="enabled_for_{{ $id }}">{{ __('content.' . $name) }}</label>
                                        </div>
                                    @endforeach
                                    @error('enabled_for')
                                        <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">
                                    {{ __('content.status') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip"
                                    data-placement="top" title="{{ __('content.mt_group_status_note') }}"></i>
                                </label>
                                <div class="col-md-9">
                                    @foreach ($statuses as $status_id => $status_name)
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}
                                                @if (old('status') && old('status') == $status_id)
                                                    checked
                                                @elseif ($mtGroup->status->value == $status_id)
                                                    checked
                                                @endif
                                                value="{{ $status_id }}" type="radio" class="custom-control-input" id="status_{{ $status_id }}" name="status">
                                            <label class="custom-control-label" for="status_{{ $status_id }}">{{ $status_name }}</label>
                                        </div>
                                    @endforeach
                                    @error('status')
                                        <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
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

        <div class="{{ $class2 ?? null}} col-12">
            @include('templates.crm.partials.activity-logs')

            @include('templates.crm.partials.comments')
        </div>
    </div>

@endsection
