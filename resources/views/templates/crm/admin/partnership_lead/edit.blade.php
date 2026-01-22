@extends('templates.crm.layout')
@section('content')

    <div class="row">
        <div class="col-xl-9 col-lg-8 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">@isset($readonly) {{__('content.show_partnership_lead') }} @else {{__('content.edit_partnership_lead') }}  @endisset</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <form class="form-horizontal" action="{{ route('partnership-leads.update', $partnership_lead->id) }}" method="POST" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}

                            <div class="form-body">
                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                    <div class="col-md-9">
                                        <input class="form-control" disabled value="{{  $partnership_lead->user->getUserHolderName() }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="email">{{__('content.email')}}</label>
                                    <div class="col-md-9">
                                        <input class="form-control" disabled value="{{  $partnership_lead->user->email }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="phone">{{__('content.phone_number')}}</label>
                                    <div class="col-md-9">
                                        <input class="form-control" disabled value="{{ $partnership_lead->user->getUserPhone() }}" />
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('offer') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="phone">{{__('content.offer')}}
                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="" data-original-title="{{ __('content.upload_partnership_offer') }}"></i>
                                    </label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="la la-upload" aria-hidden="true"></i>
                                                </span>
                                            </div>
                                            <div class="custom-file">
                                                <input {{ $readonly }} name="offer" type="file" class="custom-file-input" id="inputGroupOffer" aria-describedby="inputGroupFilCv">
                                                <label class="custom-file-label mb-0" for="inputGroupOffer">{{ __('content.offer') }}</label>
                                            </div>

                                            @if(!empty($partnership_lead->attachment))
                                                @php
                                                    $path = $partnership_lead->attachment;
                                                    $path_extention = substr($path, -3);
                                                    $path_src = asset('/storage/ib-offers/'. $path);
                                                @endphp
                                                 <div class="input-group-append">
                                                    <span class="input-group-text">

                                                        @if ($path_extention == "pdf" || $path_extention == "PDF")
                                                            <a class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                                {{ __('content.show') }}
                                                            </a>
                                                        @else
                                                            <a class='img-viewer-modal' href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                                {{ __('content.show') }}
                                                            </a>
                                                        @endif
                                                    </span>
                                                </div>
                                            @endif
                                            @if ($errors->has('offer'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('offer') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="status">{{__('content.status')}}</label>
                                    <div class="col-md-9">
                                        @foreach ($partnership_lead::$statuses as $s_key => $s_name)
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }} id="status_{{ $s_key }}" class="custom-control-input" type="radio" name="status" value="{{ $s_key }}" {{ $partnership_lead->status == $s_key ? "checked" : "" }}>
                                                <label class="custom-control-label" for="status_{{ $s_key }}"> {{ $s_name }}</label>
                                            </div>
                                        @endforeach
                                        @if ($errors->has('status'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('status') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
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
        </div>
        <div class="col-xl-3 col-lg-4 col-12">
            @include('templates.crm.partials.comments')
        </div>
    </div>

@endsection
