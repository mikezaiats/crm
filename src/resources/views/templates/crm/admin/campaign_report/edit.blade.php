@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ $campaign->display_name }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal">
                    <div class="form-body">
                        <div class="form-group row">
                            <label class="col-md-3 label-control">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text"  disabled  class="form-control" value="{{ $campaign->name }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 label-control">{{ __('content.start_at') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text"  disabled   class="form-control" value="{{ $campaign->start_at ?? '-' }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 label-control">{{ __('content.end_at') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text"  disabled   class="form-control" value="{{ $campaign->end_at ?? '-' }}">
                                </div>
                            </div>
                        </div>

                        @if ($campaign->description)
                            <div class="form-group row">
                                <label class="col-md-3 label-control">{{ __('content.description') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <textarea  rows="4" disabled   class="form-control">{{ $campaign->description }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <span class="font-weight-bold text-uppercase">{{ __('content.channels') }}</span>
                            </div>
                        </div>

                        @foreach ($campaign->referral as $referral)
                            @php
                                $link = http_host_name(). "/" . LaravelLocalization::setLocale() .  "/campaign";
                                $extentions = ($referral->ref_code == 'other' ?  'other' : ($referral->pivot->referral_hash ?? $referral->ref_code));
                                $channel_path = implode('/', array_filter([$campaign->name, $extentions]));
                                $link = implode('/', array_filter([$link, $channel_path]));
                            @endphp

                            <div class="form-group row ">
                                <label class="col-md-3 label-control">{{ __('content.channel') }}</label>
                                <div class="col-md-9 ">
                                    <div class="input-group">
                                        <input type="text"  disabled   class="form-control" value="{{ $referral->name }}">
                                    </div>
                                </div>
                            </div>

                            @php $total_reg = App\Models\Application::query()->where('referral_value_id', $channel_path)->count() ?? 0 ; @endphp
                            <div class="form-group row">
                                <label class="col-md-3 label-control">{{ __('content.total_reg_apps') }}</label>
                                <div class="col-md-9 ">
                                    <div class="input-group">
                                        <input type="text"  disabled class="form-control" value="{{ $total_reg  }}">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row @if (!$loop->last) mb-3 @endif">
                                <label class="col-md-3 label-control">{{ __('content.link') }}</label>
                                <div class="col-md-9 ">
                                    <div class="input-group">
                                        <input type="text"  disabled class="form-control" value="{{ $link }}">
                                        <div class="input-group-prepend">
                                            <a title="{{ __('content.copy') }}" data-placement="top" data-title="tooltip"
                                            data-clipboard-text="{{ $link }}"
                                            href="#" class="input-group-text bg-dark text-white copy-clipboard"><i class="las la-copy"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
