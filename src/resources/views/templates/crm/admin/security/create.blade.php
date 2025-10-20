@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create') }} {{ __('content.securities') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('securities.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control" placeholder="{{ __('content.name') }}">
                                </div>
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row @error('symbol_group_ids') has-error @enderror">
                            <label class="col-md-3 label-control" for="symbol_group_id">{{__('content.related_symbol_groups')}}</label>
                            <div class="col-md-9">
                                <select multiple id="symbol_group_id" name="symbol_group_ids[]" class="form-control selectpicker"

                                        data-live-search="true" data-live-search-placeholder="{{__('content.symbol_group')}}"
                                        title="{{__('content.symbol_group')}}" data-actions-box="true">

                                    @forelse ($symbol_groups as $value => $label)
                                        <option @if (old('symbol_group_id') == $value) selected @endif value="{{$value}}">
                                            {{$label}}
                                        </option>
                                    @empty
                                        <option value="">{{ __('content.no_available_groups') }}</option>
                                    @endforelse

                                </select>
                                @error('symbol_group_ids')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-sm-3 col-xs-12"></label>
                            <div class="col-md-9">
                                <div class="custom-control custom-checkbox">
                                    <input <?php if (old('exchangeable')):?>checked <?php endif;?> type="checkbox" value="1" class="custom-control-input" name="exchangeable" id="exchangeable">
                                    <label class="custom-control-label" for="exchangeable">{{ __('content.exchangeable') }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
