@extends('templates.crm.layout')
@section('content')

    <div class="row">
        <div class="col-xl-9 col-lg-8 col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4 class="card-title">{{__('content.scalping_details')}}</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">

                        <form class="form-horizontal"
                              id="manage-order"
                              action="{{ route('scalping-reports.store-comment', [
                                    'id' => $mtscalping['deal']['scalping_data']['ticket'],
                                    'login' => $mtscalping['deal']['scalping_data']['login']
                            ])}}"
                              method="post"
                              enctype="multipart/form-data">
                            {{ csrf_field() }}

                            @php
                            $resolved_status = 0;
                            if ($comments){
                                $resolved_status = $comments?->latest('id')?->first()?->resolved;
                            }

                            @endphp

                            <div class="form-group row">
                                <label class="label-control col-md-3">{{__('content.regulation_entity')}}</label>
                                <div class="col-md-9">
                                    <input class="form-control" value="{{ $agent_account->application->getRegulatedEntity() }}" disabled>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="offset-md-3 col-md-9">
                                    <span class="font-weight-bold text-uppercase">
                                        {{__('content.holder_details')}}
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                                <div class="col-md-9">
                                    <input disabled type="text" name="name" class="form-control" placeholder="{{ __('content.name') }}"
                                         value="{{ (old('name')) ?: $agent_account->application->mainUser?->full_name }}"/>
                                </div>
                            </div>

                            @if(!empty($agent_account->application->mainUser->email))
                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="email" class="form-control"
                                               placeholder="{{ __('content.email_address') }}"
                                               value="{{ (old('email')) ?: $agent_account->application->mainUser->email }}"/>
                                    </div>
                                </div>
                            @endif

                            @if(!empty($agent_account->application->mainUser->country))
                                <div class="form-group row">
                                    <label for="country_id"
                                           class="col-md-3 label-control">{{ __('content.country') }}</label>
                                    <div class="col-md-9">
                                        <input name="country_id" disabled type="text"
                                               value="{{ $agent_account->application->mainUser->country->name }}"
                                               class="form-control"/>
                                    </div>
                                </div>
                            @endif

                            @if(!empty($agent_account->application->mainUser->city))
                                <div class="form-group row">
                                    <label class="col-md-3 label-control">{{ __('content.city') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text"
                                               value="{{ $agent_account->application->mainUser->city }}"
                                               class="form-control"/>
                                    </div>
                                </div>
                            @endif

                            <div class="form-group row">
                                <div class="offset-md-3 col-md-9">
                                    <span class="font-weight-bold text-uppercase">
                                        {{__('content.scalping_report')}}
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 label-control">{{ __('content.mt_login') }}</label>
                                <div class="col-md-9">
                                    <input disabled type="text" name="LOGIN"
                                           value="{{ $mtscalping['deal']['scalping_data']['login'] }}"
                                           class="form-control"/>
                                </div>
                            </div>


                            <div class="form-group row">
                                <label class="col-md-3 label-control">{{ __('content.platform') }}</label>
                                <div class="col-md-9">
                                    <input disabled name="PLATFORM" type="text" value="{{ $mtscalping['platform'] }}"
                                           class="form-control"/>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 label-control">{{ __('content.ticket') }}</label>
                                <div class="col-md-9">
                                    <input disabled type="text" name="TICKET"
                                           value="{{ $mtscalping['deal']['scalping_data']['ticket'] }}"
                                           class="form-control"/>
                                </div>
                            </div>

                            @if($mtscalping['platform'] != 'mt4')
                                <div class="form-group row">
                                    <label
                                        class="col-md-3 label-control">{{ __('content.position_id') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="POSITION_ID"
                                               value="{{ $mtscalping['deal']['scalping_data']['position_id'] }}"
                                               class="form-control"/>
                                    </div>
                                </div>
                            @endif

                            <div class="form-group row">
                                <label class="col-md-3 label-control">{{ __('content.symbol') }}</label>
                                <div class="col-md-9">
                                    <input disabled type="text" name="SYMBOL"
                                           value="{{ $mtscalping['deal']['scalping_data']['symbol'] }}"
                                           class="form-control"/>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 label-control">{{ __('content.open_time') }}</label>
                                <div class="col-md-9">
                                    <input disabled type="text"
                                           value="{{ $mtscalping['deal']['scalping_data']['open_time'] }}"
                                           class="form-control"/>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 label-control">{{ __('content.open_price') }}</label>
                                <div class="col-md-9">
                                    <input disabled type="text"
                                           value="{{ $mtscalping['deal']['scalping_data']['open_price'] }}"
                                           class="form-control"/>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label
                                    class="col-md-3 label-control">{{ __('content.close_time') }}</label>
                                <div class="col-md-9">
                                    <input disabled type="text"
                                           value="{{ $mtscalping['deal']['scalping_data']['close_time'] }}"
                                           class="form-control"/>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 label-control">{{ __('content.close_price') }}</label>
                                <div class="col-md-9">
                                    <input disabled type="text"
                                           value="{{ $mtscalping['deal']['scalping_data']['close_price'] }}"
                                           class="form-control"/>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 label-control">{{ __('content.volume') }}</label>
                                <div class="col-md-9">
                                    <input disabled type="text" name="VOLUME" value="{{ $mtscalping['volume'] }}"
                                           class="form-control"/>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 label-control">{{ __('content.profit') }}</label>
                                <div class="col-md-9">
                                    <input disabled type="text" name="PROFIT"
                                           value="{{ $mtscalping['deal']['scalping_data']['profit'] }}"
                                           class="form-control"/>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 label-control">{{ __('content.period') }}</label>
                                <div class="col-md-9">
                                    <input disabled type="text" value="{{ $mtscalping['period'] }}"
                                           class="form-control"/>
                                </div>
                            </div>

                            @if($MtActionsCount > 0)
                                <div class="form-group row mb-0">
                                    <div class="offset-md-3 col-md-9">
                                        <div class="alert alert-info mb-0" role="alert">
                                            <p class="mb-0">{{__('content.scalping_user_email')}}</p>
                                        </div>
                                    </div>
                                </div>
                            @else

                            @can('store-comment-scalping_report')
                                <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }} key">
                                    <label class="label-control col-md-3" for="key">{{__('content.email_tags')}}
                                        <i class="la la-question-circle text-info" data-title="tooltip"
                                            data-placement="top"
                                            title="{{ __('content.email_key_tip') }}"></i>
                                    </label>
                                    <div class="col-md-9">
                                        <select name="key" id="email_tag" class="form-control selectpicker" @if ($resolved_status) disabled @endif
                                                data-live-search="true" data-live-search-placeholder="{{__('content.email_tags')}}"
                                                title="{{__('content.email_tags')}}">
                                            <option value=''>{{ __('content.email_tags') }}</option>
                                            @foreach($email_keys as $eKeyId => $eKeyName)
                                                <option value="{{$eKeyId}}"
                                                        @if(old('key') == $eKeyId)
                                                            selected
                                                    @endif>{{$eKeyName}}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('key'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('key') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div
                                    class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }} comment"
                                    style="display:none;">
                                    <label class="label-control col-md-3" for="comment">{{ __('content.comment') }}
                                        <i class="la la-question-circle text-info" data-title="tooltip"
                                            data-placement="top"
                                            title="{{ __('content.this_comment_will_be_saved_in_the_archive') }}"></i>
                                    </label>
                                    <div class="col-md-9">
                                    <textarea {{ $readonly  ?? '' }}  rows="5" id="comment" name="comment"
                                                class="form-control wysiwyg-no-tool"
                                                placeholder="{{ __('content.type_your_comment') }}">{{ old('comment') ?? $agent_account->comment }}</textarea>
                                        @if ($errors->has('comment'))
                                            <span class="help-block">
                                            <strong>{{ $errors->first('comment') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <div class="form-group row">
                                        <div class="offset-md-3 col-md-9">
{{--                                            @if (!$resolved_status)--}}
{{--                                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>--}}
{{--                                            @endif--}}

{{--                                            @if(count($comments->latest('id')->get()) >= 0 && !$resolved_status)--}}
{{--                                                <a class="confirmation_dialog btn btn-md btn-success text-white"--}}
{{--                                                    data-url="{{ route('scalping-reports.store-resolved', [--}}
{{--                                                        'id' => $mtscalping['deal']['scalping_data']['ticket'],--}}
{{--                                                        'login' => $mtscalping['deal']['scalping_data']['login'] ])}}"--}}
{{--                                                        data-method="POST">--}}
{{--                                                    {{ __('content.resolved') }}--}}
{{--                                                </a>--}}
{{--                                            @endif--}}
                                        </div>
                                    </div>
                                </div>
                            @endcan
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-12">
            <div class="card statistics-card">
                <div class="card-content">
                    <div class="card-body pb-1">
                        <h4 class="mb-2"><b>{{__('content.quick_actions')}}</b></h4>
                        <div>
                            <ul class="list-inline mb-0">
                                @can('view-manage_application')
                                    <li class="action-icon-3 bg-info rounded text-center">
                                        <a target="_blank"
                                           href="{{ route('manage-applications.show', $agent_account->application_id) }}"
                                           class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                           title="{{ __('content.user_profile') }}">
                                            <i class="las la-user-alt la-2x align-self-center w-100 text-white"></i>
                                        </a>
                                    </li>
                                    <li class="action-icon-3 bg-success rounded text-center">
                                        <a target="_blank"
                                           href="{{ route('manage-applications.show', [$agent_account->application_id, 'trading-accounts']) }}"
                                           class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                           title="{{ __('content.metatrader_accounts') }}">
                                            <span class="las la-desktop la-2x  align-self-center w-100 text-white"></span>
                                        </a>
                                    </li>
                                    <li class="action-icon-3 bg-secondary rounded text-center">
                                        <a target="_blank"
                                           href="{{ route('manage-applications.show', [$agent_account->application_id, 'financial']) }}"
                                           class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                           title="{{ __('content.financial_information') }}">
                                            <span
                                                class="las la-comment-dollar la-2x align-self-center w-100 text-white"></span>
                                        </a>
                                    </li>
                                    <li class="action-icon-3 bg-dark rounded text-center">
                                        <a target="_blank"
                                           href="{{ route('wallet-summary', $agent_account->application_id) }}"
                                           class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                           title="{{ __('content.transactions_summary') }}">
                                            <i class="las la-file-invoice-dollar la-2x align-self-center w-100 text-white"></i>
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            @include('templates.crm.partials.comments')

        </div>
    </div>

@endsection
