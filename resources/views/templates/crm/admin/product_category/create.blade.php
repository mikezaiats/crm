@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_product_category')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form enctype='multipart/form-data' id="product-category" class="form-horizontal"
                                  action="{{ route('product-categories.store') }}" method="POST">
                                {{ csrf_field() }}
                                <div class="form-body">

                                    <div class="form-group row">
                                        <div class="offset-md-3 col-md-9">
                                            <label
                                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.details') }}</label>
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" name="name" class="form-control" value="{{old('name')}}">
                                            @if ($errors->has('name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('slug') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="slug">{{__('content.slug')}}</label>
                                        <div class="col-md-9">
                                            <input id="slug" type="text" name="slug" class="form-control"
                                                   value={{old('slug') }} >
                                            @if ($errors->has('slug'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('slug') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div
                                        class="form-group row {{ $errors->has('parent_category_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="name">{{__('content.parent_category')}}</label>
                                        <div class="col-md-9">
                                            <select id="parent_category_id" name="parent_category_id"
                                                    value="{{ old('parent_category_id')}}"
                                                    class="form-control selectpicker"
                                                    data-live-search="true" data-live-search-placeholder="{{__('content.parent_category')}}"
                                                    title="{{__('content.parent_category')}}">
                                                <option value="">{{ __('content.parent_category') }}</option>
                                                @foreach($parent_categories as $parent_category)
                                                    <option value="{{$parent_category->id}}"
                                                            <?php if($parent_category->id == old('parent_category_id')):?>selected<?php endif;?>>{{$parent_category->name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('parent_category_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('parent_category_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="description">{{__('content.description')}}</label>
                                        <div class="col-md-9">
                                            <textarea name="description" class="form-control"
                                                      rows="5">{{old('description')}}</textarea>
                                            @if ($errors->has('description'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('description') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('body_content') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="description">{{__('content.body_content')}}</label>
                                        <div class="col-md-9">
                                            <textarea name="body_content" class="form-control"
                                                      rows="5">{{old('body_content')}}</textarea>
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
                                            <textarea name="footer_content" class="form-control"
                                                      rows="5">{{old('footer_content')}}</textarea>
                                            @if ($errors->has('footer_content'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('footer_content') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="offset-md-3 col-md-9">
                                            <label
                                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.assets') }}</label>
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('bg_banner') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="bg_banner">{{__('content.main_banner')}}</label>
                                        <div class="col-md-9">
                                            <div class="custom-file">
                                                <input type="file" id="bg_banner" name="bg_banner"
                                                       value="{{ old('bg_banner')}}" class="custom-file-input">
                                                <label class="custom-file-label"
                                                       for="bg_banner">{{ __('content.choose_file') }}</label>
                                            </div>
                                            @if ($errors->has('bg_banner'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('bg_banner') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('thumbnail') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="thumbnail">{{__('content.thumbnail')}}</label>
                                        <div class="col-md-9">
                                            <div class="custom-file">
                                                <input type="file" id="thumbnail" name="thumbnail"
                                                       value="{{ old('thumbnail')}}" class="custom-file-input">
                                                <label class="custom-file-label"
                                                       for="thumbnail">{{ __('content.choose_file') }}</label>
                                            </div>
                                            @if ($errors->has('thumbnail'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('thumbnail') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('featured') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control">{{__('content.featured') }} </label>
                                        <div class="col-md-9">

                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input value="1" type="radio" class="custom-control-input"
                                                       id="featured_yes" name="featured"
                                                       @if(old('featured')=='1') checked @endif>
                                                <label class="custom-control-label"
                                                       for="featured_yes">{{__('content.yes')}}</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input value="0" type="radio" class="custom-control-input"
                                                       id="featured_no" name="featured"
                                                       @if(old('featured')=='0') checked @endif>
                                                <label class="custom-control-label"
                                                       for="featured_no">{{__('content.no')}}</label>
                                            </div>

                                            @if ($errors->has('featured'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('featured') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="none featured_section">
                                        <div class="form-group row {{ $errors->has('order') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control"
                                                   for="order">{{__('content.order')}}</label>
                                            <div class="col-md-9">
                                                <select name="order" id="order" class="form-control selectpicker"
                                                        data-live-search="true" data-live-search-placeholder="{{__('content.order')}}"
                                                        title="{{__('content.order')}}">
                                                    <option value="">{{ __('content.order') }}</option>
                                                    @for ($i=1 ; $i <= $cat_count; $i++)
                                                        <option value="{{ $i }}"
                                                                @if(old('order') == $i) selected @endif >{{ $i }}</option>
                                                    @endfor
                                                </select>
                                                @if ($errors->has('order'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('order') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-group row {{ $errors->has('bg_icon') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control"
                                                   for="bg_icon">{{__('content.icon')}}</label>
                                            <div class="col-md-9">
                                                <div class="custom-file">
                                                    <input type="file" id="bg_icon" name="bg_icon"
                                                           value="{{ old('bg_icon')}}" class="custom-file-input">
                                                    <label class="custom-file-label"
                                                           for="bg_icon">{{ __('content.choose_file') }}</label>
                                                </div>
                                                @if ($errors->has('bg_icon'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('bg_icon') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-group row {{ $errors->has('theme') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control">{{__('content.theme') }} </label>
                                            <div class="col-md-9">
                                                @foreach ($available_themes as $theme_key => $theme_name)
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input {{ $readonly ?? '' }} value="{{$theme_name}}"
                                                               type="radio" class="custom-control-input"
                                                               id="theme_{{$theme_key}}" name="theme"
                                                               @if(old('theme') && old('theme') == $theme_name)
                                                                   checked
                                                            @endif>
                                                        <label class="custom-control-label"
                                                               for="theme_{{$theme_key}}">{{ ucfirst($theme_name) }}</label>
                                                    </div>
                                                @endforeach
                                                @if ($errors->has('theme'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('theme') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('notes') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="notes">{{__('content.notes')}}</label>
                                        <div class="col-md-9">
                                            <textarea name="notes"
                                                      class="wysiwyg form-control">{{old('notes')}}</textarea>
                                            @if ($errors->has('notes'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('notes') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                        <label
                                            class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                        <div class="col-md-9">
                                            @foreach($all_websites as $website)
                                                <div class="custom-control custom-checkbox">
                                                    <input name="websites[]" value="{{$website->id}}" type="checkbox"
                                                           class="custom-control-input" id="websites_{{$website->id}}"
                                                           @if (old('websites'))
                                                               @if (in_array($website->id, old('websites')))
                                                                   checked
                                                           @endif
                                                           @else
                                                               checked
                                                        @endif
                                                    >
                                                    <label class="custom-control-label"
                                                           for="websites_{{$website->id}}">{{$website->site_name}}</label>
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
                                            <button type="submit"
                                                    class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

