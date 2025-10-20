<div class="card">
    <div class="card-header">
        <h4 class="card-title">
            {{ __('content.application_classification') }}
        </h4>
    </div>

    <div class="card-body pt-0">
        <form id="app-classification" class="form-horizontal" action="{{ route('app-classifications.store') }}" method="POST">
            <div class="form-body">
                @csrf
                <input type="hidden" name="application_id" value="{{ $application->id }}" />
                <div class="form-group row {{ $errors->has('classification_option_id') ? ' has-error' : '' }}">
                    <div class="col-12">
                        <select {{ $readonly ?? '' }} name="classification_option_id" id="classification_option_id"
                            class="form-control selectpicker"
                            data-live-search="true" data-live-search-placeholder="{{ __('content.classification_option') }}"
                            title="{{ __('content.classification_option') }}">
                            <option value="">{{ __('content.classification_option') }}</option>
                            @foreach ($classification_options as $o_id => $o_name)
                                <option value="{{$o_id}}" @if ($application->applicationClassification?->classification_option_id == $o_id) selected @endif>
                                    {{$o_name}}
                                </option>
                            @endforeach
                        </select>
                        @if ($errors->has('classification_option_id'))
                            <span class="help-block">
                                {{ $errors->first('classification_option_id') }}
                            </span>
                        @endif
                    </div>
                </div>
                @if (!$readonly)
                    <div class="form-group row mb-0">
                        <div class="col-12">
                            <button type="submit" class="btn btn-sm btn-dark btn-loading">{{ __('content.update') }}</button>
                        </div>
                    </div>
                @endif
            </div>
        </form>
    </div>
</div>
