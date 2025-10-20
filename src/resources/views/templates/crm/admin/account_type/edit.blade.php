@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_account_type') }} @else {{__('content.edit_account_type') }} @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('account-types.update',$accountType->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group row @error('name') has-error @enderror">
                        <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                        <div class="col-md-9">
                            <input {{ $readonly ?? '' }} type="text" id="name" name="name"
                                   value="{{ (old('name' , $accountType->name))}}"
                                   class="form-control">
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
                                            @if($site_id == $accountType->affiliate_website_id) selected @endif>{{ $site_name }}</option>
                                @endforeach
                            </select>

                            @error('affiliate_website_id')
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
                                    <button type="submit"
                                            class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
