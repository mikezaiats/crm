@extends('templates.crm.layout')
@section('content')

<div class="card">
    <div class="card-header">
        <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset {{__('content.template')}}</h4>
        <div class="heading-elements">
            <x-language-translatable-switcher :model="$template" />
        </div>
    </div>
    <div class="card-content">
        <div class="card-body">
            <form class="form-horizontal" action="{{ route('dynamic-email-templates.update', $template->id) }}" method="POST" enctype="multipart/form-data">
                <div class="form-body">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <input name="locale" type="hidden" value="{{ $template->locale }}">

                    @if(in_array('title', $translatable_fields) || $template->locale == 'en')
                    <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.title') }}</label>
                        <div class="col-md-9">
                            <div class="input-group">
                                <input type="text" id="title" name="title" value="{{ old('title') ?? ($template->title) }}" class="form-control" placeholder="{{ __('content.title') }}">
                            </div>
                            @if ($errors->has('title'))
                            <span class="help-block">
                                <strong>{{ $errors->first('title') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if(in_array('description', $translatable_fields) || $template->locale == 'en')
                    <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.description') }}</label>
                        <div class="col-md-9">
                            <div class="input-group">
                                <textarea type="text" id="description" name="description" rows="4" class="form-control">{{ old('description') ?? ($template->description) }}</textarea>
                            </div>
                            @if ($errors->has('description'))
                            <span class="help-block">
                                <strong>{{ $errors->first('description') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if(in_array('banner_id', $translatable_fields) || $template->locale == 'en')
                    <div class="form-group row {{ $errors->has('banner') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.banner') }}</label>
                        <div class="col-md-9">
                            <div class="custom-file">
                                <input name="banner" type="file" class="custom-file-input" id="validatedCustomFile">
                                <label class="custom-file-label" for="validatedCustomFile">{{ __('content.choose_file') }}</label>
                            </div>

                            @if ($errors->has('banner'))
                            <span class="help-block">
                                <strong>{{ $errors->first('banner') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>
                    @endif

						  @if($template->banner_id)
						  <div class="form-group row {{ $errors->has('banner') ? ' has-error' : '' }}">
							  <div class="col-md-2 offset-3">
								@php $path = asset('storage/dynamic-email-templates/'. $template->banner_id ); @endphp
								  <a class='img-viewer-modal banner ' href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path  }}">
									  <span class="bg-image" style="background-image:url('{{ $path  }}')"></span>
								  </a>
							  </div>
						  </div>
						 @endif

                    <!-- add status switch yes or no -->
                    @if(in_array('status', $translatable_fields) || $template->locale == 'en')
							<div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
									<label class="col-md-3 label-control" for="accounts_limit">{{ __('content.status') }}</label>
									<div class="@error('status') is-invalid @enderror col-md-9">
										<div class="form-floating">
											<select class="form-control text-capitalize selectpicker" id="status" name="status">
													<option value="1" {{ ((old('status')=== "1" ) || ($template->status)) ? 'selected' : '' }}>{{ __('content.status_active') }}</option>
													<option value="0" {{ ((old('status')=== "0" ) || (!$template->status)) ? 'selected' : '' }}>{{ __('content.status_inactive') }}</option>
											</select>
										</div>
										@error('status')
										<div class="has-error">{{ $message }}</div>
										@enderror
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
