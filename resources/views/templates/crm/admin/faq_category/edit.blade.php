@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_faq_categories') }} @else {{__('content.update_faq_categories') }}  @endisset</h4>
                        <div class="heading-elements">
                            <x-language-translatable-switcher :model="$faq_category"/>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('faq-categories.update', $faq_category->id) }}" method="POST" enctype="multipart/form-data">
                                <div class="form-body">
                                    {{ csrf_field() }}
                                    {{ method_field('PUT') }}
                                    <input name="locale" type="hidden" value="{{ $faq_category->locale }}">

                                    @if(in_array('name', $translatable_fields) || $faq_category->locale == 'en')
                                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')??$faq_category->name)}}" class=" form-control">
                                                @if ($errors->has('name'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('name') }}</strong>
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

@endsection
