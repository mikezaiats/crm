@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_new_swap_category')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('swap-categories.store') }}" method="POST">
                    {{ csrf_field() }}
                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control">
                                @if ($errors->has('name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('name') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('product_category_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="product_category_id">{{__('content.category')}}</label>
                            <div class="col-md-9">
                                <select id="product_category_id" name="product_category_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.category')}}" title="{{__('content.category')}}">
                                    <option value="">{{ __('content.category') }}</option>
                                        @foreach($product_categories as $product_category)
                                            <option value="{{$product_category->id}}" @if(old('product_category_id')==$product_category->id):?>selected @endif>{{$product_category->name}}</option>
                                        @endforeach
                                </select>
                                @if ($errors->has('product_category_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('product_category_id') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('swap_type') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="swap_type">{{__('content.swap_type')}}</label>
                            <div class="col-md-9">
                                <select id="swap_type" name="swap_type" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.swap_type')}}" title="{{__('content.swap_type')}}">
                                    <option value="">{{ __('content.swap_type') }}</option>
                                        @foreach($swap_categories_types as $value => $label)
                                            <option value="{{$value}}"
                                                @if(old('swap_type') == $value) selected @endif>{{$label}}
                                            </option>
                                        @endforeach
                                </select>
                                @if ($errors->has('swap_type'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('swap_type') }}</strong>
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
                                        <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('websites'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('websites') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('notes') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="notes">{{__('content.note_swap_page')}}</label>
                            <div class="col-md-9">
                                <textarea id="notes" rows="4" name="notes" class="form-control wysiwyg-no-pic">{{ old('notes')}}</textarea>
                                @if ($errors->has('notes'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('notes') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('limit_notes') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="limit_notes">{{__('content.note_swap_fee_page')}}</label>
                            <div class="col-md-9">
                                <textarea id="limit_notes" rows="4" name="limit_notes" class="form-control wysiwyg-no-pic">{{ old('limit_notes')}}</textarea>
                                @if ($errors->has('limit_notes'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('limit_notes') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('types') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="types">{{ __('content.make_it_visible_in') }}</label>
                            <div class="col-md-9">
                                @foreach($types as $value => $label)
                                    <div class="custom-control custom-checkbox">
                                        <input name="types[]" value="{{ $value }}" type="checkbox" class="custom-control-input" id="types_{{ $value }}"
                                            @if (old('types'))
                                                @if (in_array($value, old('types')))
                                                    checked
                                                @endif
                                            @endif
                                        >
                                        <label class="custom-control-label" for="types_{{ $value }}">{{ $label }}</label>
                                    </div>

                                @endforeach
                                @if ($errors->has('types'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('types') }}</strong>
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
