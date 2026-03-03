@if ($user->application->appType->name == 'corporate')
    @include('templates.crm.forms.documents-corp-form')
@else
    @include('templates.crm.forms.documents-indv-form')
@endif

@if (auth()->user()?->cannot('access-user-account')
    && $user->can('access-asic-regulation')
    && count($user->userDocumentReviews) > 0)
    <div class="row">
        <div class="col-md-9 offset-3">
            <h5 class="font-weight-bold text-info">{{ __('content.review_documents') }}</h5>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <td>{{ __('content.review_answer') }}</td>
                            <td>{{ __('content.comments') }}</td>
                            <td>{{ __('content.created_at') }}</td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($user->userDocumentReviews as $doc_review)
                            @php $review = $doc_review->review; @endphp
                            <tr>
                                <td>
                                    @if (array_key_exists('reviewAnswer', $review))
                                        @if ($review['reviewAnswer'] == 'RED')
                                            <div class="status badge badge-outline-danger">
                                                {{ __('content.rejected') }}
                                            </div>
                                        @else
                                            <div class="status badge badge-outline-success">
                                                {{ __('content.completed') }}
                                            </div>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-lowercase">
                                    @if (array_key_exists('rejectLabels', $review))
                                        @if (count($review['rejectLabels']) > 0)
                                            {!! implode(',<br/>', str_replace('_', ' ', $review['rejectLabels'])) !!}
                                        @endif
                                    @else
                                        {{ __('content.no_comment') }}
                                    @endif
                                </td>
                                <td>{{ $doc_review->created_at ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
