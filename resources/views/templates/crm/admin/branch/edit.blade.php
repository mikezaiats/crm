@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset  {{__('content.branch') }} </h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$branch"/>
            </div>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form id="create-api_keys" class="form-horizontal" action="{{ route('branches.update', $branch->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{method_field("PUT")}}

                    <input name="locale" type="hidden" value="{{ $branch->locale }}">

                    <div class="form-body">
                        @if(in_array('name', $translatable_fields) || $branch->locale == 'en')
                            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                <div class="col-md-9">
                                    <input type="text" id="name" name="name" value="{{ old('name') ?? $branch->name }}" class="form-control">
                                    @if ($errors->has('name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('websites', $translatable_fields) || $branch->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @foreach($websites as $website)
                                        <div class="custom-control custom-checkbox">
                                            <input name="websites[]" value="{{$website->id}}" type="checkbox"
                                                class="custom-control-input" id="websites_{{$website->id}}"
                                                    @if (old('websites'))
                                                        @if (in_array($website->id, old('websites')))
                                                            checked
                                                        @endif
                                                    @elseif(in_array($website->id, $branch->websites))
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

