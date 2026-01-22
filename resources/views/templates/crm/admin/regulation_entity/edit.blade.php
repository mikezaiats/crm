@extends('templates.crm.layout')
@section('content')


    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_regulation_entity') }} @else {{__('content.edit_regulation_entity') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$regulationEntity"/>
            </div>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('regulation-entities.update', $regulationEntity->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <input name="locale" type="hidden" value="{{ $regulationEntity->locale }}">

                    @if(in_array('name', $translatable_fields) || $regulationEntity->locale == 'en')
                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name') }}  </label>
                            <div class="col-md-9">
                                <input type="text" name="name" id="name" value="{{ old('name') ?? $regulationEntity->name }}"  class="form-control"/>
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if(in_array('description', $translatable_fields) || $regulationEntity->locale == 'en')
                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                   for="description">{{__('content.description') }}  </label>
                            <div class="col-md-9">
                                <textarea id="description" name="description" class="form-control wysiwyg-no-tool"
                                          rows="5">{{ old('description' , $regulationEntity->description) }}</textarea>
                                @if ($errors->has('description'))
                                    <span class="help-block">
                                                <strong>{{ $errors->first('description') }}</strong>
                                            </span>
                                @endif
                            </div>
                        </div>
                    @endif

                @if(in_array('country_ids', $translatable_fields) || $regulationEntity->locale == 'en')
                        <div class="form-group row {{ $errors->has('country_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.countries') }}  </label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} name="country_ids[]" id="country_ids" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.countries')}}" title="{{__('content.countries')}}" multiple data-actions-box="true">
                                    <option value="">{{ __('content.countries') }}</option>
                                    @foreach ($countries as $country_key => $country_name)
                                        <option value="{{$country_key}}"
                                            @if ($regulationEntity->country_ids && in_array($country_key, $regulationEntity->country_ids)) selected @endif
                                            >{{$country_name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('country_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('country_ids') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if (count($regulationEntities) > 0)
                        <div class="form-group row @error('allowed_entities') has-error @enderror">
                            <label class="col-md-3 label-control">{{ __('content.allowed_entities') }} </label>
                            <div class="col-md-9">
                                @foreach($regulationEntities as $iso => $entity)
                                    <div class="custom-control custom-checkbox">
                                        <input {{ $readonly ?? '' }} @if (in_array($iso, $regulationEntity->allowed_entities ?? [])) checked @endif
                                               name="allowed_entities[]"
                                               value="{{ $iso }}"
                                               type="checkbox"
                                               class="custom-control-input" id="allowed_entity_{{ $iso }}">
                                        <label class="custom-control-label"
                                               for="allowed_entity_{{ $iso }}">{{ $entity }}</label>
                                    </div>
                                @endforeach

                                @error('allowed_entities')
                                    <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                    </span>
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
                </form>
            </div>
        </div>
    </div>

@endsection
