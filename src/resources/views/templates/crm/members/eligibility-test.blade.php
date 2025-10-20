@extends('templates.crm.client-layout')
@section('content')
    <x-page-card title="{{ __('content.client_eligibility_test') }}">

        <div class=" container my-5">
            <form method="POST" action="{{ route('submit-eligibility-test') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="application_id" value="{{ $application->id }}">

                <ul class="list-inline mb-2">
                    @foreach ($questions as $question)
                        <li class="d-block mb-2 @if ($errors->has("answers.$question->asic_question_id")) has-error @endif">
                            <span class="font-weight-bold"> {{ $loop->index + 1 }}. </span>
                            <span> {{ $question->asicQuestion->question }}</span>

                            @foreach ($question->asicQuestion->asicAnswer as $answer)
                                @php
                                    $user_answer = $question->asic_answer_id;
                                @endphp

                                <div class="row">
                                    <div class="col-md-10">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input id="answer_{{ $answer->id }}" class="custom-control-input"
                                                type="radio" name="answers[{{ $question->asic_question_id }}]"
                                                value="{{ $answer->id }}" @if (old("answers.$question->asic_question_id") == $answer->id) checked @endif
                                                @if ($user_answer && $user_answer == $answer->id) checked @endif
                                                @if ($hide) disabled @endif>
                                            <label class="custom-control-label" for="answer_{{ $answer->id }}">
                                                {{ $answer->question_answer }}</label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            @if ($errors->has("answers.$question->asic_question_id"))
                                <span class="help-block mt-0">
                                    <strong>{{ $errors->first("answers.$question->asic_question_id") }}</strong>
                                </span>
                            @endif
                        </li>
                    @endforeach
                </ul>

                @if (!$hide)
                    <div class="form-group row">
                        <div class="col-md-10">
                            <x-button outlined color="dark" type="submit" class="btn-loading">{{ __('content.submit') }}
                            </x-button>
                        </div>
                    </div>
                @endif
            </form>
        </div>

    </x-page-card>
@endsection
