
@if (isset($source_of_fund_questions) && count($source_of_fund_questions))
    <form wire:submit.prevent="" class="form-horizontal mb-5">
        <div class="form-body">
            <div class="form-group row">
                @if($multiSteps)
                    <div class="col-3 label-control">
                        <img class="img-fluid white-filter icon3" src="{{ asset_local('templates/crm/default/imgs/financial_information.png') }}" alt="{{ __('content.financial_information') }}">
                    </div>
                @endif
                <div class=" col-md-9 @if(!$multiSteps)offset-md-3 @endif align-self-center">
                    <label class="h5 font-weight-bold mb-0 text-uppercase">
                        {{ __('content.source_of_income') }}
                    </label>
                </div>
            </div>
        </div>

        <div class="form-body">
            @foreach ($source_of_fund_questions ?? [] as $question)
                <div class="form-group row">
                    <label class="col-md-9 offset-md-3 font-weight-bold" for="source_of_fund_answers.source_of_fund_answer_id-{{ $question['id'] }}">
                        {{ $question['name'] }}
                    </label>
                    @if (in_array($question['type'], ['text', 'number']))
                        <div class="col-md-9 offset-md-3 col-12">
                            <input  type="text" class="form-control @error("source_of_fund_answers.answer_text-$question[id]") is-invalid @enderror"
                                    wire:model.lazy="source_of_fund_answers.answer_text-{{ $question['id'] }}" placeholder="{{ $question['name'] }}">
                            @error("source_of_fund_answers.answer_text-$question[id]")
                            <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    @elseif($question['type'] == 'radio')
                        <div class="col-md-9 offset-md-3 col-12">
                            @foreach ($question['answers'] as $answer)
                                <div class="custom-control custom-radio">

                                    <input  id="source_of_fund_{{ $answer['id'] }}"
                                            class="custom-control-input "
                                            type="radio"
                                            wire:model.lazy="source_of_fund_answers.source_of_fund_answer_id-{{ $question['id'] }}"
                                            value="{{ $answer['id'] }}">
                                    <label class="custom-control-label @error("source_of_fund_answers.source_of_fund_answer_id-$question[id]") has-error @enderror"
                                        for="source_of_fund_{{ $answer['id'] }}">
                                        {{ $answer['name'] }}
                                    </label>
                                </div>
                            @endforeach
                            @error("source_of_fund_answers.source_of_fund_answer_id-$question[id]")
                                <div class="help-block"> {{ $message }} </div>
                            @enderror
                        </div>

                    @elseif($question['type'] == 'checkbox')
                        <div class="col-md-9 offset-md-3 col-12">
                            @foreach ($question['answers'] as $answer)
                                <div class="custom-control col-4 custom-checkbox custom-control-inline">
                                    <input  id="source_of_fund_{{ $answer['id'] }}"
                                            class="custom-control-input
                                            @error("source_of_fund_answers.source_of_fund_answer_id-$question[id]") is-invalid @enderror"
                                            type="checkbox"
                                            wire:model.lazy="source_of_fund_multi_answers.{{ $question['id'] }}.{{ $answer['id'] }}"
                                            value="{{ $answer['id'] }}">
                                    <label class="custom-control-label @error("source_of_fund_multi_answers.$question[id]") has-error @enderror"
                                        for="source_of_fund_{{ $answer['id'] }}">
                                        {{ $answer['name'] }}
                                    </label>
                                </div>
                            @endforeach
                            @error('source_of_fund_multi_answers.' . $question['id'])
                                <div class="help-block"> {{ $message }} </div>
                            @enderror
                        </div>

                    @elseif($question['type'] == 'dropdown')
                        <div class="col-md-9 offset-md-3 col-12 @error("source_of_fund_answers.source_of_fund_answer_id-$question[id]") is-invalid @enderror">
                            <select  class="form-control selectpicker"
                                    wire:model.lazy="source_of_fund_answers.source_of_fund_answer_id-{{ $question['id'] }}"

                                    data-live-search="true" data-live-search-placeholder="{{  __('content.search') }}"
                                    title="{{  __('content.select') }}">
                                <option  value=""> {{ __('content.select') }} </option>
                                @foreach ($question['answers'] as $answer)
                                    <option value="{{ $answer['id'] }}"> {{ $answer['name'] }} </option>
                                @endforeach
                            </select>
                            @error("source_of_fund_answers.source_of_fund_answer_id-$question[id]") <div class="help-block">{{ $message }}</div> @enderror
                        </div>
                    @endif
                </div>
            @endforeach

        </div>


    </form>
@endif
