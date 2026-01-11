<div class="tab-pane fade" id="pills-ib" role="tabpanel" aria-labelledby="pills-ib-tab">
    <form id="create-contact-ib" class="form-horizontal" action="{{ route('contacts.store') }}" method="POST"
        enctype="multipart/form-data">
        <div class="form-body">
            {{ csrf_field() }}
            <input value="ib" type="hidden" id="contact_category_ib" name="contact_category">

            <div class="form-group row {{ $errors->has('file') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="file">{{ __('content.attach_sheet') }}
                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                        title="{{ __('content.you_can_attach_CSV_sheet') }}"></i>
                </label>
                <div class="col-md-9">
                    <div class="custom-file">
                        <input type="file" id="file" name="file" value="{{ old('file') }}"
                            class="custom-file-input">
                        <label class="custom-file-label" for="file">{{ __('content.choose_file') }}</label>
                    </div>
                    @if ($errors->has('file'))
                        <span class="help-block">
                            <strong>{{ $errors->first('file') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <hr>

            <div class="form-group row {{ $errors->has('bio') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="bio">{{ __('content.bio') }}</label>
                <div class="col-md-9">
                    <textarea rows="4" id="bio" name="bio" class="form-control">{{ old('bio') }}</textarea>
                    @if ($errors->has('bio'))
                        <span class="help-block">
                            <strong>{{ $errors->first('bio') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('first_name') ? ' has-error' : '' }} ">
                <label class="col-md-3 label-control" for="first_name">{{ __('content.first_name') }}</label>
                <div class="col-md-9">
                    <div class="input-group double-input">
                        <input type="text" value="{{ old('first_name') ?? '' }}" class="form-control"
                            name="first_name">
                    </div>
                    @if ($errors->has('first_name'))
                        <span class="help-block">
                            <strong>{{ $errors->first('first_name') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('last_name') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="last_name">{{ __('content.last_name') }}</label>
                <div class="col-md-9">
                    <div class="input-group double-input">
                        <input type="text" value="{{ old('last_name') ?? '' }}" class="form-control"
                            name="last_name">
                    </div>
                    @if ($errors->has('last_name'))
                        <span class="help-block">
                            <strong>{{ $errors->first('last_name') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('gender') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="gender">{{ __('content.gender') }}</label>
                <div class="col-md-9">
                    @foreach ($genders as $gender)
                        <div class="custom-control custom-radio custom-control-inline">
                            <input {{ $readonly ?? '' }} id="ib-{{ $gender->name }}" class="custom-control-input"
                                type="radio" name="gender" value="{{ $gender->id }}"
                                @if (old('gender') && old('gender') == $gender->id) checked @endif />
                            <label class="custom-control-label" for="ib-{{ $gender->name }}">
                                {{ $gender->name }}</label>
                        </div>
                    @endforeach
                    @if ($errors->has('gender'))
                        <span class="help-block">
                            <strong>{{ $errors->first('gender') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
                <div class="col-md-9">
                    <input type="text" id="email" name="email" value="{{ old('email') }}"
                        class="form-control" />
                    @if ($errors->has('email'))
                        <span class="help-block">
                            {{ $errors->first('email') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('phone') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="phone">{{ __('content.phone_number') }}</label>
                <div class="col-md-9">
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                        class="form-control" />
                    @if ($errors->has('phone'))
                        <span class="help-block">
                            {{ $errors->first('phone') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('country') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="country">{{ __('content.country') }}</label>
                <div class="col-md-9">
                    <select id="country" name="country" class="form-control selectpicker" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.country') }}"
                        title="{{ __('content.country') }}">
                        <option value=''>{{ __('content.country') }}</option>
                        <option value='-'>{{ __('content.remove_selection') }}</option>
                        @foreach ($countries as $coun)
                            <option value="{{ $coun->name }}" @if (old('country') == $coun->name) selected @endif>
                                {{ $coun->name }}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('country'))
                        <span class="help-block">
                            {{ $errors->first('country') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('city') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="city">{{ __('content.city') }}</label>
                <div class="col-md-9">
                    <input type="text" id="city" name="city" value="{{ old('city') }}"
                        class="form-control" />
                    @if ($errors->has('city'))
                        <span class="help-block">
                            <strong>{{ $errors->first('city') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('address') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="address">{{ __('content.address') }}</label>
                <div class="col-md-9">
                    <input type="text" id="address" name="address" value="{{ old('address') }}"
                        class="form-control" />
                    @if ($errors->has('address'))
                        <span class="help-block">
                            <strong>{{ $errors->first('address') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('channels') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="channels">{{ __('content.channels') }}</label>
                <div class="col-md-9">
                    <input type="text" id="channels" name="channels" value="{{ old('channels') }}"
                        class="form-control" />
                    @if ($errors->has('channels'))
                        <span class="help-block">
                            <strong>{{ $errors->first('channels') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('social_links') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="social_links">{{ __('content.social_links') }}</label>
                <div class="col-md-9">
                    <input type="text" id="social_links" name="social_links" value="{{ old('social_links') }}"
                        class="form-control" />
                    @if ($errors->has('social_links'))
                        <span class="help-block">
                            <strong>{{ $errors->first('social_links') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('followers_count') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control"
                    for="followers_count">{{ __('content.followers_count') }}</label>
                <div class="col-md-9">
                    <input type="text" id="followers_count" name="followers_count"
                        value="{{ old('followers_count') }}" class="form-control" />
                    @if ($errors->has('followers_count'))
                        <span class="help-block">
                            <strong>{{ $errors->first('followers_count') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('company_name') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="company_name">{{ __('content.company_name') }}</label>
                <div class="col-md-9">
                    <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}"
                        class="form-control" />
                    @if ($errors->has('company_name'))
                        <span class="help-block">
                            <strong>{{ $errors->first('company_name') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('main_specialty') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="main_specialty">{{ __('content.main_specialty') }}</label>
                <div class="col-md-9">
                    <input type="text" id="main_specialty" name="main_specialty"
                        value="{{ old('main_specialty') }}" class="form-control" />
                    @if ($errors->has('main_specialty'))
                        <span class="help-block">
                            <strong>{{ $errors->first('main_specialty') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('engagement') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="engagement">{{ __('content.engagement') }}</label>
                <div class="col-md-9">
                    <input type="text" id="engagement" name="engagement" value="{{ old('engagement') }}"
                        class="form-control" />
                    @if ($errors->has('engagement'))
                        <span class="help-block">
                            <strong>{{ $errors->first('engagement') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="comment">{{ __('content.comment') }}</label>
                <div class="col-md-9">
                    <textarea id="comment" rows="10" name="comment" class="wysiwyg form-control">{{ old('comment') }}</textarea>
                    @if ($errors->has('comment'))
                        <span class="help-block">
                            <strong>{{ $errors->first('comment') }}</strong>
                        </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="form-actions">
            <div class="row">
                <div class="offset-md-3 col-md-9">
                    <button type="submit"
                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                </div>
            </div>
        </div>
    </form>
</div>
