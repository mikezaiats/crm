@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search_filter') }}</h4>
                <div class="heading-elements">
                    <ul class="list-inline mb-0">
                        <li><i class="la la-plus"></i></li>
                    </ul>
                </div>
            </div>
        </a>

        <div class="card-content card-filters collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('campaign-leads.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('email') }}" name="email"
                                placeholder="{{ __('content.email_address') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('phone') }}" name="phone"
                                placeholder="{{ __('content.phone_number') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="country[]" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}"
                                title="{{ __('content.country') }}" multiple data-actions-box="true">
                                @foreach ($countries as $country_id => $country_name)
                                    <option @if ($request->country && in_array($country_id, $request->country)) selected @endif value="{{ $country_id }}"
                                        @if ($request->country == $country_id) selected @endif>{{ $country_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('campaign_name') }}" name="campaign_name"
                                placeholder="{{ __('content.campaign_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_date">{{ __('content.from') }}
                                    </span>
                                </div>
                                <input type="date" class="form-control" name="from_date" aria-describedby="from_date"
                                    value="{{ $request->from_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_to">{{ __('content.to') }}
                                    </span>
                                </div>
                                <input type="date" class="form-control" name="to_date" aria-describedby="to_date"
                                    value="{{ $request->to_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="registered_user" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.app_type') }}"
                                    title="{{ __('content.app_type') }}" data-actions-box="true">
                                @foreach ($app_types as $app_type_id => $app_type_name)
                                    <option @if (isset($request->registered_user) && $request->registered_user == $app_type_id) selected @endif value="{{ $app_type_id }}">{{ trans("content.$app_type_name") }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="status" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.status') }}"
                                    title="{{ __('content.status') }}" data-actions-box="true">
                                @foreach ($statuses as $status_id => $status)
                                    <option @if (isset($request->status) && ($status_id == $request->status)) selected @endif value="{{ $status_id }}">{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->utm_source ?? '' }}" name="utm_source"
                                placeholder="{{ __('content.utm_source') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->utm_medium ?? '' }}" name="utm_medium"
                                placeholder="{{ __('content.utm_medium') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->utm_campaign ?? '' }}" name="utm_campaign"
                                placeholder="{{ __('content.utm_campaign') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->utm_term ?? '' }}" name="utm_term"
                                placeholder="{{ __('content.utm_term') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->utm_content ?? '' }}" name="utm_content"
                                placeholder="{{ __('content.utm_content') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="year" class="form-control selectpicker">
                                <option value=""> {{ __('content.year') }}</option>
                                @for($y = 2000; $y <= date('Y'); $y++)
                                    <option value="{{ $y }}"
                                        @if ($request->get('year') == $y || (is_null($request->get('year')) && $y == date('Y'))) selected @endif>
                                        {{ $y }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('campaign-leads.index') }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.campaign_leads') }}</h4>
            <div class="heading-elements">
                @can('export-campaign-lead')
                    <a class="btn btn-warning text-white @if (count($contact_leads) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('campaign-leads.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('view-import-campaign-lead')
                    <a class="btn btn-danger text-white"
                       href="{{ route('campaign-leads.view-import') }}">
                        <i class="las la-upload"></i> <span class="d-lg-inline-block d-none">{{ __('content.import') }}</span>
                    </a>
                @endcan
            </div>
        </div>

        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.username') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.phone_number') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.referral') }}</th>
                                <th>{{ __('content.campaign_name') }}</th>
                                <th>{{ __('content.utm_term') }}</th>
                                <th>{{ __('content.utm_medium') }}</th>
                                <th>{{ __('content.utm_source') }}</th>
                                <th>{{ __('content.utm_content') }}</th>
                                <th>{{ __('content.utm_campaign') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.account_manager') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($contact_leads) > 0)
                                @php $counter = ($contact_leads->currentpage()-1) * $contact_leads->perpage() + 1; @endphp
                                @foreach ($contact_leads as $item)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $item->user_id ? trans("content.register") : trans("content.guest") }}</td>
                                        <td>
                                            <a class="dashed-border" href="{{ route('campaign-leads.show', $item->id) }}">
                                                {{ $item->name }}
                                            </a>
                                        </td>
                                        <td>{{ $item->email ?? '-' }}</td>
                                        <td>{{ $item->phone ?? '-' }}</td>
                                        <td>{{ $item->country_name ?? '-' }}</td>
                                        <td>{{ $item->referral_name ?? '-' }}</td>
                                        <td>
                                            @php $short_source = array_first(array_filter(explode('/', (string) $item->campaign_name))) @endphp
                                            @if ($short_source && strlen($item->campaign_name) > 25 && !in_array(auth()->user()?->role?->name, auth()->user()?->role::$leads_generator_roles))
                                                <span data-placement="top" data-title="tooltip" data-original-title="{{ $item->campaign_name ?? '-' }}">
                                                    {{ $short_source }}
                                                </span>
                                            @else
                                                {{ $item->campaign_name ?? '-' }}
                                            @endif
                                        </td>
                                        <td>{{ $item->term ?? '-' }}</td>
                                        <td>{{ $item->medium ?? '-' }}</td>
                                        <td>{{ $item->source ?? '-' }}</td>
                                        <td>{{ $item->content ?? '-' }}</td>
                                        <td>{{ $item->campaign ?? '-' }}</td>
                                        <td>{{ $item::$statues[$item->status] ?? '-' }}</td>
                                        <td>{{ $item->inCharge?->mainUser?->getUserHolderName() ?? '-' }}</td>
                                        <td>{{ $item->created_at ?? '-' }}</td>
                                        <td>{{ $item->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('campaign-leads.show', $item->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @if(auth()->user()->can('view-assign-campaign-lead') && !$item->user_id)
                                                        <a class="dropdown-item"
                                                            href="{{ route('campaign-leads.view-assign', $item->id) }}">
                                                            {{ __('content.assign') }}
                                                        </a>
                                                    @endif

                                                    @can('delete-campaign-lead')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('campaign-leads.destroy', $item->id) }}"
                                                            data-method="DELETE">
                                                            {{ __('content.delete') }}
                                                        </a>
                                                    @endcan
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="18">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $contact_leads])
                </div>
            </div>
        </div>
    </div>

@endsection
