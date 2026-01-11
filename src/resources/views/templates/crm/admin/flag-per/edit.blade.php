@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.update_application_comment')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('flag-per.update', $flag_per->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{ method_field('PUT') }}

                    <div class="form-group row {{ $errors->has('entity_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="entity_id">{{__('content.entity')}}</label>
                        <div class="col-md-9">
                            <select class="form-control @error('entity_id') is-invalid @enderror" name="entity_id">
                                <option value="">{{__("content.entity")}}</option>
                                @foreach($entities as $row)
                                    <option value="{{ $row->id }}" {{ $row->id  == $flag_per->entity_id ? 'selected' : '' }}>{{ $row->name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('entity_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('entity_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('payment_gateway_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="payment_gateway_id">{{__('content.payment_type')}}</label>
                        <div class="col-md-9">
                            <select class="form-control @error('payment_gateway_id') is-invalid @enderror" name="payment_gateway_id">
                                <option value="">{{__("content.payment_type")}}</option>
                                @foreach($paymentTypes as $row)
                                    <option value="{{ $row->id }}" {{ $row->id  == $flag_per->payment_gateway_id ? 'selected' : '' }}>{{ $row->name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('payment_gateway_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('payment_gateway_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="country_id">{{__('content.country')}}</label>
                        <div class="col-md-9">
                            <select class="form-control @error('country_id') is-invalid @enderror" name="country_id">
                                <option value="">{{__("content.country")}}</option>
                                @foreach($countries as $row)
                                    <option value="{{ $row->id }}" {{ $row->id  == $flag_per->country_id ? 'selected' : '' }}>{{ $row->name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('country_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('country_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                        <div class="col-md-9">
                            <input type="text" {{ $readonly ? 'readonly' : '' }} rows="4" id="title" name="title"  class="form-control" value="{{ (old('title')) ?: $flag_per?->title }}">
                            @if ($errors->has('title'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('title') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="comment">{{__('content.comment')}}</label>
                        <div class="col-md-9">
                            <textarea id="comment" name="comment" class="form-control" rows="5" {{ $readonly ? 'readonly' : '' }}>{{ (old('comment')) ?: $flag_per->comment }}</textarea>
                            @if ($errors->has('comment'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('comment') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('attachment') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="attachment">{{__('content.attachment')}}</label>
                        <div class="input-group col-md-9">
                            <div class="custom-file">
                                <input {{ $readonly ? 'disabled' : '' }} name="attachment" type="file" class="custom-file-input" id="attachment" >
                                <label class="custom-file-label mb-0" for="attachment">{{ __('content.attachment') }}</label>
                            </div>
                            @if ($flag_per->attachment)
                                @php
                                    $path = $flag_per->attachment;
                                    $d_path_extension = pathinfo($path, PATHINFO_EXTENSION);
                                    $path_src = asset('/storage/flag-type/'. $path);
                                    $modal_type = strtolower($d_path_extension) == 'pdf' ? 'pdf' : 'img';
                                @endphp
                                <div class="input-group-append">
                                    <button type="button" class='btn btn-outline-secondary {{ $modal_type }}-viewer-modal'
                                            href='#{{ $modal_type }}-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </button>
                                </div>
                            @endif
                            @if ($errors->has('attachment'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('attachment') }}</strong>
                                </span>
                            @endif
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

@endsection
