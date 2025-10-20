@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_affiliate_website') }} @else {{__('content.edit_affiliate_website') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('affiliate-websites.update', $affiliateWebsite->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-group row {{ $errors->has('site_name') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="site_name">{{__('content.site_url')}}</label>
                        <div class="col-md-9">
                            <input {{ $readonly ?? '' }} type="text" id="site_name" name="site_name"
                                    value="{{ (old('site_name')) ?: $affiliateWebsite->site_name }}"
                                    class="form-control">
                            @if ($errors->has('site_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('site_name') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="name">{{__('content.portal_url')}}</label>
                        <div class="col-md-9">
                            <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')) ?: $affiliateWebsite->name }}" class="form-control">
                            @if ($errors->has('name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('name') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('crm_name') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="crm_name">{{__('content.crm_url')}}</label>
                        <div class="col-md-9">
                            <input {{ $readonly ?? '' }} type="text" id="crm_name" name="crm_name" value="{{ (old('crm_name')) ?: $affiliateWebsite->crm_name }}" class="form-control">
                            @if ($errors->has('crm_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('crm_name') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('aliases') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="aliases">
                            {{__('content.aliases')}}<br/>
                            <span class="small">{{__('content.comma_separated')}}</span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" id="aliases" name="aliases" value="{{ (old('aliases')) ?: implode(',', (array) $affiliateWebsite->aliases) }}" class="form-control">
                            @if ($errors->has('aliases'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('aliases') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('regulation_entity_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="regulation_entity_id">{{__('content.entity') }}  </label>
                        <div class="col-md-9">
                            <select {{ $readonly ?? '' }} name="regulation_entity_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.entity') }}" title="{{ __('content.entity') }}">
                                <option value="">{{ __('content.entity') }}</option>
                                @foreach ($regulationEntities as $entityId => $entityName)
                                    <option
                                    @if(old('regulation_entity_id') == $entityId)
                                        selected
                                    @elseif ( $affiliateWebsite->regulation_entity_id ==  $entityId)
                                        selected
                                    @endif
                                    value="{{ $entityId }}">{{ $entityName }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('regulation_entity_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('regulation_entity_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('iso') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="iso">{{__('content.iso')}}</label>
                        <div class="col-md-9">
                            <input {{ $readonly ?? '' }} type="text" id="iso" name="iso" value="{{ (old('iso')) ?: $affiliateWebsite->iso }}" class="form-control">
                            @if ($errors->has('iso'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('iso') }}</strong>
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
