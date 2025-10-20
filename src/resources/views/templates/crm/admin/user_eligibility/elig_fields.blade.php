@php
$disabled = "";
if(isset($disable_fields) && $disable_fields){
    $disabled = "disabled='disabled'";
}
$values =  [];
foreach (["question_".$num=>"asic_question_id","ans_".$num=>"asic_answer_id"] as $select_name=>$field){
    if(old($select_name) || !isset($user_eligibility->$field))
        $values[$select_name] = old($select_name);
    else
        $values[$select_name] = $user_eligibility->$field;
}
@endphp

<div class="form-group row {{ $errors->has('question_'.$num) ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="question_{{$num}}">{{ __('content.question') }}{{$num}}</label>
    <div class="col-md-9">
      	<select id="question_{{$num}}" name="question_{{$num}}" class="elig-questions form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.question') }}" title="{{ __('content.question') }}" question_num="{{$num}}" {{$disabled}}>
      		<option value=''>{{ __('content.question') }}</option>
          @foreach($questions as $question)
            <option value="{{$question->id}}" @if($values['question_'.$num]== $question->id)  selected @endif>{{substr($question->question,0,90)}}...</option>
          @endforeach
      	</select>
        @if ($errors->has('question_'.$num))
          <span class="help-block">
            <strong>{{ $errors->first('question_'.$num) }}</strong>
          </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('ans_'.$num) ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="ans_{{$num}}">{{ __('content.answer') }} {{$num}}</label>
    <div class="col-md-9">
      <select id="ans_{{$num}}" name="ans_{{$num}}" class="form-control selectpicker" {{$disabled}} selected_value="{{$values['ans_'.$num]}}" data-live-search="true" data-live-search-placeholder="{{ __('content.answer') }}" title="{{ __('content.answer') }}">
    	</select>
      @if ($errors->has('ans_'.$num))
        <span class="help-block">
          <strong>{{ $errors->first('ans_'.$num) }}</strong>
        </span>
      @endif
    </div>
</div>
