@php
    $religions = App\Models\UserExtra::RELIGIONS;
    $experience_levels = ['no' , 'beginner' , 'intermediate' , 'expert'];
    $marital_statuses = \App\Models\MaritalStatus::all();
@endphp

<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.social_information') }}</4>
    </div>
    <div class="card-body py-0">
        <form action="{{route('social-information.store')}}" method="post" id="social-information-form" class="form-horizontal">
            @csrf

            <div class="form-body mb-2">

                {{-- User Id --}}
                <input type="hidden" value="{{$user->id}}" name="user_id">

                {{-- Job Title --}}
                <div class="form-group row">
                    <label class="col-md-12 text-dark" for="job_title">{{ __('content.job_title') }}</label>
                    <div class="col-md-12 @error('job_title') is-invalid @enderror">
                        <input type="text"
                               class="form-control"
                               placeholder="{{__('content.job_title')}}"
                               id="job_title"
                               name="job_title"
                               value="{{old('job_title' , $user->userExtra?->job_title)}}">
                        @error('job_title') <div class="help-block">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Marital Statuses --}}
                <div class="form-group row">
                    <label class="col-md-12 text-dark" for="marital_status_id">{{ __('content.marital_status') }}</label>
                    <div class="col-md-12 @error('marital_status') is-invalid @enderror">
                        <select class="form-control selectpicker" id="marital_status_id" name="marital_status_id"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.marital_status') }}"

                                title="{{ __('content.marital_status') }}">
                            <option value=''>{{ __('content.select') }} {{ __('content.marital_status') }}</option>

                            @foreach($marital_statuses as $status)
                                <option value="{{$status->id}}" @selected(old('marital_status' , $user->userExtra?->marital_status_id) == $status->id)>
                                {{__("content.".strtolower($status->status))}}
                                </option>
                            @endforeach

                        </select>
                        @error('marital_status_id') <div class="help-block">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Religion --}}
                <div class="form-group row">
                    <label class="col-md-12 text-dark" for="religion">{{ __('content.religion') }}</label>
                    <div class="col-md-12 @error('religion') is-invalid @enderror">
                        <select class="form-control selectpicker" id="religion" name="religion"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.religion') }}"

                                title="{{ __('content.religion') }}">
                            <option value=''>{{ __('content.select') }} {{ __('content.religion') }}</option>

                            @foreach($religions as $religion)
                                <option value="{{$religion}}" @selected(old('religion' , $user->userExtra?->religion) == $religion)> {{ucfirst(__("content.$religion")) }} </option>
                            @endforeach

                        </select>
                        @error('religion') <div class="help-block">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Experience Level --}}
                <div class="form-group row">
                    <label class="col-md-12 text-dark" for="experience_level">{{ __('content.experience_level') }}</label>
                    <div class="col-md-12 @error('experience_level') is-invalid @enderror">
                        <select class="form-control selectpicker" id="experience_level" name="experience_level"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.experience_level') }}"

                                title="{{ __('content.experience_level') }}">
                            <option value=''>{{ __('content.select') }} {{ __('content.experience_level') }}</option>
                            @foreach($experience_levels as $level)
                                <option value="{{$level}}" @selected(old('experience_level' , $user->userExtra?->experience_level) == $level)> {{__("content.$level") }} </option>
                            @endforeach
                        </select>
                        @error('experience_level') <div class="help-block">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Interests --}}
                <div class="form-group row">
                    <label class="col-md-12 text-dark" for="interests">{{__('content.interests')}}</label>
                    <div class="col-md-12">
                        <input type="text" data-role="tagsinput"
                               id="interests"
                               name="interests"
                               class="form-control"
                               value="{{old('interests' , implode(',' , $user->userExtra?->interests??[]))}}"/>
                        @error('interests') <div class="help-block">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-12 px-0">
                    <x-button type="submit" form="social-information-form" class="btn btn-sm btn-dark btn-loading">{{ __('content.update') }}</x-button>
                </div>
            </div>
        </form>
    </div>
</div>
