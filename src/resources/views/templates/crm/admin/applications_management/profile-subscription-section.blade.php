

@foreach ($user_info_subsc as $user)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        {{__('content.subscription_preferences')}}
                        @if (count($user_info_subsc) > 1): {{$user->first_name}} @endif
                    </h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <form class="form-horizontal" action="{{ route('update-user-applications.update', ['param'=>'subscription', 'param_id'=> $user->id]) }}" method="POST" enctype="multipart/form-data">
                            <div class="form-body">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}

                                <div class="form-group row {{ $errors->has('reports') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{__('content.report')}}s</label>
                                    <div class="col-md-9">
                                        @foreach($all_reports as $report)
                                        @php $subscription = json_decode($user_subscription[$user->id]->reports ?? NULL); @endphp
                                            <div class="custom-control custom-checkbox justify-content-center">
                                                <input {{ $readonly ?? '' }} value="{{ $report->type }}_reports" type="checkbox" class="custom-control-input"
                                                 name="reports[]" id="report_{{ $report->id }}_{{$user->id}}"
                                                @if (old('subscribe') && in_array ($report->type."_reports", old('subscribe'))
                                                || (is_array($subscription) && in_array ($report->type."_reports", $subscription))
                                                )
                                                checked
                                                @endif
                                                >
                                                <label class="custom-control-label text-capitalize" for="report_{{ $report->id }}_{{$user->id}}">
                                                    {{$report->type}}
                                                </label>
                                            </div>
                                        @endforeach
                                        @if ($errors->has('reports'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('reports') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if(!$readonly)
                                <div class="form-actions">
                                    <div class="row">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                        </div>
                                    </div>
                                </div>
                            @endcan
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
