@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.category_list') }} @else {{__('content.edit_category') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('instrument-categories.update', $instrumentCategory->id) }}" method="POST">
                    <div class="form-body">

                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <div class="form-group row">
                            <label class="col-md-3 label-control">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input name="name" type="text"  class="form-control" value="{{ $instrumentCategory->name }} "/>
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
