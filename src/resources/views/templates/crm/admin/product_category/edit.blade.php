@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_product_category') }} @else {{__('content.edit_product_category') }}  @endisset</h4>
                        <div class="heading-elements">
                            <x-language-translatable-switcher :model="$product_category"/>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form enctype='multipart/form-data' id="product-category"  class="form-horizontal" action="{{ route('product-categories.update', $product_category->id) }}" method="POST">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}

                                <div class="form-body">
                                    <input name="locale" type="hidden" value="{{ $product_category->locale }}">

                                    <div class="form-group row">
                                        <div class="offset-md-3 col-md-9">
                                            <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.details') }}</label>
                                        </div>
                                    </div>

                                    @if(in_array('name', $translatable_fields) || $product_category->locale == 'en')
                                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} type="text" name="name" class="form-control" value="{{$product_category->name}}" >
                                                @if ($errors->has('name'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('name') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('slug', $translatable_fields) || $product_category->locale == 'en')
                                        <div class="form-group row {{ $errors->has('slug') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="slug">{{__('content.slug')}}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} id="slug" type="text" name="slug" class="form-control" value="{{$product_category->slug}}" >
                                                @if ($errors->has('slug'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('slug') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('parent_category_id', $translatable_fields) || $product_category->locale == 'en')
                                        <div class="form-group row {{ $errors->has('parent_category_id') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="name">{{__('content.parent_category')}}</label>
                                            <div class="col-md-9">
                                                <select {{ $readonly ?? '' }} id="parent_category_id" name="parent_category_id" value="{{ old('parent_category_id')}}" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.parent_category')}}" title="{{__('content.parent_category')}}">
                                                    <option value="">{{ __('content.parent_category') }}</option>
                                                    @foreach($parent_categories as $parent_category)
                                                        <option value="{{$parent_category->id}}" @if($parent_category->id==$product_category->parent_category_id) selected @endif>{{$parent_category->name}}</option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('parent_category_id'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('parent_category_id') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('description', $translatable_fields) || $product_category->locale == 'en')
                                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="description">{{__('content.description')}}</label>
                                            <div class="col-md-9">
                                                <textarea {{ $readonly ?? '' }} name="description" rows="5" class="form-control">{{$product_category->description}}</textarea>
                                                @if ($errors->has('description'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('description') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif


                                    <div class="form-group row {{ $errors->has('body_content') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="description">{{__('content.body_content')}}</label>
                                        <div class="col-md-9">
                                            <textarea  {{ $readonly ?? '' }} name="body_content" class="form-control"rows="5">{{$product_category->body_content}}</textarea>
                                            @if ($errors->has('body_content'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('body_content') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div
                                        class="form-group row {{ $errors->has('footer_content') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="description">{{__('content.footer_content')}}</label>
                                        <div class="col-md-9">
                                            <textarea  {{ $readonly ?? '' }} name="footer_content" class="form-control" rows="5">{{$product_category->footer_content}}</textarea>
                                            @if ($errors->has('footer_content'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('footer_content') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="offset-md-3 col-md-9">
                                            <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.assets') }}</label>
                                        </div>
                                    </div>

                                    @if(in_array('bg_banner', $translatable_fields) || $product_category->locale == 'en')
                                        <div class="form-group row {{ $errors->has('bg_banner') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="bg_banner">{{__('content.main_banner')}}</label>
                                            <div class="col-md-9">
                                                <div class="custom-file">
                                                    <input  type="file" id="bg_banner" name="bg_banner" value="{{ old('bg_banner')}}" class="custom-file-input">
                                                    <label class="custom-file-label" for="bg_banner">{{ __('content.choose_file') }}</label>
                                                </div>
                                                @if ($errors->has('bg_banner'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('bg_banner') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('thumbnail', $translatable_fields) || $product_category->locale == 'en')
                                        <div class="form-group row {{ $errors->has('thumbnail') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="thumbnail">{{__('content.thumbnail')}}</label>
                                            <div class="col-md-9">
                                                <div class="custom-file">
                                                    <input {{ $readonly ?? '' }} type="file" id="thumbnail" name="thumbnail" value="{{ old('thumbnail')}}" class="custom-file-input">
                                                    <label class="custom-file-label" for="thumbnail">{{ __('content.choose_file') }}</label>
                                                </div>
                                                @if ($errors->has('thumbnail'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('thumbnail') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('featured', $translatable_fields) || $product_category->locale == 'en')
                                        <div class="form-group row {{ $errors->has('featured') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control">{{__('content.featured') }} </label>
                                            <div class="col-md-9">
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input {{ $readonly ?? '' }} value="1" type="radio" class="custom-control-input" id="featured_yes" name="featured"
                                                    @if(old('featured') == '1')
                                                        checked
                                                    @elseif (empty(old('featured')) && $product_category->featured == '1')
                                                        checked
                                                    @endif>
                                                    <label class="custom-control-label" for="featured_yes">{{__('content.yes')}}</label>
                                                </div>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input value="0" type="radio" class="custom-control-input" id="featured_no" name="featured"
                                                    @if(old('featured') == '0')
                                                        checked
                                                    @elseif (empty(old('featured')) && $product_category->featured == '0')
                                                        checked
                                                    @endif>
                                                    <label class="custom-control-label" for="featured_no">{{__('content.no')}}</label>
                                                </div>
                                                @if ($errors->has('featured'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('featured') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    <div class="none featured_section">
                                        @if(in_array('order', $translatable_fields) || $product_category->locale == 'en')
                                            <div class="form-group row {{ $errors->has('order') ? ' has-error' : '' }}">
                                                <label class="col-md-3 label-control" for="order">{{__('content.order')}}</label>
                                                <div class="col-md-9">
                                                    <select name="order" id="order" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.order')}}" title="{{__('content.order')}}">
                                                        <option value="">{{ __('content.order') }}</option>
                                                        @for ($i=1 ; $i <= $cat_count; $i++)
                                                            <option value="{{ $i }}"
                                                                @if(old('order') == $i || empty(old('order')) && $product_category->order == $i) selected @endif
                                                            >{{ $i }}</option>
                                                        @endfor
                                                    </select>
                                                    @if ($errors->has('order'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('order') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        @if(in_array('bg_icon', $translatable_fields) || $product_category->locale == 'en')
                                            <div class="form-group row {{ $errors->has('bg_icon') ? ' has-error' : '' }}">
                                                <label class="col-md-3 label-control" for="bg_icon">{{__('content.icon')}}</label>
                                                <div class="col-md-9">
                                                    <div class="custom-file">
                                                        <input {{ $readonly ?? '' }} type="file" id="bg_icon" name="bg_icon" value="{{ old('bg_icon')}}" class="custom-file-input">
                                                        <label class="custom-file-label" for="bg_icon">{{ __('content.choose_file') }}</label>
                                                    </div>
                                                    @if ($errors->has('bg_icon'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('bg_icon') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        @if(in_array('theme', $translatable_fields) || $product_category->locale == 'en')
                                            <div class="form-group row {{ $errors->has('theme') ? ' has-error' : '' }}">
                                                <label class="col-md-3 label-control">{{__('content.theme') }} </label>
                                                <div class="col-md-9">
                                                    @foreach ($product_category->available_themes as $theme_key => $theme_name)
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input {{ $readonly ?? '' }} value="{{$theme_name}}" type="radio" class="custom-control-input" id="theme_{{$theme_key}}" name="theme"
                                                                @if(old('theme') && old('theme') == $theme_name)
                                                                    checked
                                                                @elseif (empty(old('theme')) && $product_category->theme == $theme_name)
                                                                    checked
                                                                @endif>
                                                            <label class="custom-control-label" for="theme_{{$theme_key}}">{{ ucfirst($theme_name) }}</label>
                                                        </div>
                                                    @endforeach
                                                    @if ($errors->has('theme'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('theme') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    @if(in_array('notes', $translatable_fields) || $product_category->locale == 'en')
                                        <div class="form-group row {{ $errors->has('notes') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="notes">{{__('content.notes')}}</label>
                                            <div class="col-md-9">
                                                <textarea {{ $readonly ?? '' }} name="notes" class="form-control wysiwyg">{{$product_category->notes}}</textarea>
                                                @if ($errors->has('notes'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('notes') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('websites', $translatable_fields) || $product_category->locale == 'en')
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
                                    @endif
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
        </div>
    </section>

@endsection
