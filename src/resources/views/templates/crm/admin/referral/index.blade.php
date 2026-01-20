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
                <form class="form-horizontal" action="{{ route('referrals.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group double-input">
                                <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                    placeholder="{{ __('content.display_name') }}" class="form-control" />
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('referrals.index') }}">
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
            <h4 class="card-title">{{ __('content.referrals') }}</h4>
            <div class="heading-elements">
                @can('create-referral')
                    <a class="btn btn-success" href="{{ route('referrals.create') }}">
                        <i class="la la-plus"></i>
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
                                <th>{{ __('content.display_name') }}</th>
                                <th>{{ __('content.short_name') }}</th>
                                <th>{{ __('content.websites') }}</th>
                                <th>{{ __('content.applications') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($referrals) > 0)
                                @php $counter = ($referrals->currentpage()-1) * $referrals->perpage() + 1; @endphp
                                @foreach ($referrals as $referral)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $referral->name ?? '-' }}</td>
                                        <td>{{ $referral->ref_code ?? '-' }}</td>
                                        <td>
                                            @php $sites = json_decode((string) $referral->websites, true) ?? []; @endphp
                                            @forelse ($sites as $site_id)
                                                @if (array_key_exists($site_id, $affiliateWebsiteArr))
                                                    {{ $affiliateWebsiteArr[$site_id] }}
                                                    {!! !$loop->last ? '<br/>' : '' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td>
                                            @can('view-manage_application')
                                                <a class="dashed-border" target="_blank" href="{{ route('manage-applications.index', ['referral_id' => $referral->id]) }}">
                                            @endcan

                                            {{ trans_choice('content.apps_number', $referral->applications_count) }}

                                            @can('view-manage_application')
                                                </a>
                                            @endcan
                                        </td>
                                        <td>{{ $referral->created_at ?? '-' }}</td>
                                        <td>{{ $referral->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav_{{ $referral->id }}" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav_{{ $referral->id }}" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('referrals.show', $referral->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-referral')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('referrals.destroy', $referral->id) }}"
                                                            data-method="DELETE" data-placement="top"
                                                            data-title="tooltip" title="">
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
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $referrals])
                </div>
            </div>
        </div>
    </div>

@endsection
