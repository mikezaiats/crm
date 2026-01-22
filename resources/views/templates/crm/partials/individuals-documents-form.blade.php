
<div class="form-group row {{ $errors->has('front_id') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control">{{ __('content.id_front') }}</label>
    <div class="col-md-9">
        <div class="custom-file">
            <input type="file" id="front_id" name="front_id" value="{{ old('front_id')}}" class="custom-file-input">
            <label class="custom-file-label" for="front_id">{{ __('content.choose_file') }}</label>
        </div>
        @if ($errors->has('front_id'))
            <span class="help-block">
                <strong>{{ $errors->first('front_id') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('back_id') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control">{{ __('content.id_back') }}</label>
    <div class="col-md-9">
        <div class="custom-file">
            <input type="file" id="back_id" name="back_id" value="{{ old('back_id')}}" class="custom-file-input">
            <label class="custom-file-label" for="back_id">{{ __('content.choose_file') }}</label>
        </div>
        @if ($errors->has('back_id'))
            <span class="help-block">
                <strong>{{ $errors->first('back_id') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('residence') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control">{{ __('content.residence') }}</label>
    <div class="col-md-9">
        <div class="custom-file">
            <input type="file" id="residence" name="residence" value="{{ old('residence')}}" class="custom-file-input">
            <label class="custom-file-label" for="residence">{{ __('content.choose_file') }}</label>
        </div>
        @if ($errors->has('residence'))
            <span class="help-block">
                <strong>{{ $errors->first('residence') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row">
    <div class="offset-md-3 col-md-9">
        @if ($user->can('approved-account'))
            <x-button outlined color="dark" type="submit" class="btn-loading">{{ __('content.request') }}</x-button>
        @else
            <x-button approved color="dark" type="submit" class="btn-loading">{{ __('content.update') }}</x-button>
        @endif
    </div>
</div>


