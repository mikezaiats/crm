@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset ($readOnly) {{ __('content.show') }} {{ __('content.popular_instrument') }} @else {{ __('content.edit') }}  @endisset
                        </h4>
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('popular-instruments.update', $popular_instrument->instrument_id) }}" method="POST"
                                  enctype="multipart/form-data">
                                <div class="form-body">
                                    {{ csrf_field() }}
                                    {{ method_field('PUT') }}

                                    <input name="id" type="hidden" value="{{ $popular_instrument->instrument_id }}">
                                    <div class="form-group row {{ $errors->has('instrument_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="deposit_fees">{{ __('content.instrument') }}</label>
                                        <div class="col-md-9">
                                            <select name="instrument_id" id="instrument_id"
                                                    class="form-control selectpicker"
                                                    data-live-search="true" data-live-search-placeholder="{{ __('content.instrument') }}"
                                                    title="{{ __('content.instrument') }}">
                                                <option value="">{{ __('content.instrument') }}</option>
                                                @foreach ($instruments as $id => $name)
                                                    <option value="{{$id}}"
                                                            @if ($id == $popular_instrument->instrument_id) selected @endif>{{$name}}</option>
                                                @endforeach
                                            </select>

                                            @error('instrument_id')
                                            <span class="help-block">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                                @if (!$readOnly)
                                    <div class="form-actions">
                                        <div class="row">
                                            <div class="offset-md-3 col-md-9">
                                                <button type="submit"
                                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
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
