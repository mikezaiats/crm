@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset {{__('content.category_tiers')}} {{__('content.for')}} {{$instrumentCategoryTier->instrumentCategory->name}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('instrument-category-tiers.update', $instrumentCategoryTier->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <div class="form-group row @error('instrument_category_id') is-invalid @enderror">
                            <label class="col-md-3 label-control"
                                   for="instrument_category_id">{{__('content.instrument_category')}}</label>
                            <div class="col-md-9">
                                <select id="instrument_category_id"
                                        name="instrument_category_id"
                                        class="form-control selectpicker"
                                        data-live-search="true"
                                        data-live-search-placeholder="{{__('content.instrument_category')}}"
                                        title="{{__('content.instrument_category')}}">
                                    <option value="">{{ __('content.category') }}</option>
                                    @foreach($instrumentCategories as $id => $name)
                                        <option value="{{$id}}"
                                            @selected($instrumentCategoryTier->instrument_category_id == $id)>
                                            {{$name}}
                                        </option>
                                    @endforeach
                                </select>

                                @error('instrument_category_id')
                                <span class="help-block">
													<strong>{{ $message }}</strong>
												</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row @error('volume_from') has-error @enderror">
                            <label class="col-md-3 label-control" for="volume_from">{{ __('content.volume_from') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="volume_from" name="volume_from" value="{{ old('name') ?? ($instrumentCategoryTier->volume_from) }}" class="form-control" placeholder="{{ __('content.volume_from') }}">
                                </div>
                                @error('volume_from')
                                <span class="help-block">
                                    <strong>{{ $errors->first('volume_from') }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row @error('volume_to') has-error @enderror">
                            <label class="col-md-3 label-control" for="volume_to">{{ __('content.volume_to') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="volume_to" name="volume_to" value="{{ old('name') ?? ($instrumentCategoryTier->volume_to) }}" class="form-control" placeholder="{{ __('content.volume_to') }}">
                                </div>
                                @error('volume_to')
                                <span class="help-block">
                                    <strong>{{ $errors->first('volume_to') }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row @error('max_leverage') has-error @enderror">
                            <label class="col-md-3 label-control" for="max_leverage">{{ __('content.max_leverage') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="max_leverage" name="max_leverage" value="{{ old('name') ?? ($instrumentCategoryTier->max_leverage) }}" class="form-control" placeholder="{{ __('content.max_leverage') }}">
                                </div>
                                @error('max_leverage')
                                <span class="help-block">
                                    <strong>{{ $errors->first('max_leverage') }}</strong>
                                </span>
                                @enderror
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
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


