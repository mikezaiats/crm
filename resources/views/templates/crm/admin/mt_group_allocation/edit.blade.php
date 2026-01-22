@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_mt_group_allocation') }} @else {{__('content.edit_mt_group_allocation') }}  @endisset</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form id="mt-group-allocations-form"  class="form-horizontal" action="{{ route('mt-group-allocations.update', $mtGroupAllocation->id) }}" method="POST">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}

                                <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="name">{{__('content.group_name')}}</label>
                                    <div class="col-md-9">
                                        <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')) ?: $mtGroupAllocation->name }}" class="form-control">
                                        @if ($errors->has('name'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>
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
