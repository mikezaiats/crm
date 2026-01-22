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
                <form class="form-horizontal" action="{{ route('campaign-reports.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="assign_contact" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.assign_contact') }}"
                                title="{{ __('content.assign_contact') }}">
                                <option value=""> {{ __('content.assign_contact') }}</option>
                                @foreach ($assign_contact as $user)
                                    <option @if ($request->get('assign_contact') == $user->id) selected @endif value="{{ $user->id }}">
                                        {{ $user->first_name }} {{ $user->last_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="sort_by" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.sort_by') }}"
                                title="{{ __('content.sort_by') }}">
                                <option value=""> {{ __('content.sort_by') }}</option>
                                {{ __('content.unique_views') }}</option>
                                <option @if ($request->get('sort_by') == 'registered_users') selected @endif value="registered_users">
                                    {{ __('content.registered_users') }}</option>
                                <option @if ($request->get('sort_by') == 'has_deposited') selected @endif value="has_deposited">
                                    {{ __('content.has_deposited') }}</option>
                                <option @if ($request->get('sort_by') == 'start_at') selected @endif value="start_at">
                                    {{ __('content.start_at') }}</option>
                                <option @if ($request->get('sort_by') == 'end_at') selected @endif value="end_at">
                                    {{ __('content.end_at') }}</option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="direction" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.direction') }}"
                                title="{{ __('content.direction') }}">
                                <option @if ($request->get('direction') == 'DESC') selected @endif value="DESC">
                                    {{ __('content.descending') }}</option>
                                <option @if ($request->get('direction') == 'ASC') selected @endif value="ASC">
                                    {{ __('content.ascending') }}</option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="source[]" class="form-control selectpicker" multiple data-actions-box="true"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.source') }}"
                                title="{{ __('content.source') }}">
                                <option value=""> {{ __('content.source') }}</option>
                                @foreach ($sources as $source)
                                    <option @if (in_array($source->id, $request->get('source') ?? [])) selected @endif value="{{ $source->id }}">
                                        {{ $source->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('campaign-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.campaign_report') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.slug') }}</th>
                                <th>{{ __('content.display_name') }}</th>
                                <th>{{ __('content.channels') }}</th>
                                <th>{{ __('content.assign_contact') }}</th>
                                <th>{{ __('content.start_date') }}</th>
                                <th>{{ __('content.end_date') }}</th>
                                <th>{{ __('content.details') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($campaigns as $campaign)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $campaign->name ?? '' }}</td>
                                    <td>{{ $campaign->display_name ?? '-' }}</td>
                                    <td>
                                        {{ implode(', ', empty($campaign->referral->pluck('name')->toArray()) ? ['-'] : $campaign->referral->pluck('name')->toArray()) }}
                                    </td>
                                    <td>{{ $campaign->user ? $campaign->user->full_name : '-' }}</td>
                                    <td>{{ $campaign->start_at ?? '-' }}</td>
                                    <td>{{ $campaign->end_at ?? '-' }}</td>
                                    <td>
                                        <a class="btn btn-sm  @if (!$campaign->description) disabled btn-outline-dark @else btn-outline-success @endif"
                                            data-toggle="collapse" href="#collapse_{{ $campaign->id }}" role="button"
                                            aria-expanded="false" aria-controls="collapse_{{ $campaign->id }}">
                                            {{ __('content.details') }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('campaign-reports.show', $campaign->id) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="collapse" id="collapse_{{ $campaign->id }}">
                                    <td colspan="9">
                                        <b>{{ __('content.description') }} : {{ $campaign->description ?? '-' }}</b>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $campaigns])
                </div>
            </div>
        </div>
    </div>

@endsection
