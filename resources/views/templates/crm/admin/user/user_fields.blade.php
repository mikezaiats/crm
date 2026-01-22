@php
    $values = [];
    $is_edit = 0;
    foreach(['id','first_name','last_name','email','gender','birthdate','phone','city','address','country_id','role_id','profile_pic','verified'] as $field){
        if(old($field) || !isset($user)){
            $values[$field] = old($field);
        }else{
            $values[$field] = $user->$field;
            $is_edit = 1;
        }
    }
@endphp

<div class="form-group row {{ $errors->has('first_name') || $errors->has('last_name') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
    <div class="col-md-5">
        <input type="text" id="first_name" name="first_name" placeholder="{{__('content.first_name')}}" value="{{$values['first_name']}}" class="form-control" {{ $readonly ?? '' }}/>
        @if ($errors->has('first_name'))
            <span class="help-block">
                <strong>{{ $errors->first('first_name') }}</strong>
            </span>
        @endif
    </div>
    <div class="col-md-4">
        <input type="text" id="last_name" name="last_name" placeholder="{{__('content.last_name')}}" value="{{$values['last_name']}}" class="form-control" {{ $readonly ?? '' }}/>
        @if ($errors->has('last_name'))
            <span class="help-block">
                <strong>{{ $errors->first('last_name') }}</strong>
            </span>
         @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="email">{{__('content.email')}}</label>
    <div class="col-md-9">
        <input type="text" id="email" name="email" value="{{$values['email']}}" class="form-control" {{ $readonly ?? '' }}/>
        @if ($errors->has('email'))
            <span class="help-block">
                {{ $errors->first('email') }}
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('gender_id') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="gender_id">{{ __('content.gender') }}</label>
    <div class="col-md-9">
        @foreach($genders as $gender)
            <div class="custom-control custom-radio custom-control-inline">
                <input id="{{$gender->name}}" class="custom-control-input" type="radio" name="gender_id" value="{{$gender->id}}"
                @if (old('gender_id') && old('gender_id') == $gender->id)
                    checked
                @elseif ($user->gender_id == $gender->id)
                    checked
                @endif
                />
                <label class="custom-control-label" for="{{$gender->name}}"> {{ $gender->name }}</label>
            </div>
        @endforeach
        @if ($errors->has('gender_id'))
            <span class="help-block">
                <strong>{{ $errors->first('gender_id') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('birthdate') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="birthdate">{{__('content.birthdate')}}</label>
    <div class="col-md-9">
        <input type="date" id="birthdate" name="birthdate" placeholder="YYYY-MM-DD" value="{{$values['birthdate']}}" class="form-control datetpicker" {{ $readonly ?? '' }}/>
        @if ($errors->has('birthdate'))
            <span class="help-block">
                <strong>{{ $errors->first('birthdate') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('post_code') || $errors->has('phone_number') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="phone_number">{{ __('content.phone_number') }}</label>
    <div class="col-md-9">
        <div class="input-group double-input">
            @if ($user->phone)
                @php
                    $phone = explode("-", $values['phone']);
                    $post_code = ($phone[0] ?? '');
                    $phon_number = ($phone[1] ?? '');
                @endphp
            @endif
            <input type="text" value="{{ ($post_code ?? '') }}" class="form-control w-30" name="post_code" placeholder="{{ __('content.post_code') }}" {{ $readonly ?? '' }}>
            <input type="text" value="{{ ($phon_number ?? '') }}" class="form-control w-70" name="phone_number" placeholder="{{ __('content.phone_number') }}" {{ $readonly ?? '' }}>
        </div>
        @if ($errors->has('post_code') || $errors->has('phone_number'))
            <span class="help-block">
                {{ $errors->first('post_code') }}
            </span>
            <span class="help-block">
                <strong>{{ $errors->first('phone_number') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('city') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="city">{{__('content.city')}}</label>
    <div class="col-md-9">
        <input type="text" id="city" name="city" value="{{$values['city']}}" class="form-control" {{ $readonly ?? '' }}/>
        @if ($errors->has('city'))
            <span class="help-block">
                <strong>{{ $errors->first('city') }}</strong>
            </span>
        @endif
    </div>
</div>

 <div class="form-group row {{ $errors->has('address') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="address">{{__('content.address')}}</label>
    <div class="col-md-9">
        <input type="text" id="address" name="address" value="{{$values['address']}}" class="form-control" {{ $readonly ?? '' }}/>
        @if ($errors->has('address'))
            <span class="help-block">
                <strong>{{ $errors->first('address') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="country_id">{{__('content.country')}}</label>
    <div class="col-md-9">
        <select id="country_id" name="country_id" class="form-control selectpicker" {{ $readonly ?? '' }} data-live-search="true" data-live-search-placeholder="{{__('content.country')}}" title="{{__('content.country')}}">
            <option value=''>{{ __('content.country') }}</option>
            @foreach($countries as $coun)
                <option value="{{$coun->id}}" @if($values['country_id']== $coun->id) selected @endif>{{$coun->name}}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group row {{ $errors->has('password') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="password">{{__('content.password')}}</label>
    <div class="col-md-9">
        <input type="password" id="password" name="password" class="form-control" {{ $readonly ?? '' }}/>
        @if ($errors->has('password'))
            <span class="help-block">
                <strong>{{ $errors->first('password') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('role_id') ? ' has-error' : '' }}">
    <label for="role_id" class="col-md-3 label-control">{{ __('content.role') }}</label>
    <div class="col-md-9">
        <select id="role_id"  name="role_id"  class="form-control selectpicker" {{ $readonly ?? '' }} data-live-search="true" data-live-search-placeholder="{{ __('content.role') }}" title="{{ __('content.role') }}">
            <option value=''>{{ __('content.role') }}</option>
            @foreach($roles as $id => $role)
                <option value="{{$id}}" @if($values['role_id'] == $id) selected @endif>{{$role}}</option>
            @endforeach
        </select>
        @if ($errors->has('role_id'))
            <span class="help-block">
                <strong>{{ $errors->first('role_id') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('profile_pic') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="profile_pic">{{__('content.profile_picture')}}</label>
    <div class="col-md-9">
        <div class="custom-file">
            <input type="file" id="profile_pic" name="profile_pic" value="{{ old('profile_pic')}}" class="custom-file-input"  {{ $readonly ?? '' }}>
            <label class="custom-file-label" for="profile_pic">{{ __('content.choose_file') }}</label>
        </div>
        @if ($errors->has('profile_pic'))
            <span class="help-block">
                <strong>{{ $errors->first('profile_pic') }}</strong>
            </span>
        @endif
    </div>
</div>
