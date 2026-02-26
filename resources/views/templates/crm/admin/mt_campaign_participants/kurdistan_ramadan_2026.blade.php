<div class="table-responsive">
    <table class="table table-hover">
        <thead>
        <tr>
            <th>#</th>
            <th>{{ __('content.campaign_name') }}</th>
            <th>{{ __('content.app_id') }}</th>
            <th>{{ __('content.username') }}</th>
            <th>{{ __('content.login') }}</th>
            <th>{{ __('content.achievement_date') }}</th>
            <th>{{ __('content.levels') }}</th>
            <th>{{ __('content.winner_status') }}</th>
            <th>{{ __('content.updated_by') }}</th>
            <th>{{ __('content.updated_at') }}</th>
            <th>{{ __('content.created_at') }}</th>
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
                $dailyTickets = (int) ($details['daily_tickets'] ?? 0);
                $weeklyTickets = (int) ($details['weekly_tickets'] ?? 0);
            @endphp

            <tr>
                <td>{{ $counter++ }}</td>
                <td>{{ $participant->campaign_name ?? '-' }}</td>
                <td>{{ $participant->mtAccount?->application_id ?? '-' }}</td>
                <td>{{ $participant->mtAccount?->application?->mainUser?->getUserHolderName() ?? '-' }}</td>
                <td>{{ $participant->mtAccount?->login ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($participant->achievement_date)->format('d M Y') }}</td>
                <td>
                    <div class="d-flex flex-column align-items-start justify-content-center gap-1">
                        <span class="badge font-weight-bolder bg-info-subtle text-info">{{ __('content.daily_tickets') }}: {{ $details['daily_tickets'] ?? 0 }}</span>
                        <span class="badge font-weight-bolder bg-success-subtle text-success">{{ __('content.weekly_tickets') }}: {{ $details['weekly_tickets'] ?? 0 }}</span>
                    </div>
                </td>

                <td>
                    @if ($participant->is_winner)

                        @if (!empty($participant->winner_level) && is_array($participant->winner_level))
                            @foreach ($participant->winner_level as $level)
                                <span class="badge bg-success">
                                    {{ __('Winner') }} {{ ucfirst($level) }}
                                </span>
                            @endforeach
                        @else
                            <span class="badge bg-secondary">-</span>
                        @endif
                    @else
                        <span class="badge bg-warning text-dark">{{ __('Not Winner') }}</span>
                    @endif
                </td>
                <td>{{ $participant->updatedBy?->getUserHolderName() ?? '-' }}</td>
                <td>{{ $participant->updated_at?->format('Y-m-d H:i:s A') }}</td>
                <td>{{ $participant->created_at?->format('Y-m-d H:i:s A') }}</td>
                <td>
                    <div class="d-flex gap-2 justify-content-start">
                        @php
                            $participantWonDailyPrize  = $participant->participantAlreadyWonPrizeType('daily' , \App\Models\MtCampaignParticipant::KURDISTAN_RAMADAN_2026_CAMPAIGN_NAME);
                            $participantWonWeeklyPrize = $participant->participantAlreadyWonPrizeType('weekly', \App\Models\MtCampaignParticipant::KURDISTAN_RAMADAN_2026_CAMPAIGN_NAME);
                        @endphp

                        {{-- DAILY --}}
                        @if($dailyTickets > 0)
                            <form action="{{ route('mt-campaign-participants.update-winner', $participant->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="winner_level" value="daily">

                                <button type="submit"
                                        class="badge fw-bold {{ $participantWonDailyPrize ? 'bg-secondary text-dark' : 'bg-light text-dark border' }}"
                                        style="border: none; cursor: pointer;">
                                    {{ __('content.daily') }}
                                </button>
                            </form>
                        @endif

                        {{-- WEEKLY --}}
                        @if($weeklyTickets > 0)
                            <form action="{{ route('mt-campaign-participants.update-winner', $participant->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="winner_level" value="weekly">

                                <button type="submit"
                                        class="badge fw-bold {{ $participantWonWeeklyPrize ? 'bg-secondary text-dark' : 'bg-light text-dark border' }}"
                                        style="border: none; cursor: pointer;">
                                    {{ __('content.weekly') }}
                                </button>
                            </form>
                        @endif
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
