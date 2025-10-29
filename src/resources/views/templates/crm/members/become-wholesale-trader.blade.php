@extends('templates.crm.client-layout')
@section('content')

    <div class="card">
        <div class="card-content container border-bottom">
            <div class="card-body my-5">
                <div class="row justify-content-center">
                    <div class="col-md-7">
                        <h3 class="text-uppercase font-weight-bold text-center mb-2"> {{ __('content.become_a_professional_trader') }} </h3>
                        <h5 class="text-center mb-0">
                            {{ __('content.become_a_professional_trader_disc')}}
                        </h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-content">
            <div class="card-body container my-5">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 mb-4 mb-lg-0">
                        <h3 class="text-danger font-weight-bold mb-4"> {{ __('content.wholesale_1')}}</h3>
                        <form method="POST" action="{{ route('store-wholesale-docs') }}" id="whole_sale_docs" enctype="multipart/form-data">
                            @csrf
                            <ul class="list-inline mb-2">
                                @foreach($wholesale_docs as $doc)
                                    @php
                                        $ext = 'pdf';
                                        if ($doc=='accountant_certificate_whole_doc'){
                                            $ext = 'docx';
                                        }
                                        $doc_path = asset_local('/pdf/asic/become-trader/' . $doc) . '.' . $ext;
                                    @endphp
                                    <li class="d-block mb-1">
                                        <span class="font-weight-bold"> {{$loop->index +1}}. </span>
                                        <a download class="dashed-border" href="{{ $doc_path }}">{{ __('content.'.$doc)}}</a>
                                        @if($doc=='accountant_certificate_whole_doc')
                                            <i data-title="tooltip" data-placement="top" data-original-title="{{ __('content.according_to_asic_qualified_accountant')}}" class="la la-question-circle text-info small"></i>
                                            <p>{{ __('content.additionally_you_must_assets')}}</p>
                                        @endif
                                        <div class="input-group mt-1 @error($doc) has-error @enderror">
                                            <div class="custom-file">
                                                <input type="file" id="{{$doc}}" name="{{$doc}}"
                                                       value="{{ old($doc) }}" class="custom-file-input">
                                                <label class="custom-file-label" for="{{$doc}}">{{ __('content.choose_file') }}</label>
                                            </div>

                                            @if ($user_documents && array_key_exists($doc, $user_documents))
                                                @php
                                                    $path = $user_documents[$doc];
                                                    $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                                    $path_src = asset('/storage/user-documents/' . $path)
                                                @endphp

                                                <div class="input-group-append">
                                                    @if (strtolower($path_extention) == 'pdf')
                                                        <button type="button" class='btn btn-outline-secondary pdf-viewer-modal'
                                                            href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                            <i class="las la-cloud-download-alt"></i>
                                                        </button>
                                                    @elseif ($path_extention == 'docx')
                                                        <a download type="button" class='btn btn-outline-secondary'href='{{ $path_src }}'>
                                                            <i class="las la-cloud-download-alt"></i>
                                                        </a>
                                                    @else
                                                        <button type="button" class='btn btn-outline-secondary img-viewer-modal'
                                                            href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                            <i class="las la-cloud-download-alt"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            @endif

                                            @if ($errors->has($doc))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first($doc) }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </form>
                        @if(!$hide_wholesale)
                            <div class="form-actions mt-2">
                                <x-button type="submit" form="whole_sale_docs" class="btn btn-md">{{ __('content.apply') }}</x-button>
                            </div>
                        @endif
                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                        <h3 class="text-danger font-weight-bold mb-4">{{ __('content.sophisticated_1')}}</h3>
                        <div class="border-lg-left ">
                            <form method="POST" action="{{ route('store-sophisticated-docs') }}" id="sophisticated_docs" enctype="multipart/form-data">
                                @csrf
                                <ul class="list-inline mb-2">
                                    @foreach($sophisticated_docs as $doc)
                                        @php $doc_path = asset_local('/pdf/asic/become-trader/' . $doc . '.pdf'); @endphp
                                        @if($doc != 'client_eligibility_soph_doc')
                                            <li class="d-block my-1">
                                                <span class="font-weight-bold"> {{$loop->index +1}}. </span>
                                                <a download class="dashed-border" href="{{ $doc_path }}">{{ __('content.'.$doc)}}</a>
                                                <div class="input-group mt-1 @error($doc) has-error @enderror">
                                                    <div class="custom-file">
                                                        <input type="file" id="{{$doc}}" name="{{$doc}}" {{ $disabled }}
                                                               value="{{ old($doc) }}" class="custom-file-input">
                                                        <label class="custom-file-label" for="{{$doc}}">{{ __('content.choose_file') }}</label>
                                                    </div>

                                                    @if ($user_documents && array_key_exists($doc, $user_documents))
                                                        @php
                                                            $path = $user_documents[$doc];
                                                            $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                                            $path_src = asset('/storage/user-documents/' . $path)
                                                        @endphp
                                                        <div class="input-group-append">
                                                            @if (strtolower($path_extention) == 'pdf')
                                                                <button type="button" class='btn btn-outline-secondary pdf-viewer-modal'
                                                                        href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                                    <i class="las la-cloud-download-alt"></i>
                                                                </button>
                                                            @elseif ($path_extention == 'docx')
                                                                <a download type="button" class='btn btn-outline-secondary'href='{{ $path_src }}'>
                                                                    <i class="las la-cloud-download-alt"></i>
                                                                </a>
                                                            @else
                                                                <button type="button" class='btn btn-outline-secondary img-viewer-modal'
                                                                        href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                                    <i class="las la-cloud-download-alt"></i>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    @endif
                                                    @if ($errors->has($doc))
                                                        <span class="help-block">
                                                <strong>{{ $errors->first($doc) }}</strong>
                                            </span>
                                                    @endif
                                                </div>
                                            </li>
                                        @else
                                            <span class="font-weight-bold"> {{$loop->index +1}}. </span>
                                            <span class="mb-5"> {{ __('content.'.$doc) }} </span>
                                            <a class="font-weight-bold dashed-border" href="{{ route('eligibility-test')}}">{{ __('content.apply_now')}}</a>
                                        @endif

                                    @endforeach
                                </ul>
                            </form>
                            <p class="font-weight-bold">{{ __('content.additionally_you_must_meet_following_1') }} </p>
                            <ul class="no-list">
                                <li>{!! __('content.having_the_required_knowledge') !!} </li>
                                <li>{!! __('content.have_previously_traded_leveraged') !!} </li>
                                <li>{!! __('content.traded_cfds') !!} </li>
                            </ul>
                            @if(!$hide_sophisticated)
                                <div class="form-actions mt-2">
                                    <x-button type="submit" form="sophisticated_docs" class="btn btn-md {{$disabled}}">{{ __('content.apply') }}</x-button>
                                    @if($disabled)
                                        <i data-title="tooltip" data-placement="top" data-original-title="{{ __('content.eligibility_test_is_required')}}"
                                           class="la la-question-circle text-info"></i>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection