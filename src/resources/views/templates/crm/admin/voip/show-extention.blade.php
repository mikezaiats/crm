@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.show_extension')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form id="edit-transactions" class="transactions form-horizontal" action="#" method="POST" enctype="multipart/form-data">
                                <div class="form-body">
                                    @if ($extention->extension)
                                        <div class="form-group row">
                                            <label class="col-md-3 label-control" for="extension">{{__('content.extension')}}</label>
                                            <div class="col-md-9">
                                                <input readonly  class="form-control" type="text" id="extension" name="extension" value="{{ $extention->extension }}">
                                            </div>
                                        </div>
                                    @endif

                                    @if ($extention->effective_caller_id_name)
                                        <div class="form-group row">
                                            <label class="col-md-3 label-control" for="caller_id_name">{{__('content.caller_id_name')}}</label>
                                            <div class="col-md-9">
                                                <input readonly  class="form-control" type="text" id="caller_id_name" name="caller_id_name" value="{{ $extention->effective_caller_id_name }}">
                                            </div>
                                        </div>
                                    @endif

                                    @if ($extention->outbound_caller_id_number)
                                        <div class="form-group row">
                                            <label class="col-md-3 label-control" for="caller_id_number">{{__('content.caller_id_number')}}</label>
                                            <div class="col-md-9">
                                                <input readonly  class="form-control" type="text" id="caller_id_number" name="caller_id_number" value="{{ $extention->outbound_caller_id_number }}">
                                            </div>
                                        </div>
                                    @endif

                                    @if ($extention->call_group)
                                        <div class="form-group row">
                                            <label class="col-md-3 label-control" for="group">{{__('content.group')}}</label>
                                            <div class="col-md-9">
                                                <input readonly  class="form-control" type="text" id="group" name="group" value="{{ $extention->call_group }}">
                                            </div>
                                        </div>
                                    @endif

                                    @if ($extention->domain_name)
                                        <div class="form-group row">
                                            <label class="col-md-3 label-control" for="domain">{{__('content.domain')}}</label>
                                            <div class="col-md-9">
                                                <input readonly  class="form-control" type="text" id="domain" name="domain" value="{{ $extention->domain_name }}">
                                            </div>
                                        </div>
                                    @endif

                                    @if ($extention->user_record)
                                        <div class="form-group row">
                                            <label class="col-md-3 label-control" for="recording">{{__('content.recording')}}</label>
                                            <div class="col-md-9">
                                                <input readonly  class="form-control" type="text" id="recording" name="recording" value="{{ $extention->user_record }}">
                                            </div>
                                        </div>
                                    @endif

                                    @if ($extention->enabled)
                                        <div class="form-group row">
                                            <label class="col-md-3 label-control" for="enabled">{{__('content.enabled')}}</label>
                                            <div class="col-md-9">
                                                <input readonly  class="form-control" type="text" id="enabled" name="enabled" value="{{ $extention->enabled }}">
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
