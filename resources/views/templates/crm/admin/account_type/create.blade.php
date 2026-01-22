@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_account_type')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('account-types.store') }}" method="POST">
                    @csrf

                    <div class="form-group row @error('name') has-error @enderror">
                        <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control">
                            @error('name')
                            <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('affiliate_website_id') has-error @enderror">
                        <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                        <div class="col-md-9">
                            <select name="affiliate_website_id" id="affiliate_website_id"
                                    class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.make_it_visible_in') }}"
                                    title="{{ __('content.make_it_visible_in') }}">
                                <option value="">{{ __('content.select') }}</option>
                                @foreach($all_websites as $site_id => $site_name)
                                    <option value="{{ $site_id }}"
                                            @if($site_id == old('affiliate_website_id')) selected @endif>{{ $site_name }}</option>
                                @endforeach
                            </select>

                            @error('affiliate_website_id')
                            <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('duplicate_from_id') has-error @enderror">
                        <label class="col-md-3 label-control">{{__('content.contracts') }} </label>
                        <div class="col-md-9">
                            <strong class="text-dark text-sm"> ( {{__('content.select_account_type_to_duplicate') }} )</strong>
                            <select name="duplicate_from_id" id="duplicate_from_id"
                                    class="form-control selectpicker mt-1"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.account_type') }}"
                                    title="{{ __('content.account_type') }}">
                                <option value="">{{ __('content.select') }}</option>
                                @foreach($account_types as $type)
                                    <option value="{{ $type->id }}" @if($type->id == old('duplicate_from_id')) selected @endif>{{ $type->affiliate_website_name }}: {{ $type->name }}</option>
                                @endforeach
                            </select>

                            @error('duplicate_from_id')
                            <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit"
                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
