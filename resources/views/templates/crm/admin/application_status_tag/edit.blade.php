@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_application_status_tag') }} @else {{__('content.edit_application_status_tag') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="edit-app-relations" class="form-horizontal" action="{{ route('application-status-tags.update', $status_tag->id) }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="type">{{__('content.type')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="type" name="type" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.type')}}" title="{{__('content.type')}}">
                                    <option value="">{{ __('content.type') }}</option>
                                    @foreach($statuses as $status)
                                        <option value="{{$status}}"
                                                @if(old('type') == $status_tag->type)
                                                selected
                                                @elseif($status_tag->type == $status)
                                                selected
                                            @endif
                                        >
                                            {{ $status }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('type'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('type') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="comment">{{__('content.comment')}}</label>
                            <div class="col-md-9">

                                <textarea rows="4" {{ $readonly ?? '' }} id="comment" name="comment" class="form-control">{{old('comment') ?? $status_tag->comment}}</textarea>

                                @if ($errors->has('comment'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('comment') }}</strong>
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

@endsection
