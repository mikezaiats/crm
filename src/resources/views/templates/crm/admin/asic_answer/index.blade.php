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
                <form class="form-horizontal" action="{{ route('asic-answers.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('q') ?? '' }}" name="q"
                                placeholder="{{ __('content.search_question_answer') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('asic-answers.index') }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('sortAsicAnswers.sort') }}">
        @csrf
            <div class="card-header">
                <h4 class="card-title">{{ __('content.ASIC_answers_list') }}</h4>
                <div class="heading-elements">
                    @can('edit-asic_question')
                        <button class="btn btn-secondary btn-sm">{{ __('content.save_sort') }}</button>
                    @endcan
                    @can('export-asic_answer')
                        <a class="btn btn-warning text-white @if (count($asicAnswers) == '0') disabled @endif"
                            data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                            href="{{ route('asic-answers.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                            <i class="la la-download"></i>
                            <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                        </a>
                    @endcan
                    @can('create-asic_answer')
                        <a class="btn btn-success" href="{{ route('asic-answers.create') }}"><i class="la la-plus"></i>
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
                                    <th>{{ __('content.category') }}</th>
                                    <th>{{ __('content.question') }}</th>
                                    <th>{{ __('content.answer') }}</th>
                                    <th>{{ __('content.correct') }}</th>
                                    <th>{{ __('content.order') }}</th>
                                    <th>{{ __('content.created_at') }}</th>
                                    <th>{{ __('content.updated_at') }}</th>
                                    <th>{{ __('content.action') }}</th>
                                </tr>
                            </thead>
                            <tbody id="sortable">
                                @if (count($asicAnswers) > 0)
                                    @php $counter = ($asicAnswers->currentpage()-1) * $asicAnswers->perpage() + 1; @endphp
                                    @foreach ($asicAnswers as $answer)
                                        <tr>
                                            <input type="hidden" value="{{ $answer->id }}" name="order[]" />
                                            <td>{{ $counter++ }}</td>
                                            <td>{{ $types[$answer->asicQuestion->type] ?? '-' }}</td>
                                            <td>{{ Str::limit($answer->asicQuestion->question ?? '', 75) }}</td>
                                            <td>{{ Str::limit($answer->question_answer ?? '', 75) }}</td>
                                            <td>{{ $answer->correct ? 'Correct' : 'Wrong' }}</td>
                                            <td>{{ $answer->sort_order ?? '-' }}</td>
                                            <td>{{ $answer->created_at ?? '-'  }}</td>
                                            <td>{{ $answer->updated_at ?? '-'  }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        <a class="dropdown-item"
                                                            href="{{ route('asic-answers.show', $answer->id) }}">{{ __('content.show') }}
                                                        </a>
                                                        @can('delete-asic_answer')
                                                            <a class="dropdown-item confirmation_dialog"
                                                                data-url="{{ route('asic-answers.destroy', $answer->id) }}"
                                                                data-method="DELETE">
                                                                {{ __('content.delete') }}
                                                            </a>
                                                        @endcan
                                                        @can('view-question_dependencies')
                                                            <a class="dropdown-item"
                                                                href="{{ route('question-dependencies.index' , [
                                                                    'question_id' => $answer->asic_question_id
                                                                ]) }}">{{ __('content.dependency_question') }}
                                                            </a>
                                                        @endcan
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="9">{{ __('content.no_data_available') }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        @include('templates.pub.paginator', ['model' => $asicAnswers])
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection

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