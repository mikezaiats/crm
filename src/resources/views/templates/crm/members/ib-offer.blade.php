@extends('templates.crm.client-layout')
@section('content')
    <x-page-card title="{{ __('content.ib_offer') }}">
        <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('store-ib-offer') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-body">
                <div class="form-group row {{ $errors->has('ib_offer') ? ' has-error' : '' }}">
                    <label for="ib_offer" class="col-md-3 label-control">{{ __('content.ib_offer') }}</label>
                    <div class="col-md-6">
                        <div class="custom-file">
                            <input type="file" id="ib_offer" name="ib_offer" value="{{ old('ib_offer') }}"
                                class="custom-file-input">
                            <label class="custom-file-label" for="ib_offer">{{ __('content.choose_file') }}</label>
                        </div>
                        @if ($errors->has('ib_offer'))
                            <span class="help-block">
                                <strong>{{ $errors->first('ib_offer') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row">
                    <div class="offset-md-3 col-md-9">
                        <x-button outlined
                            type="submit">{{ __('content.upload') }}
                        </x-button>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="offset-md-3 col-md-6">
                        @if (count($ib_offer) > 0)
                            <div class="row">
                                @foreach ($ib_offer as $offer)
                                    @if ($offer->offer_document != null)
                                        <div class="col-md-4 col-sm-6 col-xs-6 mb-2">
                                            @if (strtoupper(substr($offer->offer_document, -3)) == 'PDF')
                                                <a class='pdf-viewer-modal thumbnail'
                                                    data-asset-url="{{ asset('/storage/ib-offers/' . $offer->offer_document) }}">
                                                    <span class="bg-image"
                                                        style="background-image:url({{ asset('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                </a>
                                            @else
                                                <a class='img-viewer-modal thumbnail'
                                                    data-asset-url="{{ asset('/storage/ib-offers/' . $offer->offer_document) }}">
                                                    <span class="bg-image"
                                                        style="background-image:url({{ asset('/storage/ib-offers/' . $offer->offer_document) }})"></span>
                                                </a>
                                            @endif
                                        </div>
                                    @endisset
                                @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </form>
</x-page-card>
@endsection
