@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.swap_free_request') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('mt-accounts.store-request-swap-free', $mt_account->id) }}" method="POST">
                    <div class="form-body">
                        @csrf
                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="login">{{ __('content.mt_login') }}</label>
                            <div class="col-md-9">
                                <input readonly class="form-control" name="login" id="login" value="{{ $mt_account->login }}" />
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.request') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
