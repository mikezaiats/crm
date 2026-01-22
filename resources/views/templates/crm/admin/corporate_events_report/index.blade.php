@extends('templates.crm.layout')

@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/fullcalendar.css') }}">
@endsection

@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.corporate_events_report') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
               <div class="text-normal mx-auto">
                    <div id='calendar'></div>
                </div>
            </div>
        </div>
    </div>

    <script type="application/javascript">
        $(document).ready(function() {
            $('#calendar').fullCalendar({
                header: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'month,basicWeek,basicDay'
                },
                eventClick: function(event, jsEvent, view) {
                    var url = '{{ route("corporate-events-report.show", ":id") }}';
                    url = url.replace(':id', event.insId);
                    window.location.href = url;
                },
                defaultDate: "<?php echo date('Y-m-d')?>",
                editable: false,
                eventLimit: true,
                events: [
                <?php for ($i=0; $i<count($events);$i++){ ?>
                    {
                    title: "<?php echo ($events[$i]->instrument_name ?? '');?> - <?php echo $events[$i]->title;?>",
                    start: "<?php echo $events[$i]->distribution_date;?>",
                    market: "<?php echo $events[$i]->product_category_name;?>",
                    company: "<?php echo ($events[$i]->instrument_name ?? '');?>",
                    header: "<?php echo $events[$i]->title;?>",
                    insId: "<?php echo ($events[$i]->id ?? '');?>",
                    },
                <?php } ?>
                ],
            });
        });
    </script>

@endsection

@section('footer')
    <script defer src="{{ asset_local('templates/pub/js/fullcalendar.js') }}"></script>
@endsection
