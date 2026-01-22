@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_swap_category') }} @else {{__('content.edit_swap_category') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$swapCategory"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('swap-categories.update', $swapCategory->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <input name="locale" type="hidden" value="{{ $swapCategory->locale }}">

                        @if(in_array('name', $translatable_fields) || $swapCategory->locale == 'en')
                            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')) ?: $swapCategory->name }}" class="form-control">
                                    @if ($errors->has('name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('product_category_id', $translatable_fields) || $swapCategory->locale == 'en')
                            <div class="form-group row {{ $errors->has('product_category_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="product_category_id">{{__('content.category')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="product_category_id" name="product_category_id" class="form-control" data-plceholder="{{__('content.category')}}">
                                        <option value="">{{ __('content.category') }}</option>
                                        @foreach($product_categories as $product_category)
                                            <option value="{{$product_category->id}}"
                                                @if(old('product_category_id')==$product_category->id|| empty(old('product_category_id')) && $swapCategory->product_category_id ==$product_category->id) selected @endif>
                                                {{$product_category->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('product_category_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('product_category_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('swap_type', $translatable_fields) || $swapCategory->locale == 'en')
                            <div class="form-group row {{ $errors->has('swap_type') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="swap_type">{{__('content.swap_type')}}</label>
                                <div class="col-md-9">
                                    <select id="swap_type" name="swap_type" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.swap_type')}}" title="{{__('content.swap_type')}}">
                                        <option value="">{{ __('content.swap_type') }}</option>
                                        @foreach($swap_categories_types as $value => $label)
                                            <option value="{{$value}}"
                                                @if(old('swap_type') == $value || empty(old('swap_type')) && $swapCategory->swap_type == $value) selected @endif>
                                                {{$label}}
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
                        @endif

                        @if(in_array('websites', $translatable_fields) || $swapCategory->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @foreach($all_websites as $website)
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }} @if(is_array($enabled_websites) && in_array($website->id, $enabled_websites)) checked @endif name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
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
                        @endif

                        @if(in_array('notes', $translatable_fields) || $swapCategory->locale == 'en')
                            <div class="form-group row {{ $errors->has('notes') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="notes">{{__('content.note_swap_page')}}</label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} id="notes" rows="10" name="notes" class="wysiwyg-no-pic form-control">{{ (old('notes')) ?: $swapCategory->notes}}</textarea>
                                    @if ($errors->has('notes'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('notes') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('limit_notes', $translatable_fields) || $swapCategory->locale == 'en')
                            <div class="form-group row {{ $errors->has('limit_notes') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="limit_notes">{{__('content.note_swap_fee_page')}}</label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} id="limit_notes" rows="10" name="limit_notes" class="wysiwyg-no-pic form-control">{{ (old('limit_notes')) ?: $swapCategory->limit_notes}}</textarea>
                                    @if ($errors->has('limit_notes'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('limit_notes') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('types', $translatable_fields) || $swapCategory->locale == 'en')
                            <div class="form-group row {{ $errors->has('types') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="types">{{ __('content.make_it_visible_in') }}</label>
                                <div class="col-md-9">
                                    @foreach($types as $value => $label)
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }} @if(is_array($enabled_types) && in_array($value, $enabled_types)) checked @endif name="types[]" value="{{$value}}" type="checkbox" class="custom-control-input" id="types_{{$value}}">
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
                        @endif

                        @if (!$readonly)
                            <div class="form-actions">
                                <div class="row">
                                    <div class="offset-md-3 col-md-9">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
