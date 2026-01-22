@extends('templates.crm.layout')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset  {{__('content.sub_branch') }} </h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$contactDetail"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-api_keys" class="form-horizontal" action="{{ route('contact-branch-details.update', $contactDetail->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{method_field("PUT")}}
                    <input name="locale" type="hidden" value="{{ $contactDetail->locale }}">

                    <div class="form-body">
                        @if(in_array('branch_id', $translatable_fields) || $contactDetail->locale == 'en')
                            <div class="form-group row {{ !$errors->has('branch_id') ?: ' has-error' }}">
                                <label class="col-md-3 label-control" for="department">{{__('content.main_branches')}}</label>
                                <div class="col-md-9">

                                    <select id="branch_id" name="branch_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.main_branches')}}" title="{{__('content.main_branches')}}">
                                        @foreach($branches as $branch)
                                            <option value="{{json_encode(['id' => $branch->id ,'type' => $branch::class])}}" @if($contactDetail->branch->id == $branch->id && $contactDetail->branch::class == $branch::class) selected @endif>{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('branch_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('branch_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('key', $translatable_fields) || $contactDetail->locale == 'en')
                            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="key">{{__('content.key')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="key" name="key"
                                        value="{{ old('key') ?? $contactDetail->key }}"
                                        class="form-control">
                                    @if ($errors->has('key'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('key') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('value', $translatable_fields) || $contactDetail->locale == 'en')
                            <div class="form-group row {{ $errors->has('value') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="value">{{__('content.value')}}</label>
                                <div class="col-md-9">
                                    <input type="text" id="value" name="value"
                                        value="{{ old('value') ?? $contactDetail->value }}" class="form-control">
                                    @if ($errors->has('value'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('value') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit"
                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
