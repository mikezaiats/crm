@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.requests') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-user-request-tabs')
        @endslot

        <form class="form-horizontal" action="{{ route('user-requests.save-instrument') }}" method="POST" enctype="multipart/form-data">
            <div class="form-body">
                {{ csrf_field() }}

                <div class="form-group row {{ $errors->has('category_id') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="product_id">{{ __('content.product_category') }}</label>
                    <div class="col-md-6">
                        <select id="category_id" name="category_id" class="form-control selectpicker text-capitalize"
                            data-live-search="true" data-live-search-placeholder="{{ __('content.category') }}"
                            title="{{ __('content.category') }}">
                            <option value=''>{{ __('content.product') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @if (old('category_id') == $category->id) selected @endif>
                                    {{ $category->name }}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('category_id'))
                            <span class="help-block">
                                <strong>{{ $errors->first('category_id') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('symbol') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="symbol">{{ __('content.symbol_name') }}</label>
                    <div class="col-md-6">
                        <input type="text" name="symbol" value="{{ old('symbol') }}" class="form-control"
                            placeholder="{{ __('content.symbol_name') }}">
                        @if ($errors->has('symbol'))
                            <span class="help-block">
                                <strong>{{ $errors->first('symbol') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="name">{{ __('content.ticket_name') }}</label>
                    <div class="col-md-6">
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control"
                            placeholder="{{ __('content.ticket_name') }}">
                        @if ($errors->has('name'))
                            <span class="help-block">
                                <strong>{{ $errors->first('name') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
                
            </div>

            <div class="form-actions">
                <div class="row">
                    <div class="offset-md-3 col-md-3">
                        <x-button type="submit"
                            class="btn btn-md btn-outline-dark btn-loading">{{ __('content.request') }}
                        </x-button>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>

@endsection
