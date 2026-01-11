    <div class="form-group row">
        <label class="label-control col-md-12" for="user_name">{{__('content.user_name')}}</label>
        <div class="col-md-12">
            <input type="text" readonly id="user_name" name="account_type" value="{{ $user->getUserHolderName() }}" class="form-control" disabled>
        </div>
    </div>

    @if(!empty($user->email))
        <div class="form-group row">
            <label class="col-md-12 label-control" for="email">{{ __('content.email') }}</label>
            <div class="col-md-12">
                <input disabled readonly type="text" name="email" class="form-control"  placeholder="{{ __('content.email_address') }}" value="{{ $user->email }}"/>
            </div>
        </div>
    @endif

    @if(!empty($user->gender))
        <div class="form-group row">
            <label class="col-md-12 label-control" for="gender">{{ __('content.gender') }}</label>
            <div class="col-md-12">
                @foreach($genders as $gender)
                    <div class="custom-control custom-radio custom-control-inline">
                        <input disabled id="{{$gender->name}}" class="custom-control-input" type="radio" name="gender" value="{{$gender->id}}"
                               @if ($user->gender_id == $gender->id)
                               checked
                            @endif
                        />
                        <label class="custom-control-label" for="{{$gender->name}}"> {{ $gender->name }}</label>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if(!empty($user->phone))
        <div class="form-group row">
            <label class="col-md-12 label-control" for="phone_number">{{ __('content.phone_number') }}</label>
            <div class="col-md-12">
                <div class="input-group double-input">
                    @if ($user->phone)
                        @php
                            $phone = explode("-", $user->phone);
                            $post_code = $phone[0] ?? '';
                            $phon_number = $phone[1] ?? '';
                        @endphp
                    @endif
                    <input disabled type="text" value="{{ ($post_code??'') }}" class="form-control w-30" name="post_code" placeholder="{{ __('content.post_code') }}">
                    <input disabled type="text" value="{{ ($phon_number??'') }}" class="form-control w-70" name="phone_number" placeholder="{{ __('content.phone_number') }}">
                </div>
            </div>
        </div>
    @endif

    @if($user->userExtra )
        @if($user->userExtra->userTitle)
            <div class="form-group row">
                <label class="col-md-12 label-control" for="user_title">{{ __('content.user_title') }}</label>
                <div class="col-md-12">
                    @foreach($userTitles as $title)
                        <div class="custom-control custom-radio custom-control-inline">
                            <input disabled id="{{$title->id}}" class="custom-control-input" type="radio" name="title" value="{{$title->id}}"
                                   @if($user->userExtra->userTitle->id == $title->id) checked @endif
                            />
                            <label class="custom-control-label" for="{{$title->id}}"> {{ $title->name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($user->userExtra->maritalStatus)
            <div class="form-group row">
                <label class="col-md-12 label-control" for="marital_status">{{ __('content.marital_status') }}</label>
                <div class="col-md-12">
                    @foreach($maritalStatuses as $status)
                        <div class="custom-control custom-radio custom-control-inline">
                            <input disabled id="{{$status->id}}" class="custom-control-input" type="radio" name="status" value="{{$status->id}}"
                                   @if($user->userExtra->maritalStatus->id == $status->id) checked @endif
                                   />
                            <label class="custom-control-label" for="{{$status->id}}"> {{ $status->status }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($user->userExtra->academic_qualification)
            <div class="form-group row">
                <label class="col-md-12 label-control" for="academic_qualification">{{ __('content.academic_qualification') }}</label>
                <div class="col-md-12">
                    <input disabled type="text" name="academic_qualification" class="form-control"  placeholder="{{ __('content.academic_qualification') }}" value="{{ (old('academic_qualification')) ?: $user->userExtra->academic_qualification }}"/>
                </div>
            </div>
        @endif

        @if(!empty($user->birthdate))
            <div class="form-group row">
                <label class="col-md-12 label-control" for="birthdate">{{ __('content.birthdate') }}</label>
                <div class="col-md-12">
                    <input disabled type="text" name="birthdate" class="form-control" placeholder="YYYY-MM-DD"
                           value="{{ (old('birthdate')) ?:  date('Y-F-d', strtotime($user->birthdate)) }}"/>
                </div>
            </div>
        @endif

        @if($user->userExtra?->passport_id)
            <div class="form-group row">
                <label for="passport_id" class="col-md-12 label-control">{{ __('content.passport_id') }}</label>
                <div class="col-md-12">
                    <input name="passport_id" disabled type="text" value="{{ $user->userExtra?->passport_id }}" class="form-control" />
                </div>
            </div>
        @endif

        @if ($user->userExtra->residency_number)
            <div class="form-group row">
                <label for="residency_number" class="col-md-12 label-control">{{ __('content.residency_number') }}</label>
                <div class="col-md-12">
                    <input name="residency_number" disabled type="text" value="{{ $user->userExtra->residency_number }}" class="form-control" />
                </div>
            </div>
        @endif

        @if($user->userExtra?->id_number)
            <div class="form-group row">
                <label for="id_number" class="col-md-12 label-control">{{ __('content.id_number') }}</label>
                <div class="col-md-12">
                    <input name="id_number" disabled type="text" value="{{ $user->userExtra?->id_number }}" class="form-control" />
                </div>
            </div>
        @endif

        @if ($user->userExtra->document_number)
            <div class="form-group row">
                <label for="document_number" class="col-md-12 label-control">{{ __('content.id_card_number') }}</label>
                <div class="col-md-12">
                    <input name="document_number" disabled type="text" value="{{ $user->userExtra->document_number }}" class="form-control" />
                </div>
            </div>
        @endif

        @if ($user->userExtra->place_of_issue)
            <div class="form-group row">
                <label for="place_of_issue" class="col-md-12 label-control">{{ __('content.place_of_issue') }}</label>
                <div class="col-md-12">
                    <input name="place_of_issue" disabled type="text" value="{{ $user->userExtra->place_of_issue }}" class="form-control" />
                </div>
            </div>
        @endif

        @if ($user->userExtra->date_of_issu)
            <div class="form-group row ">
                <label for="date_of_issue" class="col-sm-12 label-control">{{ __('content.date_of_issue') }}</label>
                <div class="col-md-12">
                    <input disabled type="date" name="date_of_issue" class="form-control" value="{{ $user->userExtra->date_of_issue }}"/>
                </div>
            </div>
        @endif

        @if ($user->userExtra->expiry_date)
            <div class="form-group row ">
                <label for="expiry_date" class="col-sm-12 label-control">{{ __('content.expiry_date') }}</label>
                <div class="col-md-12">
                    <input disabled type="date" name="expiry_date" class="form-control" value="{{ $user->userExtra->expiry_date }}"/>
                </div>
            </div>
        @endif
    @endif

    @if(!empty($user->birthdate))
        <div class="form-group row">
            <label class="col-md-12 label-control" for="birthdate">{{ __('content.birthdate') }}</label>
            <div class="col-md-12">
                <input disabled type="text" name="birthdate" class="form-control" placeholder="YYYY-MM-DD"
                       value="{{ (old('birthdate')) ?:  date('Y-F-d', strtotime($user->birthdate)) }}"/>
            </div>
        </div>
    @endif

    @if(!empty($user->country_id))
        <div class="form-group row">
            <label for="country_id" class="col-md-12 label-control">{{ __('content.country') }}</label>
            <div class="col-md-12">
                <input name="country_id" disabled type="text" value="{{ $user->country->name }}" class="form-control" />
            </div>
        </div>
    @endif

    @if(!empty($user->citizenship_id))
        <div class="form-group row">
            <label for="citizenship_id" class="col-md-12 label-control">{{ __('content.citizenship') }}</label>
            <div class="col-md-12">
                <input name="citizenship_id" disabled type="text" value="{{ $user->userCitizenship->name }}" class="form-control" />
            </div>
        </div>
    @endif


    @if(!empty($user->city))
        <div class="form-group row">
            <label for="city" class="col-md-12 label-control">{{ __('content.city') }}</label>
            <div class="col-md-12">
                <input name="city" disabled type="text" value="{{ $user->city }}" class="form-control" />
            </div>
        </div>
    @endif

    @if(!empty($user->address))
        <div class="form-group row">
            <label for="address" class="col-md-12 label-control">{{ __('content.address') }}</label>
            <div class="col-md-12">
                <input disabled type="text" name="address" class="form-control"  placeholder="{{ __('content.address') }}" value="{{ (old('address')) ?: $user->address }}"/>
            </div>
        </div>
    @endif

