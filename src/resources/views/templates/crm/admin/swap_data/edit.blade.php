@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_swap_data') }} @else {{__('content.edit_swap_data') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('swaps.update', $swapData->id) }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <div class="form-group row {{ $errors->has('swap_category_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="swap_category_id">{{__('content.category')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="swap_category_id" name="swap_category_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.category')}}" title="{{__('content.category')}}">
                                    <option value="">{{ __('content.category') }}</option>
                                    @foreach($swap_categories as $swap_cat)
                                        <option value="{{$swap_cat->id}}" @if(old('swap_category_id')==$swap_cat->id
                                            || empty(old('swap_category_id')) && $swapData->swap_category_id == $swap_cat->id)
                                            selected
                                            @endif
                                            product_category_id="{{$swap_cat->productCategory->id}}"
                                            >{{$swap_cat->name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('swap_category_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('swap_category_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('symbol') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="symbol">{{__('content.symbol')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="symbol" name="symbol" value="{{ (old('symbol')) ?: $swapData->symbol }}"
                                    class="form-control">
                                @if ($errors->has('symbol'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('symbol') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('grace_period') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="grace_period">
                                {{__('content.grace_period_days')}}
                                <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.required_for_swap_free_tooltip') }}"></i>
                            </label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="grace_period" name="grace_period" value="{{ (old('grace_period')) ?: $swapData->grace_period }}" class="form-control">
                                @if ($errors->has('grace_period'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('grace_period') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('short_admin_fee') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="short_admin_fee">
                                {{__('content.short_admin_fee')}}
                                <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.required_for_swap_free_tooltip') }}"></i>
                            </label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="short_admin_fee" name="short_admin_fee" value="{{ (old('short_admin_fee')) ?: $swapData->short_admin_fee }}" class="form-control">
                                @if ($errors->has('short_admin_fee'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('short_admin_fee') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('long_admin_fee') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="long_admin_fee">
                                {{__('content.long_admin_fee')}}
                                <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.required_for_swap_free_tooltip') }}"></i>
                            </label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="long_admin_fee" name="long_admin_fee" value="{{ (old('long_admin_fee')) ?: $swapData->long_admin_fee }}" class="form-control">
                                @if ($errors->has('long_admin_fee'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('long_admin_fee') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('volume') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="volume">
                                {{__('content.volume')}}
                                <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.required_for_swap_free_tooltip') }}"></i>
                            </label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="volume" name="volume" value="{{ (old('volume')) ?: $swapData->volume }}" class="form-control">
                                @if ($errors->has('volume'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('volume') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                            <div class="col-md-9">
                                @foreach($all_websites as $website)
                                    <div class="custom-control custom-checkbox">
                                        <input {{ $readonly ?? '' }} @if(is_array($enabled_websites) && in_array($website->id, $enabled_websites)) checked @endif name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
                                        <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->site_name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('websites'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('websites') }}</strong>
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
