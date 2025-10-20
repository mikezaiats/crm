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
                <form class="form-horizontal" action="{{ route('asic-questions.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('question') ?? '' }}" name="question"
                                placeholder="{{ __('content.question') }}" class="form-control" value="{{ $request->get('question') ?? '' }}" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="type" class="form-control selectpicker" data-live-search="true">
                                <option value="">{{ __('content.type') }}</option>
                                @foreach ($types as $key => $type)
                                    <option value="{{ $key }}"
                                        @if ($request->get('type'))
                                            {{ $request->get('type') == $key ? 'selected' : '' }}
                                        @endif
                                    >
                                        {{ $type }}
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
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('asic-questions.index') }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('sortAsicQuestions.sort') }}">
            @csrf
            <div class="card-header">
                <h4 class="card-title">{{ __('content.asic_questions_list') }}</h4>
                <div class="heading-elements">
                    @can('view-question_dependencies')
                        <a class="btn btn-dark" href="{{ route('question-dependencies.index') }}"><i
                            class="la la-plus"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.dependency_question') }}</span>
                        </a>
                    @endcan

                    @if(auth()->user()->can('edit-asic_question') && $request->has('type'))
                        <button class="btn btn-secondary btn-sm">{{ __('content.save_sort') }}</button>
                    @endif

                    @can('export-asic_question')
                        <a class="btn btn-warning text-white @if (count($asicQuestions) == '0') disabled @endif"
                            data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                            href="{{ route('asic-questions.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                            <i class="la la-download"></i>
                            <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                        </a>
                    @endcan

                    @can('create-asic_question')
                        <a class="btn btn-success" href="{{ route('asic-questions.create') }}"><i
                            class="la la-plus"></i> <span
                            class="d-lg-inline-block d-none">
                            {{ __('content.create') }}</span>
                        </a>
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
                                    <th>{{ __('content.question') }}</th>
                                    <th>{{ __('content.category') }}</th>
                                    <th>{{ __('content.order') }}</th>
                                    <th>{{ __('content.created_at') }}</th>
                                    <th>{{ __('content.updated_at') }}</th>
                                    <th>{{ __('content.action') }}</th>
                                </tr>
                            </thead>
                            <tbody id="sortable">
                                @if (count($asicQuestions) > 0)
                                    @php $counter = ($asicQuestions->currentpage()-1) * $asicQuestions->perpage() + 1; @endphp
                                    @foreach ($asicQuestions as $question)
                                        <tr>
                                            <input type="hidden" value="{{ $question->id }}" name="order[]" />
                                            <td>{{ $counter++ }}</td>
                                            <td>{{ Str::limit($question->question, 150) }}</td>
                                            <td>{{ $types[$question->type] }} </td>
                                            <td>{{ $question->sort_order ?? '-' }}</td>
                                            <td>{{ $question->created_at ?? '-' }}</td>
                                            <td>{{ $question->updated_at ?? '-' }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        <a class="dropdown-item"
                                                            href="{{ route('asic-questions.show', $question->id) }}">{{ __('content.show') }}
                                                        </a>

                                                        <a class="dropdown-item" href="{{ route('asic-answers.index', [
                                                            'question_id' => $question->id
                                                        ]) }}">{{ __('content.answers') }}
                                                        </a>

                                                        @can('delete-asic_question')
                                                            <a class="dropdown-item confirmation_dialog"
                                                                data-url="{{ route('asic-questions.destroy', $question->id) }}"
                                                                data-method="DELETE" data-placement="top"
                                                                data-title="tooltip" title="">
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
                                        <td colspan="6">{{ __('content.no_data_available') }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        @include('templates.pub.paginator', ['model' => $asicQuestions])
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@if ($request->has('type'))
    @section('header')
        <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/sortable/jquery-ui.css') }}">
    @endsection

    @section('footer')
        <script src="{{ asset_local('templates/crm/default/sortable/jquery-ui.js') }}"></script>
        <script type="application/javascript">
            $(function() {
                $("#sortable").sortable({
                    cursor: "move",
                });
                $("#sortable").disableSelection();
            });
        </script>
    @endsection
@endif