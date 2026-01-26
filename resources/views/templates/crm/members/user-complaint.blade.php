@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.help_center') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-support-tabs')
        @endslot
        
        @slot('actions')
            <x-button href="{{ route('create-complaint') }}" prependIcon="las la-plus" size="sm">
                {{ __('content.create_complaint') }}
            </x-button>
        @endslot

        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="support_complaint" role="tabpanel" aria-labelledby="support_complaint">
                <div class="row row-eq-height">
                    @if (count($complaints) > 0)
                        @foreach ($complaints as $t)
                            <div class="col-xl-4 col-lg-6 col-12">
                                <div class="card card-border">
                                    <div class="card-body">
                                        <a href="{{ route('show-complaint', $t->id) }}">
                                            <div class="d-flex justify-content-between mb-2">
                                                <h4 class="font-weight-bold text-primary mb-0">
                                                    {{ $t->subject->subject ?? '-' }}
                                                </h4>

                                                <div style="align-items: self-end">
                                                    <span class="status badge  @if (isset($statuses[$t->status]) &&
                                                            ($statuses[$t->status] == 'waiting_client_feedback' || $statuses[$t->status] == 'pending')) badge-outline-warning
                                                        @elseif(isset($statuses[$t->status]) && $statuses[$t->status] == 'under_review')
                                                            badge-outline-secondary
                                                        @elseif(isset($statuses[$t->status]) && $statuses[$t->status] == 'on_hold')
                                                            badge-outline-danger
                                                            @elseif(isset($statuses[$t->status]) && $statuses[$t->status] == 'closed')
                                                        badge-outline-success
                                                            @elseif(isset($statuses[$t->status]) && in_array($statuses[$t->status], ['closed', 'in_active']))
                                                        badge-outline-secondary @endif">
                                                        {{ $statuses[$t->status] ? __('content.' . $statuses[$t->status]) : $t->status }}
                                                    </span>
                                                </div>
                                            </div>
                                            <p class="card-text mb-1 text-secondary small">
                                                {!! Str::limit(strip_tags($t->description), 75) !!}
                                            </p>
                                            <div class="d-flex justify-content-between small">
                                                <span class="card-link mr-2 text-primary">
                                                    {{ __('content.complaint_number') }} {{ $t->number }}
                                                </span>
                                                <span class="text-primary">{{ $t->created_at }}</span>
                                                <a href="{{ route('show-complaint', $t->id) }}">
                                                    <i class="las la-angle-right text-primary la-2x"></i>
                                                </a>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12 justify-content-center">
                            <x-no-data img="templates/crm/client/imgs/help.svg" title="{!! __('content.no_data_available') !!}" subtitle=""></x-no-data>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </x-page-card>

@endsection
