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
                <form class="form-horizontal" action="{{ route('countries.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="Country Name" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('country_code') ?? '' }}" name="country_code"
                                placeholder="{{ __('content.country_code') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('region') ?? '' }}" name="region"
                                placeholder="{{ __('content.region') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="otp_type" class="form-control selectpicker">
                                <option value="">{{ __('content.otp_type') }}</option>
                                @foreach($otpChannels as $channelKey => $channelValue)
                                    <option value="{{ $channelKey }}" @if($request->otp_type == $channelKey) selected @endif>
                                        {{ __('content.' . $channelKey) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-1">
                        <div class="col-12">
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" id="no_provinces" name="no_provinces"
                                class="custom-control-input" @if($request->no_provinces) checked @endif>
                                <label for="no_provinces" class="custom-control-label text-capitalize">
                                    {{ __('content.display_only_no_provinces') }}
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('countries.index') }}">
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
            <h4 class="card-title">{{ __('content.countries') }}</h4>
            <div class="heading-elements">
                @can('export-country')
                    <a class="btn btn-warning text-white @if (count($countries) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('countries.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
                @can('create-country')
                    <a class="btn btn-success" href="{{ route('countries.create') }}"><i class="la la-plus"></i> 
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.code') }}</th>
                                <th>{{ __('content.iso_code') }}</th>
                                <th>{{ __('content.phone_code') }}</th>
                                <th>{{ __('content.provinces') }}</th>
                                <th>{{ __('content.websites') }} ({{ __('content.countries') }})</th>
                                <th>{{ __('content.websites') }} ({{ __('content.nationality') }})</th>
                                <th>{{ __('content.otp_verification_channels') }}</th>
                                <th>{{ __('content.region') }}</th>
                                <th>{{ __('content.sms_sender_name') }}</th>
                                <th>{{ __('content.time_zones') }}</th>
                                <th>{{ __('content.reg_users_country') }}</th>
                                <th>{{ __('content.reg_users_citizen') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($countries) > 0)
                                @php $counter = ($countries->currentpage()-1) * $countries->perpage() + 1; @endphp
                                @foreach ($countries as $country)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $country->name }}</td>
                                        <td>{{ $country->country_code ?? '-' }}</td>
                                        <td>{{ $country->iso_country_code ?? '-' }}</td>
                                        <td>{{ $country->phone_code ?? '-' }}</td>
                                        <td>{{ trans_choice('content.province_number', $country->provinces_count ) ?? '-' }}</td>
                                        <td>
                                            @if($country->websites)
                                                {!!  implode('</br>', array_intersect_key($affiliateWebsiteArr, array_flip($country->websites) ))!!}
                                            @else
                                            -
                                            @endif
                                        </td>
                                        <td>
                                            @if($country->nationalities_websites)
                                                {!!  implode('</br>', array_intersect_key($affiliateWebsiteArr, array_flip($country->nationalities_websites) ))!!}
                                            @else
                                            -
                                            @endif
                                        </td>
                                        <td>
                                            @if(!empty($country->otp_verification_channels))
                                                {!! collect($country->otp_verification_channels)
                                                    ->map(fn ($channel) => __('content.' . $channel))
                                                    ->implode('<br>') !!}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $country->region ?? '-' }}</td>
                                        <td>{{ $country->sms_sender_name ? __('content.yes') : __('content.no') }}</td>
                                        <td>{{ $country->timezone_name ?? '-' }}</td>
                                        <td>{{ trans_choice('content.clients_number', $country->user_countries_count)  ?? '-' }}</td>
                                        <td>{{ trans_choice('content.clients_number', $country->user_citizenships_count)  ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('countries.show', $country->id) }}">{{ __('content.show') }}
                                                    </a>

                                                    @can('view-province')
                                                        <a class="dropdown-item"
                                                            href="{{ route('provinces.index', [
                                                                'country_id' => $country->id,
                                                            ]) }}">{{ __('content.provinces') }}
                                                        </a>
                                                    @endcan

                                                    @can('delete-country')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('countries.destroy', $country->id) }}"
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
                                    <td colspan="13">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $countries])
                </div>
            </div>
        </div>
    </div>

@endsection
