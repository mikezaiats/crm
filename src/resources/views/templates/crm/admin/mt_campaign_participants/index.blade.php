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
        <div class="card-content collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('mt-campaign-participants.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <!-- Campaign Name Filter -->
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="campaign_name" class="form-control selectpicker">
                                <option value="">- {{ __('content.campaign_name') }} -</option>
                                @foreach ($campaigns_list as $campaign_list)
                                    <option value="{{ $campaign_list }}"
                                            @if ($request->get('campaign_name') != '' && $request->get('campaign_name') == $campaign_list) selected @endif>{{ $campaign_list }}
                                    </option>
                                @endforeach
                            </select>
                        </div>                        <!-- Account Login Filter -->
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('login') ?? '' }}" name="login"
                                   placeholder="{{ __('content.login') }}" class="form-control" />
                        </div>
                        <!-- Traded Lots Filter -->
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('traded_lots') ?? '' }}" name="traded_lots"
                                   placeholder="{{ __('content.traded_lots') }}" class="form-control" />
                        </div>
                        <!-- Achievement Date Filter -->
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="date" value="{{ $request->get('date') ?? '' }}" name="date"
                                   class="form-control" placeholder="{{ __('content.date') }}" />
                        </div>

                    </div>
                    <div class="form-group row mb-0">
                        <!-- Winner Status Filter -->
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">{{ __('content.winner_status') }}</h6>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="" class="custom-control-input" id="all_winner"
                                           name="is_winner" @if (empty($request->is_winner)) checked @endif>
                                    <label class="custom-control-label text-capitalize" for="all_winner">{{ __('content.all') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="1" class="custom-control-input" id="winner"
                                           name="is_winner" @if ($request->is_winner == '1') checked @endif>
                                    <label class="custom-control-label text-capitalize" for="winner">{{ __('content.winner') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="0" class="custom-control-input" id="not_winner"
                                           name="is_winner" @if ($request->is_winner == '0') checked @endif>
                                    <label class="custom-control-label text-capitalize" for="not_winner">{{ __('content.not_winner') }}</label>
                                </div>
                            </div>
                        </div>

                        <!-- Type Filter (Daily/Weekly) -->
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">{{ __('content.type') }}</h6>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="" class="custom-control-input" id="all_types"
                                           name="type" @if (empty($request->type)) checked @endif>
                                    <label class="custom-control-label text-capitalize" for="all_types">{{ __('content.all') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="daily" class="custom-control-input" id="daily"
                                           name="type" @if ($request->type == 'daily') checked @endif>
                                    <label class="custom-control-label text-capitalize" for="daily">{{ __('content.daily') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="weekly" class="custom-control-input" id="weekly"
                                           name="type" @if ($request->type == 'weekly') checked @endif>
                                    <label class="custom-control-label text-capitalize" for="weekly">{{ __('content.weekly') }}</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div>

                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">{{ __('content.sort_by') }}</h6>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="sort_per_date_asc" class="custom-control-input" id="sort_per_date_asc"
                                           name="sort_per" @if ($request->sort_per == 'sort_per_date_asc') checked @endif>
                                    <label class="custom-control-label text-capitalize" for="sort_per_date_asc">{{ __('content.sort_per_date_asc') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="sort_per_date_desc" class="custom-control-input" id="sort_per_date_desc"
                                           name="sort_per" @if ($request->sort_per == 'sort_per_date_desc') checked @endif>
                                    <label class="custom-control-label text-capitalize" for="sort_per_date_desc">{{ __('content.sort_per_date_desc') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="sort_per_lots_asc" class="custom-control-input" id="sort_per_lots_asc"
                                           name="sort_per" @if ($request->sort_per == 'sort_per_lots_asc') checked @endif>
                                    <label class="custom-control-label text-capitalize" for="sort_per_lots_asc">{{ __('content.sort_per_lots_asc') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="sort_per_lots_desc" class="custom-control-input" id="sort_per_lots_desc"
                                           name="sort_per" @if ($request->sort_per == 'sort_per_lots_desc') checked @endif>
                                    <label class="custom-control-label text-capitalize" for="sort_per_lots_desc">{{ __('content.sort_per_lots_desc') }}</label>
                                </div>


                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('mt-campaign-participants.index') }}">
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
            <h4 class="card-title">{{ __('content.mt_campaign_participants') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">

                @if (!empty($no_campaign_selected))
                    <div class="alert alert-info text-center">
                        {{ __('Please select a campaign name to view participants.') }}
                    </div>
                @else
                    @if($mt_campaign_participants->first()?->winner_level !== null)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('content.campaign_name') }}</th>
                                        <th>{{ __('content.username') }}</th>
                                        <th>{{ __('content.login') }}</th>
                                        <th>{{ __('content.achievement_date') }}</th>
                                        <th>{{ __('content.traded_lots') }}</th>
                                        <th>{{ __('content.type') }}</th>
                                        <th>{{ __('content.levels') }}</th>
                                        <th>{{ __('content.winner_status') }}</th>
                                        <th>{{ __('content.actions') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                @php
                                    $counter = ($mt_campaign_participants->currentPage() - 1) * $mt_campaign_participants->perPage() + 1;
                                @endphp

                                @forelse ($mt_campaign_participants as $participant)
                                    @php
                                        $details = json_decode($participant->details ?? '{}', true);
                                    @endphp

                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $participant->campaign_name ?? '-' }}</td>
                                        <td>{{ $participant->mtAccount?->application?->mainUser?->getUserHolderName() ?? '-' }}</td>
                                        <td>{{ $participant->mtAccount?->login ?? '-' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($participant->achievement_date)->format('d M Y') }}</td>
                                        <td><span class="text-primary fw-bold">{{ number_format($participant->traded_lots, 2) }}</span></td>
                                        <td>
                                            <span class="badge bg-primary">
                                                {{ Str::replace('_', ' ', ucfirst($participant->type ?? '-')) }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="d-flex flex-column align-items-start justify-content-center gap-1">
                                                <span class="badge font-weight-bolder bg-info-subtle text-info">L1: {{ $details['level_1'] ?? 0 }}</span>
                                                <span class="badge font-weight-bolder bg-warning-subtle text-warning">L2: {{ $details['level_2'] ?? 0 }}</span>
                                                <span class="badge font-weight-bolder bg-success-subtle text-success">L3: {{ $details['level_3'] ?? 0 }}</span>
                                            </div>
                                        </td>

                                        <td>
                                            @if ($participant->is_winner)
                                                <span class="badge bg-success">{{ __('Winner') }}</span>
                                                <span class="badge bg-success">{{ Str::replace('_', ' ', ucfirst($participant->type)) }} - {{ Str::replace('_', ' ', ucfirst($participant->winner_level)) }}</span>
                                            @else
                                                <span class="badge bg-warning text-dark">{{ __('Not Winner') }}</span>
                                            @endif
                                        </td>

                                        {{-- Mark as winner action --}}
                                        @php
                                            $details = json_decode($participant->details ?? '{}', true);

                                            $hasNewWeek = $mt_campaign_participants
                                                ->where('id', '!=', $participant->id)
                                                ->where('type', '!=', $participant->type)
                                                ->where('type', '>', $participant->type)
                                                ->where('mt_account_id', $participant->mt_account_id)
                                                ->isNotEmpty();
                                        @endphp

                                        <td>
                                            <div class="d-flex gap-1 justify-content-start">
                                                @foreach (['level_1' => 'L1', 'level_2' => 'L2', 'level_3' => 'L3'] as $level => $label)
                                                    @php
                                                        $participantNotWonTheLevel =  isset($details[$level]) && $details[$level] > 0;
                                                    @endphp

                                                    @if($hasNewWeek)
                                                        <span class="badge bg-secondary text-dark fw-bold">{{ $label }}</span>
                                                    @elseif($participantNotWonTheLevel)
                                                        <form action="{{ route('mt-campaign-participants.update-winner', $participant->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('POST')
                                                            <input type="hidden" name="winner_level" value="{{ $level }}">
                                                            <button type="submit" class="badge bg-light text-dark border fw-bold" style="border: none; cursor: pointer;">
                                                                {{ $label }}
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="badge bg-secondary text-dark fw-bold">{{ $label }}</span>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-muted">{{ __('content.no_data_available') }}</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>

                            {{-- Pagination --}}
                            @include('templates.pub.paginator', ['model' => $mt_campaign_participants])
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('content.campaign_name') }}</th>
                                    <th>{{ __('content.username') }}</th>
                                    <th>{{ __('content.login') }}</th>
                                    <th>{{ __('content.traded_lots') }}</th>
                                    <th>{{ __('content.achievement_date') }}</th>
                                    <th>{{ __('content.type') }}</th>
                                    <th>{{ __('content.is_winner') }}</th>
                                    <th>{{ __('content.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php
                                    $counter = ($mt_campaign_participants->currentpage()-1) * $mt_campaign_participants->perpage() + 1;
                                @endphp
                                @forelse ($mt_campaign_participants as $participant)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $participant->campaign_name ?? '-' }}</td>
                                        <td>{{ $participant->mtAccount?->application?->mainUser?->getUserHolderName() ?? '-' }}</td>
                                        <td>{{ $participant->mtAccount?->login ?? '-'}}</td>
                                        <td>{{ $participant->traded_lots ?? '-' }}</td>
                                        <td>{{ $participant->achievement_date ?? '-' }}</td>
                                        <td>{{ $participant->type ?? '-' }}</td>
                                        <td>
                                            <div class="status badge {{ $participant->is_winner ? 'badge-outline-success' : 'badge-outline-warning' }}">
                                                {{ $participant->is_winner ? 'Winner' : 'Not Winner' }}
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $competitionHasWinner = $mt_campaign_participants
                                                    ->where('achievement_date', $participant->achievement_date)
                                                    ->contains('is_winner', true);
                                            @endphp
                                            @if (!$competitionHasWinner)
                                                <form action="{{ route('mt-campaign-participants.update-winner', $participant->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('POST')
                                                    <button type="submit" class="badge badge-info" style="border: none">
                                                        {{ __('content.mark_as_winner') }}
                                                    </button>
                                                </form>
                                            @else
                                                <span class="badge badge-secondary">{{ __('content.competition_has_winner') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9">{{ __('content.no_data_available') }}</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>

                            @include('templates.pub.paginator', ['model' => $mt_campaign_participants])
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>

@endsection
