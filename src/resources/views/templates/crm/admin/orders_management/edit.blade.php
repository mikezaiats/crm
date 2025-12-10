@extends('templates.crm.layout')
@section('content')

    <div class="row">
        <div class="col-xl-3 col-lg-3 col-12 order-2 order-lg-1">
            @if (isset($viewers))
                @include('templates.crm.partials.page-viewers', ['type' => class_basename($order)])
            @endif

            <x-client-summary :applicationId="$order->application_id" />

            @if(auth()->user()?->can('view-duplicate_application_report'))
                <x-similar-applications :applicationId="$order->application_id" />
            @endif
        </div>

        <div class="col-xl-6 col-lg-6 col-12 order-1 order-lg-2">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4 class="card-title">{{ __('content.order_details') }}</h4>
                    @if ($viewed_by_compliance)
                        <span class="badge badge-warning">{{ __('content.viewed_by_compliance') }}</span>
                    @endif
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <form id="manage-order" class="form-horizontal" action="{{ route('manage-orders.update', $order->id) }}" method="POST" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}

                            <input name="pref_lang" type="hidden" value="{{ $order->user->language->abbreviation ?? 'en' }}">
                            <input name="entity_id"  id="entity_id" type="hidden" value="{{ $order->application->affiliateWebsite?->id }}">
                            <input id="sub_type" name="sub_type" type="hidden" value="{{ $order->orderType->key }}">

                            @if (in_array($order->orderType->key, ['request_new_instrument']) && $already_exists)
                                <div class="row mb-2">
                                    <div class="offset-md-3 col-md-9 help-block">
                                        <div class="alert alert-danger alert-icon-left mb-0" role="alert">
                                            <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                                            <p class="mb-0">{{ __('content.instrument_already_exists_note') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($message)
                                <div class="row mb-2">
                                    <div class="offset-md-3 col-md-9 help-block">
                                        <div class="alert alert-danger alert-icon-left mb-0" role="alert">
                                            <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                                            <p class="mb-0">{{$message}}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="form-group row {{ $errors->has('order') ? ' has-error' : '' }}">
                                <label class="label-control col-md-3" for="order">{{ __('content.order_type') }}</label>
                                <div class="col-md-9">
                                    <input data-order="{{ $order->orderType->key }}" type="text" id="order" name="order" value="{{ old('order') ?: $order->orderType->name }}" class="form-control" disabled>
                                    @if ($errors->has('order'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('order') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="label-control col-md-3">{{ __('content.regulation_entity') }}</label>
                                <div class="col-md-9">
                                    <input class="form-control" value="{{ $order->application->getRegulatedEntity() }}" disabled>
                                </div>
                            </div>

                            @php $counter1 = 1; @endphp
                            @foreach ($app_users as $user)
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">
                                            {{ __('content.holder_details') }}
                                            @if (count($app_users) > 1)
                                                {{ $counter1++ }}
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="name" class="form-control"
                                               placeholder="{{ __('content.name') }}"
                                               value="{{ old('name') ?: $user->first_name . ' ' . $user->last_name }}"/>
                                    </div>
                                </div>

                                @if (!empty($user->email))
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
                                        <div class="col-md-9">
                                            <input disabled type="text" name="email" class="form-control"
                                                   placeholder="{{ __('content.email_address') }}"
                                                   value="{{ old('email') ?: $user->email }}"/>
                                        </div>
                                    </div>
                                @endif

                                @if ($application->appType->name == 'affiliate')
                                    @foreach ($affiliate_fields as $keyJ => $fieldJ)
                                        @if ($fieldJ)
                                            <div class="form-group row">
                                                <label for="country_id" class="col-md-3 label-control">{{ __('content.' . $keyJ) }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="text" value="{{ $fieldJ }}" class="form-control"/>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif

                                @if (!empty($user->phone))
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="phone_number">{{ __('content.phone_number') }}</label>
                                        <div class="col-md-9">
                                            <div class="input-group double-input">
                                                @if ($user->phone)
                                                    @php
                                                        $phone = explode('-', (string) $user->phone);
                                                        $post_code = $phone[0] ?? '';
                                                        $phon_number = $phone[1] ?? '';
                                                    @endphp
                                                @endif
                                                <input disabled type="text" value="{{ $post_code ?? '' }}"
                                                        class="form-control w-30" name="post_code"
                                                        placeholder="{{ __('content.post_code') }}">
                                                <input disabled type="text" value="{{ $phon_number ?? '' }}"
                                                        class="form-control w-70" name="phone_number"
                                                        placeholder="{{ __('content.phone_number') }}">
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if (!empty($user->country_id))
                                    <div class="form-group row">
                                        <label for="country_id" class="col-md-3 label-control">{{ __('content.country') }}</label>
                                        <div class="col-md-9">
                                            <input name="country_id" disabled type="text"  value="{{ $user->country->name }}" class="form-control"/>
                                        </div>
                                    </div>
                                @endif

                                @if (in_array($order->orderType->key, ['complete_ib_offer']))
                                    @if (!empty($user->gender))
                                        <div class="form-group row">
                                            <label class="col-md-3 label-control" for="gender">{{ __('content.gender') }}</label>
                                            <div class="col-md-9">
                                                @foreach ($genders as $gender)
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input disabled id="{{ $gender->name }}"
                                                               class="custom-control-input" type="radio" name="gender"
                                                               value="{{ $gender->id }}"
                                                               @if (old('gender') && old('gender') == $gender->id) checked
                                                               @elseif ($user->gender_id == $gender->id) checked @endif
                                                        />
                                                        <label class="custom-control-label" for="{{ $gender->name }}">{{ $gender->name }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if (!empty($user->userExtra->province_id))
                                        <div class="form-group row">
                                            <label for="country_id"  class="col-md-3 label-control">{{ __('content.city_town') }}</label>
                                            <div class="col-md-9">
                                                <input name="country_id" disabled type="text"
                                                    value="{{ $user->userExtra->province?->name }}"
                                                    class="form-control"/>
                                            </div>
                                        </div>
                                    @endif

                                    @if (!empty($user->userExtra->place_of_birth))
                                        <div class="form-group row">
                                            <label for="city" class="col-md-3 label-control">{{ __('content.place_of_birth') }}</label>
                                            <div class="col-md-9">
                                                <input name="city" disabled type="text"
                                                    value="{{ $user->userExtra->placeOfBirth->name }}"
                                                    class="form-control"/>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($user->userExtra != null && !empty($user->userExtra->other_nationalities))
                                        <div class="form-group row">
                                            <label for="country_id" class="col-md-3 label-control">{{ __('content.other_nationalities') }}</label>
                                            <div class="col-md-9">
                                                <input name="country_id" disabled type="text"
                                                       value="{{ $user->userExtra->other_nationalities }}"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                    @endif

                                    @if (!empty($user->citizenship_id))
                                        <div class="form-group row">
                                            <label for="citizenship_id"
                                                   class="col-md-3 label-control">{{ __('content.citizenship') }}</label>
                                            <div class="col-md-9">
                                                <input name="citizenship_id" disabled type="text"
                                                       value="{{ $user->userCitizenship->nationality }}"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                    @endif

                                    @if (!empty($user->userExtra?->city))
                                        <div class="form-group row">
                                            <label for="city"
                                                   class="col-md-3 label-control">{{ __('content.city') }}</label>
                                            <div class="col-md-9">
                                                <input name="city" disabled type="text"
                                                       value="{{ $user->userExtra->city }}"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                    @elseif(!empty($user->city))
                                        <div class="form-group row">
                                            <label for="city"
                                                   class="col-md-3 label-control">{{ __('content.city') }}</label>
                                            <div class="col-md-9">
                                                <input name="city" disabled type="text"
                                                       value="{{ $user->city }}" class="form-control"/>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($user->userExtra)
                                        @if ($user->userExtra?->passport_id)
                                            <div class="form-group row">
                                                <label for="passport_id"
                                                       class="col-md-3 label-control">{{ __('content.passport_id') }}</label>
                                                <div class="col-md-9">
                                                    <input name="passport_id" disabled type="text"
                                                           value="{{ $user->userExtra?->passport_id }}"
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($user->userExtra?->residency_number)
                                            <div class="form-group row">
                                                <label for="residency_number"
                                                       class="col-md-3 label-control">{{ __('content.residency_number') }}</label>
                                                <div class="col-md-9">
                                                    <input name="residency_number" disabled type="text"
                                                           value="{{ $user->userExtra->residency_number }}"
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($user->userExtra?->id_number)
                                            <div class="form-group row">
                                                <label for="id_number"
                                                       class="col-md-3 label-control">{{ __('content.id_number') }}</label>
                                                <div class="col-md-9">
                                                    <input name="id_number" disabled type="text"
                                                           value="{{ $user->userExtra?->id_number }}"
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($user->userExtra?->document_number)
                                            <div class="form-group row">
                                                <label for="document_number"
                                                       class="col-md-3 label-control">{{ __('content.id_card_number') }}</label>
                                                <div class="col-md-9">
                                                    <input name="document_number" disabled type="text"
                                                           value="{{ $user->userExtra->document_number }}"
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($user->userExtra?->place_of_issue)
                                            <div class="form-group row">
                                                <label for="place_of_issue"
                                                       class="col-md-3 label-control">{{ __('content.place_of_issue') }}</label>
                                                <div class="col-md-9">
                                                    <input name="place_of_issue" disabled type="text"
                                                           value="{{ $user->userExtra->place_of_issue }}"
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($user->userExtra?->residence_permit_number)
                                            <div class="form-group row">
                                                <label for="residence_permit_number"
                                                       class="col-md-3 label-control">{{ __('content.residence_permit_number') }}</label>
                                                <div class="col-md-9">
                                                    <input name="residence_permit_number" disabled type="text"
                                                           value="{{ $user->userExtra->residence_permit_number }}"
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                        @endif

                                         @if ($user->userExtra?->residence_permit_expiry_date)
                                            <div class="form-group row">
                                                <label for="residence_permit_expiry_date"
                                                       class="col-md-3 label-control">{{ __('content.residence_permit_expiry_date') }}</label>
                                                <div class="col-md-9">
                                                    <input name="residence_permit_expiry_date" disabled type="text"
                                                           value="{{ $user->userExtra->residence_permit_expiry_date }}"
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($user->userExtra?->date_of_issu)
                                            <div class="form-group row ">
                                                <label for="date_of_issue"
                                                       class="col-sm-3 label-control">{{ __('content.date_of_issue') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="date" name="date_of_issue"
                                                           class="form-control"
                                                           value="{{ $user->userExtra->date_of_issue }}"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($user->userExtra?->expiry_date)
                                            <div class="form-group row ">
                                                <label for="expiry_date"
                                                       class="col-sm-3 label-control">{{ __('content.expiry_date') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="date" name="expiry_date" class="form-control"
                                                           value="{{ $user->userExtra->expiry_date }}"/>
                                                </div>
                                            </div>
                                        @endif
                                    @endif

                                    @if (!empty($user->address))
                                        <div class="form-group row">
                                            <label for="address"
                                                   class="col-md-3 label-control">{{ __('content.address') }}</label>
                                            <div class="col-md-9">
                                                <input disabled type="text" name="address" class="form-control"
                                                       placeholder="{{ __('content.address') }}"
                                                       value="{{ old('address') ?: $user->address }}"/>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($order->extra_data && isset($order->extra_data['agent_number']))
                                        <div class="form-group row">
                                            <label for="id_number"
                                                   class="col-md-3 label-control">{{ __('content.id_number') }}</label>
                                            <div class="col-md-9">
                                                <input type="text" name="id_number" class="form-control"
                                                       placeholder="{{ __('content.id_number') }}"
                                                       value="{{ old('id_number') ?: $user->userExtra?->id_number }}"/>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            @endforeach

                            @if ($order->mt_account_id && !in_array($order->orderType->key, ['request_dynamic_leverage']))
                                <div class="form-group row">
                                    <label for="country_id"
                                        class="col-md-3 label-control">{{ __('content.login') }}</label>
                                    <div class="col-md-9">
                                        <input name="mt_account_id" disabled type="text"  value="{{ $order->mtAccount->login ?? '-' }}" class="form-control"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="country_id"
                                        class="col-md-3 label-control">{{ __('content.mt_group') }}</label>
                                    <div class="col-md-9">
                                        <input name="mt_account_id" disabled type="text"  value="{{ $order->mtAccount->mtGroup->name  ?? '-' }}" class="form-control"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="country_id"
                                        class="col-md-3 label-control">{{ __('content.trading_platform') }}</label>
                                    <div class="col-md-9">
                                        <input name="mt_account_id" disabled type="text"  value="{{ $order->mtAccount->mtGroup->tradingPlatform->name ?? '-' }}" class="form-control"/>
                                    </div>
                                </div>
                            @endif

                            @if ($user_documents && $user_documents->isNotEmpty() && !in_array($order->orderType->key, ['application_verification' ,'compliance_review']))
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <div class="row">
                                            @php $counter2 = 1; @endphp
                                            @foreach ($user_documents as $document)
                                                <div class="col-12">
                                                    <span class="font-weight-bold mb-1 d-block text-uppercase">
                                                        {{ __('content.user_documents') }}
                                                        @if (count($user_documents) > 1)
                                                            {{ $counter2++ }}
                                                        @endif
                                                    </span>
                                                </div>
                                                @foreach ($document as $iden)
                                                    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2">
                                                        @php
                                                            $d_path = $iden->path;
                                                            $d_path_extension = pathinfo($d_path, PATHINFO_EXTENSION);
                                                            $d_path_src = asset('/storage/user-documents/' . $d_path);
                                                        @endphp
                                                        @if ($d_path_extension == 'pdf' || $d_path_extension == 'PDF')
                                                            <a class='pdf-viewer-modal thumbnail'
                                                               href='#pdf-viewer-modal'
                                                               data-user="{{ $order->user->id }}" data-toggle='modal'
                                                               data-asset-url="{{ $d_path_src }}">
                                                                <span class="bg-image"
                                                                      style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                            </a>
                                                        @else
                                                            <a class='img-viewer-modal thumbnail'
                                                               href='#img-viewer-modal'
                                                               data-user="{{ $order->user->id }}" data-toggle='modal'
                                                               data-asset-url="{{ $d_path_src }}">
                                                                <span class="bg-image"
                                                                      style="background-image:url('{{ $d_path_src }}')"></span>
                                                            </a>
                                                        @endif
                                                        <div class="text-capitalize caption mt-1">
                                                            {{ $types[$iden->type] ?? __('content.' . $iden->type) }}
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endforeach
                                        </div>
                                        @if($user?->userExtra?->idwise_journey_id)
                                            <div class="row">
                                                <div class="col-md-9 col-12">
                                                    <a @can('id-wise-user_document') target="_blank"
                                                       href="{{ $order->user->generateIdwiseJourneysUrl() }}"
                                                       @endcan
                                                       class="btn btn-outline-secondary badge-{{($order->user?->userExtra?->documents_verification == 'Approved') ? 'success' : (($order->user?->userExtra?->documents_verification == 'Rejected') ? 'danger' : ($user?->userExtra?->documents_verification == 'Incomplete' ? 'info' :  'warning'))}}">
                                                        <i class="las la-{{
                                                        ($order->user?->userExtra?->documents_verification == 'Approved') ? 'check' :
                                                        (($order->user?->userExtra?->documents_verification == 'Rejected') ? 'times' :
                                                        ($order->user?->userExtra?->documents_verification == 'Incomplete' ? 'file-upload' :  'exclamation-circle'))
                                                        }}"></i>
                                                        @can('id-wise-user_document') ? {{ __('content.idwise_portal') }} : {{ __('content.idwise_no_portal', ['STATUS' => $order->user?->userExtra?->documents_verification]) }} @endcan
                                                    </a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if (isset($app_payment_banks) && count($app_payment_banks) > 0)
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">{{ __('content.banking_details') }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                <tr>
                                                    <th>{{ __('content.account_number_IBAN') }}</th>
                                                    <th>{{ __('content.swift_code') }}</th>
                                                    <th>{{ __('content.bank_name') }}</th>
                                                    <th>{{ __('content.beneficiary_name') }}</th>
                                                    <th>{{ __('content.created_at') }}</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach ($app_payment_banks as $app_payment_bank)
                                                    @include('templates.crm.admin.app_payment_bank.show_banks_fields')
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if (isset($app_payment_gateways) && count($app_payment_gateways) > 0)
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">{{ __('content.payment_gateway_details') }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                <tr>
                                                    <th>{{ __('content.gateway') }}</th>
                                                    <th>{{ __('content.account_number') }}</th>
                                                    <th>{{ __('content.created_at') }}</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach ($app_payment_gateways as $app_payment_gateway)
                                                    @include('templates.crm.admin.app_payment_gateway.show_gateways_fields')
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if (!empty($old_data))
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">{{ __('content.data_changed') }}</span>
                                    </div>
                                </div>

                                @foreach ($old_data as $name => $data)
                                    <div class="form-group row">
                                        <div class="offset-md-3 col-md-9">
                                            <span class="font-weight-bold text-uppercase">{{ $name }}</span>
                                        </div>
                                    </div>

                                    @if (is_array($data))
                                        <div class="form-group row">
                                            <div class="offset-md-3 col-md-9">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>{{ __('content.field') }}</th>
                                                                <th>{{ __('content.old') }}</th>
                                                                <th>{{ __('content.new') }}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($data as $col => $value)
                                                                @if (array_key_exists($col, $new_data[$name]))
                                                                    <tr>
                                                                        <td class="text-capitalize">{{ str_replace(['_', 'id', 'show'], ' ', $col) }} </td>
                                                                        @if (!array_key_exists($name, $is_documents))
                                                                            <td>{{ $value ? $value : '-' }}</td>
                                                                            <td>{!! $new_data[$name][$col] ?? '-' !!}
                                                                        @else
                                                                            <td>
                                                                                @php
                                                                                    $d_path = $value;
                                                                                    $d_path_extension = pathinfo($d_path, PATHINFO_EXTENSION);
                                                                                    $d_path_src = asset('/storage/user-documents/' . $d_path);
                                                                                @endphp
                                                                                @if ($d_path_extension == 'pdf' || $d_path_extension == 'PDF')
                                                                                    <a class='pdf-viewer-modal thumbnail'
                                                                                    href='#pdf-viewer-modal'
                                                                                    data-toggle='modal'
                                                                                    data-asset-url="{{ $d_path_src }}">
                                                                                            <span class="bg-image"
                                                                                                style="background-image:url('{{ asset_local('templates/crm/default/imgs/pdf-icon.png') }}')"></span>
                                                                                    </a>
                                                                                @else
                                                                                    <a class='img-viewer-modal thumbnail'
                                                                                    href='#img-viewer-modal'
                                                                                    data-toggle='modal'
                                                                                    data-asset-url="{{ $d_path_src }}">
                                                                                            <span class="bg-image"
                                                                                                style="background-image:url('{{ $d_path_src }}')"></span>
                                                                                    </a>
                                                                                @endif
                                                                            </td>
                                                                            <td>
                                                                                @php
                                                                                    $d_path = $new_data[$name][$col];
                                                                                    $d_path_extension = pathinfo($d_path, PATHINFO_EXTENSION);
                                                                                    $d_path_src = asset('/storage/user-documents/' . $d_path);
                                                                                @endphp
                                                                                @if ($d_path_extension == 'pdf' || $d_path_extension == 'PDF')
                                                                                    <a class='pdf-viewer-modal thumbnail'
                                                                                    href='#pdf-viewer-modal'
                                                                                    data-toggle='modal'
                                                                                    data-asset-url="{{ $d_path_src }}">
                                                                                            <span class="bg-image"
                                                                                                style="background-image:url('{{ asset_local('templates/crm/default/imgs/pdf-icon.png') }}')"></span>
                                                                                    </a>
                                                                                @else
                                                                                    <a class='img-viewer-modal thumbnail'
                                                                                    href='#img-viewer-modal'
                                                                                    data-toggle='modal'
                                                                                    data-asset-url="{{ $d_path_src }}">
                                                                                            <span class="bg-image"
                                                                                                style="background-image:url('{{ $d_path_src }}')"></span>
                                                                                    </a>
                                                                                @endif
                                                                            </td>
                                                                        @endif
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @endif

                            @if (!empty($mt_group_details) && in_array($order->orderType->key, ['open_a_real_account', 'application_verification']))
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">{{ __('content.live_account') }}</span>
                                    </div>
                                </div>

                                @if ($mt_group_details->account_type)
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                               for="account_type">{{ __('content.account_type') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="account_type" name="account_type"
                                                   value="{{ $mt_group_details->account_type }}" class="form-control"
                                                   disabled>
                                        </div>
                                    </div>
                                @endif

                                @if ($mt_group_details->tradingPlatform)
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                               for="currency">{{ __('content.platform') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="platform" name="platform"
                                                   value="{{ $mt_group_details->tradingPlatform->name }}"
                                                   class="form-control" disabled>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row {{ $errors->has('leverage') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="leverage">
                                        {{__('content.leverage')}}
                                    </label>
                                    <div class="col-md-9">
                                        <select {{ $readonly ?? '' }} id="leverage" name="leverage" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{__('content.leverage')}}" title="{{__('content.leverage')}}">
                                            @php
                                                $selected_levarage = null;
                                                if ($order->extra_data && array_key_exists('leverage', $extra_data)){
                                                    $selected_levarage = $order->extra_data['leverage'];
                                                }else{
                                                    $selected_levarage = $mt_group_details->default_leverage;
                                                }
                                            @endphp
                                            @foreach ($leverages as $l)
                                                <option value="{{ $l }}"
                                                @if ($selected_levarage == $l)
                                                    selected
                                                @endif
                                                >1:{{ $l }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('leverage'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('leverage') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if ($mt_group_details->name && blank($available_mt_groups))
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                               for="group_name">
                                            {{ __('content.group_name') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="group_name" name="group_name"
                                                   value="{{ $mt_group_details->name }}"
                                                   class="form-control" disabled>
                                        </div>
                                    </div>
                                @elseif (!blank($available_mt_groups))
                                    <div class="form-group row {{ $errors->has('mt_group_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="mt_group_id">
                                            {{__('content.group_name')}}
                                        </label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} id="mt_group_id" name="mt_group_id" class="form-control selectpicker"
                                                data-live-search="true" data-live-search-placeholder="{{__('content.group_name')}}" title="{{__('content.group_name')}}">
                                                @foreach ($available_mt_groups as $group)
                                                    <option value="{{ $group->id }}"
                                                    @if ($group->id == $mt_group_details->id)
                                                        selected
                                                    @endif
                                                    >{{ $group->display_name }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('mt_group_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('mt_group_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @if ($mt_group_details->currency)
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                               for="currency">{{ __('content.currency') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="currency" name="currency"
                                                   value="{{ $mt_group_details->currency->code }}" class="form-control"
                                                   disabled>
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if($order->extra_data && isset($order->extra_data['agent_number']) && in_array($order->orderType->key, ['open_a_real_account', 'application_verification']))
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">{{ __('content.live_account') }}</span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="agent_number">{{ __('content.agent_number') }}</label>
                                    <div class="col-md-9">
                                        <input name="agent_number"
                                               class="form-control"
                                               type="text"
                                               disabled
                                               placeholder="{{ __('content.agent_number') }}"
                                               value="{{$order->extra_data['agent_number']}}"/>
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('trading_platform') ? ' has-error' : '' }}">
                                    <label for="trading_platform" class="col-md-3 label-control">{{ __('content.trading_platform') }}</label>
                                    <div class="col-md-9">
                                        <select name="trading_platform" class="form-control selectpicker" data-placeholedrt="{{ __('content.trading_platform') }}">
                                            <option value="">{{ __('content.trading_platform') }}</option>
                                            @foreach ($trading_platforms as $id => $name)
                                                <option value="{{ $id }}"
                                                @if(old('trading_platform') == $id)
                                                    selected
                                                @endif
                                                > {{ $name }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('trading_platform'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('trading_platform') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('agnet_mt_group') ? ' has-error' : '' }}">
                                    <label for="agnet_mt_group" class="col-md-3 label-control">{{ __('content.agent_groups') }}</label>
                                    <div class="col-md-9">
                                        <select name="agnet_mt_group" id="agnet_mt_group" class="form-control selectpicker" data-placeholder="{{ __('content.agent_groups') }}">
                                            <option value="">{{ __('content.agent_groups') }}</option>
                                        </select>
                                        @if ($errors->has('agnet_mt_group'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('agnet_mt_group') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="citizenship_confirmed_at"
                                            class="col-sm-3 label-control">{!! __('content.us_citizen_or_declarations') !!}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="citizenship_confirmed_at" class="form-control"
                                                value="{{ $order->user?->userExtra?->citizenship_confirmed_at ? __('content.yes') : __('content.no') }}"/>
                                    </div>
                                </div>
                            @endif

                            @if (!empty($mt_account_leverage) && in_array($order->orderType->key , ['update_account_leverage' , 'request_dynamic_leverage']))
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span
                                            class="font-weight-bold text-uppercase">{{ __('content.live_account') }}</span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="leverage">{{ __('content.requested_leverage') }}</label>
                                    <div class="col-md-9">
                                        <input disabled class="form-control" type="text"
                                               value="1:{{ $mt_account_leverage }}"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="login">{{ __('content.country') }}</label>
                                    <div class="col-md-9">
                                        <input disabled class="form-control" type="text"
                                               value="{{ $order->user->country->name }}"/>
                                    </div>
                                </div>

                                @if ($application->affiliateWebsite)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control"
                                               for="login">{{ __('content.affiliate_website') }}</label>
                                        <div class="col-md-9">
                                            <input disabled class="form-control" type="text"
                                                   value="{{ $application->affiliateWebsite->name ?? '-' }}"/>
                                        </div>
                                    </div>
                                @endif

                                @if($order->orderType->key == 'request_dynamic_leverage')
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control"
                                               for="balance">{{ __('content.agent_account') }}</label>
                                        <div class="col-md-9">
                                            <input disabled class="form-control" type="text"
                                                   value="{{ $mt_account_details->agent_number }}"/>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="login">{{ __('content.mt_login') }}</label>
                                    <div class="col-md-9">
                                        <input disabled class="form-control" type="text"
                                               value="{{ $order->mtAccount->login }}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="login">{{ __('content.group') }}</label>
                                    <div class="col-md-9">
                                        <input disabled class="form-control" type="text"
                                               value="{{ $order->mtAccount->mtGroup->display_name }}"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="platform">{{ __('content.platform') }}</label>
                                    <div class="col-md-9">
                                        <input disabled class="form-control text-uppercase" type="text"
                                               value="{{ $order->mtAccount->mtGroup->tradingPlatform->name }}"/>
                                    </div>
                                </div>

                                @if ($mt_account_details)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control"
                                               for="leverage">{{ __('content.current_leverage') }}</label>
                                        <div class="col-md-9">
                                            <input disabled class="form-control" type="text"
                                                   value="1:{{ $mt_account_details->leverage }}"/>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-3 label-control"
                                               for="equity">{{ __('content.equity') }}</label>
                                        <div class="col-md-9">
                                            <input disabled class="form-control" type="text"
                                                   value="{{ $mt_account_details->equity }}"/>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-3 label-control"
                                               for="credit">{{ __('content.credit') }}</label>
                                        <div class="col-md-9">
                                            <input disabled class="form-control" type="text"
                                                   value="{{ $mt_account_details->credit }}"/>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-3 label-control"
                                               for="balance">{{ __('content.balance') }}</label>
                                        <div class="col-md-9">
                                            <input disabled class="form-control" type="text"
                                                   value="{{ $mt_account_details->balance }}"/>
                                        </div>
                                    </div>
                                @endif

                                @php $user_wallet = $order->application->appWallet->first(); @endphp
                                @if ($user_wallet)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control"
                                               for="balance">{{ __('content.wallet_balance') }}</label>
                                        <div class="col-md-6 col-6">
                                            <input disabled class="form-control" type="text"
                                                   value="{{ $user_wallet->balance }}"/>
                                        </div>
                                        <div class="col-md-3 col-6">
                                            <input disabled class="form-control" type="text"
                                                   value="{{ $user_wallet->currency->code }}"/>
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if(in_array($order->orderType->key, ['request_dynamic_leverage']))
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">{{ __('content.other_trading_accounts') }}</span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                <tr>
                                                    <th>{{ __('content.platform') }}</th>
                                                    <th>{{ __('content.login') }}</th>
                                                    <th>{{ __('content.group') }}</th>
                                                    <th>{{ __('content.leverage') }}</th>
                                                    <th>{{ __('content.balance') }}</th>
                                                    <th>{{ __('content.equity') }}</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @forelse ($otherUserTradingAccounts as $account)
                                                    <tr>
                                                        <td>{{ strtoupper($account->mtGroup->tradingPlatform->name) }}</td>
                                                        <td>{{ $account->login }}</td>
                                                        <td>{{ $account->mtGroup->display_name }}</td>
                                                        <td>1:{{ $account->metaTraderRealAccount?->leverage }}</td>
                                                        <td>{{ $account->metaTraderRealAccount?->balance }}</td>
                                                        <td>{{ $account->metaTraderRealAccount?->equity }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center">
                                                            {{ __('content.no_data_available') }}
                                                        </td>
                                                    </tr>
                                                @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(in_array($order->orderType->key, ['stop_out_level_five_percent']))
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">{{ __('content.trading_accounts_to_change_mt_group') }}</span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('content.platform') }}</th>
                                                        <th>{{ __('content.login') }}</th>
                                                        <th>{{ __('content.group') }}</th>
                                                        <th>{{ __('content.leverage') }}</th>
                                                        <th>{{ __('content.balance') }}</th>
                                                        <th>{{ __('content.equity') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($changeStopOutMtAccountsList as $account)
                                                        <tr>
                                                            <td>{{ strtoupper($account->mtGroup->tradingPlatform->name) }}</td>
                                                            <td>{{ $account->login }}</td>
                                                            <td>{{ $account->mtGroup->display_name }}</td>
                                                            <td>1:{{ $account->metaTraderRealAccount?->leverage }}</td>
                                                            <td>{{ $account->metaTraderRealAccount?->balance }}</td>
                                                            <td>{{ $account->metaTraderRealAccount?->equity }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="6" class="text-center">
                                                                {{ __('content.no_data_available') }}
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if (in_array($order->orderType->key, ['add_new_ib_offer']))
                                @php
                                    $ib_offer_path = ($order->offer ? $order->offer : $ib_offer?->offer_document) ?? null;
                                @endphp

                                @if ($ib_offer_path)
                                    <div class="form-group row">
                                        @php
                                            $path_extention = pathinfo($ib_offer_path, PATHINFO_EXTENSION);
                                            $path_src = asset('/storage/ib-offers/' . $ib_offer_path) ;
                                        @endphp
                                        <label class="label-control col-md-3">{{ __('content.offer') }}</label>
                                        <div class="col-md-3">
                                            @if (strtolower($path_extention) == 'pdf')
                                                <a class='pdf-viewer-modal thumbnail' href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                    <span class="bg-image"style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                </a>
                                            @else
                                                <a class='img-viewer-modal thumbnail' href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                    <span class="bg-image"style="background-image:url({{ $path_src }})"></span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if (in_array($order->orderType->key, ['complete_ib_offer', 'join_partnership_program']))
                                @php
                                    $ib_offer_path = ($order->offer ? $order->offer : $ib_offer?->offer_document) ?? null;
                                @endphp

                                @if ($ib_offer_path)
                                    <div class="form-group row">
                                        @php
                                            $path_extention = pathinfo($ib_offer_path, PATHINFO_EXTENSION);
                                            $path_src = asset('/storage/ib-offers/' . $ib_offer_path) ;
                                        @endphp
                                        <label class="label-control col-md-3">{{ __('content.offer') }}</label>
                                        <div class="col-md-3">
                                            @if (strtolower($path_extention) == 'pdf')
                                                <a class='pdf-viewer-modal thumbnail' href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                    <span class="bg-image"style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                </a>
                                            @else
                                                <a class='img-viewer-modal thumbnail' href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                    <span class="bg-image"style="background-image:url({{ $path_src }})"></span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @if (in_array($order->orderType->key, [ 'complete_ib_offer', 'join_partnership_program']))
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control"
                                            for="portal_type">{{ __('content.portal_type') }}
                                        </label>
                                        <div class="col-md-9">
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input
                                                    class="custom-control-input @error('portal_type') is-invalid @enderror"
                                                    type="radio" name="portal_type"
                                                    id="ingot" value="ingot"
                                                    @if((isset($order->extra_data['portal_type']) && $order->extra_data['portal_type'] == 'ingot')
                                                    || old('portal_type') == 'ingot')
                                                    checked
                                                    @endif
                                                >
                                                <label class="custom-control-label"
                                                    for="ingot">{{ __('content.ingot_portal') }}
                                                </label>
                                            </div>

                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input
                                                    class="custom-control-input @error('portal_type') is-invalid @enderror"
                                                    type="radio" name="portal_type"
                                                    id="cellxpert" value="cellxpert"
                                                    @if((isset($order->extra_data['portal_type']) && $order->extra_data['portal_type'] == 'cellxpert')
                                                    || old('portal_type') == 'cellxpert' )
                                                    checked @endif
                                                >
                                                <label class="custom-control-label"
                                                    for="cellxpert">{{ __('content.cellxpert_portal') }}
                                                </label>
                                            </div>
                                            @error('portal_type')
                                            <div class="help-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                @endif

                                <div id="ingot_portal" style="display: none">
                                    @include('templates.crm.admin.orders_management.ingot-agent-account', [
                                        'ib_offer' => $ib_offer,
                                        'trading_platforms' => $trading_platforms,
                                        'trading_servers' => $trading_servers,
                                        'currencies' => $currencies,
                                        'mt_groups_types' => $mt_groups_types,
                                        'referral_link_types' => $referral_link_types,
                                        'readonly' => $readonly,
                                        'order' => $order,
                                    ])
                                </div>

                                <div id="cellxpert_portal" style="display: none">
                                    @include('templates.crm.admin.orders_management.cellxpert-agent-account', [
                                       'ib_offer' => $ib_offer,
                                       'trading_platforms' => $trading_platforms,
                                       'currencies' => $currencies,
                                       'mt_groups_types' => $mt_groups_types,
                                       'referral_link_types' => $referral_link_types,
                                       'readonly' => $readonly,
                                       'order' => $order,
                                   ])
                                </div>
                            @endif

                            @if ($order->orderType->key == 'cliq_verification_request')
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">{{ __('content.cliq_details') }}</span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="payment_slug">{{ __('content.payment') }}</label>
                                    <div class="col-md-9">
                                        <input name="payment_slug" class="form-control"
                                               type="text"
                                               disabled
                                               placeholder="{{ __('content.payment') }}"
                                               value="{{$order->payment_slug}}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="wallet_type">{{ __('content.wallet_type') }}</label>
                                    <div class="col-md-9">
                                        <input name="wallet_type" class="form-control"
                                               type="text"
                                               disabled
                                               placeholder="{{ __('content.wallet_type') }}"
                                               value="{{$order->wallet_type}}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="account_number">{{ __('content.account_number') }}</label>
                                    <div class="col-md-9">
                                        <input name="account_number" class="form-control"
                                               type="text"
                                               disabled
                                               placeholder="{{ __('content.account_number') }}"
                                               value="{{$order->account_number}}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="full_name_in_crm">{{ __('content.full_name_in_crm') }}</label>
                                    <div class="col-md-9">
                                        <input name="full_name_in_crm" class="form-control"
                                               type="text"
                                               disabled
                                               placeholder="{{ __('content.full_name_in_crm') }}"
                                               value="{{$order->full_name_in_crm}}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="full_name_in_cliq">{{ __('content.full_name_in_cliq') }}</label>
                                    <div class="col-md-9">
                                        <input name="full_name_in_cliq" class="form-control"
                                               type="text"
                                               disabled
                                               placeholder="{{ __('content.full_name_in_cliq') }}"
                                               value="{{$order->full_name_in_cliq}}"/>
                                    </div>
                                </div>
                            @endif

                            @if ($order->orderType->key == 'verify_financial_information')
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">{{ __('content.financial_information') }}</span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="iban">{{ __('content.iban') }}</label>
                                    <div class="col-md-9">
                                        <input name="iban" class="form-control" type="text" disabled
                                            placeholder="{{ __('content.iban') }}" value="{{$order->extra_data['iban']}}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="bank_name">{{ __('content.bank_name') }}</label>
                                    <div class="col-md-9">
                                        <input name="bank_name" class="form-control" type="text" disabled
                                            placeholder="{{ __('content.bank_name') }}" value="{{$order->extra_data['bank_name']}}"/>
                                    </div>
                                </div>

                                @if (!empty($order->extra_data['swift_code']))
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control"
                                            for="swift_code">{{ __('content.swift_code') }}</label>
                                        <div class="col-md-9">
                                            <input name="swift_code" class="form-control" type="text" disabled
                                                placeholder="{{ __('content.swift_code') }}" value="{{$order->extra_data['swift_code'] }}"/>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="account_number">{{ __('content.account_number') }}</label>
                                    <div class="col-md-9">
                                        <input name="account_number" class="form-control" type="text" disabled
                                            placeholder="{{ __('content.account_number') }}" value="{{$order->extra_data['account_number']}}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="beneficiary_name">{{ __('content.beneficiary_name') }}</label>
                                    <div class="col-md-9">
                                        <input name="beneficiary_name" class="form-control" type="text" disabled
                                            placeholder="{{ __('content.beneficiary_name') }}" value="{{$order->extra_data['beneficiary_name']}}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="country">{{ __('content.country') }}</label>
                                    <div class="col-md-9">
                                        <input name="country" class="form-control" type="text" disabled
                                            placeholder="{{ __('content.country') }}" value="{{$country ?? '-' }}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                           for="currency">{{ __('content.currency') }}</label>
                                    <div class="col-md-9">
                                        <input name="currency" class="form-control" type="text" disabled
                                            placeholder="{{ __('content.currency') }}" value="{{$currency ?? '-' }}"/>
                                    </div>
                                </div>

                                @if (isset($order->extra_data['bank_statement']))
                                    <div class="form-group row">
                                        <label for="bank_statement" class="col-sm-3 label-control">{{ __('content.bank_statement') }}</label>
                                        <div class="col-lg-3 col-md-4 col-12">
                                            @php
                                                $b_statment_path_extention = pathinfo($order->extra_data['bank_statement'], PATHINFO_EXTENSION);
                                                $b_statment_path_src = asset('storage/bank-statements/' . $order->extra_data['bank_statement']);
                                            @endphp
                                            @if ($b_statment_path_extention == 'pdf' || $b_statment_path_extention == 'PDF')
                                                <a class='pdf-viewer-modal thumbnail'
                                                    href='#pdf-viewer-modal'
                                                    data-user="{{ $order->user->id }}" data-toggle='modal'
                                                    data-asset-url="{{ $b_statment_path_src }}">
                                                    <span class="bg-image" style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                </a>
                                            @else
                                                <a class='img-viewer-modal thumbnail'
                                                    href='#img-viewer-modal'
                                                    data-user="{{ $order->user->id }}" data-toggle='modal'
                                                    data-asset-url="{{ $b_statment_path_src }}">
                                                    <span class="bg-image" style="background-image:url('{{ $b_statment_path_src }}')"></span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if (in_array($order->orderType->key, ['request_new_instrument']))
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">
                                            {{ __('content.request_details') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="symbol"
                                           class="col-sm-3 label-control">{{ __('content.symbol_name') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="symbol" class="form-control"
                                               placeholder="{{ __('content.symbol_name') }}" value="{{ $order->symbol }}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="symbol_name"
                                           class="col-sm-3 label-control">{{ __('content.ticket_name') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="symbol_name" class="form-control"
                                               placeholder="{{ __('content.ticket_name') }}"
                                               value="{{ $order->symbol_name }}"/>
                                    </div>
                                </div>


                                @if ($order->market_name)
                                    <div class="form-group row">
                                        <label for="market_name"
                                               class="col-sm-3 label-control">{{ __('content.market') }}</label>
                                        <div class="col-md-9">
                                            <input disabled type="text" name="market_name" class="form-control"
                                                   placeholder="{{ __('content.market') }}"
                                                   value="{{ $order->market_name }}"/>
                                        </div>
                                    </div>
                                @endif

                                @if ($trading_platform)
                                    <div class="form-group row">
                                        <label for="trading_platform"
                                               class="col-sm-3 label-control">{{ __('content.trading_platform') }}</label>
                                        <div class="col-md-9">
                                            <input disabled type="text" name="trading_platform" class="form-control"
                                                   placeholder="{{ __('content.trading_platform') }}"
                                                   value="{{ $trading_platform }}"/>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row">
                                    <label for="product_category"
                                           class="col-sm-3 label-control">{{ __('content.product_category') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="product_category" class="form-control"
                                               placeholder="{{ __('content.product_category') }}"
                                               value="{{ $product_category }}"/>
                                    </div>
                                </div>

                                @if (!$already_exists)
                                    @if($show_instrument_details || $order->margin)
                                        <div class="form-group row @error('margin') has-error @enderror">
                                            <label for="margin"
                                                class="col-md-3 label-control">{{ __('content.margin') }}</label>
                                            <div class="col-md-9">
                                                <input type="text" name="margin" class="form-control"
                                                    value="{{ (old('margin' , $order->margin)) }}"/>
                                                @error('margin')
                                                <span class="help-block">
                                        <strong>{{ $errors->first('margin') }}</strong>
                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    @endif

                                    @if($show_instrument_details || $order->swap)
                                        <div class="form-group row @error('swap_long') has-error @enderror">
                                            <label for="swap_long"
                                                    class="col-md-3 label-control">{{ __('content.swap_long') }}</label>
                                            <div class="col-md-9">
                                                <input type="text" name="swap_long" class="form-control"
                                                        value="{{ (old('swap_long' , $order->swap_long)) }}"/>
                                                @error('swap_long')
                                                <span class="help-block">
                                            <strong>{{ $errors->first('swap_long') }}</strong>
                                            </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group row @error('swap_short') has-error @enderror">
                                            <label for="swap_short"
                                                    class="col-md-3 label-control">{{ __('content.swap_short') }}</label>
                                            <div class="col-md-9">
                                                <input type="text" name="swap_short" class="form-control"
                                                        value="{{ (old('swap_short' , $order->swap_short)) }}"/>
                                                @error('swap_short')
                                                <span class="help-block">
                                            <strong>{{ $errors->first('swap_short') }}</strong>
                                            </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group row @error('min_spread') has-error @enderror">
                                            <label for="min_spread"
                                                    class="col-md-3 label-control">{{ __('content.min_spread') }}</label>
                                            <div class="col-md-9">
                                                <input type="text" name="min_spread" class="form-control"
                                                        value="{{ (old('min_spread' , $order->min_spread)) }}"/>
                                                @error('min_spread')
                                                <span class="help-block">
                                            <strong>{{ $errors->first('min_spread') }}</strong>
                                            </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group row @error('markup_spread') has-error @enderror">
                                            <label for="markup_spread"
                                                    class="col-md-3 label-control">{{ __('content.markup_spread') }}</label>
                                            <div class="col-md-9">
                                                <input type="text" name="markup_spread" class="form-control"
                                                        value="{{ (old('markup_spread' , $order->markup_spread)) }}"/>
                                                @error('markup_spread')
                                                <span class="help-block">
                                            <strong>{{ $errors->first('markup_spread') }}</strong>
                                            </span>
                                                @enderror
                                            </div>
                                        </div>
                                    @endif

                                    @if($show_instrument_details || $order->contract_size)
                                        <div class="form-group row @error('contract_size') has-error @enderror">
                                            <label for="contract_size"
                                                class="col-md-3 label-control">{{ __('content.contract_size') }}</label>
                                            <div class="col-md-9">
                                                <input type="text" name="contract_size" class="form-control"
                                                    value="{{ (old('contract_size' , $order->contract_size)) }}"/>
                                                @error('contract_size')
                                                <span class="help-block">
                                        <strong>{{ $errors->first('contract_size') }}</strong>
                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    @endif

                                    @if($show_instrument_details || $order->commission)
                                        <div class="form-group row @error('commission') has-error @enderror">
                                            <label for="commission"
                                                class="col-md-3 label-control">{{ __('content.commission') }}</label>
                                            <div class="col-md-9">
                                                <input type="text" name="commission" class="form-control"
                                                    value="{{ (old('commission' , $order->commission))}}"/>
                                                @error('commission')
                                                <span class="help-block">
                                        <strong>{{ $errors->first('commission') }}</strong>
                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    @endif
                                @endif


                            @endif

                            @if(in_array($order->orderType->key, ['request_new_report']))
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">
                                            {{ __('content.request_details') }}
                                        </span>
                                    </div>
                                </div>

                                @if ($account_equities)
                                    <div class="form-group row">
                                        <label for="instrument"
                                               class="col-sm-3 label-control">{{ __('content.instrument') }}</label>
                                        <div class="col-md-9">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover">
                                                    <thead>
                                                    <tr>
                                                        <th>{{ __('content.login') }}</th>
                                                        <th>{{ __('content.equity') }}</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach ($account_equities as $login => $equity)
                                                        <tr>
                                                            <td>{{ $login }}</td>
                                                            <td>{{ $equity }}</td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if (!empty($report_instruments))
                                    <div class="form-group row">
                                        <label for="instrument"
                                               class="col-sm-3 label-control">{{ __('content.instrument') }}</label>
                                        <div class="col-md-9">
                                            <input disabled type="text" name="instrument" class="form-control"
                                                   placeholder="{{ __('content.instrument') }}"
                                                   value="{{ implode(', ', (array) $report_instruments) }}"/>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row">
                                    <label for="timeline"
                                           class="col-sm-3 label-control">{{ __('content.timeline') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="timeline" class="form-control"
                                               placeholder="{{ __('content.timeline') }}"
                                               value="{{ trans_choice('content.month_number', $order->timeline) }}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="language"
                                           class="col-sm-3 label-control">{{ __('content.language') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="language" class="form-control"
                                               placeholder="{{ __('content.language') }}"
                                               value="{{ $order->language }}"/>
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('details') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                           for="details">{{ __('content.need_for_report') }}</label>
                                    <div class="col-md-9">
                                        <textarea disabled id="details" rows="6" name="details" class="form-control"
                                                  placeholder="{{ __('content.details') }}">
                                            {!! $order->details !!}
                                        </textarea>
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('report_link') ? ' has-error' : '' }}">
                                    <label for="report_link"
                                           class="col-sm-3 label-control">{{ __('content.link') }}</label>
                                    <div class="col-md-9">
                                        <input {{ $readonly ?? '' }} type="text" name="report_link" class="form-control"
                                               placeholder="{{ __('content.link') }}"
                                               value="{{ $order->report_link }}"/>
                                        @if ($errors->has('report_link'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('report_link') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if (in_array($order->orderType->key, ['request_open_mam_account']))
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">
                                            {{ __('content.request_details') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="login_number"
                                           class="col-sm-3 label-control">{{ __('content.login_number') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="login_number" class="form-control"
                                               placeholder="{{ __('content.login_number') }}"
                                               value="{{ $agent_account->login }}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="trading_platform"
                                           class="col-sm-3 label-control">{{ __('content.trading_platform') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="trading_platform"
                                               class="form-control text-uppercase"
                                               placeholder="{{ __('content.trading_platform') }}"
                                               value="{{ $agent_account->mtGroup->tradingPlatform->name }} - {{ $agent_account->mtGroup->currency->code }}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="performance_fees"
                                           class="col-sm-3 label-control">{{ __('content.performance_fees') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="performance_fees" class="form-control"
                                               placeholder="{{ __('content.performance_fees') }}"
                                               value="US$ {{ $order->performance_fees }}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="commission_fees"
                                           class="col-sm-3 label-control">{{ __('content.commission_fees') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="commission_fees" class="form-control"
                                               placeholder="{{ __('content.commission_fees') }}"
                                               value="US$ {{ $order->commission_fees }}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="frequency"
                                           class="col-sm-3 label-control">{{ __('content.frequency') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="frequency" class="form-control"
                                               placeholder="{{ __('content.frequency') }}"
                                               value="{{ trans_choice('content.month_number', $order->frequency) }}"/>
                                    </div>
                                </div>

                                @if ($order->certificate)
                                    <div class="form-group row">
                                        <label for="certificate"
                                               class="col-sm-3 label-control">{{ __('content.certificate') }}</label>
                                        <div class="col-md-9">
                                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2">
                                                @php $path_extention = pathinfo($order->certificate, PATHINFO_EXTENSION); @endphp
                                                @if (strtolower($path_extention) == 'pdf')
                                                    <a class='pdf-viewer-modal thumbnail' href='#pdf-viewer-modal'
                                                       data-toggle='modal'
                                                       data-asset-url="{{ $order->certificate }}">
                                                        <span class="bg-image"
                                                              style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                    </a>
                                                @else
                                                    <a class='img-viewer-modal thumbnail' href='#img-viewer-modal'
                                                       data-toggle='modal'
                                                       data-asset-url="{{ $order->certificate }}">
                                                        <span class="bg-image"
                                                              style="background-image:url({{ $order->certificate }})"></span>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row {{ $errors->has('group_name') ? ' has-error' : '' }}">
                                    <label class="label-control col-md-3"
                                           for="group_name">{{ __('content.group_name') }}</label>
                                    <div class="col-md-9">
                                        <input {{ $readonly ?? '' }} name="group_name" class="form-control" type="text"
                                               placeholder="{{ __('content.group_name') }}"
                                               value="{{ old('group_name') ?? $order->group_name }}"/>
                                        @if ($errors->has('group_name'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('group_name') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('agent_number') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                           for="agent_number">{{ __('content.mt_account') }}</label>
                                    <div class="col-md-9">
                                        <input {{ $readonly ?? '' }} name="agent_number" class="form-control"
                                               type="text"
                                               placeholder="{{ __('content.mt_account') }}"
                                               value="{{ old('agent_number') ?? $order->agent_number }}"/>
                                        @if ($errors->has('agent_number'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('agent_number') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('password') ? ' has-error' : '' }}">
                                    <label for="password"
                                           class="col-sm-3 label-control">{{ __('content.mt_password') }}</label>
                                    <div class="col-md-9">
                                        <input type="password" name="password" class="form-control"
                                               placeholder="{{ __('content.mt_password') }}"
                                               value="{{ old('password') }}"/>
                                        @if ($errors->has('password'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('password') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if (in_array($order->orderType->key, ['request_mam_detach', 'request_mam_attach']))
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">
                                            {{ __('content.request_details') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="mam_login"
                                           class="col-sm-3 label-control">{{ __('content.mt_account') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="mam_login" class="form-control"
                                               placeholder="{{ __('content.mam_login') }}"
                                               value="{{ $order->mtAccount->login }}"/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="mam_login"
                                           class="col-sm-3 label-control">{{ __('content.mam_login') }}</label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="mam_login" class="form-control"
                                               placeholder="{{ __('content.mam_login') }}"
                                               value="{{ $agent_account }}"/>
                                    </div>
                                </div>

                                @if (!empty($trading_poa))
                                    <div class="form-group row">
                                        <label class="label-control col-md-3">{{ __('content.trading_poa') }}</label>
                                        <div class="col-md-3">
                                            @php
                                                $path_extention = pathinfo($trading_poa, PATHINFO_EXTENSION);
                                                $path_src = asset('/storage/mam-attaches/' . $trading_poa);
                                            @endphp
                                            @if (strtolower($path_extention) == 'pdf')
                                                <a class='pdf-viewer-modal thumbnail' href='#pdf-viewer-modal'
                                                   data-toggle='modal'
                                                   data-asset-url="{{ $path_src }}">
                                                    <span class="bg-image"
                                                          style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                </a>
                                            @else
                                                <a class='img-viewer-modal thumbnail' href='#img-viewer-modal'
                                                   data-toggle='modal'
                                                   data-asset-url="{{ $path_src }}">
                                                    <span class="bg-image"
                                                          style="background-image:url({{ $path_src }})"></span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @if (!empty($profit_tranfer))
                                    <div class="form-group row">
                                        <label class="label-control col-md-3">{{ __('content.profit') }}
                                            {{ __('content.transfer') }}</label>
                                        <div class="col-md-3">
                                            @php
                                                $path_extention = pathinfo($profit_tranfer, PATHINFO_EXTENSION);
                                                $path_src = asset('/storage/mam-attaches/' . $profit_tranfer);
                                            @endphp
                                            @if (strtolower($path_extention) == 'pdf')
                                                <a class='pdf-viewer-modal thumbnail' href='#pdf-viewer-modal'
                                                   data-toggle='modal'
                                                   data-asset-url="{{ $path_src }}">
                                                    <span class="bg-image"
                                                          style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                </a>
                                            @else
                                                <a class='img-viewer-modal thumbnail' href='#img-viewer-modal'
                                                   data-toggle='modal'
                                                   data-asset-url="{{ $path_src }}">
                                                    <span class="bg-image"
                                                          style="background-image:url({{ $path_src }})"></span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if (in_array($order->orderType->key, ['become_wholesale']) 
                                && !empty($order->extra_data['dynamic_leverage_terms_whole_doc'])
                                && $order->extra_data['dynamic_leverage_terms_whole_doc'] === true
                            )
                                <div class="form-group row">
                                    <label for="symbol" class="col-sm-3 label-control">
                                        {{ __('content.dynamic_leverage_terms_whole_doc') }}
                                    </label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="symbol" class="form-control"
                                            placeholder="{{ __('content.dynamic_leverage_terms_whole_doc') }}" value="{{ __('content.yes') }}"/>
                                    </div>
                                </div>
                            @endif

                            @if (in_array($order->orderType->key, ['become_sophisticated']) 
                                && !empty($order->extra_data['dynamic_leverage_terms_soph_doc'])
                                && $order->extra_data['dynamic_leverage_terms_soph_doc'] === true
                            )
                                <div class="form-group row">
                                    <label for="symbol" class="col-sm-3 label-control">
                                        {{ __('content.dynamic_leverage_terms_soph_doc') }}
                                    </label>
                                    <div class="col-md-9">
                                        <input disabled type="text" name="symbol" class="form-control"
                                            placeholder="{{ __('content.dynamic_leverage_terms_soph_doc') }}" value="{{ __('content.yes') }}"/>
                                    </div>
                                </div>
                            @endif

                            @if (in_array($order->orderType->key, ['become_sophisticated']))
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">
                                            {{ __('content.eligibility_test_answers') }}
                                        </span>
                                    </div>
                                </div>

                                @foreach ($user_answers as $question)
                                    <div class="form-group row">
                                        <label for="question"
                                               class="col-sm-3 label-control">{{ $question->asicQuestion->question }}</label>
                                        <div class="col-md-9">
                                            <input disabled type="text" name="answer"
                                                   class="form-control position-relative"
                                                   placeholder="{{ __('content.mam_login') }}"
                                                   value="{{ $question->asicAnswer->question_answer }}"/>

                                            @if ($question->asicAnswer->correct)
                                                <span class="badge badge-outline-success position-absolute"
                                                      style="top: 12px; right: 30px">
                                                    {{ __('content.correct') }}</span>
                                            @else
                                                <span class="badge badge-outline-danger position-absolute"
                                                      style="top: 12px; right: 30px">
                                                    {{ __('content.wrong') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            @endif

                            @if (in_array($order->orderType->key, ['g2p_card_request']))
                                @if ($order->extra_data)
                                    <div class="form-group row">
                                        <div class="offset-md-3 col-md-9">
                                            <span class="font-weight-bold text-uppercase">
                                                {{ __('content.extra_data') }}
                                            </span>
                                        </div>
                                    </div>
                                    @foreach ($order->extra_data as $key => $value)
                                        @if($key == 'virtual_card_doc')
                                            <div class="form-group row">
                                                <div class="offset-md-3 col-md-9">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <span class="font-weight-bold mb-1 d-block text-uppercase">
                                                                {{ __('content.signed_virtual_card_doc') }}
                                                            </span>
                                                        </div>
                                                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2">
                                                            @php
                                                                $d_path = $order->extra_data['virtual_card_doc'];
                                                                $d_path_extension = pathinfo($d_path, PATHINFO_EXTENSION);
                                                                $d_path_src = asset('/storage/orders/' . $d_path);
                                                            @endphp
                                                            @if ($d_path_extension == 'pdf' || $d_path_extension == 'PDF')
                                                                <a class='pdf-viewer-modal thumbnail'
                                                                    href='#pdf-viewer-modal'
                                                                    data-user="{{ $order->user->id }}" data-toggle='modal'
                                                                    data-asset-url="{{ $d_path_src }}">
                                                                    <span class="bg-image"
                                                                            style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})">
                                                                    </span>
                                                                </a>
                                                            @endif
                                                            <div class="text-capitalize caption mt-1">
                                                                {{  __('content.virtual_card_doc') }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif ($key == 'residency_permit')
                                            <div class="form-group row">
                                                <div class="offset-md-3 col-md-9">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <span class="font-weight-bold mb-1 d-block text-uppercase">
                                                                {{ __('content.residency_permit') }}
                                                            </span>
                                                        </div>
                                                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2">
                                                            @php
                                                                $r_path = $order->extra_data['residency_permit'];
                                                                $r_path_src = asset('/storage/orders/' . $r_path);
                                                            @endphp
                                                            <a class='img-viewer-modal thumbnail'
                                                                href='#img-viewer-modal'
                                                                data-toggle='modal'
                                                                data-asset-url="{{ $r_path_src }}">
                                                                    <span class="bg-image" style="background-image:url('{{ $r_path_src }}')"></span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif ($key == 'passport')
                                            <div class="form-group row">
                                                <div class="offset-md-3 col-md-9">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <span class="font-weight-bold mb-1 d-block text-uppercase">
                                                                {{ __('content.passport') }}
                                                            </span>
                                                        </div>
                                                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2">
                                                            @php
                                                                $p_path = $order->extra_data['passport'];
                                                                $p_path_src = asset('/storage/orders/' . $p_path);
                                                            @endphp
                                                            <a class='img-viewer-modal thumbnail'
                                                                href='#img-viewer-modal'
                                                                data-toggle='modal'
                                                                data-asset-url="{{ $p_path_src }}">
                                                                    <span class="bg-image" style="background-image:url('{{ $p_path_src }}')"></span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif ($key == 'front_id')
                                            <div class="form-group row">
                                                <div class="offset-md-3 col-md-9">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <span class="font-weight-bold mb-1 d-block text-uppercase">
                                                                {{ __('content.id_front') }}
                                                            </span>
                                                        </div>
                                                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2">
                                                            @php
                                                                $f_path = $order->extra_data['front_id'];
                                                                $f_path_src = asset('/storage/orders/' . $f_path);
                                                            @endphp
                                                            <a class='img-viewer-modal thumbnail'
                                                                href='#img-viewer-modal'
                                                                data-toggle='modal'
                                                                data-asset-url="{{ $f_path_src }}">
                                                                    <span class="bg-image" style="background-image:url('{{ $f_path_src }}')"></span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif ($key == 'back_id')
                                            <div class="form-group row">
                                                <div class="offset-md-3 col-md-9">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <span class="font-weight-bold mb-1 d-block text-uppercase">
                                                                {{ __('content.id_back') }}
                                                            </span>
                                                        </div>
                                                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2">
                                                            @php
                                                                $b_path = $order->extra_data['back_id'];
                                                                $b_path_src = asset('/storage/orders/' . $b_path);
                                                            @endphp
                                                            <a class='img-viewer-modal thumbnail'
                                                                href='#img-viewer-modal'
                                                                data-toggle='modal'
                                                                data-asset-url="{{ $b_path_src }}">
                                                                    <span class="bg-image" style="background-image:url('{{ $b_path_src }}')"></span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif($key!="_token")
                                            <div class="form-group row">
                                                <label for="country_id"
                                                    class="col-md-3 label-control">{{ __('content.'.$key) }}</label>
                                                <div class="col-md-9">
                                                    <input name="{{$key}}" disabled type="text" value="{{ $value ?? 'N/A' }}" class="form-control"/>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif
                            @endif

                            @if($is_partner)
                                <div class="form-group row {{ $errors->has('offer') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="file">{{__('content.offer')}}
                                        <i class="la la-question-circle text-info" data-title="tooltip"
                                        data-placement="top"
                                        title="{{ __('content.application_verification_offer_note') }}"></i>
                                    </label>
                                    <div class="input-group col-md-9">
                                        <div class="custom-file">
                                            <input {{ $readonly ?? '' }} type="file" id="offer" name="offer" value="{{ old('offer')}}" class="custom-file-input">
                                            <label class="custom-file-label" for="offer">{{ __('content.choose_file') }}</label>
                                        </div>

                                        @if (isset($order->extra_data['offer_path']))
                                            @php
                                                $path = explode('.', $order->extra_data['offer_path']);
                                                $path_extention = end($path);
                                                $path_src = asset('/storage/offers/' . $order->extra_data['offer_path']);
                                            @endphp

                                            <div class="input-group-append">
                                                @if (strtolower($path_extention) == 'pdf')
                                                    <button type="button" class='btn btn-outline-secondary pdf-viewer-modal'
                                                            href='#pdf-viewer-modal' data-toggle='modal'
                                                            data-asset-url="{{ $path_src }}">
                                                        <i class="las la-cloud-download-alt"></i>
                                                    </button>
                                                @elseif ($path_extention == 'docx')
                                                    <a download type="button" class='btn btn-outline-secondary'href='{{ $path_src }}'>
                                                        <i class="las la-cloud-download-alt"></i>
                                                    </a>
                                                @else
                                                    <button type="button" class='btn btn-outline-secondary img-viewer-modal'
                                                            href='#img-viewer-modal' data-toggle='modal'
                                                            data-asset-url="{{ $path_src }}">
                                                        <i class="las la-cloud-download-alt"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        @endif

                                        @if ($errors->has('offer'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('offer') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if ($order->extra_data
                                && is_array($order->extra_data)
                                && array_key_exists('upload_document' ,$order->extra_data)
                                && !empty($order->extra_data['upload_document']))
                                @php
                                    $path = $extra_data['upload_document'];
                                    $d_path_extension = pathinfo($path, PATHINFO_EXTENSION);
                                    $d_path_src = asset('/storage/user-documents/' . $path);
                                @endphp

                                <div class="form-group row {{ $errors->has('file') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="file">{{__('content.additional_document')}}</label>
                                    <div class="col-md-3">
                                        @if ($d_path_extension == 'pdf' || $d_path_extension == 'PDF')
                                            <a class='pdf-viewer-modal thumbnail'
                                                href='#pdf-viewer-modal'
                                                data-user="{{ $order->user->id }}" data-toggle='modal'
                                                data-asset-url="{{ $d_path_src }}">
                                                <span class="bg-image" style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                            </a>
                                        @else
                                            <a class='img-viewer-modal thumbnail'
                                            href='#img-viewer-modal'
                                            data-user="{{ $order->user->id }}" data-toggle='modal'
                                            data-asset-url="{{ $d_path_src }}">
                                                <span class="bg-image" style="background-image:url('{{ $d_path_src }}')"></span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if (in_array($order->orderType->key, ['application_verification' ,'compliance_review', 'documents_verification']))
                                <div class="form-group row">
                                   <div class="offset-md-3 col-md-9">
                                        <a target="_blank" href="{{ route('manage-applications.show', [$order->application_id, 'application-information']) }}"
                                            class="btn btn-md btn-dark">
                                            {{ __('content.check_user_application', ['name' => $order->user->getUserHolderName()]) }}
                                        </a>
                                    </div>
                                </div>
                            @endif

                            @if (!$readonly)
                                @if ($departments)
                                    <div class="form-group row {{ $errors->has('role_id') ? ' has-error' : '' }}">
                                        <label class="label-control col-md-3"
                                               for="role_id">{{ __('content.transfer_to') }}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} id="role_id" name="role_id"
                                                    class="form-control selectpicker"
                                                    data-live-search="true"
                                                    data-live-search-placeholder="{{ __('content.transfer_to') }}"
                                                    title="{{ __('content.transfer_to') }}">
                                                <option value="">{{ __('content.transfer_to') }}</option>
                                                @foreach ($departments as $dep_id => $department)
                                                    <option value="{{ $dep_id }}"
                                                            @if (old('role_id') == $dep_id || (empty(old('role_id')) && $order->role_id == $dep_id)) selected @endif>{{ $department }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('role_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('role_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                    <label class="label-control col-md-3" for="status">{{ __('content.status') }}
                                        <i class="la la-question-circle text-info" data-title="tooltip"
                                           data-placement="top"
                                           title="{{ __('content.if_you_want_to_transfer') }}"></i>
                                    </label>
                                    <div class="col-md-9">
                                        @foreach ($statuses as $status_id => $status)
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }} id="status_{{ $status_id }}"
                                                       class="custom-control-input" value="{{ $status_id }}"
                                                       type="radio" name="status"
                                                       @if (old('status') == $status_id || (empty(old('status')) && $order->status == $status_id)) checked @endif>
                                                <label class="custom-control-label" for="status_{{ $status_id }}">
                                                    {{ $status }} </label>
                                            </div>
                                        @endforeach
                                        @if ($errors->has('status'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('status') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }} key"
                                    style="display:none;">
                                <label class="label-control col-md-3" for="key">{{ __('content.email_tags') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip"
                                        data-placement="top"
                                        title="{{ __('content.email_key_tip') }}"></i>
                                </label>
                                <div class="col-md-9">
                                    <select name="key" id="email_tag" class="form-control selectpicker"
                                            data-live-search="true"
                                            data-live-search-placeholder="{{ __('content.email_tags') }}"
                                            title="{{ __('content.email_tags') }}">
                                            <option value=''>{{ __('content.email_tags') }}</option>
                                            <option value="other">{{ __('content.other') }}</option>
                                    </select>
                                    @if ($errors->has('key'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('key') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }} comment" style="display:none;">
                                <label class="label-control col-md-3" for="comment">{{ __('content.comment') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                       title="{{ __('content.this_comment_will_be_saved_in_the_archive') }}"></i>
                                </label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} rows="5" id="comment" name="comment"
                                              class="form-control wysiwyg-no-tool"
                                              placeholder="{{ __('content.type_your_comment') }}">{{ old('comment') ?? $order->comment }}</textarea>
                                    @if ($errors->has('comment'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('comment') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if ((in_array($order->orderType->key, ['application_verification', 'documents_verification', 'compliance_review']) 
                                || in_array($order->orderType->key, ['application_verification', 'documents_verification'])) && !empty($profile_strength_details))
                                <div class="form-group row accepted_fields" style="display:none;">
                                    <label class="label-control col-md-3"
                                           for="accepted_fields">{{ __('content.accepted_fields') }}
                                        <i class="la la-question-circle text-info" data-title="tooltip"
                                           data-placement="top"
                                           title="{{ __('content.if_this_application_is_rejected') }}"></i>
                                    </label>
                                    <div class="col-md-9">
                                        @foreach ($strength_keys as $key => $value)

                                            @if (isset($strength_keys[$key]))
                                                @if (is_array($strength_keys[$key]))
                                                    @foreach ($strength_keys[$key] as $user_id => $status)
                                                        <div class="custom-control custom-checkbox">
                                                            <input {{ $readonly ?? '' }} type="checkbox"
                                                                   class="custom-control-input"
                                                                   id="{{ $key }}_{{ $user_id }}"
                                                                   name="{{ $key }}_{{ $user_id }}"
                                                                   @if ($status) checked @endif />
                                                            <label class="custom-control-label"
                                                                   for="{{ $key }}_{{ $user_id }}">
                                                                {{ ucwords(str_replace('_', ' ', $key)) }}
                                                                @if (count($app_users) > 1)
                                                                    :
                                                                    <b>{{ $users_info[$user_id]['first_name'] ?? '' }}
                                                                        {{ $users_info[$user_id]['last_name'] ?? '' }}</b>
                                                                @endif
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="custom-control custom-checkbox">
                                                        <input {{ $readonly ?? '' }} type="checkbox"
                                                               class="custom-control-input"
                                                               id="{{ $key }}" name="{{ $key }}"
                                                               @if ($strength_keys[$key]) checked @endif />
                                                        <label class="custom-control-label" for="{{ $key }}">
                                                            {{ ucwords(str_replace('_', ' ', $key)) }}
                                                        </label>
                                                    </div>
                                                @endif
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if (in_array($order->orderType->key, ['compliance_review']))
                                <div class="form-group row {{ $errors->has('suspended') ? ' has-error' : '' }}">
                                    <label class="label-control col-md-3"> {{ __('content.suspend_account') }}</label>
                                    <div class="col-md-9">
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input"
                                                   id="suspend_account" name="suspend_account" value="1"
                                                   @if (old('suspend_account') == '1' || (!old('suspend_account') && $order->application->suspendedApplication)) checked @endif>
                                            <label class="custom-control-label"
                                                   for="suspend_account">{{ __('content.yes') }}</label>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(!$readonly)
                                @if($show_email_notification)
                                    <div class="form-group row {{ $errors->has('send_mail') ? ' has-error' : '' }}">
                                        <label class="label-control col-md-3"> {{ __('content.notification_email') }}
                                            <i class="la la-question-circle text-info" data-title="tooltip"
                                               data-placement="top"
                                               title="{{ __('content.send_notification_note') }}"></i>
                                        </label>
                                        <div class="col-md-9">
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input {{ $readonly ?? '' }} type="checkbox"
                                                       class="custom-control-input" id="send_mail"
                                                       name="send_mail" value="1"
                                                       @if(empty(old('send_mail')) || old('send_mail')==1) checked
                                                    @endif>
                                                <label class="custom-control-label"
                                                       for="send_mail">{{ __('content.yes') }}</label>
                                            </div>
                                        </div>

                                    </div>
                                @endif

                                <div class="form-actions">
                                    <div class="form-group row">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit"
                                                    class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.order_log') }}</h4>
                    <div class="heading-elements">
                        <a data-action="expand" class="p-0"><i class="las la-expand ml-05"></i></a>
                    </div>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('content.transfer_to') }}</th>
                                    <th>{{ __('content.executed_by') }}</th>
                                    <th>{{ __('content.status') }}</th>
                                    <th>{{ __('content.created_at') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if (count($order->orderLog) > 0)
                                    @php $counter = 1; @endphp
                                    @foreach ($order->orderLog as $log)
                                        <tr>
                                            <td>{{ $counter++ }}</td>
                                            <td>{{ $log->role?->display_name ?? '-' }}</td>
                                            <td>{{ $log->executed_by ? $log->executedBy->first_name . ' ' . $log->executedBy->last_name ?? '' : '-' }}
                                            </td>
                                            <td>
                                                <div
                                                    class="status badge @if ($log::$statuses[$log->status] == 'pending') badge-outline-warning
                                                        @elseif($log::$statuses[$log->status] == 'approved')
                                                            badge-outline-success
                                                        @elseif($log::$statuses[$log->status] == 'rejected')
                                                            badge-outline-danger @endif">
                                                    {{ __('content.' . $log::$statuses[$log->status]) }}

                                                    @if (!empty($log->comment))
                                                        <i class="las la-question" data-title="tooltip" data-placement="top" title="{{ rip_tags($log->comment) }}"></i>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>{{ $log->created_at ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5">{{ __('content.there_are_no_transactions') }}</td>
                                    </tr>
                                @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-3 col-12 order-3 order-lg-3">
            @can('view-manage_application')
                @include('templates.crm.partials.quick-actions', ['application' => $order->application])
            @endcan

            @can('view-fraud_dashboard')
                <x-user-fraud-score :applicationId="$order->application_id" :showFlags=true />
            @endcan

            @include('templates.crm.partials.comments')
        </div>
    </div>

@endsection