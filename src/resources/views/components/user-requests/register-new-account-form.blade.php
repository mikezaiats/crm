<div>
    <form wire:submit.prevent="submit" class="form-horizontal" autocomplete="off" id="register-new-account-form">
        <div class="form-body">
            @csrf

            @session('request_status')
                <div class="form-group row">
                    <div class="offset-md-3 col-md-6">
                        <div class="alert alert-info alert-icon-left alert-arrow-left alert-dismissible" role="alert">
                            <span class="alert-icon"><i class="las la-exclamation text-info"></i></span>
                            <button type="button" class="close text-info" data-dismiss="alert" title="{{ __('content.close') }}">&times;</button>
                            <p class="mb-0">
                                {!! $value !!}
                            </p>
                        </div>
                    </div>
                </div>
            @endsession

            @session('request_info')
                <div class="form-group row">
                    <div class="offset-md-3 col-md-6">
                        <div class="alert alert-warning alert-icon-left alert-arrow-left alert-dismissible" role="alert">
                            <span class="alert-icon"><i class="las la-bell text-warning"></i></span>
                            <button type="button" class="close text-warning" data-dismiss="alert" title="{{ __('content.close') }}">&times;</button>
                            <p class="mb-0">
                                {!! $value !!}
                            </p>
                        </div>
                    </div>
                </div>
            @endsession

            <div class="form-group row  @error('data.email') has-error @enderror">
                <label class="col-md-3 label-control" for="data.email">{{ __('content.email') }}</label>
                <div class="col-md-6">
                    <input type="text" @readonly($is_user_exists) @disabled ($data_validated) wire:model.defer="data.email" class="form-control"
                        placeholder="{{ __('content.email') }}" />

                    @error('data.email')
                        <span class="help-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror

                    @if($user_exists_by_email)
                        <span class="help-block">
                            <strong class="text-warning">{{ __('content.user_exists_by_email') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row @error('data.post_code') has-error @enderror @error('data.phone_number') has-error @enderror">
                <label class="col-md-3 label-control" for="data.post_code">{{ __('content.phone_number') }}</label>
                <div class="col-md-2 col-6 @error('data.post_code') has-error @enderror">
                    <input @readonly($is_user_exists) @disabled ($data_validated) type="text" wire:model.defer="data.post_code" class="form-control"
                        placeholder="{{ __('content.post_code') }}">
                    @error('data.post_code')
                        <span class="help-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="col-md-4 col-6 @error('data.phone_number') has-error @enderror">
                    <input @readonly($is_user_exists) @disabled ($data_validated) type="text" wire:model.defer="data.phone_number" class="form-control" placeholder="{{ __('content.phone_number') }}">
                    @error('data.phone_number')
                        <span class="help-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror

                    @if($user_exists_by_phone)
                        <span class="help-block">
                            <strong class="text-warning">{{ __('content.user_exists_by_phone') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row @error('data.agent_number') has-error @enderror">
                <label class="col-md-3 label-control" for="data.agent_number">{{ __('content.introducing_broker') }}</label>
                <div class="col-md-6">
                    <input @readonly($is_user_exists) @disabled ($data_validated) type="text" wire:model.defer="data.agent_number" class="form-control" placeholder="{{ __('content.introducing_broker') }}"/>
                    @error('data.agent_number')
                        <span class="help-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            @if ($data_validated || $is_user_exists)
                <div class="form-group row">
                    <div class="offset-md-3 col-md-10">
                        <label class="font-weight-bold mb-0 text-uppercase text-info">
                            {{ __('content.personal_information') }}
                        </label>
                    </div>
                </div>

                <div class="form-group row  @error('data.first_name') has-error @enderror @error('data.last_name') has-error @enderror">
                    <label for="data.first_name" class="col-md-3 label-control">{{ __('content.name') }}</label>
                    <div class="col-md-3 col-12 mb-2 mb-md-0">
                        <input type="text" @readonly($is_user_exists) wire:model.defer="data.first_name" class="form-control" placeholder="{{ __('content.first_name') }}" />

                        @error('data.first_name')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="col-md-3 col-12">
                        <input type="text" @readonly($is_user_exists) wire:model.defer="data.last_name" class="form-control" placeholder="{{ __('content.last_name') }}" />

                        @error('data.last_name')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
   
                <div class="form-group row @error('data.trading_platform_id') has-error @enderror">
                    <label class="col-md-3 label-control" for="data.trading_platform_id">{{ __('content.trading_platform') }}</label>
                    <div class="col-md-6">
                        <select wire:model.defer="data.trading_platform_id" data-live-search="true" data-size="5"
                                data-live-search-placeholder="{{ __('content.trading_platform') }}"
                                class="form-control selectpicker">
                            <option value='' selected>{{ __('content.trading_platform') }}</option>
                            @foreach ($tradingPlatforms as $id => $name)
                                <option value="{{ $id }}">{{ strtoupper($name) }}</option>
                            @endforeach
                        </select>
                        @error('data.trading_platform_id')
                        <span class="help-block">
                                <strong>{!! $message !!}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                @if($data_validated)
                    <div class="form-group row @error('data.birthdate') has-error @enderror">
                        <label class="col-md-3 label-control" for="birthdate">{{ __('content.birthdate') }}</label>
                        <div class="col-md-6">
                            <input type="date" wire:model.defer="data.birthdate" class="form-control" placeholder="{{ __('content.birthdate') }}">
                            @error('data.birthdate')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('data.gender_id') has-error @enderror">
                        <label class="col-md-3 label-control" for="data.gender_id">{{ __('content.gender') }}</label>
                        <div class="col-md-6">
                            <select wire:model.defer="data.gender_id" data-live-search="true" data-size="5"
                                    data-live-search-placeholder="{{ __('content.gender') }}"
                                    class="form-control selectpicker">
                                <option value='' selected>{{ __('content.gender') }}</option>
                                @foreach ($genders as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('data.gender_id')
                            <span class="help-block">
                                    <strong>{!! $message !!}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('data.country_id') has-error @enderror">
                        <label class="col-md-3 label-control" for="data.country_id">{{ __('content.country_of_residence') }}</label>
                        <div class="col-md-6">
                            <select wire:model.defer="data.country_id" data-live-search="true" data-size="5"
                                data-live-search-placeholder="{{ __('content.country') }}"
                                class="form-control selectpicker">
                                <option value='' selected>{{ __('content.country_of_residence') }}</option>
                                @foreach ($countries as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('data.country_id')
                                <span class="help-block">
                                    <strong>{!! $message !!}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('data.citizenship_id') has-error @enderror">
                        <label class="col-md-3 label-control" for="data.citizenship_id">{{ __('content.citizenship') }}</label>
                        <div class="col-md-6">
                            <select wire:model.defer="data.citizenship_id" data-live-search="true" data-size="5"
                                data-live-search-placeholder="{{ __('content.citizenship') }}"
                                class="form-control selectpicker">
                                <option value='' selected>{{ __('content.citizenship') }}</option>
                                @foreach ($citizenships as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('data.citizenship_id')
                                <span class="help-block">
                                    <strong>{!! $message !!}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('data.city') has-error @enderror">
                        <label class="col-md-3 label-control" for="data.city">{{ __('content.city') }}</label>
                        <div class="col-md-6">
                            <input type="text" wire:model.defer="data.city" class="form-control"
                                placeholder="{{ __('content.city') }}">
                            @error('data.city')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('data.address') has-error @enderror">
                        <label class="col-md-3 label-control" for="data.address">{{ __('content.address') }}</label>
                        <div class="col-md-6">
                            <input type="text" wire:model.defer="data.address" class="form-control" placeholder="{{ __('content.address') }}">
                            @error('data.address')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('data.is_us_citizen') has-error @enderror">
                        <div class="offset-md-3 col-md-6">
                            <label class="label-control d-flex" for="is_us_citizen">{!! __('content.us_citizen_or_declarations') !!}</label>

                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="data_is_us_citizen_yes" class="custom-control-input" type="radio"
                                    name="data.is_us_citizen" value="1"
                                    wire:model.lazy="data.is_us_citizen"/>
                                <label class="custom-control-label" for="data_is_us_citizen_yes">
                                    {{ __('content.yes') }}
                                </label>
                            </div>

                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="data_is_us_citizen_no" class="custom-control-input" type="radio"
                                    name="data.is_us_citizen" value="0"
                                    wire:model.lazy="data.is_us_citizen"/>
                                <label class="custom-control-label" for="data_is_us_citizen_no">
                                    {{ __('content.no') }}
                                </label>
                            </div>

                            @error('data.is_us_citizen')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row mt-3">
                        <div class="offset-md-3 col-md-10">
                            <label class="font-weight-bold mb-0 text-uppercase text-info">
                                {{ __('content.profile_documents') }}
                            </label>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="offset-md-3 col-md-4">
                            <p><b>{{ __('content.proof_doc_accept_content_1') }}</b></p>
                            <ul class="mb-0 mb-md-1">
                                <li>{{ __('content.seych_id_doc_accepted_2') }}</li>
                                <li>{{ __('content.seych_id_doc_accepted_1') }}</li>
                                <li>{{ __('content.seych_id_doc_accepted_3') }}</li>
                            </ul>
                        </div>
                    </div>

                    <div class="form-group row @error('data.front_id') has-error @enderror">
                        <label class="col-md-3 label-control">{{ __('content.id_front') }}</label>
                        <div class="col-md-6">
                            <div class="input-group @error('data.front_id') has-error @enderror">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input wire:model.lazy="data.front_id" type="file"
                                        id="front_id" name="data[front_id]" class="custom-file-input animated">
                                    <label class="custom-file-label" for="front_id">
                                        <div style="display: none" x-show="state==2">
                                            <i class="las la-check text-success"></i>
                                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                                        </div>
                                        <div style="display: none" x-show="state==3">
                                            <i class="las la-times text-danger"></i>
                                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                        </div>
                                        <div x-show="state == 0" wire:ignore class="choose_file">
                                            {{ __('content.choose_file') }}</div>
                                        <div style="display: none" x-show="state==1" wire:ignore
                                            class="spinner-border spinner-border-sm text-info">
                                        </div>
                                    </label>
                                </div>

                                @error('data.front_id')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group row @error('data.back_id') has-error @enderror">
                        <label class="col-md-3 label-control">{{ __('content.id_back') }}</label>
                        <div class="col-6">
                            <div class="input-group @error('data.back_id') has-error @enderror">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input wire:model.lazy="data.back_id" type="file"
                                        id="back_id" name="data[back_id]" class="custom-file-input animated">
                                    <label class="custom-file-label" for="back_id">
                                        <div style="display: none" x-show="state==2">
                                            <i class="las la-check text-success"></i>
                                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                                        </div>
                                        <div style="display: none" x-show="state==3">
                                            <i class="las la-times text-danger"></i>
                                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                        </div>
                                        <div x-show="state == 0" wire:ignore class="choose_file">
                                            {{ __('content.choose_file') }}</div>
                                        <div style="display: none" x-show="state==1" wire:ignore
                                            class="spinner-border spinner-border-sm text-info"></div>
                                    </label>
                                </div>

                                @error('data.back_id')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group row @error('data.utility_bill') has-error @enderror">
                        <label class="col-md-3 label-control">{{ __('content.utility_bill') }}</label>
                        <div class="col-md-6">
                            <div class="input-group @error('data.utility_bill') has-error @enderror">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input wire:model.lazy="data.utility_bill" type="file"
                                        id="utility_bill" name="data[utility_bill]" class="custom-file-input animated">
                                    <label class="custom-file-label" for="utility_bill">
                                        <div style="display: none" x-show="state==2">
                                            <i class="las la-check text-success"></i>
                                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                                        </div>
                                        <div style="display: none" x-show="state==3">
                                            <i class="las la-times text-danger"></i>
                                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                        </div>
                                        <div x-show="state == 0" wire:ignore class="choose_file">
                                            {{ __('content.choose_file') }}</div>
                                        <div style="display: none" x-show="state==1" wire:ignore
                                            class="spinner-border spinner-border-sm text-info">
                                        </div>
                                    </label>
                                </div>

                                @error('data.utility_bill')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group row @error('data.additional_document_one') has-error @enderror">
                        <label class="col-md-3 label-control">{{ __('content.additional_document_one') }}</label>
                        <div class="col-md-6">
                            <div class="input-group @error('data.additional_document_one') has-error @enderror">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input wire:model.lazy="data.additional_document_one" type="file"
                                        id="additional_document_one" name="data[additional_document_one]" class="custom-file-input animated">
                                    <label class="custom-file-label" for="additional_document_one">
                                        <div style="display: none" x-show="state==2">
                                            <i class="las la-check text-success"></i>
                                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                                        </div>
                                        <div style="display: none" x-show="state==3">
                                            <i class="las la-times text-danger"></i>
                                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                        </div>
                                        <div x-show="state == 0" wire:ignore class="choose_file">
                                            {{ __('content.choose_file') }}</div>
                                        <div style="display: none" x-show="state==1" wire:ignore
                                            class="spinner-border spinner-border-sm text-info">
                                        </div>
                                    </label>
                                </div>

                                @error('data.additional_document_one')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group row @error('data.additional_document_two') has-error @enderror">
                        <label class="col-md-3 label-control">{{ __('content.additional_document_two') }}</label>
                        <div class="col-md-6">
                            <div class="input-group @error('data.additional_document_two') has-error @enderror">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                     x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input wire:model.lazy="data.additional_document_two" type="file"
                                           id="additional_document_two" name="data[additional_document_two]" class="custom-file-input animated">
                                    <label class="custom-file-label" for="additional_document_two">
                                        <div style="display: none" x-show="state==2">
                                            <i class="las la-check text-success"></i>
                                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                                        </div>
                                        <div style="display: none" x-show="state==3">
                                            <i class="las la-times text-danger"></i>
                                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                        </div>
                                        <div x-show="state == 0" wire:ignore class="choose_file">
                                            {{ __('content.choose_file') }}</div>
                                        <div style="display: none" x-show="state==1" wire:ignore
                                             class="spinner-border spinner-border-sm text-info">
                                        </div>
                                    </label>
                                </div>

                                @error('data.additional_document_two')
                                <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    @if (!blank($sourceOfFundQuestions))
                        <div class="form-group row mt-3">
                            <div class="offset-md-3 col-md-10">
                                <label class="font-weight-bold mb-0 text-uppercase text-info">
                                    {{ __('content.investor_information') }}
                                </label>
                            </div>
                        </div>

                        <x-kyc-questions wire:key="source_of_fund" :questions="$sourceOfFundQuestions" input-name="data.source_of_fund"/>
                    @endif

                    @if (!blank($politicallyPersonQuestions))
                        <div class="form-group row mt-3">
                            <div class="offset-md-3 col-md-10">
                                <label class="font-weight-bold mb-0 text-uppercase text-info">
                                    {{ __('content.trading_knowledge_and_experience') }}
                                </label>
                            </div>
                        </div>

                        <x-kyc-questions wire:key="politically_person" :questions="$politicallyPersonQuestions" input-name="data.politically_person"/>
                    @endif

                    <div class="form-group row mt-3">
                        <div class="offset-md-3 col-md-10">
                            <label class="font-weight-bold mb-0 text-uppercase text-info">
                                {{ __('content.confirmation') }}
                            </label>
                        </div>
                    </div>

                    <div class="form-group row @error('data.register_new_account_agreement') has-error @enderror">
                        <label class="col-md-3 label-control" for="data.register_new_account_agreement"></label>
                        <div class="col-md-6">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" wire:model.defer="data.register_new_account_agreement" class="custom-control-input" id="register_new_account_agreement">
                                <label class="custom-control-label" for="register_new_account_agreement">
                                    {{ __('content.register_new_account_agreement') }}
                                </label>
                            </div>
                            @error('data.register_new_account_agreement')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                @endif
			@endif

            <div class="form-actions">
                <div class="row">
                    <div class="offset-md-3 col-md-6">
                        @if ($data_validated || $is_user_exists)
                            <x-button type="submit" class="btn-loading" wire:loading.attr="disabled" form="register-new-account-form">
                                @if ($is_user_exists)
                                    <span wire:loading.remove>{{ __('content.create_sub_account') }}</span>
                                @else
                                    <span wire:loading.remove>{{ __('content.register') }}</span>
                                @endif
                                <span class="spinner-border spinner-border-sm mx-2" role="status" wire:loading></span>
                            </x-button>
                        @else
                            <x-button type="button" class="btn-loading" wire:click="check" wire:loading.attr="disabled">
                                <span wire:loading.remove>{{ __('content.check') }}</span>
                                <span class="spinner-border spinner-border-sm mx-2" role="status" wire:loading></span>
                            </x-button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        document.addEventListener('livewire:load', () => {
            Livewire.hook('message.processed', () => {
                $('.selectpicker').selectpicker('refresh');
            });
        });
    </script>
</div>
