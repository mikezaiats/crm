@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.generate_bill_number') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('temporary-funds.store-generate-bill-number', $user->application_id) }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="username">{{ __('content.username') }}</label>
                            <div class="col-md-9 col-12">
                                <input type="text" class="form-control disabled" name="username" placeholder="{{ __('content.amount') }}" value="{{ $user->full_name }}">
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('amount') || $errors->has('currency') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="amount">{{ __('content.amount') }}</label>
                            <div class="col-md-6 col-6 {{ $errors->has('amount') ? ' has-error' : '' }}">
                                <input type="text" class="form-control" name="amount"
                                       placeholder="{{ __('content.amount') }}" value="{{ (old('amount')) }}">
                                @if ($errors->has('amount'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('amount') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="col-md-3 col-6 {{ $errors->has('currency') ? ' has-error' : '' }}">
                                <select name="currency" class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{ __('content.currency') }}"
                                        title="{{ __('content.currency') }}">
                                    <option value="">{{ __('content.currency') }}</option>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id  }}"
                                        @if (old('currency') == $currency->id || count($currencies) == 1 && $loop->first)
                                            {{ 'selected' }}
                                        @endif
                                        >{{ $currency->code }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('currency'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('currency') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.generate') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
