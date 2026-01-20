<div>
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.search') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form>
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" wire:model.blur="app_id" placeholder="{{__('content.app_id')}}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" wire:model.blur="name" placeholder="{{__('content.name')}}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="email" wire:model.blur="email" wire:key="item-email" placeholder="{{__('content.email')}}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="tel" wire:model.blur="phone" wire:key="item-phone" placeholder="{{__('content.phone_number')}}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" wire:model.blur="country" wire:key="item-country" placeholder="{{__('content.country')}}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" wire:model.blur="referral" wire:key="item-referral" placeholder="{{__('content.referral')}}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_date">{{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" wire:model.blur="from_date" aria-describedby="from_date">
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_date">{{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" wire:model.blur="to_date" aria-describedby="to_date">
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" wire:model.blur="mt_accounts" placeholder="{{__('content.logins') }} ({{__('content.separated_by_commas')}})" class="form-control"/>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group" id="deposit_amount">
                                <div class="input-group-prepend">
                                  <div class="input-group-text">
                                    <input type="checkbox" value="1" id="has_deposited" wire:model.blur="has_deposited">
                                    <label class="text-capitalize mb-0 ml-sm" for="has_deposited">{{__('content.has_deposited')}}</label>
                                  </div>
                                </div>
                                <input type="text" wire:model.blur="min_deposit_amount" placeholder="{{__('content.from')}}" class="form-control"/>
                                <input type="text" wire:model.blur="max_deposit_amount"  placeholder="{{__('content.to')}}" class="form-control"/>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group" id="withdraw_amount">
                                <div class="input-group-prepend">
                                  <div class="input-group-text">
                                    <input type="checkbox" value="1" id="has_withdrawal" wire:model.blur="has_withdrawal">
                                    <label class="text-capitalize mb-0 ml-sm" for="has_withdrawal">{{__('content.has_withdrawal')}}</label>
                                  </div>
                                </div>
                                <input type="text" wire:model.blur="min_withdraw_amount" placeholder="{{__('content.from')}}" class="form-control"/>
                                <input type="text" wire:model.blur="max_withdraw_amount" placeholder="{{__('content.to')}}" class="form-control"/>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1" wire:ignore>
                            <select wire:model.blur="opportunity_status" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.opportunity_status') }}"
                                title="{{ __('content.opportunity_status') }}">
                                <option  value="" selected>{{ __('content.opportunity_status') }}</option>
                                @foreach($opportunityOptions as $oKey => $oName)
                                    <option value="{{$oKey}}">
                                        {{ $oName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <h6 class="card-title font-weight-bold mb-1 text-uppercase text-secondary">{{ __('content.transactions') }}</h6>
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_not_deposited" wire:model.blur="has_not_deposited">
                                <label class="custom-control-label text-capitalize" for="has_not_deposited">{{__('content.has_not_deposited')}}</label>
                            </div>
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_not_withdrawal" wire:model.blur="has_not_withdrawal">
                                <label class="custom-control-label text-capitalize" for="has_not_withdrawal">{{__('content.has_not_withdrawal')}}</label>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <h6 class="card-title font-weight-bold mb-1 text-uppercase text-secondary">{{ __('content.accounts') }}</h6>
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_demo" wire:model.blur="has_demo">
                                <label class="custom-control-label text-capitalize" for="has_demo">{{__('content.has_demo')}}</label>
                            </div>
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_not_demo" wire:model.blur="has_not_demo">
                                <label class="custom-control-label text-capitalize" for="has_not_demo">{{__('content.has_not_demo')}}</label>
                            </div>
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_trading_account" wire:model.blur="has_trading_account">
                                <label class="custom-control-label text-capitalize" for="has_trading_account">{{__('content.has_trading_account')}}</label>
                            </div>
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_not_real" wire:model.blur="has_not_real">
                                <label class="custom-control-label text-capitalize" for="has_not_real">{{__('content.has_not_real')}}</label>
                            </div>
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_mam_pamm" wire:model.blur="has_mam_pamm">
                                <label class="custom-control-label text-capitalize" for="has_mam_pamm">{{__('content.has_mam_pamm')}}</label>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <h6 class="card-title font-weight-bold mb-1 text-uppercase text-secondary">{{ __('content.applications') }}</h6>
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="completed_application" wire:model.blur="completed_application">
                                <label class="custom-control-label text-capitalize" for="completed_application">{{__('content.completed')}}</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success alert-icon-left alert-arrow-left alert-dismissible" role="alert">
            <span class="alert-icon"><i class="las la-check text-success"></i></span>
            <button type="button" class="close" data-dismiss="alert" title="{{ __('content.close') }}">&times;</button>
            <p class="mb-0">{!! session('success') !!}</p>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.recently_assigned')}}</h4>
            <div class="heading-elements"></div>
        </div>

        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{__('content.user_name')}}</th>
                                <th>{{__('content.email')}}</th>
                                <th>{{__('content.phone_number')}}</th>
                                <th>{{__('content.type')}}</th>
                                <th>{{__('content.country')}}</th>
                                <th>{{__('content.opportunity_status')}}</th>
                                <th>{{__('content.follow_up')}}</th>
                                <th>{{__('content.referral')}}</th>
                                <th>{{__('content.referral_source')}}</th>
                                @if ($show_retention_manager)
                                    <th>{{__('content.retention_manager')}}</th>
                                @else
                                    <th>{{__('content.acquisition_manager')}}</th>
                                @endif
                                <th>{{__('content.total_calls')}}</th>
                                <th>{{__('content.status')}}</th>
                                <th>{{__('content.registration_date')}}</th>
                                <th>{{__('content.assign_date')}}</th>
                                <th>{{__('content.action')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($applications->currentpage()-1) * $applications->perpage() + 1; @endphp
                            @forelse ($applications as $app)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $app->childApplication->appIdentifierId() }}</td>
                                    <td>{{ $app->childApplication->mainUser->full_name ?? '-' }}</td>
                                    <td>{{ $app->childApplication->mainUser->email ?? '-' }}</td>
                                    <td>{{ $app->childApplication->mainUser->phone ?? '-' }}</td>
                                    <td>{{ $app->childApplication->AppType->display_name ?? '-'}}</td>
                                    <td>{{ $app->childApplication->country->name ??'-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a class="dashed-border" id="opportunity_{{ $app->child_app_id }}" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                @if ($app->childApplication->appOpportunityOption)
                                                    {{ $app->childApplication->appOpportunityOption->opportunityOption->display_name }}
                                                @else
                                                    <span class='font-weight-light'>{{ __('content.not_contacted') }}</span>
                                                @endif
                                            </a>
                                            <span aria-labelledby="opportunity_{{ $app->child_app_id }}" class="dropdown-menu">
                                                @foreach ($opportunityOptions as $aKey => $name)
                                                    <a wire:click="updateAppOpportunityOption({{ $app->child_app_id }}, {{ $aKey }})" class="dropdown-item">{{ $name }}</a>
                                                @endforeach
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <a data-toggle="modal" data-target="#addAppCommentModal" wire:click="showAppComment({{ $app->child_app_id }})" class="dashed-border">
                                            {{ trans_choice('content.comments_number', $app->childApplication->comments->count()) }}
                                        </a>
                                    </td>
                                    <td>{{ $app->childApplication->referral->name ?? '-'  }}</td>
                                    <td>
                                        @php  $source = null @endphp
                                        @if($app->childApplication->referral)
                                            @if (in_array($app->childApplication->referral->ref_code, ['other', 'campaign']))
                                                @php $source = $app->childApplication->referral_value_id; @endphp
                                            @elseif (in_array($app->childApplication->referral->ref_code, ['ib', 'referral']) && $app->parentApplication)
                                                @php
                                                    $source = $app->parentApplication->mainUser?->full_name ?? '-';
                                                @endphp
                                            @endif
                                        @endif
                                        @if ($source)
                                            <span data-placement="top" data-title="tooltip" data-original-title="{{ $source ?? '-' }}">
                                                {{ current(explode('/', $source)) }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                        <td>
                                            @if ($show_retention_manager)
                                                {{ $app?->followerApplication?->mainUser?->full_name ?? '-' }}
                                            @else
                                                {{ $app?->closerApplication?->mainUser?->full_name ?? '-' }}
                                            @endif
                                        </td>
                                    <td>{{ $app->childApplication->mainUser?->clientCalls?->count() ?? 0 }} </td>
                                    <td>
                                        <div class="status badge
                                            @if($app->childApplication->approved == '2')
                                                badge-outline-success
                                            @elseif ($app->childApplication->approved == '-1')
                                                badge-outline-danger
                                            @elseif ($app->childApplication->getStatus() == 'pre-approval')
                                                badge-outline-secondary
                                            @else
                                                badge-outline-warning
                                            @endif">
                                                {{ $app->childApplication->getStatus() }}
                                        </div>
                                    </td>
                                    <td>
                                        {{ date("d-m-Y H:i", strtotime($app->childApplication->created_at)) }}
                                    </td>
                                    <td>
                                        {{ date("d-m-Y H:i", strtotime($app->updated_at)) }}
                                    </td>
                                    <td>
                                        <a target="_blank" href="{{ route('manage-applications.show', $app->child_app_id) }}">
                                            <i class="la la-eye la-2x mr-1 text-dark"></i>
                                        </a>

                                        <a data-toggle="modal" data-target="#appSendEmailModel" wire:click="showAppSendEmail({{ $app->childApplication?->mainUser?->id }})">
                                            <i class="la la-envelope la-2x  mr-1"></i>
                                        </a>

                                        @if ($user->can('save-contact-reminder-manage_application'))
                                            <a data-toggle="modal" data-target="#addAppReminderModal" wire:click="showAppReminder({{ $app->child_app_id }})">
                                                <i class="la la-stopwatch la-2x {{ $app->childApplication->hasReminder ? 'text-warning' : 'text-dark' }}"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="17">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{ $applications->links('templates.pub.livewire-paginator') }}
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="addAppCommentModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('content.applications_comments_list') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <input type="hidden" wire:model.blur="model_id">
                            <textarea rows="4" class="form-control @error('comment') is-invalid @enderror" wire:model.blur="comment" id="comment" placeholder="{{ __('content.type_your_comment') }}"></textarea>
                            @error('comment') <span class="text-danger">{{ $message }}</span>@enderror
                        </div>

                        @if ($lastComment)
                            <div class="mb-1">
                                <div class="timeline-card border-grey border-lighten-2 mb-0">
                                    @foreach($lastComment as $record)
                                        <div class="media media">
                                            <div class="media-left pr-1">
                                                <span class="avatar border rounded width-50 height-50">
                                                    @if(isset($record->commenter->profile_pic))
                                                        <img class="rounded" src="{{ asset('storage/users/'.$record->commenter->profile_pic) }}">
                                                    @else
                                                        <img class="rounded" src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}">
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="media-body break-word">
                                                <p class="text-dark text-bold-600">{{ $record->commenter->first_name ?? '' }} {{ $record->commenter->last_name ?? '' }}</p>
                                                <p class="text-secondary m-0">{{ $record->comment }}</p>
                                                <ul class="list-inline mb-0">
                                                    <li class="text-muted x-small">{{ $record->updated_at ?? $record->created_at }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" wire:click.prevent="addAppComment()" class="btn btn-dark">
                        {{ __('content.create') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="addAppReminderModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('content.contact_reminder') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <input type="hidden" wire:model.blur="reminder_model_id">
                        <div class="form-group">
                            <label for="contact_date">{{__('content.contact_date')}}</label>
                            <input type="datetime-local" wire:model.blur="contact_time" class="form-control  @error('contact_time') is-invalid @enderror" placeholder="{{ __('content.contact_time') }}">
                            @error('contact_time') <span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="notes">{{__('content.notes')}}</label>
                            <textarea rows="3" wire:model.blur="notes" class="form-control @error('notes') is-invalid @enderror" placeholder="{{ __('content.notes') }}"></textarea>
                            @error('notes') <span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" wire:click.prevent="addAppReminder()" class="btn btn-dark">
                        {{ __('content.remind') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="appSendEmailModel" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('content.send_email') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <input type="hidden" wire:model.blur="user_id">

                        @error('send-mail')
                            <div class="alert alert-info mb-2 small">{{ $message }}</div>
                        @enderror

                        <div class="form-group mb-1">
                            <input type="radio" id="PreDefinedTemplates" name="templates_types" wire:model.blur="templates_types" value="pre_defined" >
                            <label for="PreDefinedTemplates">{{__('content.pre_defined_templates')}}</label>
                        </div>

                        <div class="form-group mb-1">
                            <input type="radio" id="OtherTemplate" name="templates_types" value="other" wire:model.blur="templates_types">
                            <label for="OtherTemplate">{{__('content.other')}}</label>
                        </div>

                        @if($templates_types == "pre_defined")
                            <div class="form-group mb-1">
                                <label for="contact_date">{{__('content.email_templates')}}</label>
                                <select class="form-control @error('email_template_id') is-invalid @enderror" wire:model.blur="email_template_id">
                                    <option value="" selected>{{__("content.email_templates")}}</option>
                                    @foreach($emailTemplates as $emailTemplate)
                                        <option value="{{$emailTemplate->id}}">{{$emailTemplate->title}}</option>
                                    @endforeach
                                </select>
                                @error('email_template_id')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        @endif

                        @if ($templates_types == 'other')
                            <div class="form-group mb-1">
                                <label for="email_title">{{__('content.email_title')}}</label>
                                <input type="text" class="form-control  @error('email_title') is-invalid @enderror"
                                       placeholder="{{ __('content.email_title') }}"
                                       id="email_title" wire:model.blur="email_title" value="{{inputValue("email_title")}}">
                                @error('email_title')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group" wire:ignore>
                                <label for="email_text">{{__('content.email_text')}}</label>
                                <textarea class="wysiwyg form-control  @error('email_text') is-invalid @enderror"
                                          placeholder="{{ __('content.email_text') }}"
                                          id="email_text" cols="30" rows="10" >{{inputValue("email_text")}}</textarea>
                                @error('email_text')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <input type="hidden" id="EmailTextValue" wire:model.blur="email_text" value="'ss'">
                        @endif
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" wire:click.prevent="sendAppEmail()" class="btn btn-dark">
                        {{ __('content.send') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script type="application/javascript">
        window?.addEventListener('closeModal', event => {
            $(".modal").modal('hide');
        });

        window?.addEventListener('generateTextEditor', event => {
            $("#email_text").summernote({
                height: 200,
                toolbar: [
                    ['font', ['bold', 'italic', 'underline']],
                    ['para', ['ul', 'ol']],
                ],
                disableResizeEditor: true,
                callbacks: {
                    onKeyup: function(e) {
                        const value = $(this).val()
                        @this.set('email_text', value);
                    }
                }
            });
        })
    </script>
</div>
