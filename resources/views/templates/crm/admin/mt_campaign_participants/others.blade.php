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
