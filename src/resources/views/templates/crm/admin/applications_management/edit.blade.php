@extends('templates.crm.layout')
@section('content')

    <div class="row">
        <div class="col-12">
            @include('templates.crm.admin.applications_management.profile-cover')
        </div>
    </div>

    @if (isset($display_summary) && $display_summary && !in_array($application->appType->name, ['employee', 'admin']))
        <div class="row">
            <div class="col-12">
                @include('templates.crm.admin.applications_management.app-summary')
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
            @include('templates.crm.admin.applications_management.sidebar')
        </div>

        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
            @if (isset($referral_links))
                @include('templates.crm.partials.referral-links')
            @endif

            @if (isset($timeline))
                <div class="card-content">
                    <div class="card-body tab-dark p-0">
                        @include('templates.crm.partials.timeline')
                    </div>
                </div>
            @endif

            @if (isset($app_payment_gateways) || isset($app_payment_banks))
                @include('templates.crm.admin.applications_management.financial-section', ['readonly' => $readonly])
            @endif

            @if (isset($user_accounts) || isset($trashed_mt_accounts))
                @include('templates.crm.admin.applications_management.mt-accounts-section', ['readonly' => $readonly])
            @endif

            @if (isset($available_groups))
                @include('templates.crm.admin.applications_management.groups-section', ['readonly' => $readonly])
            @endif

            @if (isset($user_info_data))
                @include('templates.crm.admin.applications_management.profile-information-section', ['readonly' => $readonly])
            @endif

            @if (isset($ib_offer))
                 @include('templates.crm.admin.applications_management.ib-offer-section')
            @endif

            @if (isset($referrals_arr))
                @include('templates.crm.admin.applications_management.referral-section', ['readonly' => $readonly])
            @endif

            @if (isset($app_promotions) || isset($available_promotions) || isset($app_enrolled_promotions))
                @include('templates.crm.admin.applications_management.promotions-section', ['readonly' => $readonly])
            @endif

            @if(isset($security_preferences))
                @include('templates.crm.admin.applications_management.security-preferences-section', ['readonly' => $readonly])
            @endif

            @if(isset($utm_data))
                @include('templates.crm.admin.applications_management.utm-data-section', ['readonly' => $readonly, 'application' => $application])
            @endif
            @if(isset($tree))
                @include('templates.crm.admin.applications_management.tree', ['tree' => $tree])
            @endif
        </div>

        <div class="col-xl-3 col-lg-3 col-12">
            <div class="card">
                <div class="card-content">
                    <div class="card-body overflow-hidden">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item px-0">
                                <h5 class="card-title mb-0 text-uppercase">{{__('content.app_id')}}</h5>
                                <span class="font-small-1 text-muted d-block">
                                    {{ $application->created_at }}
                                </span>
                                <span class="h5 text-secondary mb-0 d-block">
                                    {{$application->appIdentifierId()}}
                                </span>
                            </li>

                            @if (is_local_env() || auth()->user()->isAdmin())
                                <li class="list-group-item px-0">
                                    <h5 class="card-title mb-0 text-uppercase">{{__('content.causer_id')}}</h5>
                                    <span class="font-small-1 text-muted d-block">
                                        {{ $application->mainUser->created_at }}
                                    </span>
                                    <span class="h5 text-secondary mb-0 d-block">
                                        {{ $application->mainUser->id }}
                                    </span>
                                </li>
                            @endif

                            @if ($application->cellxpertApplication)
                                <li class="list-group-item px-0">
                                    <h5 class="card-title mb-0 text-uppercase">
                                        {{__('content.cx_affiliate_id')}}

                                        @can('delete-cellxpert_application')
                                            <a href="#" class='confirmation_dialog text-danger small'
                                                data-toggle='modal'
                                                data-method="DELETE"
                                                title='{{ __('content.disconnect_cellxpert_application') }}'
                                                data-url="{{ route('cellxpert-applications.destroy', $application->id) }}">
                                                <i class="las la-times"></i>
                                            </a>
                                        @endcan
                                    </h5>
                                    <span class="font-small-1 text-muted d-block">
                                        {{ $application->cellxpertApplication->created_at }}
                                    </span>
                                    <span class="h5 text-secondary mb-0 d-block">
                                        {{ $application->cellxpertApplication->affiliate_id }}
                                    </span>
                                </li>
                            @endif

                            @if($application->manafApplication)
                                <li class="list-group-item px-0">
                                    <h5 class="card-title mb-0 text-uppercase">{{__('content.manaf_user_id')}}</h5>
                                    <span class="font-small-1 text-muted d-block">
                                        {{ $application->manafApplication->created_at }}
                                    </span>
                                    <span class="h5 text-secondary mb-0 d-block">
                                        {{ $application->manafApplication->manaf_application_id }}
                                    </span>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

            @if (isset($opportunity_options) && auth()->user()?->can('view-app_opportunity_option'))
                @php $edit_app_oppt = auth()->user()?->can('edit-app_opportunity_option'); @endphp
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.app_opportunity') }}</h4>
                    </div>
                    <div class="card-body pt-0">
                        <form id="app-opportunity-options" class="form-horizontal"
                              action="{{ route('app-opportunity-options.store') }}"
                              method="POST">
                            <div class="form-body">
                                @csrf
                                <input type="hidden" name="application_id" value="{{ $application->id }}"/>
                                <div class="form-group row {{ $errors->has('opportunity_option_id') ? ' has-error' : '' }}">
                                    <div class="col-12">
                                        <select {{ $edit_app_oppt == true ? '' : 'disabled' }} name="opportunity_option_id"
                                                id="opportunity_option_id"
                                                class="form-control selectpicker"
                                                data-live-search="true" data-live-search-placeholder="{{ __('content.opportunity_status') }}"
                                                title="{{ __('content.opportunity_status') }}">
                                            <option value="">{{ __('content.opportunity_status') }}</option>
                                            @foreach ($opportunity_options as $o_id => $option)
                                                <option value="{{ $o_id }}"
                                                    data-comment-required="{{ $option['comment_required'] ? '1' : '0' }}"
                                                    @if ($application->appOpportunityOption?->opportunity_option_id == $o_id) selected @endif>{{ $option['display_name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('opportunity_option_id'))
                                            <span class="help-block">
                                            {{ $errors->first('opportunity_option_id') }}
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}" id="opportunity-comment-container" style="display: none;">
                                    <div class="col-12">
                                        <label for="opportunity_comment">{{ __('content.comment') }} / {{ __('content.reason') }}</label>
                                        <textarea {{ $edit_app_oppt == true ? '' : 'disabled' }}
                                                  name="comment"
                                                  id="opportunity_comment"
                                                  class="form-control"
                                                  rows="3"
                                                  placeholder="{{ __('content.type_your_comment') }}">{{ old('comment', $application->appOpportunityOption?->comment) }}</textarea>
                                        @if ($errors->has('comment'))
                                            <span class="help-block">
                                                {{ $errors->first('comment') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if ($edit_app_oppt)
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
            @endif

            @if (isset($viewers))
                @include('templates.crm.partials.page-viewers', ['type' => class_basename($application)])
            @endif

            @if (!in_array($application->appType->name, ['admin', 'employee']))
                @can('view-fraud_dashboard')
                    <x-user-fraud-score :applicationId="$application->id" :showFlags=true />
                @endcan

                @if(auth()->user()?->can('view-duplicate_application_report'))
                    <x-similar-applications :applicationId="$application->id" />
                @endif
            @endif

            @if($application->mainUser?->amlResult)
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">
                            {{ __('content.aml_result') }}
                            <span class="badge badge-danger font-small text-lowercase ml-1">{{__('content.matches') .': '. count($application->mainUser->amlResult->result) }}</span>
                        </h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body pt-0">
                            <div class="card-overflow-height">
                                <div class="table-responsive">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <th>{{__('content.dataset')}}</th>
                                                <th>{{__('content.score')}}</th>
                                                <th>{{__('content.countries')}}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($application->mainUser->amlResult->result as $result)
                                                <tr>
                                                    <td>{{$result['dataset']}}</td>
                                                    <td>{{$result['score']}}</td>
                                                    <td>{{ (array) $result['countries'] ? implode(', ', (array) $result['countries']) : '-' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (isset($flag_types) && auth()->user()?->can('view-flag_type'))
                @include('templates.crm.partials.flag-type')
            @endcan

            @if(isset($classification_options) && auth()->user()?->can('view-app_classification'))
                @include('templates.crm.partials.application-classification')
            @endif
        </div>
    </div>

@endsection
