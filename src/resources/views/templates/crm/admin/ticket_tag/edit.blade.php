@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset {{__('content.ticket_tags')}}</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$ticket_tag"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('ticket-tags.update', $ticket_tag->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <input name="locale" type="hidden" value="{{ $ticket_tag->locale }}">

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="name" name="name" value="{{ old('name') ?? ($ticket_tag->name) }}" class="form-control" placeholder="{{ __('content.name') }}">
                                </div>
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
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
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


