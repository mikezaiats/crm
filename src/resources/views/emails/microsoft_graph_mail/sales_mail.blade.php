@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; margin-top:20px'>
       {{$content}}
    </p>

    <style>
        table div,
        table tr,
        table td,
        table a,
        table span,
        p {
            border: none;
        }
        .section-1 td
        {
            text-align: center;
            vertical-align: middle;
        }
    </style>

    <div id="signature-design" class="scroll-x-sm">
        <table style="width:500px;">
            <tbody>
                <tr>
                    <td style="border:1px solid #cccccc; padding: 15px;">
                        <table tyle="width:500px">
                            <tbody>
                                <tr>
                                    <td style="padding-right:15px;">
                                        <table class="section-1" style="margin: auto;">
                                            <tbody>

                                                @if(isset($userFrom->profile_pic))
                                                    <tr>
                                                        <td style="margin: auto; text-align: center; padding-bottom:10px">
                                                            <img style="
                                                            border-radius:50%;
                                                            display: block;
                                                            width: 90px;
                                                            height: 90px;
                                                            margin: auto;"
                                                            src="{{ asset('storage/users/'.$userFrom->profile_pic) }}" width="95" height="95" />
                                                        </td>
                                                    </tr>
                                                @endif

                                                <tr>
                                                    <td style="margin-bottom:10px; margin: auto;  text-align: center; padding-bottom:10px">
                                                        <img style="margin: auto; text-align: center; width:110px; border: none !important; margin-bottom:10px;margin-top:10px" width="95" height="auto" src="{{ asset('storage/uploads/' . trans_config('site_dark_logo', $source))}}"/>
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </td>
                                    <td style="border-right:1px solid #b30478;padding: 0px;"></td>
                                    <td style="padding-left:15px;">
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <div style="font-family: arial !important; color: #dc3545; font-weight:bold; margin-bottom: 5px; font-size: 22px;">
                                                        {{$userFrom->full_name}}
                                                    </div>
                                                    <div style="font-family: arial !important; margin-bottom: 20px; font-size: 14px;">{{$userFrom->userExtra?->job_title}}</div>
                                                    <div>
                                                        <div>
                                                            <span style="font-family: arial !important; display: inline-block; font-size: 14px; line-height: 1.7em;">{{$userFrom->phone}}</span>
                                                        </div>

                                                        <div style="font-family: arial !important; font-size: 14px; line-height: 1.7em;">{{$userFrom->email}}</div>
                                                        <div style="font-family: arial !important; margin-bottom: 20px; font-size: 14px; line-height: 1.7em;">{{ $source }}</div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>

    </div>



















@endsection
