@extends('templates.crm.layout')

@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/fullcalendar.css') }}">
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                {{ __('content.reminders_calendar') }}
            </h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class='reminders_calendar'></div>
            </div>
        </div>
    </div>

    <script type="application/javascript">
        $(document).ready(function() {
            $('.reminders_calendar').fullCalendar({
                eventClick: function(event, jsEvent, view) {
                    window.location.href = event.url
                },
                header: {
                    left: 'prev,next today',
                    right: 'month,agendaWeek,agendaDay,listMonth'
                },
                defaultView: 'month',
                eventLimit: true,
                events: [
                @for ($i=0; $i<count($reminders);$i++)
                    {
                        title: "{{ __('content.user_name') }}: {{ $reminder_contact_names[$reminders[$i]->id] }} \n {{ __('content.creator') }}: {{ $reminder_admin_name[$reminders[$i]->id] }}",
                        start: "@php echo date('Y-m-d H:i:s', strtotime($reminders[$i]->contact_time)); @endphp",
                        url: "{{ $reminder_contact_urls[$reminders[$i]->id]}}",
                        allDay : false
                    },
                @endfor
                ],
            });
        });
    </script>
@endsection

@section('footer')
    <script defer src="{{ asset_local('templates/pub/js/fullcalendar.js') }}"></script>
@endsection
