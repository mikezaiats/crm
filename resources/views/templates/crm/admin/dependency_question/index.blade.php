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
                <form class="form-horizontal" action="{{ route('question-dependencies.index') }}" method="GET">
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
                                href="{{ route('question-dependencies.index') }}">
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
            <h4 class="card-title">{{ __('content.dependency_question') }}</h4>
            <div class="heading-elements">
                @can('create-question_dependencies')
                    <a class="btn btn-success" href="{{ route('question-dependencies.create') }}"><i
                            class="la la-plus"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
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
                                <th>{{ __('content.answer') }}</th>
                                <th>{{ __('content.dependency_question') }}</th>
                                <th>{{ __('content.dependency_answer') }}</th>
                                <th>{{ __('content.dependency_question_second') }}</th>
                                <th>{{ __('content.dependency_answer_second') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($questions) > 0)
                                @php $counter = ($questions->currentpage()-1) * $questions->perpage() + 1; @endphp
                                @foreach ($questions as $dependency)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $dependency->question?->question ?? '-' }}</td>
                                        <td>{{ $dependency->answer?->question_answer ?? '-'  }}</td>
                                        <td>{{ $dependency->dependentQuestion?->question ?? '-'  }}</td>
                                        <td>{{ $dependency->dependentAnswer?->question_answer ?? '-'  }}</td>
                                        <td>{{ $dependency->dependentQuestionSecond?->question ?? '-'  }}</td>
                                        <td>{{ $dependency->dependentAnswerSecond?->question_answer ?? '-'  }}</td>
                                        <td>{{ $dependency->created_at ?? '-' }}</td>
                                        <td>{{ $dependency->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('question-dependencies.show', $dependency->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                    @can('delete-question_dependencies')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('question-dependencies.destroy', $dependency->id) }}"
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
                                    <td colspan="10">{{ __('content.no_data_available') }}</td>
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
