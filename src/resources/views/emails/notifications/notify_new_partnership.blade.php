@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: arial; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.thrilled_to_announce_its_partnership_with_two_of_the_top_professional_footballers_in_the_world' ,[], $lang) }}
    </p>

    <p style='font-family: arial; line-height: 1.8em; font-size: 14px'>
        <span style="color:red">
            {{ __('emails.thiago_silva' ,[], $lang) }}
        </span>
        <br />
        {{ __('emails.thiago_silva_description' ,[], $lang) }}
    </p>

    <p style='font-family: arial; line-height: 1.8em; font-size: 14px'>
        <span style="color:red">
            {{ __('emails.raphael_varane' ,[], $lang) }}
        </span>
        <br />
        {{ __('emails.raphael_varane_description' ,[], $lang) }}
    </p>

    <p style='font-family: arial; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.congratulations_on_being_a_part_of_this_exciting_endeavor' ,[], $lang) !!}
    </p>

    <p style='font-family: arial; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.we_made_it_together' ,[], $lang) !!}
    </p>

    <p style='font-family: arial; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.we_are_looking_forward_to_achieving_future_milestones_with_you' ,[], $lang) !!}
    </p>

    <p style='font-family: arial; line-height: 1.8em; font-size: 14px'>
       {{ __('emails.stay_tuned_for_our_upcoming_free_webinars' ,[], $lang) }}
    </p>

@endsection
