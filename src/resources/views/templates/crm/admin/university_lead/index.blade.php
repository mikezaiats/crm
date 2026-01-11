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
                <form class="form-horizontal" action="{{ route('university-leads.index') }}" method="GET">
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
                            <input type="text" value="{{ $request->get('promo_code') }}" name="promo_code"
                                placeholder="{{ __('content.promo_code') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('university_name') }}" name="university_name"
                                placeholder="{{ __('content.university_name') }}" class="form-control" />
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
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('university-leads.index') }}">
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
            <h4 class="card-title">{{ __('content.university_leads') }}</h4>
            <div class="heading-elements">
                @can('export-university_lead')
                    <a class="btn btn-warning text-white @if (count($leads) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('university-leads.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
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
                                <th>{{ __('content.campaign_name') }}</th>
                                <th>{{ __('content.promo_code') }}</th>
                                <th>{{ __('content.first_name') }}</th>
                                <th>{{ __('content.last_name') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.phone_number') }}</th>
                                <th>{{ __('content.id_type') }}</th>
                                <th>{{ __('content.id_number') }}</th>
                                <th>{{ __('content.university_id_number') }}</th>
                                <th>{{ __('content.university_name') }}</th>
										  <th>{{ __('content.college_name') }}</th>
                                <th>{{ __('content.academic_year') }}</th>
                                <th>{{ __('content.id_image') }}</th>
                                <th>{{ __('content.university_id_image') }}</th>
                                <th>{{ __('content.ip_address') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                @canany(['delete-university_lead'])
                                    <th>{{ __('content.action') }}</th>
                                @endcanany
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($leads) > 0)
                                @php $counter = ($leads->currentpage()-1) * $leads->perpage() + 1; @endphp
                                @foreach ($leads as $item)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $item->campaign_name ?? '-' }}</td>
                                        <td>{{ $item->promo_code ?? '-' }}</td>
                                        <td>{{ $item->first_name ?? '-' }}</td>
                                        <td>{{ $item->last_name ?? '-' }}</td>
                                        <td>{{ $item->email ?? '-' }}</td>
                                        <td>{{ $item->phone_number ?? '-' }}</td>
                                        <td>{{ $item::$id_types[$item->id_type] ?? '-' }}</td>
                                        <td>{{ $item->id_number ?? '-' }}</td>
                                        <td>{{ $item->university_id_number ?? '-' }}</td>
                                        <td>{{ $item->university_name ?? '-' }}</td>
													 <td>{{ $item->college_name ?? '-'}}</td>
                                        <td>{{ $item->academic_year ?? '-' }}</td>
                                        <td>
                                            @if ($item->id_image)
                                                <a class='img-viewer-modal' href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ asset('/storage/university-leads/'. $item->id_image) }}">
                                                <i class="las la-link"></i> {{ __('content.show') }}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->university_id_image)
                                                <a class='img-viewer-modal' href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ asset('/storage/university-leads/'. $item->university_id_image) }}">
                                                <i class="las la-link"></i> {{ __('content.show') }}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $item->ip_address ?? '' }}</td>
                                        <td>{{ $item->created_at ?? '' }}</td>
                                        @canany(['delete-university_lead'])
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        @can('delete-university_lead')
                                                            <a class="dropdown-item confirmation_dialog"
                                                                data-url="{{ route('university-leads.destroy', $item->id) }}"
                                                                data-method="DELETE">
                                                                {{ __('content.delete') }}
                                                            </a>
                                                        @endcan
                                                    </span>
                                                </div>
                                            </td>
                                        @endcanany
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="@canany(['delete-university_lead']) 16 @else 15 @endcanany">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $leads])
                </div>
            </div>
        </div>
    </div>

@endsection
