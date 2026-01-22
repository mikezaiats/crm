@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.log') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="form-body">
                    <form class="form-horizontal" action="#" method="POST">
                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input readonly type="text" id="name" name="name" value="{{ $log->paymentGateway->name }}" class="form-control">
                            </div>
                        </div>

                        @if (!empty($log->response))
                            <div class="form-group row">
                                <label class="col-md-3 label-control" for="response">{{ __('content.response') }}</label>
                                <div class="col-md-9">
                                    @php
                                        $decodedResponse = $log->response;
                                        if (json_last_error() !== JSON_ERROR_NONE) {
                                            $decodedResponse = $errorResponse;
                                        }
                                    @endphp

                                    @if (is_array($decodedResponse))
                                        <div class="table-bordered">
                                            {!! recursive_array_list_print($decodedResponse) !!}
                                        </div>
                                    @else
                                        <textarea readonly id="response" name="response" class="form-control" rows="5">{{ $decodedResponse }}</textarea>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection


