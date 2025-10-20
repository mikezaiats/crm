@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_company_holder') }} @else {{__('content.edit_company_holder') }}  @endisset</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('company-holders.update', $companyHolder->id) }}" method="POST">
                                <div class="form-body">
                                    {{ csrf_field() }}
                                    {{ method_field('PUT') }}
                                    <input type="hidden" name="referrer" value="{{ ($referrer ?? '') }}"/>

                                    <div class="form-group row {{ $errors->has('company_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="company_id">{{ __('content.company') }}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} id="company_id" name="company_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.company') }}" title="{{ __('content.company') }}">
                                                <option value=''>{{ __('content.company') }}</option>
                                                @foreach($companies as $company)
                                                    <option value="{{$company->id}}"
                                                    @if(empty(old('company_id')) && $company->id == $companyHolder->company_id) selected @endif
                                                    >{{$company->company_name}}</option>
                                                @endforeach?>
                                            </select>
                                            @if ($errors->has('company_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('company_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{(old('name')??$companyHolder->name)}}" class="form-control"/>
                                            @if ($errors->has('name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="name">{{ __('content.email') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="email" name="email" value="{{ (old('email')) ?: $companyHolder->email }}" class="form-control">
                                            @if ($errors->has('email'))
                                                <span class="help-block">
                                                    {{ $errors->first('email') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('post_code') || $errors->has('phone_number') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="phone_number">{{ __('content.phone_number') }}</label>
                                        @if ($companyHolder->phone)
                                            @php
                                                $phone = explode("-", $companyHolder->phone);
                                                $post_code = ($phone[0] ?? '');
                                                $phon_number = ($phone[1] ?? '');
                                            @endphp
                                        @endif

                                        <div class="col-md-3 col-6">
                                            <input {{ $readonly ?? '' }} type="text" value="{{ ($post_code ?? '') }}" class="form-control" name="post_code">
                                            @if ($errors->has('post_code'))
                                                <span class="help-block">
                                                    {{ $errors->first('post_code') }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="col-md-6 col-6">
                                            <input {{ $readonly ?? '' }} type="text" value="{{ ($phon_number ?? '') }}" class="form-control" name="phone_number">
                                            @if ($errors->has('phone_number'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('phone_number') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('gender') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="gender">{{ __('content.gender') }}</label>
                                        <div class="col-md-9">
                                            @foreach($genders as $gender)
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input {{ $readonly ?? '' }} id="{{$gender->name}}" class="custom-control-input" type="radio" name="gender" value="{{$gender->id}}"
                                                           @if (old('gender') && old('gender') == $gender->id)
                                                           checked
                                                           @elseif ($companyHolder->gender_id == $gender->id)
                                                           checked
                                                        @endif
                                                    />
                                                    <label class="custom-control-label" for="{{$gender->name}}"> {{ $gender->name }}</label>
                                                </div>
                                            @endforeach
                                            @if ($errors->has('gender'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('gender') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('birthdate') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="name">{{ __('content.birthdate') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="date" id="birthdate" name="birthdate" value="{{ (old('birthdate')) ?: $companyHolder->birthdate }}" class="form-control">
                                            @if ($errors->has('birthdate'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('birthdate') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="country_id">{{ __('content.country') }}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} id="country_id" name="country_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}" title="{{ __('content.country') }}">
                                                <option value="">{{ __('content.country') }}</option>
                                                @foreach($countries as $coun)
                                                    <option value="{{$coun->id}}" @if(old('country_id')== $coun->id || empty(old('country_id')) && $companyHolder->country_id == $coun->id) selected @endif>{{$coun->name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('country_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('country_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('citizenship_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="name">{{ __('content.citizenship_id') }}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} id="citizenship_id" name="citizenship_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.citizenship_id') }}" title="{{ __('content.citizenship_id') }}">
                                                <option value="">{{ __('content.citizenship_id') }}</option>
                                                @foreach($countries as $coun)
                                                    <option value="{{$coun->id}}" @if(old('citizenship_id') == $coun->id || empty(old('citizenship_id')) && $companyHolder->citizenship_id == $coun->id) selected @endif>{{$coun->name}}</option>
                                                @endforeach?>
                                            </select>
                                            @if ($errors->has('citizenship_id'))
                                                <span class="help-block">
                                                    <strong>{!! $errors->first('citizenship_id') !!}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('address') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="address">{{ __('content.address') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="address" name="address" value="{{ (old('address')) ?: $companyHolder->address }}" class="form-control">
                                            @if ($errors->has('address'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('address') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('percentage_shareholding') ? ' has-error' : '' }}">
                                        <label for="percentage_shareholding"
                                            class="col-md-3 label-control">{{ __('content.percentage_shareholding') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" name="percentage_shareholding" class="form-control"
                                                placeholder="{{ __('content.percentage_shareholding') }} "
                                                value="{{ old('percentage_shareholding') ?? $companyHolder->percentage_shareholding }}" />
                                            @if ($errors->has('percentage_shareholding'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('percentage_shareholding') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('user_documents.id_card_1') ? ' has-error' : '' }}">
                                        <label for="user_documents[id_card_1]"
                                            class="col-md-3 label-control">{{ __('content.id_card_1') }}</label>
                                        <div class="input-group col-9">
                                            <div class="custom-file">
                                                <input type="file" id="user_documents[id_card_1]" name="user_documents[id_card_1]"
                                                    value="{{ old('user_documents.id_card_1') }}" class="custom-file-input">
                                                <label class="custom-file-label"
                                                    for="user_documents[id_card_1]">{{ __('content.choose_file') }}</label>
                                            </div>
                                            @if ($user_documents && array_key_exists('id_card_1', $user_documents))
                                                @php
                                                    $path = $user_documents['id_card_1'];
                                                    $path_extention = substr($path, -3);
                                                    $path_src = asset('/storage/user-documents/' . $path)
                                                @endphp
                                                <div class="input-group-append">
                                                    @if (strtolower($path_extention) == 'pdf')
                                                        <button type="button" class='btn btn-outline-secondary pdf-viewer-modal'
                                                            href='#pdf-viewer-modal' data-toggle='modal'
                                                            data-asset-url="{{ $path_src }}">
                                                            <i class="las la-cloud-download-alt"></i>
                                                        </button>
                                                    @else
                                                        <button type="button" class='btn btn-outline-secondary img-viewer-modal'
                                                            href='#img-viewer-modal' data-toggle='modal'
                                                            data-asset-url="{{ $path_src }}">
                                                            <i class="las la-cloud-download-alt"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            @endif
                                            @if ($errors->has('user_documents.id_card_1'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('user_documents.id_card_1') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('user_documents.id_card_2') ? ' has-error' : '' }}">
                                        <label for="user_documents[id_card_2]"
                                            class="col-md-3 label-control">{{ __('content.id_card_2') }}</label>
                                        <div class="input-group col-9">
                                            <div class="custom-file">
                                                <input type="file" id="user_documents[id_card_2]" name="user_documents[id_card_2]"
                                                    value="{{ old('user_documents.id_card_2') }}" class="custom-file-input">
                                                <label class="custom-file-label"
                                                    for="user_documents[id_card_2]">{{ __('content.choose_file') }}</label>
                                            </div>
                                            @if ($user_documents && array_key_exists('id_card_2', $user_documents))
                                                @php
                                                    $path = $user_documents['id_card_2'];
                                                    $path_extention = substr($path, -3);
                                                    $path_src = asset('/storage/user-documents/' . $path)
                                                @endphp
                                                <div class="input-group-append">
                                                    @if (strtolower($path_extention) == 'pdf')
                                                        <button type="button" class='btn btn-outline-secondary pdf-viewer-modal'
                                                            href='#pdf-viewer-modal' data-toggle='modal'
                                                            data-asset-url="{{ $path_src }}">
                                                            <i class="las la-cloud-download-alt"></i>
                                                        </button>
                                                    @else
                                                        <button type="button" class='btn btn-outline-secondary img-viewer-modal'
                                                            href='#img-viewer-modal' data-toggle='modal'
                                                            data-asset-url="{{ $path_src }}">
                                                            <i class="las la-cloud-download-alt"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            @endif
                                            @if ($errors->has('user_documents.id_card_2'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('user_documents.id_card_2') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('user_documents.utility_bill') ? ' has-error' : '' }}">
                                        <label for="user_documents[utility_bill]"
                                            class="col-md-3 label-control">{{ __('content.proof_of_residence') }}</label>
                                        <div class="input-group col-9">
                                            <div class="custom-file">
                                                <input type="file" id="user_documents[utility_bill]" name="user_documents[utility_bill]"
                                                    value="{{ old('user_documents.utility_bill') }}" class="custom-file-input">
                                                <label class="custom-file-label"
                                                    for="user_documents[utility_bill]">{{ __('content.choose_file') }}</label>
                                            </div>
                                            @if ($user_documents && array_key_exists('utility_bill', $user_documents))
                                                @php
                                                    $path = $user_documents['utility_bill'];
                                                    $path_extention = substr($path, -3);
                                                    $path_src = asset('/storage/user-documents/' . $path)
                                                @endphp
                                                <div class="input-group-append">
                                                    @if (strtolower($path_extention) == 'pdf')
                                                        <button type="button" class='btn btn-outline-secondary pdf-viewer-modal'
                                                            href='#pdf-viewer-modal' data-toggle='modal'
                                                            data-asset-url="{{ $path_src }}">
                                                            <i class="las la-cloud-download-alt"></i>
                                                        </button>
                                                    @else
                                                        <button type="button" class='btn btn-outline-secondary img-viewer-modal'
                                                            href='#img-viewer-modal' data-toggle='modal'
                                                            data-asset-url="{{ $path_src }}">
                                                            <i class="las la-cloud-download-alt"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            @endif
                                            @if ($errors->has('user_documents.utility_bill'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('user_documents.utility_bill') }}</strong>
                                                </span>
                                            @endif
                                        </div>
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
