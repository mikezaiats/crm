<div class="table-responsive">
    <table class="table table-hover">
        <thead>
        <tr>
            <th>#</th>
            <th>{{ __('content.campaign_name') }}</th>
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
            @endphp

            <tr>
                <td>{{ $counter++ }}</td>
                <td>{{ $participant->campaign_name ?? '-' }}</td>
                <td>{{ $participant->mtAccount?->application?->mainUser?->getUserHolderName() ?? '-' }}</td>
                <td>{{ $participant->mtAccount?->login ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($participant->achievement_date)->format('d M Y') }}</td>
                <td>
                    <div class="d-flex flex-column align-items-start justify-content-center gap-1">
                        <span
                            class="badge font-weight-bolder bg-info-subtle text-info">L1: {{ $details['level_1'] ?? 0 }}</span>
                        <span
                            class="badge font-weight-bolder bg-warning-subtle text-warning">L2: {{ $details['level_2'] ?? 0 }}</span>
                        <span
                            class="badge font-weight-bolder bg-success-subtle text-success">L3: {{ $details['level_3'] ?? 0 }}</span>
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
                        @foreach (['level_1' => 'L1', 'level_2' => 'L2', 'level_3' => 'L3'] as $level => $label)

                            @php
                                $details = json_decode($participant->details ?? '{}', true);

                                $hasTickets = isset($details[$level]) && $details[$level] > 0;

                                $winnerLevels = $participant->winner_level ?? ['not_set'];
                                if (!is_array($winnerLevels)) {
                                    $winnerLevels = [$winnerLevels];
                                }
                                $winnerLevels = array_values(array_diff($winnerLevels, ['not_set']));

                                $selectedNow = in_array($level, $winnerLevels);

                                $alreadyWonBefore = $participant->participantAlreadyWonPrizeType(
                                    $level,
                                    \App\Models\MtCampaignParticipant::GLOBAL_RAMADAN_2026_CAMPAIGN_NAME,
                                    $participant->id
                                );

                                // disable if won before AND not selected now
                                $disabled = $alreadyWonBefore && !$selectedNow;

                                $btnClass = 'bg-light text-dark';
                                if ($selectedNow) {
                                    $btnClass = 'bg-success text-white';
                                } elseif ($alreadyWonBefore) {
                                    $btnClass = 'bg-secondary text-white';
                                }
                            @endphp

                            @if($hasTickets)
                                <form action="{{ route('mt-campaign-participants.update-winner', $participant->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="winner_level" value="{{ $level }}">

                                    <button type="submit"
                                            class="badge fw-bold {{ $btnClass }}"
                                            style="cursor: {{ $disabled ? 'not-allowed' : 'pointer' }};
                                            border:none;
                                            opacity: {{ $disabled ? '0.6' : '1' }};"
                                            {{ $disabled ? 'disabled' : '' }}
                                            title="{{ $disabled ? 'Client already won this level before, cannot be selected again.' : 'Click to toggle winner status' }}">
                                        {{ $label }}
                                    </button>
                                </form>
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
