<form wire:submit.prevent="" class="form-horizontal" enctype="multipart/form-data">
    <div class="form-body">
        <div class="form-group row">
            @if($multiSteps)
                <div class="col-3 label-control">
                    <img class="img-fluid white-filter icon3" src="{{ asset_local('templates/crm/default/imgs/client_eligibility.png') }}" alt="{{ __('content.client_eligibility') }}">
                </div>
            @endif
            <div class="col-9 @if(!$multiSteps)offset-md-3 @endif align-self-center">
                <label class="h5 font-weight-bold mb-0 text-uppercase">
                    {{ __('content.client_eligibility') }}
                    ({{ trans_choice('content.triels_number', $user_trial?->count ?? 0) }})
                </label>
            </div>
        </div>
    </div>
    
    @if($errorMessage)
        <div class="form-group row">
            <div class="col-md-9 offset-md-3">
                <div class="alert alert-danger alert-icon-left mb-0" role="alert">
                    <span class="alert-icon"><i class="la la-exclamation-circle text-danger"></i></span>
                    <p class="mb-0">
                        {{ __('content.based_on_your_selection') }}
                    </p>
                </div>
            </div>
        </div>
    @else
        <div class="form-body">
            @if ($passed_user_eligibility || !$is_user || $today_trials  )
                @if (!$pass &&  $is_user)
                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3">
                            <div class="alert alert-danger alert-icon-left mb-0" role="alert">
                                <span class="alert-icon"><i class="la la-exclamation-circle text-danger"></i></span>
                                <p class="mb-0">
                                    {{ __('content.failed_eligibility_test') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                @php
                    $sorted_eligibility = $user_eligibility;
                    uasort($sorted_eligibility, function($a, $b) {
                        return ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0);
                    });
                @endphp

                @foreach ($sorted_eligibility as $q_id => $question)
                    <div class="form-group row {{ $errors->has('user_eligibility_answers.' . $q_id) ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="{{ " question[$q_id]" }}">{{ __('content.question') }}
                                {{ $loop->index + 1 }}
                                @if (!empty($question['note']))
                                    <i class="la la-question-circle text-info" data-title="tooltip"
                                        data-placement="top"
                                        title="{{ $question['note'] }}">
                                    </i>
                                @endif
                            </label>
                        <div class="col-md-9">
                                <p class="font-weight-bold">{{ $question['question'] }}</p>
                                @php
                                    $sorted_user_eligibility_answers = collect($question['answer'])->sortBy('sort_order');
                                @endphp
                                @foreach ($sorted_user_eligibility_answers as $a_id => $answer)
                                <div class="custom-control custom-radio text-justify">
                                    <input @if($is_user && ( $passed_user_eligibility || $user->can('approved-account')))
                                    disabled @endif id="ans_{{ $a_id }}" value="{{ $a_id }}" type="radio"
                                    class="custom-control-input"
                                    wire:model.blur="user_eligibility_answers.{{ $q_id }}" />
                                    <label class="custom-control-label" for="ans_{{ $a_id }}"> 
                                        @if(is_scalar($answer))
                                            {{ $answer }}
                                        @else
                                            {{ $answer['question_answer'] ?? '-' }}
                                        @endif

                                        @if (isset($answer['correct']) && (auth()->user()->isAdmin() || is_local_env()))
                                            @if($answer['correct'])
                                                <span class="badge badge-pill badge-success ml-1 ml-1 xx-small">{{ __('content.correct') }}</span>
                                            @else
                                                <span class="badge badge-pill badge-danger ml-1 ml-1 xx-small">{{ __('content.incorrect') }}</span>
                                            @endif
                                        @endif
                                    </label>
                                </div>
                                @endforeach
                                @if ($errors->has('user_eligibility_answers.' . $q_id))
                                <span class="help-block">
                                    <strong>{{ $errors->first('user_eligibility_answers.' . $q_id) }}</strong>
                                </span>
                                @endif
                        </div>
                    </div>
                @endforeach
            @else
                <div class="form-group row">
                    <div class="col-md-9 offset-md-3">
                        <div class="alert alert-danger alert-icon-left mb-0" role="alert">
                            <span class="alert-icon"><i class="la la-exclamation-circle text-danger"></i></span>
                            <p class="mb-0">
                                {!! __('content.client_eligibility_failed_message', [
                                    'url' => asset('storage/account-forms/' . $cfd_trading_knowledge)
                                ]) !!}
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif
</form>
