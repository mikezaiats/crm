@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.erbil_campaign_webinar_subject')}}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.user_campaign_webinar_info_1')}}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
         {!! __('emails.user_campaign_webinar_info_2', [
                 'TRADING_PLATFORM_URL' => IngotHelper::generateRegistrationUrl('individual')
         ]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.user_campaign_webinar_info_3')}}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; text-align: center; font-size: 14px; color:#dc3545; padding-top: 15px;'>
        {{ __('emails.user_campaign_webinar_info_4') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; text-align: center; font-size: 14px; color:#dc3545; padding-top: 15px;'>
        {{ __('emails.user_campaign_webinar_info_5') }}
    </p>

    <h3 style='font-family: calibri; line-height: 1.8em; text-align: center;font-size: 20px; color:#000; padding-top: 15px;font-weight:bold'>
        {{ __('emails.erbil_h2_2') }}
    </h3>

    <table style="width:100%">
        <thead style="background: #34373a;color:#fff">
            <tr>
                <th style="padding:5px">{{ __('content.subject') }}</th>
                <th style="padding:5px">{{ __('content.presenter') }}</th>
                <th style="padding:5px">{{ __('content.time') }}</th>
            </tr>
        </thead>
        <tbody style="background: #f0f1f1">
            <tr>
                <td>{{ __('content.agenda_1') }}</td>
                <td>{{ __('content.ali_shibi') }}</td>
                <td>4:00 – 4:10  {{ __('content.pm') }}</td>
            </tr>
            <tr>
                <td>{{ __('content.agenda_2') }}</td>
                <td>{{ __('content.omar_blkana') }}</td>
                <td>4:10 – 4:20 {{ __('content.pm') }}</td>
            </tr>
            <tr>
                <td>{{ __('content.agenda_3') }}</td>
                <td>{{ __('content.basyooni') }}</td>
                <td>4:20 – 4:40  {{ __('content.pm') }}</td>
            </tr>
            <tr>
                <td>{{ __('content.agenda_4') }}</td>
                <td>{{ __('content.kardo') }}</td>
                <td>4:40 – 5:00  {{ __('content.pm') }}</td>
            </tr>
            <tr>
                <td>{{ __('content.agenda_5') }}</td>
                <td>{{ __('content.monther') }}</td>
                <td>5:00 – 5:30  {{ __('content.pm') }}</td>
            </tr>
            <tr>
                <td colspan="2">{{ __('content.agenda_6') }}</td>
                <td>5:30 – 5:45  {{ __('content.pm') }}</td>
            </tr>
            <tr>
                <td>{{ __('content.agenda_7') }}</td>
                <td>{{ __('content.monther') }}</td>
                <td>5:45 – 6:15  {{ __('content.pm') }}</td>
            </tr>
            <tr>
                <td>{{ __('content.agenda_8') }}</td>
                <td>{{ __('content.monther') }}</td>
                <td>6:15 – 6:30  {{ __('content.pm') }}</td>
            </tr>
            <tr>
                <td colspan="2">{{ __('content.agenda_9') }}</td>
                <td>6:30 – 6:45  {{ __('content.pm') }}</td>
            </tr>
            <tr>
                <td colspan="2">{{ __('content.agenda_10') }}</td>
                <td>6:45 – 7:15  {{ __('content.pm') }}</td>
            </tr>
        </tbody>
    </table>

@endsection
