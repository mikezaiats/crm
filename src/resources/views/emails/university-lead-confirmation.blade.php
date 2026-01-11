@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.welcome_ingot')}}
    </p>

	@if ($has_promo_code)
	@endif

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{!! __('emails.university_promo_c_3') !!}
	</p>

    <table width="100%" style="text-align: center; font-size: 14px; border: 1px solid #ebebeb; border-collapse: collapse;">
        <thead style="background: #dc3545; color: #fff;">
            <tr>
                <th style="padding: 5px;">{{ __('emails.university_promo_t_title_1') }}</th>
                <th style="padding: 5px;">{{ __('emails.university_promo_t_title_2') }}</th>
                <th style="padding: 5px;">{{ __('emails.university_promo_t_title_3') }}</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background: #ebebeb;">
                <td style="padding: 5px; border: 1px solid #ebebeb;">$0.50</td>
                <td style="padding: 5px; border: 1px solid #ebebeb;">{{ __('emails.not_exists') }}</td>
                <td style="padding: 5px; border: 1px solid #ebebeb;">1 - 99</td>
            </tr>
            <tr>
                <td style="padding: 5px; border: 1px solid #ebebeb;">$0.50</td>
                <td style="padding: 5px; border: 1px solid #ebebeb;">$100</td>
                <td style="padding: 5px; border: 1px solid #ebebeb;">100 - 200</td>
            </tr>
            <tr style="background: #ebebeb;">
                <td style="padding: 5px; border: 1px solid #ebebeb;">$0.75</td>
                <td style="padding: 5px; border: 1px solid #ebebeb;">$100</td>
                <td style="padding: 5px; border: 1px solid #ebebeb;">100 - 200</td>
            </tr>
            <tr>
                <td style="padding: 5px;border: 1px solid #ebebeb; ">$1.00</td>
                <td style="padding: 5px;border: 1px solid #ebebeb; ">$100</td>
                <td style="padding: 5px;border: 1px solid #ebebeb; ">501 {{ __('emails.and_more') }}</td>
            </tr>
        </tbody>
    </table>

	 @if ($has_terms)
		<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
			{!! __('emails.terms_and_condition_applies', [
					'TERMS_URL' => 'https://ingotbrokers.s3.eu-west-2.amazonaws.com/storage/media/oaqxVwjw6RsXFjoDRuFF29Z6tmYDrVcvydiYpwWG.pdf'
			]) !!}
		</p>
	 @endif

@endsection
