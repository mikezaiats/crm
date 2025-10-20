@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_new_swap_data')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('swaps.store',['preview'=>1]) }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('file') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="file">{{__('content.attach_sheet')}}
                                <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.you_can_attach_CSV_sheet') }}"></i>
                            </label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input type="file" id="file" name="file" value="{{ old('file')}}" class="custom-file-input">
                                    <label class="custom-file-label" for="file">{{ __('content.choose_file') }}</label>
                                </div>
                                @if ($errors->has('file'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('file') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('swap_category_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="swap_category_id">{{__('content.category')}}</label>
                            <div class="col-md-9">
                                <select id="swap_category_id" name="swap_category_id" class="form-control selectpicker">
                                    <option value="">{{ __('content.category') }}</option>
                                    @foreach($swap_categories as $swap_cat)
                                    <option value="{{$swap_cat->id}}" @if(old('swap_category_id')==$swap_cat->id) selected
                                        @endif
                                        product_category_id="{{$swap_cat->productCategory->id}}">{{$swap_cat->name}}</option>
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
                                <input type="text" id="symbol" name="symbol" value="{{ old('symbol')}}" class="form-control">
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
                                <input type="text" id="grace_period" name="grace_period" value="{{ old('grace_period')}}" class="form-control">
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
                                <input type="text" id="short_admin_fee" name="short_admin_fee" value="{{ old('short_admin_fee')}}" class="form-control">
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
                                <input type="text" id="long_admin_fee" name="long_admin_fee" value="{{ old('long_admin_fee')}}" class="form-control">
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
                                <input type="text" id="volume" name="volume" value="{{ old('volume')}}" class="form-control">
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
                                        <input name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}"
                                        @if (old('websites'))
                                            @if (in_array($website->id, old('websites')))
                                                checked
                                            @endif
                                        @else
                                            checked
                                        @endif
                                        >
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

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
