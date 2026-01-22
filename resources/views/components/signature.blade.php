<div>
    <form class="form-horizontal" id="signature" autocomplete="off" autocomplete="chrome-off">
        <div class="mb-3">
            <h3 class="font-weight-bold">Fill out the below information</h3>
        </div>

        <div class="mb-3">
            <div class="form-floating">
                <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.blur="name" placeholder="{{ __('content.name') }}">
                <label for="name">{{ __('content.name') }}</label>
                @error('name') <div class="has-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <div class="form-floating">
                <input type="text" class="form-control @error('job_title') is-invalid @enderror" wire:model.blur="job_title" placeholder="{{ __('content.job_title') }}">
                <label for="job_title">{{ __('content.job_title') }}</label>
                @error('job_title') <div class="has-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3 flex flex-row">
            <div class="lg:w-2/6 w-2/5 lg:pe-3 pe-2">
                <div class="form-floating">
                    <input type="text" class="form-control rounded @error('post_code') is-invalid @enderror" wire:model.blur="post_code" wire:key="item-post_code" placeholder="{{ __('content.post_code') }}">
                    <label class="text-igray-500 text-base" for="post_code">{{ __('content.post_code') }}</label>
                    @error('post_code') <div class="has-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="lg:w-4/6 w-3/5">
                <div class="form-floating">
                    <input type="tel" class="form-control rounded @error('phone') is-invalid @enderror" wire:model.blur="phone" wire:key="item-phone" placeholder="{{ __('content.phone_number') }}">
                    <label class="text-igray-500 text-base" for="phone">{{ __('content.phone_number') }}</label>
                    @error('phone') <div class="has-error">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="mb-3 flex flex-row">
            <div class="lg:w-4/6 w-3/5 lg:pe-3 pe-2">
                <div class="form-floating">
                    <input type="tel" class="form-control rounded @error('company_number') is-invalid @enderror" wire:model.blur="company_number" placeholder="{{ __('content.company_number') }}">
                    <label class="text-igray-500 text-base" for="company_number">{{ __('content.company_number') }}</label>
                    @error('company_number') <div class="has-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="lg:w-2/6 w-2/5">
                <div class="form-floating">
                    <input type="text" class="form-control rounded @error('extension') is-invalid @enderror" wire:model.blur="extension" placeholder="{{ __('content.extension') }}">
                    <label class="text-igray-500 text-base" for="extension">{{ __('content.extension') }}</label>
                    @error('extension') <div class="has-error">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="mb-3">
            <div class="form-floating">
                <input type="text" class="form-control @error('email') is-invalid @enderror" wire:model.blur="email" wire:key="item-email" placeholder="{{ __('content.email_address') }}">
                <label for="email">{{ __('content.email_address') }}</label>
                @error('email') <div class="has-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <div class="@error('personal_image') is-invalid @enderror">
                <div wire:ignore>
                    <div class="input-group">
                        <input wire:model.blur="personal_image" type="file" class="form-control @error('personal_image') is-invalid @enderror p-3" id="inputGroup" aria-describedby="inputGroupFil">
                        <label class="input-group-text" for="inputGroup">{{ __('content.personal_image') }}</label>
                    </div>
                </div>
                @error('personal_image') <div class="has-error">{{ $message }}</div> @enderror
            </div>
        </div>
    </form>

    <hr class="border-1 mt-3 mb-5">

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
                                                @if ($personal_image_path)
                                                    <tr>
                                                        <td style="margin: auto; text-align: center; padding-bottom:10px">
                                                            <img style="
                                                            display: block;
                                                            width: 90px;
                                                            height: 90px;
                                                            margin: auto;"
                                                            src="{{ $personal_image_path }}" width="95" height="95" />
                                                        </td>
                                                    </tr>
                                                @endif

                                                <tr>
                                                    <td style="margin-bottom:10px; margin: auto;  text-align: center; padding-bottom:10px">
                                                        <img style="margin: auto; text-align: center; width:110px; border: none !important; margin-bottom:10px;margin-top:10px" width="95" height="auto" src="{{ asset('storage/uploads/' . trans_config('site_dark_logo'))}}"/>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                    <table>
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <table>
                                                                        <tbody>
                                                                            <tr>
                                                                                @if (site_config('sm_facebook_link'))
                                                                                    <td>
                                                                                        <a target="_blank" rel="nofollow" href="{{ site_config('sm_facebook_link') }}">
                                                                                            <img style="border: none !important; width:23px;height:23px;margin-left:2px" width="23" height="23"
                                                                                            src="{{ asset_local('templates/site/default/imgs/facebook.png') }}" alt="facebook" border="0"/>
                                                                                        </a>
                                                                                    </td>
                                                                                @endif

                                                                                @if (site_config('sm_linkedin_link'))
                                                                                    <td>
                                                                                        <a target="_blank" rel="nofollow" href="{{ site_config('sm_linkedin_link') }}">
                                                                                            <img style="border: none !important; width:23px;height:23px;margin-left:2px" width="23" height="23"
                                                                                            src="{{ asset_local('templates/site/default/imgs/linkedin.png') }}" alt="linkedin" border="0"/>
                                                                                        </a>
                                                                                    </td>
                                                                                @endif

                                                                                @if (site_config('sm_instagram_link'))
                                                                                    <td>
                                                                                        <a target="_blank" rel="nofollow" href="{{ site_config('sm_instagram_link') }}">
                                                                                            <img style="border: none !important; width:23px;height:23px;margin-left:2px" width="23" height="23"
                                                                                            src="{{ asset_local('templates/site/default/imgs/instagram.png') }}" alt="instagram" border="0"/>
                                                                                        </a>
                                                                                    </td>
                                                                                @endif

                                                                                @if (site_config('sm_twitter_link'))
                                                                                    <td>
                                                                                        <a target="_blank" rel="nofollow" href="{{ site_config('sm_twitter_link') }}">
                                                                                            <img style="border: none !important; width:23px;height:23px;margin-left:2px" width="23" height="23"
                                                                                            src="{{ asset_local('templates/site/default/imgs/twitter.png') }}" alt="twitter" border="0"/>
                                                                                        </a>
                                                                                    </td>
                                                                                @endif

                                                                                @if (site_config('sm_skype_link'))
                                                                                    <td>
                                                                                        <a target="_blank" rel="nofollow" href="{{ site_config('sm_skype_link') }}">
                                                                                            <img style="border: none !important; width:23px;height:23px;margin-left:2px" width="23" height="23"
                                                                                            src="{{ asset_local('templates/site/default/imgs/skype.png') }}" alt="skype" border="0"/>
                                                                                        </a>
                                                                                    </td>
                                                                                @endif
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
                                    </td>
                                    <td style="border-right:1px solid #b30478;padding: 0px;"></td>
                                    <td style="padding-left:15px;">
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <div style="font-family: arial !important; color: #dc3545; font-weight:bold; margin-bottom: 5px; font-size: 22px;">
                                                        {{ empty($name) ? 'MY NAME' :  $name}}
                                                    </div>
                                                    <div style="font-family: arial !important; margin-bottom: 20px; font-size: 14px;">{{ $job_title ?? 'MY JOB TITLE'}}</div>
                                                    <div>
                                                        <div>
                                                            <span style="font-family: arial !important; display: inline-block; font-size: 14px; line-height: 1.7em;">{{ $post_code ?? '+962' }}</span>
                                                            <span style="font-family: arial !important; display: inline-block; font-size: 14px; line-height: 1.7em;">{{ $phone ?? 'xx xx xx xx' }}</span>
                                                        </div>
                                                        @if ($company_number)
                                                            <div style="font-family: arial !important; display: inline-block;">
                                                                <span style="font-family: arial !important; display: inline-block; font-size: 14px; line-height: 1.7em;">{{ $company_number }}</span>
                                                                @if ($extension)
                                                                    <span style="font-family: arial !important; display: inline-block; padding-left: 10px; font-size: 14px; line-height: 1.7em;">
                                                                        {{ __('content.extension') }} {{ $extension }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        @endif
                                                        <div style="font-family: arial !important; font-size: 14px; line-height: 1.7em;">{{ $email ?? 'name@domain.com' }}</div>
                                                        <div style="font-family: arial !important; margin-bottom: 20px; font-size: 14px; line-height: 1.7em;">{{ $site_url }}</div>
                                                    </td>
                                                </tr>

                                                @can('access-sv-domain')
                                                    <tr>
                                                        <td>
                                                            <table>
                                                                <tbody>
                                                                    <tr>
                                                                        <td><img style="border: none !important;" src="https://www.ingotbrokers.com/templates/site/default/imgs/awards-1.png" alt="" width="55" height="55" border="0" /></td>
                                                                        <td><img style="border: none !important;" src="https://www.ingotbrokers.com/templates/site/default/imgs/awards-1.png" alt="" width="55" height="55" border="0" /></td>
                                                                        <td><img style="border: none !important;" src="https://www.ingotbrokers.com/templates/site/default/imgs/awards-1.png" alt="" width="55" height="55" border="0" /></td>
                                                                        <td><img style="border: none !important;" src="https://www.ingotbrokers.com/templates/site/default/imgs/awards-1.png" alt="" width="55" height="55" border="0" /></td>
                                                                        <td><img style="border: none !important;" src="https://www.ingotbrokers.com/templates/site/default/imgs/awards-1.png" alt="" width="55" height="55" border="0" /></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                @endcan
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

        <table style="width:500px;">
            <tbody>
                <tr>
                    <td>
                        <p style="font-family: arial !important; font-size: 10px; margin-top:5px;color: #cccccc; text-align:justify;line-height: 16px;">
                            {{ $desclamer }}
                        </p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <button class="border border-iblack-dark hover:bg-iblack-dark hover:text-white rounded w-full px-3 py-2 relative md:w-auto mt-5">Copy</button>
</div>

<script type="application/javascript">
    document.querySelector('button').onclick = function () {
        var htmlEditor = document.getElementById("signature-design");
        var container = document.createElement('div')
        var range = document.createRange()
        container.innerHTML = htmlEditor.innerHTML
        container.style.position = 'fixed'
        container.style.pointerEvents = 'none'
        container.style.opacity = 0
        document.body.appendChild(container)
        range.selectNode(container)
        window.getSelection().removeAllRanges()
        window.getSelection().addRange(range)
        document.execCommand('copy')
        document.body.removeChild(container);
       alert("Copied")
    }
</script>
