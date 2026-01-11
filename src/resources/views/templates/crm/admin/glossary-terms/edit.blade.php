@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly)
                                {{__('content.show_glossary_term')}}
                            @else
                                {{__('content.edit_glossary_term')}}
                            @endisset</h4>
                        <div class="heading-elements">
                            <x-language-translatable-switcher :model="$glossaryTerm"/>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form form-horizontal"
                                  action="{{ route('glossary-terms.update', $glossaryTerm->id) }}" method="POST">
                                <div class="form-body">
                                    {{ csrf_field() }}
                                    {{ method_field('PUT') }}
                                    <input name="locale" type="hidden" value="{{ $glossaryTerm->locale }}">

                                    @if(in_array('term', $translatable_fields) || $glossaryTerm->locale == 'en')
                                        <div class="form-group row {{ $errors->has('term') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control"
                                                   for="term">{{__('content.term')}}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }}
                                                       type="text"
                                                       id="term"
                                                       name="term"
                                                       value="{{ (old('term')) ?: $glossaryTerm->term }}"
                                                       class="form-control">
                                                @if ($errors->has('term'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('term') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('definition', $translatable_fields) || $glossaryTerm->locale == 'en')
                                        <div class="form-group row {{ $errors->has('definition') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control"
                                                   for="definition">{{__('content.definition')}}</label>
                                            <div class="col-md-9">
                                                <textarea {{ $readonly ? 'readonly' : '' }}
                                                          rows="4"
                                                          id="definition"
                                                          name="definition"
                                                          class="form-control">{{ old('definition' , $glossaryTerm->definition) }}</textarea>
                                                @if ($errors->has('definition'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('definition') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                @if (!$readonly)
                                    <div class="form-actions">
                                        <div class="row">
                                            <div class="offset-md-3 col-md-9">
                                                <button type="submit"
                                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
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

@endsection
