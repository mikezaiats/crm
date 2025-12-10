
<form id='client_eligibility' wire:submit.prevent="" class="setup-content form-horizontal" >
    <div class="form-body">
        <div class="form-group row">
            @if($multiSteps)
                <div class="col-3 label-control">
                    <img class="img-fluid white-filter icon3" src="{{ asset_local('templates/crm/default/imgs/client_eligibility.png') }}" alt="{{ __('content.client_eligibility') }}">
                </div>
            @endif
            <div class="col-9 @if(!$multiSteps)offset-md-3 @endif align-self-center">
                <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.client_eligibility') }}</label>
            </div>
        </div>

        @foreach ($political_questions as $question)
            @if($loop->first || $show_next_question)
                <div class="form-group row {{ $errors->has('user_eligibility_answers.' . $question->id) ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="{{ "question[$question->id]" }}">{{ __('content.question') }}{{ $loop->index + 1 }}</label>
                    <div class="col-md-9">
                        <p class="font-weight-bold">{{ $question->name }}</p>

                        <div class="custom-control custom-radio custom-control-inline">
                            <input id="yes_{{$question->id}}" class="custom-control-input" type="radio" name="user_eligibility_answers.{{ $question->id }}"
                                value="1"  wire:model.blur="user_eligibility_answers.{{ $question->id }}" />
                            <label class="custom-control-label" for="yes_{{$question->id}}">{{ __('content.yes') }}</label>
                        </div>

                        <div class="custom-control custom-radio custom-control-inline">
                            <input id="no_{{$question->id}}" class="custom-control-input" type="radio" name="user_eligibility_answers.{{ $question->id }}"
                                value="0"  wire:model.blur="user_eligibility_answers.{{ $question->id }}" />
                            <label class="custom-control-label" for="no_{{$question->id}}">{{ __('content.no') }}</label>

                        </div>

                        @if ($errors->has('user_eligibility_answers.' . $question->id))
                            <span class="help-block">
                                <strong>{{ $errors->first('user_eligibility_answers.' . $question->id) }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        @endforeach

        @if($show_open_account_message)
            <div class="form-group row mb-0">
                <div class="offset-md-3 col-md-9">
                    <div class="alert alert-info mb-0" role="alert">
                        <p class="mb-0">{!! __('content.open_demo_account', ['URL' =>  route('demo-account') ]) !!}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</form>
