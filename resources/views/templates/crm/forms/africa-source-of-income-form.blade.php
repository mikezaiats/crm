<form id='source_of_income' wire:submit.prevent class="setup-content form-horizontal" >
    <div class="form-body">
        <div class="form-group row">
            @if($multiSteps)
                <div class="col-3 label-control">
                    <img class="img-fluid white-filter icon3" src="{{ asset_local('templates/crm/default/imgs/financial_information.png') }}" alt="{{ __('content.source_of_income') }}">
                </div>
            @endif
            <div class="col-9 @if(!$multiSteps)offset-md-3 @endif align-self-center">
                <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.source_of_income') }}</label>
            </div>
        </div>

        @foreach ($source_of_fund_questions ?? [] as $question)
            <div class="form-group row">
                <label class="col-md-9 offset-md-3 font-weight-bold" for="source_of_fund_answers.source_of_fund_answer_id-{{ $question['id'] }}">
                    {{ $question['name'] }}
                </label>
                @if (in_array($question['type'], ['text', 'number']))
                    <div class="col-md-9 offset-md-3">
                        <input  type="text" class="form-control @error("source_of_fund_answers.answer_text-$question[id]") is-invalid @enderror"
                                wire:model.blur="source_of_fund_answers.answer_text-{{ $question['id'] }}" placeholder="{{ $question['name'] }}">
                        @error("source_of_fund_answers.answer_text-$question[id]")
                        <div class="help-block">{{ $message }}</div>
                        @enderror
                    </div>
                @elseif(in_array($question['type'] , ['radio' , 'checkbox']))
                    <div class="col-md-9 offset-md-3 col-12">
                        @foreach ($question['answers'] as $answer)
                        @php
                            $type = $question['type'];
                            $class = $type == 'checkbox' ? 'col-4 custom-control-inline' : 'custom-control';
                        @endphp
                            <div class="custom-control {{$class}} custom-{{ $question['type'] }} ">
                                <input id="source_of_fund_{{ $answer['id'] }}"
                                       class="custom-control-input @error("source_of_fund_answers.source_of_fund_answer_id-$question[id]") is-invalid @enderror"
                                       type="{{ $question['type'] }}" 
                                       @if ($question['type'] == 'radio') wire:model.live="source_of_fund_answers.source_of_fund_answer_id-{{ $question['id'] }}" 
                                       @else wire:model.blur="source_of_fund_multi_answers.{{ $question['id'] }}" 
                                       @endif 
                                       value="{{ $answer['id'] }}" />
                                <label class="custom-control-label" for="source_of_fund_{{ $answer['id'] }}">
                                    {{ $answer['name'] }}
                                </label>
                            </div>
                        @endforeach
                        @error($question['type'] == 'radio' ?
                            "source_of_fund_answers.source_of_fund_answer_id-$question[id]" :
                            'source_of_fund_multi_answers.' . $question['id']) <div class="help-block">
                            {{ __('content.source_of_fund_error') }}</div>
                        @enderror
                    </div>
                @else
                    <div class="col-md-9 offset-md-3 col-12 @error("source_of_fund_answers.source_of_fund_answer_id-$question[id]") is-invalid @enderror">
                        <select  class="form-control selectpicker"
                                 wire:model.blur="source_of_fund_answers.source_of_fund_answer_id-{{ $question['id'] }}"

                                 data-live-search="true" data-live-search-placeholder="{{ $question['name'] }}"
                                 title="{{ $question['name'] }}">
                            <option  value="">{{ __('content.select') }} </option>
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
