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
                <form class="form-horizontal" action="{{ route('user-eligibilities.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('question') ?? '' }}" name="question"
                                placeholder="{{ __('content.question') }} / {{ __('content.answer') }}"
                                class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('user-eligibilities.index') }}">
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
            <h4 class="card-title">{{ __('content.user_eligibilities') }}</h4>
            <div class="heading-elements">
                @can('export-user_eligibility')
                    <a class="btn btn-warning text-white @if (count($user_eligibilities) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('user-eligibilities.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('create-user_eligibility')
                    <a class="btn btn-success" href="{{ route('user-eligibilities.create') }}">
                        <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.application') }}</th>
                                <th>{{ __('content.question') }}</th>
                                <th>{{ __('content.answer') }}</th>
                                <th>{{ __('content.result') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($user_eligibilities) > 0)
                                @php $counter = ($user_eligibilities->currentpage()-1) * $user_eligibilities->perpage() + 1; @endphp
                                @foreach ($user_eligibilities as $user_eligibility)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            {{ $user_eligibility->application->mainUser->full_name ?? '-' }}
                                        </td>
                                        <td>
                                            @if ($user_eligibility->asicQuestion)
                                                {{ substr($user_eligibility->asicQuestion->question, 0, 50) }} ..
                                            @endif
                                        </td>
                                        <td>{{ $user_eligibility->asicAnswer ? $user_eligibility->asicAnswer->question_answer : '-' }}
                                        </td>
                                        <td>
                                            @if ($user_eligibility->asicAnswer)
                                                @if ($user_eligibility->asicAnswer->correct)
                                                    <div class="status badge badge-outline-success">
                                                        {{ __('content.correct') }}</div>
                                                @else
                                                    <div class="status badge badge-outline-danger">
                                                        {{ __('content.wrong') }}</div>
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $user_eligibility->created_at ?? '-' }} </td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('user-eligibilities.show', $user_eligibility->application_id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-user_eligibility')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('user-eligibilities.destroy', $user_eligibility->application_id) }}"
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
                                    <td colspan="7">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $user_eligibilities])
                </div>
            </div>
        </div>
    </div>

@endsection
