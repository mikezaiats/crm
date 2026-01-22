@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset {{__('content.template')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('campaign-templates.update', $campaign_template->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="name" name="name" value="{{ old('name') ?? ($campaign_template->name) }}" class="form-control" placeholder="{{ __('content.name') }}">
                                </div>
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.type') }}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="type_register" class="custom-control-input" type="radio" name="type" value="1"
                                        @if (old('type') == 1 || ( empty(old('type')) && $campaign_template->type == 1 ) )
                                        checked
                                        @endif
                                    />
                                    <label class="custom-control-label" for="type_register"> {{ __('content.register') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="type_contact_us" class="custom-control-input" type="radio" name="type" value="2"
                                    @if (old('type') == 2 || ( empty(old('type')) && $campaign_template->type == 2 ) )
                                        checked
                                        @endif
                                    />
                                    <label class="custom-control-label" for="type_contact_us"> {{ __('content.contact_us') }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.description') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <textarea type="text" id="description" name="description" rows="4" class="form-control" placeholder="{{ __('content.description') }}">{{ old('description') ?? ($campaign_template->description) }}</textarea>
                                </div>
                                @if ($errors->has('description'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('description') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('thumbnail') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.thumbnail') }}</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input name="thumbnail" type="file" class="custom-file-input" id="validatedCustomFile" >
                                    <label class="custom-file-label" for="validatedCustomFile">{{ __('content.choose_file') }}</label>
                                </div>

                                @if ($errors->has('thumbnail'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('thumbnail') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if($campaign_template->thumbnail)
                            <div class="form-group row {{ $errors->has('thumbnail') ? ' has-error' : '' }}">
                                <div class="col-md-2 offset-3">
                                    <a class='img-viewer-modal thumbnail ' href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ asset($campaign_template->thumbnail ? ('storage/campaign/'. $campaign_template->thumbnail ) : 'templates/crm/default/imgs/campaign/image-placeholder.png') }}">
                                        <span  class="bg-image"style="background-image:url('{{asset($campaign_template->thumbnail ? ('storage/campaign/'. $campaign_template->thumbnail ) : 'templates/crm/default/imgs/campaign/image-placeholder.png') }}')"></span>
                                    </a>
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
