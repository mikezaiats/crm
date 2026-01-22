@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.show_temporary_fund')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="temp-funds form-horizontal" action="{{ route('temporary-funds.update', $temporaryFund->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="user_id">{{__('content.user_name')}}</label>
                            <div class="col-md-9">
                                <input disabled type="text" class="form-control" value="{{ $temporaryFund->user->first_name }} {{ $temporaryFund->user->last_name ?? '' }}"/>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="user_id">{{__('content.payment_gateway')}}</label>
                            <div class="col-md-9">
                                <input disabled type="text" class="form-control" value="{{ $temporaryFund->paymentGateway->name }}"/>
                            </div>
                        </div>

                        @if ($temporaryFund->getPaymentAccountNumber())
                            <div class="form-group row">
                                <label class="col-md-3 label-control" for="user_id">{{__('content.account_number')}}</label>
                                <div class="col-md-9">
                                    <input disabled type="text" class="form-control" value="{{ $temporaryFund->getPaymentAccountNumber() ?? '-' }}"/>
                                </div>
                            </div>
                        @endif

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="amount">{{__('content.amount')}}</label>
                            <div class="col-md-9 col-12">
                                <input disabled type="text" class="form-control" value="{{ $temporaryFund->req_amount }} {{ $temporaryFund->reqCurrency->code ?? '' }}"/>
                            </div>
                        </div>

                        @if ($temporaryFund->exchange_rate)
                            <div class="form-group row">
                                <label class="col-md-3 label-control" for="exchange_rate">{{__('content.exchange_rate')}}</label>
                                <div class="col-md-9">
                                    <input disabled type="text" class="form-control" value="{{ $temporaryFund->exchange_rate }}"/>
                                </div>
                            </div>
                        @endif

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="status">{{__('content.status')}}</label>
                            <div class="col-md-9">
                                @foreach($statuses as $status_id=>$status)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input disabled id="status_{{ $status_id }}" class="custom-control-input" type="radio" name="status" value="{{ $status_id }}"
                                        @if (empty(old('status')) && $temporaryFund->status == $status_id) checked @endif>
                                        <label class="custom-control-label" for="status_{{ $status_id }}"> {{$status}}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @can('execute-temporary_fund')
                            @if($temporaryFund::$statuses[$temporaryFund->status] == 'Pending')
                                <div class="form-group row">
                                    <div class="col-md-9 offset-md-3">
                                        <a type="button" class="btn btn-success confirmation_dialog text-white"
                                           data-action="POST"
                                           data-url="{{ route('temporary-funds.execute',['id' => $temporaryFund->id, 'action' => '1']) }}"
                                           data-method="POST"
                                        >
                                            {{ __('content.approve') }}
                                        </a>

                                        <a type="button" class="btn btn-danger confirmation_dialog text-white"
                                           data-action="POST"
                                           data-url="{{ route('temporary-funds.execute',['id' => $temporaryFund->id, 'action' => '-1']) }}"
                                           data-method="POST"
                                        >
                                            {{ __('content.reject') }}
                                        </a>
                                    </div>
                                </div>
                            @endif
                        @endcan

                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
