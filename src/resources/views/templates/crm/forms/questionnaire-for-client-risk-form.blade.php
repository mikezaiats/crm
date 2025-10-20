<form wire:submit.prevent="" class="form-horizontal" enctype="multipart/form-data">
    <div id='client_eligibility'>
        <div class="form-group row">
            @if($multiSteps)
            <div class="col-3 label-control">
                <img class="img-fluid white-filter" src="{{ asset_local('templates/crm/default/imgs/client_eligibility.png') }}" alt="{{ __('content.client_eligibility') }}">
            </div>
            @endif

            <div class="col-9 @if(!$multiSteps)offset-md-3 @endif align-self-center">
                <label class="h5 font-weight-bold mb-0 text-uppercase">
                    {{ __('content.questionnaire_for_client_risk') }}
                </label>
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
        @if ($passed_user_eligibility || !$is_user || $today_triles)
        @if (!$pass && $is_user)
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
            $sorted_eligibility_risk = $user_eligibility_risk;
            uasort($sorted_eligibility_risk, function($a, $b) {
                return ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0);
            });
        @endphp

        @foreach ($sorted_eligibility_risk as $q_id => $question)
        <div class="form-group row {{ $errors->has('user_eligibility_answers_risk.' . $q_id) ? ' has-error' : '' }}">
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
                @foreach ($question['answer'] as $a_id => $answer)
                <div class="custom-control custom-radio text-justify">
                    <input @if( $is_user && ( $passed_user_eligibility_risk || $user->can('approved-account')))
                    disabled @endif id="ans_{{ $a_id }}" value="{{ $a_id }}" type="radio"
                    class="custom-control-input"
                    wire:model.lazy="user_eligibility_answers_risk.{{ $q_id }}" />
                    <label class="custom-control-label" for="ans_{{ $a_id }}">{{ $answer['question_answer'] }}</label>

                </div>
                @if($answer['is_text'] && in_array($q_id, $shouldBeTextAnswersRisk))
                <input type="text" class="form-control mt-1 @error('user_eligibility_answers_risk.' . $q_id) is-invalid @enderror" wire:model.lazy="user_eligibility_text_answers_risk.{{ $q_id }}" placeholder="{{ __('content.enter_your_answer') }}" name="user_eligibility_text_answers_risk[{{ $q_id }}]">
                @endif
                @endforeach
                @if ($errors->has('user_eligibility_answers_risk.' . $q_id))
                <span class="help-block">
                    <strong>{{ $errors->first('user_eligibility_answers_risk.' . $q_id) }}</strong>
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
                        {!! __('content.client_eligibility_failed_message', ['url' =>
                        asset_local('/pdf/cfd-trading-knowledge.pdf')]) !!}
                    </p>
                </div>
            </div>
        </div>
        @endif
        @endif
    </div>
</form>