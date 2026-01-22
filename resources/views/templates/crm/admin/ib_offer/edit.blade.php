@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.ib_offers_details') }} @else {{__('content.update_ib_offers') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('ib-offers.update', $ibOffer->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input type="hidden" name="referrer" value="{{ ($referrer ?? '') }}"/>

                        <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="application_id">{{__('content.user_name')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="application_id" name="application_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.user_name')}}" title="{{__('content.user_name')}}">
                                    <option value="">{{ __('content.user_name') }}</option>
                                    @foreach($applications as $app)
                                        <option value="{{$app->id}}" @if(old('application_id')==$app->id || empty(old('application_id')) && $ibOffer->application_id == $app->id) selected @endif>
                                            @foreach($app->user as $user)
                                                {{ $loop->first ? '' : ', ' }}
                                                {{ $user->first_name }} {{ $user->last_name ?? '' }}
                                            @endforeach
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('application_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('application_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('mt_account_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="mt_account_id">{{__('content.mt_login')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="mt_account_id" name="mt_account_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.mt_login')}}" title="{{__('content.mt_login')}}">
                                    <option value="">{{ __('content.mt_login') }}</option>
                                    @foreach($mt_accounts as $mt_account_id)
                                    <option value="{{$mt_account_id->id}}" @if(old('mt_account_id')==$mt_account_id->id ||
                                        empty(old('mt_account_id')) && $ibOffer->mt_account_id ==
                                        $mt_account_id->id)selected
                                        @endif>{{$mt_account_id->login}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('mt_account_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('mt_account_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('offer_document') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="offer_document">{{__('content.offer_document')}}</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input {{ $readonly ?? '' }} type="file" id="offer_document" name="offer_document" value="{{ old('offer_document')}}" class="custom-file-input">
                                    <label class="custom-file-label" for="offer_document">{{ __('content.choose_file') }}</label>
                                </div>
                                @if ($errors->has('offer_document'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('offer_document') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if(!empty($ibOffer->offer_document))
                            <div class="form-group row {{ $errors->has('offer_document') ? ' has-error' : '' }}">
                                <div class="col-md-3 col-sm-3 col-xs-12"></div>
                                <div class="col-md-3">
                                    @php
                                        $path = $ibOffer->offer_document;
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/ib-offers/'. $path);
                                    @endphp
                                    @if ($path_extention == "pdf" || $path_extention == "PDF")
                                        <a class='pdf-viewer-modal thumbnail mb-lg-0 mb-1' href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                            <span class="bg-image" style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                        </a>
                                    @else
                                        <a class='img-viewer-modal thumbnail mb-1' href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                            <span  class="bg-image"style="background-image:url({{ $path_src }})"></span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="form-group row {{ $errors->has('accounts_limit') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{__('content.accounts_limit')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="accounts_limit" name="accounts_limit" value="{{ old('accounts_limit') ?? $ibOffer->accounts_limit }}" class="form-control">

                                @if ($errors->has('accounts_limit'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('accounts_limit') }}</strong>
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
