@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.promotions') }}">
        <div class="row row-eq-height">
            @forelse($promotions as $promotion)
                <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                    <div class="card card-custom-shadow">
                        @if ($promotion->image)
                            @php $imgh_path = asset('/storage/promotions/' . $promotion->image); @endphp
                        @else
                            @php $imgh_path = asset_local('templates/crm/default/imgs/card-top-img.png'); @endphp
                        @endif

                        <div class="d-block card-thumbnail" style="background-image: url({{ $imgh_path }})"></div>

                        <div class="card-body">
                            <h4 class="font-weight-bold"> {{ $promotion->name }} </h4>

                            @if ($promotion->brief_description)
                                <p class="card-text small">
                                    {{ Str::limit($promotion->brief_description, 500) }}
                                </p>
                            @endif

                            <x-button class="mt-1" block disabled="{{ in_array($promotion->id, $enrolled_promotions) ? 1 : 0 }}"
                                onclick="getPromotionCodeDialog({{ $promotion->id }})">
                                @if (in_array($promotion->id, $enrolled_promotions))
                                    {{ __('content.enrolled_promotion') }}
                                @else
                                    {{ __('content.get_the_promotion') }}
                                @endif
                            </x-button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 justify-content-center">
                    <x-no-data img="templates/crm/client/imgs/promotions.svg" title="{!! __('content.no_data_available') !!}" subtitle=""></x-no-data>
                </div>
            @endforelse
        </div>
    </x-page-card>

    @foreach ($promotions as $promotion)
        <div class="modal fade" id="getPromotionCodeDialog-{{ $promotion->id }}" tabindex="-1" role="dialog" aria-labelledby="getPromotionCodeDialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"> {{ $promotion->name }} </h5>
                        <x-button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </x-button>
                    </div>
                    <form name="enroll-promotion" class="enroll-promotion"
                        action="{{ route('promotions-enroll', $promotion->id) }}" method="POST">
                        @csrf
                        <div class="modal-body p-2">
                            @if ($promotion->brief_description)
                                <p class="mb-2">{{ $promotion->brief_description }}</p>
                            @endif

                            @php
                                $trading_platform_count = $promotion->tradingPlatforms()->count();
                                $group_count = $promotion->mtGroups()->count();
                            @endphp

                            @if($trading_platform_count <= 1 && $group_count <= 1)
                                <input type="hidden" name="platform_id" value="{{ $promotion->tradingPlatforms()?->first()?->id }}">
                            @else
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <select id="{{ $promotion->id }}" name="platform_id"
                                            class="platform_id promotion_platform form-control selectpicker text-capitalize"
                                            data-live-search="true"
                                            data-live-search-placeholder="{{ __('content.platform') }}"
                                            title="{{ __('content.platform') }}">
                                            <option value=''>{{ __('content.platform') }}</option>
                                            @foreach ($promotion->tradingPlatforms() as $platform)
                                                <option value="{{ $platform->id }}"
                                                        @if (old('platform_id') == $platform->id) selected @endif>{{ strtoupper($platform->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif

                            @if($group_count <= 1)
                                <input type="hidden" name="mt_group_id"
                                    value="{{ $promotion->mtGroups()?->first()?->id }}" class="mt_group_id" id="mt_group_id_{{ $promotion->id }}">
                            @else
                                <div class="form-group row mt-2">
                                    <div class="col-md-12">
                                        <select id="mt_group_id_{{ $promotion->id }}" name="mt_group_id"
                                                class=" mt_group_id form-control selectpicker text-capitalize"
                                                data-live-search="true"
                                                data-live-search-placeholder="{{ __('content.group') }}"
                                                title="{{ __('content.group') }}">
                                            <option value=''>{{ __('content.group') }}</option>
                                        </select>

                                    </div>
                                </div>
                            @endif

                            <div class="form-group row mt-2 terms_conditions mb-0">
                                <div class="col-md-12">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" value="1"
                                            class="terms_conditions custom-control-input font-weight-bold"
                                            name="terms_conditions" id="terms_conditions_{{ $promotion->id }}">
                                        <label class="custom-control-label" for="terms_conditions_{{ $promotion->id }}">
                                            {!! __('content.promotion_terms_conditions', [
                                                'TERMS_CONDITIONS' => asset("storage/promotions/$promotion->terms_and_conditions"),
                                            ]) !!}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <x-button id="automationFeatureBtn" class="btn-loading" type="submit">
                                {{ __('content.submit') }}
                            </x-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <script>
        function getPromotionCodeDialog(promotion_id) {
            $('.enroll-promotion').find('*').removeClass('has-error');
            $('.mt_group_id option:selected').remove();
            $('#getPromotionCodeDialog-' + promotion_id).modal('show');
        }
    </script>

@endsection
