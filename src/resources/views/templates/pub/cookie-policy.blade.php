@guest
    <div class="fixed bottom-1 left-0">
        @if (!isset($_COOKIE['ingot_cookies_uses']) && isset($ingot_forms['privacy-policy']))
            <div class="w-80 m-5 border p-3 shadow-lg rounded bg-white shake alert-cookies">
                <button class="accept-cookie close-btn mx-1 text-lg"><i class="las la-times la-xs relative bottom-1"></i></button>

                <div class="flex">
                    <p class="text-sm my-2 mx-2">
                        {!! __('content.ingot_cookies_alert', ['URL' => asset('storage/account-forms/'.$ingot_forms['privacy-policy'])]) !!}
                    </p>
                </div>

            </div>
        @endif
    </div>
@endguest
