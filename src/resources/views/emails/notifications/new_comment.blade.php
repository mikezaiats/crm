@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $accountable_manager_name }}{{ __('emails.comma') }}
    </p>
    
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.new_comment_content', [
            'type' => $type,
            'client_name' => $client_name
        ]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <span style="float: left; padding-right: 15px;">
            @isset ($auth_user->profile_pic)
                <img style="width: 55px; height: 55px; border-radius: 50%; border: 1px dashed; padding: 3px;" 
                    src="{{ asset('storage/users/'.$auth_user->profile_pic) }}">
            @else
                <img style="width: 55px; height: 55px; border-radius: 50%; border: 1px dashed; padding: 3px;" 
                    src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}">
            @endisset
        </span>
        <span>
            <b style="display: block;">{{ $auth_user?->first_name }} {{ $auth_user?->last_name ?? '' }}</b>
            <em style="color: #cccccc;">{{ $new_comment }}</em>
            <br>
            <em style="color: #cccccc;">({{ $comment_time }})</em>
        </span>
    </p>

    @if ($referer_link)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {{ __('emails.access_comment_by')}}
            <a href="{{$referer_link}}">
                {{ __('emails.click_here')}}
            </a>
        </p>
    @endif

@endsection
