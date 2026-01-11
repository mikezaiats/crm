@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_forward_group') }} @else {{__('content.edit_forward_group') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="mt-group-forwards-form"  class="form-horizontal" action="{{ route('mt-group-forwards.update', $mtGroupForward->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-group row {{ $errors->has('old_mt_group_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="old_mt_group_id">{{__('content.old_group')}}</label>
                        <div class="col-md-9">
                            <select {{ $readonly ?? '' }} id="old_mt_group_id" name="old_mt_group_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{__('content.old_group')}}" title="{{__('content.old_group')}}">
                                <option value="">{{ __('content.old_group') }}</option>
                                @foreach($mt_groups as $o_group_id => $o_group_name)
                                    <option value="{{$o_group_id}}"
                                    @if(old('old_mt_group_id') == $o_group_id)
                                        selected
                                     @elseif ($mtGroupForward->old_mt_group_id == $o_group_id )
                                        selected
                                     @endif
                                    >{{$o_group_name}}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('old_mt_group_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('old_mt_group_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('new_mt_group_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="new_mt_group_id">{{__('content.new_group')}}</label>
                        <div class="col-md-9">
                            <select {{ $readonly ?? '' }} id="new_mt_group_id" name="new_mt_group_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{__('content.new_group')}}" title="{{__('content.new_group')}}">
                                <option value="">{{ __('content.new_group') }}</option>
                                @foreach($mt_groups as $o_group_id => $o_group_name)
                                    <option value="{{$o_group_id}}"
                                    @if(old('new_mt_group_id') == $o_group_id)
                                        selected
                                     @elseif ($mtGroupForward->new_mt_group_id == $o_group_id )
                                        selected
                                     @endif
                                    >{{$o_group_name}}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('new_mt_group_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('new_mt_group_id') }}</strong>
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
