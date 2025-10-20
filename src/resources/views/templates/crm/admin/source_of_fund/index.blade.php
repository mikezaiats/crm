@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search_filter') }}</h4>
                <div class="heading-elements">
                    <ul class="list-inline mb-0">
                        <li><i class="la la-plus"></i></li>
                    </ul>
                </div>
            </div>
        </a>
        <div class="card-content card-filters collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form action="{{ route('source-of-funds.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input class="form-control" type="text" name="name" value="{{ $request->name ?? '' }}"
                                placeholder="{{ __('content.name') }}">
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="affiliate_website" class="form-control selectpicker" data-live-search="true">
                                <option>{{ __('content.affiliate_website') }}</option>
                                @foreach ($affiliate_websites as $id => $name)
                                    <option value="{{ $id }}" @if (in_array($request->affiliate_website, $affiliate_website?? [])) selected @endif>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('source-of-funds.index') }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.questions') }}</h4>
            <div class="heading-elements">
                @can('export-source_of_fund')
                    <a class="btn btn-warning text-white @if (count($questions) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('source-of-funds.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
                @can('create-source_of_fund')
                    <a class="btn btn-success" href="{{ route('source-of-funds.create') }}"><i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.website') }}</th>
                                <th>{{ __('content.is_required') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($questions) > 0)
                                @php $counter = ($questions->currentpage()-1) * $questions->perpage() + 1; @endphp
                                @foreach ($questions as $question)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $question->name }}</td>
                                        <td>{{ $question->type }}</td>
                                        <td>{{ $question->affiliateWebsite->name ?? '-' }}</td>
                                        <td>
                                            <div class="status badge
                                            @if ($question->is_required)
                                            badge-outline-danger
                                                @else
                                                badge-outline-warning
                                            @endif">

                                            {{ $question->is_required ? 'required' : 'optional' }}</div>
                                        </td>
                                        <td>{{ $question->created_at ?? '-' }}</td>
                                        <td>{{ $question->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('source-of-funds.show', $question['id']) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-source_of_fund')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('source-of-funds.destroy', $question['id']) }}"
                                                            data-method="DELETE">
                                                            {{ __('content.delete') }}
                                                        </a>
                                                    @endcan
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $questions])
                </div>
            </div>
        </div>
    </div>

@endsection
