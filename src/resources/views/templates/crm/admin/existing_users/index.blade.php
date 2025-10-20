@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.existing_users') }}</h4>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('existing-users.index') }}" method="GET" class="form-horizontal">
                    @if ($request->email)
                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                @if ($user)
                                    <div class="alert alert-success alert-icon-left alert-arrow-left mb-0 py-1 top-alert mx-0" role="alert">
                                        <span class="alert-icon"><i class="las la-check"></i></span>
                                        <div>
                                            <div class="mb-05">
                                                <span class="font-weight-bold">{{ __('content.user_name') }}: </span>
                                                {{ $user->full_name }}
                                            </div>
                                            <div class="mb-05">
                                                <span class="font-weight-bold">{{ __('content.country') }}: </span>
                                                {{ $user->country->name ?? '-' }}
                                            </div>
                                            <div>
                                                <span class="font-weight-bold">{{ __('content.status') }}: </span>
                                                {{ $user->application->isActive() ? __('content.active') : __('content.in_active') }}
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-danger alert-icon-left alert-arrow-left mb-0 py-1 top-alert mx-0" role="alert">
                                        <span class="alert-icon"><i class="la la-exclamation text-danger"></i></span>
                                        {{ __('content.email_does_not_belong_to_user') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="form-group row mb-2">
                        <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
                        <div class="col-md-9">
                            <input type="email" value="{{ $request->get('email') ?? '' }}" name="email" placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="offset-lg-3 col-xl-9 col-lg-9 col-md-12">
                            <x-button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.check') }}</x-button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
