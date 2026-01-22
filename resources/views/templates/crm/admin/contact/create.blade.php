@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible" role="alert">
                    <span class="alert-icon"><i class="la la-info-circle"></i></span>
                    <p class="mb-0">{!! __('content.contacts_samples_note', [
                        'individual_url' => asset_local('/pdf/contact-sheets/individual.csv'),
                        'broker_url' => asset_local('/pdf/contact-sheets/broker.csv'),
                        'ib_url' => asset_local('/pdf/contact-sheets/ib.csv')
                    ]) !!}</p>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_contact')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <ul class="nav nav-tabs justify-content-center mb-4" id="pills-tab" role="tablist">
                            	@php $first = true @endphp
                                @foreach($contact_categories as $contact_category)
                                    <li class="nav-item">
                                    	<a class="text-capitalize nav-link" id="pills-{{$contact_category}}-tab" data-toggle="pill" href="#pills-{{$contact_category}}" role="tab" aria-controls="pills-{{$contact_category}}" aria-selected="true">{{$contact_category}}</a>
                                    </li>
                                	@php $first = false @endphp
                                @endforeach
                            </ul>
                            <div class="tab-content mt-1" id="pills-tabContent">
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible" role="alert">
                                            <span class="alert-icon"><i class="la la-info-circle text-white"></i></span>
                                            <p class="mb-0">{{ __('content.attach_of_add_data_note') }}</p>
                                        </div>
                                    </div>
                                </div>

                                @include('templates.crm.admin.contact.create-individual')
                                @include('templates.crm.admin.contact.create-broker')
                                @include('templates.crm.admin.contact.create-ib')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        $(document).ready(function() {
            $("#pills-" + "{{$active_pill}}" + "-tab").click();
        });
    </script>
@endsection
