@php
    $sorted_questions = $questions;
    uasort($sorted_questions, function($a, $b) {
        return ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0);
    });
@endphp

@foreach ($sorted_questions as $q_id => $question)
    <div class="form-group row {{ $errors->has($answers_model . '.' . $q_id) ? 'has-error' : '' }}">
        <label class="col-md-3 label-control" for="question_{{ $q_id }}">
            {{ __('content.question') }} {{ $loop->index + 1 }}
            @if (!empty($question['note']))
                <i class="la la-question-circle text-info" 
                   data-title="tooltip"
                   data-placement="top"
                   title="{{ $question['note'] }}"></i>
            @endif
        </label>

        <div class="col-md-9">
            <p class="font-weight-bold">{{ $question['question'] }}</p>

            @php
                $sorted_answers = collect($question['answer'])->sortBy('sort_order');
            @endphp

            @foreach ($sorted_answers as $a_id => $answer)
                @php
                    $is_answer_disabled = $is_disabled ?? false;
                    
                    // Check for conditional disabling (for TMD)
                    if (isset($disabled_questions[$q_id]) && $a_id != ($user_eligibility_answers_new[$q_id] ?? null)) {
                        $is_answer_disabled = true;
                    }
                @endphp

                <div class="custom-control custom-radio text-justify">
                    <input 
                        @if ($is_answer_disabled) disabled @endif
                        id="ans_{{ $a_id }}" 
                        value="{{ $a_id }}"
                        type="radio" 
                        class="custom-control-input"
                        wire:model.blur="{{ $answers_model }}.{{ $q_id }}" />
                    
                    <label class="custom-control-label" for="ans_{{ $a_id }}">
                        @if (is_scalar($answer))
                            {{ $answer }}
                        @else
                            {{ $answer['question_answer'] ?? '-' }}
                        @endif

                        @if (($show_correct_badge ?? false) && isset($answer['correct']) && (auth()->user()->isAdmin() || is_local_env()))
                            <span class="badge badge-pill badge-{{ $answer['correct'] ? 'success' : 'danger' }} ml-1 xx-small">
                                {{ $answer['correct'] ? __('content.correct') : __('content.incorrect') }}
                            </span>
                        @endif
                    </label>
                </div>

                @if ($text_answers_model && in_array($a_id, $text_answer_ids ?? []))
                    <input 
                        type="text"
                        class="form-control mt-1 @error($text_answers_model . '.' . $q_id) is-invalid @enderror"
                        wire:model.blur="{{ $text_answers_model }}.{{ $q_id }}"
                        placeholder="{{ __('content.enter_your_answer') }}"
                        name="{{ $text_answers_model }}[{{ $q_id }}]">
                @endif
            @endforeach

            @error($answers_model . '.' . $q_id)
                <span class="help-block">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
@endforeach