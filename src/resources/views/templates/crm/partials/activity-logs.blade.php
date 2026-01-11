@if($activities && $activities->count() > 0)
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.activities')}}</h4>
        </div>
        <div class="card-body li-separated">
            @foreach ($activities as $log)
                <div class="mb-1 collapsed-block" id="collapsed_{{ $loop->index }}">
                    <div class="small text-secondary">{{  $log->created_at }}</div>
                    <a class="collapsed" data-toggle="collapse" href="#collapse-{{ $loop->index }}"
                        role="button" aria-expanded="false"
                        aria-controls="collapse-{{ $loop->index }}">
                        <span class="font-weight-bold">{{ $log->causer?->full_name ?? 'System' }}</span>
						{{ __('content.has') }}
                        <span class="text-capitalize mr-1">
                            {{ $log->description . ' ' . str_replace('App\Models\\', '', $log->subject_type) }}
                        </span>
                        <span class="float-right">
                            <i class="las la-angle-down"></i>
                        </span>
                    </a>

                    <div class="collapse" id="collapse-{{ $loop->index }}" data-parent="#collapsed">
                        <div class="row">
                            @php
                                $archive = $log->properties->toArray();

                                if (array_key_exists('url', $archive)){
                                    unset($archive['url']);
                                }
                                if (array_key_exists('object_user_id', $archive)){
                                    unset($archive['object_user_id']);
                                }
                                if (array_key_exists('object_application_id', $archive)){
                                    unset($archive['object_application_id']);
                                }
                            @endphp
                            @foreach ($archive as $key => $value)
                                @if (!blank($value))
                                    <div class="col">
                                        @if ($loop->index === 0)
                                            <div class="border-bottom mt-1 text-uppercase small">
                                                <b>{{ __('content.original') }}</b>
                                            </div>
                                        @endif

                                        @if ($loop->index === 1 )
                                            <div class="border-bottom mt-1 text-uppercase small">
                                                <b>{{ __('content.changes') }}</b>
                                            </div>
                                        @endif

                                        <ul class="mt-1 small list-unstyled">
                                            @foreach ((array) $value as $dataKey => $dataVal)
                                                <li>
                                                    @if ($dataKey)
                                                        <b class="text-lowercase">{{ str_replace('_', ' ', $dataKey) }}</b>:
                                                    @endif
                                                    <span>
                                                        @if (is_array($dataVal))
                                                            {{ implode(', ', (array) $dataVal) }}
                                                        @else
                                                            {{ $dataVal ?? 'NULL' }}
                                                        @endif
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
