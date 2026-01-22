@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.affiliate_website_configuration_details') }} @else {{__('content.affiliate_website_configuration_edit') }} @endisset</h4>
                        <div class="heading-elements">
                            <x-language-translatable-switcher :model="$affiliateWebsiteConfig"/>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('affiliate-website-translatable-configs.update', $affiliateWebsiteConfig->id) }}" method="POST" enctype="multipart/form-data">
                                <div class="form-body">
                                    {{ csrf_field() }}
                                    {{ method_field('PUT') }}

                                    <input name="locale" type="hidden" value="{{ $affiliateWebsiteConfig->locale }}">

                                    @if(in_array('affiliate_website_id', $translatable_fields) || $affiliateWebsiteConfig->locale == 'en')
                                        <div class="form-group row {{ $errors->has('affiliate_website_id') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="affiliate_website_id">{{__('content.affiliate_websites')}}</label>
                                            <div class="col-md-9">
                                                <select {{ $readonly ?? '' }} id="affiliate_website_id" name="affiliate_website_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.affiliate_websites')}}" title="{{__('content.affiliate_websites')}}">
                                                    <option value="">{{ __('content.affiliate_websites') }}</option>
                                                    @foreach($affiliate_websites as $aff)
                                                        <option value="{{$aff->id}}"
                                                            @if (old('affiliate_website_id') == $aff->id)
                                                                selected
                                                            @elseif($affiliateWebsiteConfig->affiliate_website_id == $aff->id)
                                                                selected
                                                            @endif>
                                                            {{$aff->name}}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('affiliate_website_id'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('affiliate_website_id') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('key', $translatable_fields) || $affiliateWebsiteConfig->locale == 'en')
                                        <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="key">{{__('content.key')}}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} type="text" id="key" name="key" value="{{ (old('key')) ?? $affiliateWebsiteConfig->key }}" class="form-control">
                                                @if ($errors->has('key'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('key') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('value', $translatable_fields) || $affiliateWebsiteConfig->locale == 'en')
                                        <div class="form-group row {{ $errors->has('value') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="value">{{__('content.value')}}</label>
                                            <div class="col-md-9">
                                                @if (in_array($affiliateWebsiteConfig->type, ['textarea', 'wysiwyg']))
                                                    <textarea rows="4" {{ $readonly ?? '' }} id="value" name="value" class="form-control @if ($affiliateWebsiteConfig->type == 'wysiwyg') wysiwyg @endif">{{old('value') ?? $affiliateWebsiteConfig->value}}</textarea>
                                                @elseif (in_array($affiliateWebsiteConfig->type, ['file']))
                                                    <input {{ $readonly ?? '' }} type="{{$affiliateWebsiteConfig->type}}" id="value" name="value" class="form-control">
                                                    @php $img_path = asset('storage/uploads/'.$affiliateWebsiteConfig->value); @endphp
                                                    @if ($affiliateWebsiteConfig->value)
                                                        <img src="{{ $img_path }}" class="img-thumbnail icon mt-1">
                                                    @endif
                                                @else
                                                    <input {{ $readonly ?? '' }} type="{{$affiliateWebsiteConfig->type}}" id="value" name="value" value="{{ (old('value')) ?? $affiliateWebsiteConfig->value }}" class="form-control">
                                                @endif

                                                @if ($errors->has('value'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('value') }}</strong>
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
