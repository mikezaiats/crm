@foreach ($user_eligibilities as $key => $questions)
    <tr class="bg-secondary">
        <th colspan="3">{{ $key }}</th>
    </tr>
    @foreach ($questions as $q)
        <tr>
            <th>{{__('content.quesiton')}} {{ $loop->iteration }}</th>
            <th colspan="2">{{ $q['question'] ?? '-' }}</th>
        </tr>
        <tr>
            <td></td>
            <td>{{ $q['answer'] ?? '-' }}</td>
            <td>
                @if($q['correct'])
                    <span class="text-success">{{__('content.correct')}}</span>
                @else
                    <span class="text-danger">{{__('content.incorrect')}}</span>
                @endif
            </td>
        </tr>
    @endforeach
@endforeach
