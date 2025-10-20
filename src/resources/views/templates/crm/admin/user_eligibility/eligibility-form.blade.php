<section>
    <div class="row" id="client-eligibility">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{__('content.user_eligibilities')}}</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('user-eligibilities.update', $id) }}" method="POST">
                            {{ method_field('PUT') }}
                            {{ csrf_field() }}
                            <input type = "hidden" name="referral" value="{{ ($referral ?? '') }}" />
                            <div class="form-body">
                                @for ($q = 0; $q < count($user_eligibility); $q++)
                                    <div class="form-group row {{ $errors->has('question.'.$user_eligibility[$q]->asic_question_id) ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="{{ 'question['.$user_eligibility[$q]->asic_question_id .']'}}">{{ __('content.question') }} {{ $q+1 }}</label>
                                        <div class="col-md-9">
                                        <?php $translated_question = App\Models\AsicQuestion::getTranslatedContent($user_eligibility[$q]->asicQuestion()->get(), session('locale'))?>
                                        <p class="font-weight-bold">{{ $translated_question[0]->question }}</p>
                                        <?php $translated_answer = App\Models\AsicAnswer::getTranslatedContent($user_eligibility[$q]->asicQuestion->asicAnswer()->get(), session('locale'))?>
                                        @for ($a = 0; $a < count($user_eligibility[$q]->asicQuestion->asicAnswer); $a++)
                                                <div class="custom-control custom-radio text-justify">
                                                    <input id="ans_{{$q}}_{{$a}}" class="custom-control-input" {{ $readonly ?? '' }}
                                                    @if (old('question.'.$user_eligibility[$q]->asic_question_id)) checked @elseif ($user_eligibility[$q]->asic_answer_id == $translated_answer[$a]->id) checked @endif

                                                    @if (old('question.'.$user_eligibility[$q]->asic_question_id)) checked @elseif ($user_eligibility[$q]->asic_answer_id == $translated_answer[$a]->id) checked @endif  type="radio" name="question[{{ $user_eligibility[$q]->asic_question_id }}]" value="{{ $translated_answer[$a]->id }}"/>
                                                    <label class="custom-control-label" for="ans_{{$q}}_{{$a}}">
                                                    {{ $translated_answer[$a]->question_answer }} <?php if(config('app.env')  == 'local'):?>{{ $translated_answer[$a]->correct }} <?php endif;?>
                                                    </label>
                                                </div>
                                            @endfor
                                        </div>
                                    </div>
                                @endfor
                            </div>
                            @if((auth()->user()?->role->name != 'user' && auth()->user()?->can('edit-user_eligibility')) && !$readonly)
                                <div class="form-actions">
                                    <div class="row">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
