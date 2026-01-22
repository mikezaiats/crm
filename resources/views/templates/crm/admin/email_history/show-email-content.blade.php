@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-content">
            <div class="card-body">
                <div class="d-flex-col align-items-center mb-2">
                    <div><span class="fw-bold"> {{ __('content.subject') }} : </span> {{ $emailDetails['subject'] ?? '-' }}</div>
                    <div><span class="fw-bold"> {{ __('content.from') }} : </span> {{ $emailDetails['from'] ?? '-' }}</div>
                    <div><span class="fw-bold"> {{ __('content.to') }} : </span> {{ $emailDetails['to'] ?? '-' }}</div>
                    <div><span class="fw-bold"> {{ __('content.sent_at') }} : </span> {{ $emailDetails['date'] ?? '-' }}</div>
                </div>

                <ul class="nav nav-tabs nav-justified mb-0" id="emailContentTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active"
                           id="content-tab"
                           data-toggle="tab"
                           data-target="#content"
                           role="tab"
                           aria-controls="content"
                           aria-selected="true">
                            {{ __('content.email_body') }}
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link"
                           id="attachments-tab"
                           data-toggle="tab"
                           data-target="#attachments"
                           role="tab"
                           aria-controls="attachments"
                           aria-selected="false">
                            {{ __('content.attachments') }}
                        </a>
                    </li>
                </ul>

                <div class="tab-content" id="emailContentTabcontent">
                    <div class="tab-pane fade show active" id="content" role="tabpanel" aria-labelledby="content-tab">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    @if(!blank($emailContent))
                                        <div class="mt-2">
                                            {!! $emailContent !!}
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            {{ __('content.no_email_content') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="attachments" role="tabpanel" aria-labelledby="attachments-tab">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    @if(!blank($attachments))
                                        <table class="table mt-2">
                                            <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">{{__('content.file_name')}}</th>
                                                <th scope="col">{{__('content.size')}}</th>
                                                <th scope="col"></th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($attachments as $attachment)
                                                <tr>
                                                    <th scope="row">{{ $loop->iteration }}</th>
                                                    <td>{{ $attachment['filename'] ?? '-' }}</td>
                                                    <td> {{ \Illuminate\Support\Number::fileSize($attachment['byte_count']) }}</td>
                                                    <td>
                                                        <a href="{{ $attachment['url'] }}" class="btn btn-sm btn-outline-dark">
                                                            {{ __('content.download') }}
                                                            <i class="la la-download"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <div class="alert alert-info">
                                            {{ __('content.no_attachments') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
