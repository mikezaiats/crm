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
