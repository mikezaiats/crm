@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly)
                    {{__('content.show_account_form')}}
                @else
                    {{__('content.edit_account_form')}}
                @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$accountForms"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="edit-account-form" class="form-horizontal"
                      action="{{ route('account-forms.update', $accountForms->id) }}" method="POST"
                      enctype="multipart/form-data">
                    <div class="form-body">
                        {{ method_field('PUT') }}
                        {{ csrf_field() }}
                        <input name="locale" type="hidden" value="{{ $accountForms->locale }}">

                        @if(in_array('name', $translatable_fields) || $accountForms->locale == 'en')
                            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="name" name="name"
                                           value="{{ (old('name')) ?: $accountForms->name }}" class="form-control">
                                    @if ($errors->has('name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('key', $translatable_fields) || $accountForms->locale == 'en')
                            <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="key">{{__('content.key')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="key" name="key"
                                           value="{{ (old('key')) ?: $accountForms->key }}" class="form-control">
                                    @if ($errors->has('key'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('key') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('file', $translatable_fields) || $accountForms->locale == 'en')
                            <div class="form-group row {{ $errors->has('file') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="file">{{__('content.file')}}</label>
                                <div class="input-group col-md-9">
                                    <div class="custom-file">
                                        <input {{ $readonly ?? '' }} type="file" id="file" name="file"
                                               value="{{ old('file')}}" class="custom-file-input">
                                        <label class="custom-file-label"
                                               for="file">{{ __('content.choose_file') }}</label>
                                    </div>

                                    @if ($accountForms->file)
                                        @php
                                            $path = $accountForms->file;
                                            $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                            $path_src = asset('/storage/account-forms/' . $path);
                                        @endphp

                                        <div class="input-group-append">
                                            @if (strtolower($path_extention) == 'pdf')
                                                <button type="button" class='btn btn-outline-secondary pdf-viewer-modal'
                                                        href='#pdf-viewer-modal' data-toggle='modal'
                                                        data-asset-url="{{ $path_src }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </button>
                                            @elseif ($path_extention == 'docx')
                                                <a download type="button" class='btn btn-outline-secondary'
                                                   href='{{ $path_src }}'>
                                                    <i class="las la-cloud-download-alt"></i>
                                                </a>
                                            @else
                                                <button type="button" class='btn btn-outline-secondary img-viewer-modal'
                                                        href='#img-viewer-modal' data-toggle='modal'
                                                        data-asset-url="{{ $path_src }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </button>
                                            @endif
                                        </div>
                                    @endif

                                    @if ($errors->has('file'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('file') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('account_form_category_id', $translatable_fields) || $accountForms->locale == 'en')
                            <div class="form-group row {{ $errors->has('account_form_category_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control"
                                       for="account_form_category_id">{{__('content.account_form_categories')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }}
                                            id="account_form_category_id"
                                            name="account_form_category_id"
                                            class="form-control selectpicker"
                                            data-live-search="true"
                                            data-live-search-placeholder="{{ __('content.account_form_categories') }}"
                                            title="{{ __('content.account_form_categories') }}">
                                        <option value="">{{ __('content.account_form_categories') }}</option>
                                        @foreach($accountFormCategory as $accountCategory)
                                            <option value="{{$accountCategory->id}}"
                                                    @if($accountCategory->id == $accountForms->account_form_category_id) selected @endif>{{$accountCategory->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif

                        @if(in_array('websites', $translatable_fields) || $accountForms->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @foreach($all_websites as $website)
                                        <div class="custom-control custom-checkbox">
                                            <input
                                                {{ $readonly ?? '' }} @if(is_array($enabled_websites) && in_array($website->id, $enabled_websites)) checked
                                                @endif name="websites[]" value="{{$website->id}}" type="checkbox"
                                                class="custom-control-input" id="websites_{{$website->id}}">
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
                        @endif

                        @if(in_array('visibility', $translatable_fields) || $accountForms->locale == 'en')
                            <div class="form-group row {{ $errors->has('visibility') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.show_in_account_forms') }} </label>
                                <div class="col-md-9">
                                    @foreach ($accountForms::$visibility as  $vkey => $vvalue)
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input name="visibility" value="{{$vkey}}" type="radio"
                                                   class="custom-control-input"
                                                   id="visibility_{{ $vkey }}"
                                                   @if ($accountForms->visibility ==  $vkey) checked @endif>
                                            <label class="custom-control-label"
                                                   for="visibility_{{ $vkey }}">{{ $vvalue }}</label>
                                        </div>
                                    @endforeach
                                    @if ($errors->has('visibility'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('visibility') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('countries', $translatable_fields) || $accountForms->locale == 'en')
                            <div class="form-group row authorized_regions {{ $errors->has('countries') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.enable_in')}}</label>
                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input {{ $readonly ?? '' }} type="checkbox"
                                                       class="custom-control-input" id="all_countries"
                                                       name="countries[]" value="all"
                                                       @if(old('countries') && in_array('all', old('countries'))
                                                           || (is_array($enabled_countries) && in_array('all', $enabled_countries))) checked @endif>
                                                <label class="custom-control-label"
                                                       for="all_countries">{{ __('content.all_countries') }}</label>
                                            </div>
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input type="checkbox" class="custom-control-input check_all"
                                                       id="select_all_country">
                                                <label class="custom-control-label"
                                                       for="select_all_country">{{ __('content.select_all') }}</label>
                                            </div>
                                        </div>

                                        @foreach($all_countries as $region => $countries)
                                            <div class="col-md-4 col-sm-6 col-xs-12 mt-2 mb-2 all_countries_checkboxes">
                                                <h5 class="text-uppercase"><strong>{{$region}}</strong></h5>
                                                <div class="custom-control custom-checkbox">
                                                    <input {{ $readonly ?? '' }} type="checkbox"
                                                           class="custom-control-input check_regions"
                                                           region="{{$region}}"
                                                           id="select_{{str_replace(' ', '_', $region)}}">
                                                    <label class="custom-control-label"
                                                           for="select_{{str_replace(' ', '_', $region)}}">{{ __('content.select_all') }}</label>
                                                </div>
                                                @foreach($countries as $country)
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input all"
                                                               id="country_ids_{{$country->id}}" name="countries[]"
                                                               value="{{$country->id}}" region="{{$country->region}}"
                                                               @if(old('countries') && in_array($country->id, old('countries')) || (is_array($enabled_countries)
                                                                   && in_array($country->id, $enabled_countries))) checked @endif>
                                                        <label class="custom-control-label"
                                                               for="country_ids_{{$country->id}}">{{ $country->name }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach

                                        @if ($errors->has('countries'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('countries') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        @can('create-account_form_version')
                            {{-- Should create a new version --}}
                            <div class="form-group row @error('should_create_version') has-error @enderror">
                                <label class="col-md-3 label-control" for="should_create_version">
                                    {{__('content.create_a_new_version')}}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                       title="{{ __('content.create_a_new_version_description') }}"></i>
                                </label>
                                <div class="col-md-9 align-self-center">
                                    <div class="custom-control custom-checkbox justify-content-center mb-0">
                                        <input {{ $readonly ?? '' }} value="1"
                                               @checked(old('should_create_version') == 1)
                                               type="checkbox"
                                               class="custom-control-input" name="should_create_version"
                                               id="should_create_version">
                                        <label class="custom-control-label text-capitalize"
                                               for="should_create_version"></label>
                                    </div>
                                    @error('should_create_version')
                                    <span class="help-block">
                                    {{ $message }}
                                </span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Changes Description --}}
                            <div class="form-group row @error('changes_description') has-error @enderror"
                                 style="display: none" id="account_form_changes_description">
                                <label class="col-md-3 label-control"
                                       for="changes_description">{{ __('content.whats_changed') }}</label>
                                <div class="col-md-9">
                                    <textarea type="text"
                                              id="changes_description"
                                              name="changes_description" rows="8"
                                              class="form-control wysiwyg"
                                              placeholder="{{ __('content.whats_changed') }}">
                                        {{ old('changes_description')}}</textarea>
                                    </div>
                                    @error('changes_description')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                            </div>

                            {{-- App Type --}}
                            <div style="display: none" id="version_filters_app_types"
                                 class="form-group row @error('filters.app_types') has-error @enderror">
                                <label class="col-md-3 label-control"  for="version_filters[app_types]">{{__('content.application_types')}}</label>
                                <div class="col-md-9">
                                    <select
                                            name="version_filters[app_types][]"
                                            multiple
                                            data-actions-box="true"
                                            class="form-control selectpicker"
                                            data-live-search="true"
                                            data-live-search-placeholder="{{ __('content.application_types') }}"
                                            title="{{ __('content.application_types') }}">
                                        <option value="" disabled>{{ __('content.application_types') }}</option>
                                        @foreach($appTypes as $id => $name)
                                            <option value="{{$id}}">
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- From Date --}}
                            <div style="display: none" id="version_filters_from_date"
                                 class="form-group row @error('filters.from_date') has-error @enderror">
                                <label class="col-md-3 label-control" for="version_filters_from_date">
                                    {{ __('content.from_date') }}
                                </label>
                                <div class="col-md-9">
                                    <input type="date" name="version_filters[from_date]" class="form-control" value="{{ old('version_filters[from_date]') }}">
                                </div>
                            </div>

                            {{-- To Date --}}
                            <div style="display: none" id="version_filters_to_date"
                                 class="form-group row @error('filters.to_date') has-error @enderror">
                                <label class="col-md-3 label-control" for="version_filters_to_date">
                                    {{ __('content.to_date') }}
                                </label>
                                <div class="col-md-9">
                                    <input type="date" name="version_filters[to_date]" class="form-control" value="{{ old('version_filters[to_date]') }}">
                                </div>
                            </div>
                        @endcan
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

    @can('view-account_form_version')
        @if($accountForms->versions->isNotEmpty())
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"> {{__('content.versions')}}</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{__('content.version')}}</th>
                                        <th>{{__('content.language')}}</th>
                                        <th>{{__('content.old_file')}}</th>
                                        <th>{{__('content.new_file')}}</th>
                                        <th>{{__('content.application_types')}}</th>
                                        <th>
                                            {{__('content.affected_users')}}
                                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                            title="{{ __('content.affected_users_description') }}"></i>
                                        </th>
                                        <th>
                                            {{__('content.accepted_users')}}
                                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                            title="{{ __('content.accepted_users_description') }}"></i>
                                        </th>
                                        <th>{{__('content.created_at')}}</th>
                                        <th>{{__('content.released_at')}}</th>
                                        <th>{{__('content.status')}}</th>
                                        @canany(['edit-account_form_version', 'delete-account_form_version'])
                                            <th>{{__('content.actions')}}</th>
                                        @endcanany
                                    </tr>
                                </thead>
                                <tbody>

                                @foreach($accountForms->versions as $version)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if($version->status != \App\Enums\AccountFormVersionStatus::Canceled)
                                                {{ __('content.version') }} {{ $version->version_number }}
                                            @else 
                                                -
                                            @endif
                                        </td>
                                        <td>{{ strtoupper($version->language) }}</td>
                                        <td>
                                            <button type="button"
                                                class='btn btn-sm btn-outline-secondary pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{  asset('/storage/account-forms/' . $version->old_file) }}">
                                                <i class="las la-eye"></i>
                                            </button>
                                        </td>
                                        <td>
                                            <button type="button"
                                                class='btn btn-sm btn-outline-secondary pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{  asset('/storage/account-forms/' . $version->new_file) }}">
                                                <i class="las la-eye"></i>
                                            </button>
                                        </td>
                                        <td>
                                            @isset($version->filters['app_types'])
                                                @php
                                                    $typesNames = collect($appTypes)->only($version->filters['app_types'])->values()->implode(', ');
                                                @endphp
                                                {{ $typesNames }}
                                            @else
                                                -
                                            @endisset
                                        </td>
                                        <td>{{ trans_choice('content.clients_number', $version->affected_users_count) }}</td>
                                        <td>{{ trans_choice('content.clients_number', $version->accepted_users_count) }}</td>
                                        <td>{{ $version->created_at ?? '-' }}</td>
                                        <td>{{ $version->released_at ?? '-' }}</td>
                                        <td>{!! $version->status->getBadge() !!}</td>
                                        @canany(['edit-account_form_version', 'delete-account_form_version'])
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                       aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    @can('edit-account_form_version')
                                                            @if($version->status == \App\Enums\AccountFormVersionStatus::Pending)
                                                                <a class="dropdown-item confirmation_dialog"
                                                                   data-method="PUT"
                                                                   data-url="{{ route('account-form-versions.update', $version->id) }}">
                                                                    {{ __('content.release') }}
                                                                </a>
                                                            @endif
                                                        @endcan
                                                         <a href="{{ route('account-form-versions.affected-users', $version->id) }}"
                                                                class="dropdown-item">
                                                            {{ __('content.affected_users') }}
                                                        </a>
                                                        @can('delete-account_form_version')
                                                            <a class="confirmation_dialog dropdown-item"
                                                               data-url="{{ route('account-form-versions.destroy', $version->id) }}"
                                                               data-method="DELETE">
                                                            {{ __('content.delete') }}
                                                        </a>
                                                        @endcan
                                                </span>
                                                </div>
                                            </td>
                                        @endcanany
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endcan
@endsection
