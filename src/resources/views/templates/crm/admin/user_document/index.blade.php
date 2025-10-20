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
                <form class="form-horizontal" action="{{ route('user-documents.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->name ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="type" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.type') }}"
                                title="{{ __('content.type') }}">
                                <option value=''>{{ __('content.type') }}</option>
                                @foreach ($types as $key => $val)
                                    <option @if ($request->type === $key) selected @endif
                                        value="{{ $key }}">{{ $val }}</option>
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
                                href="{{ route('user-documents.index') }}">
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
            <h4 class="card-title">{{ __('content.user_documents') }}</h4>
            <div class="heading-elements">
                @can('create-user_document')
                    <a class="btn btn-success" href="{{ route('user-documents.create') }}"><i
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
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.document_type') }}</th>
                                <th>{{ __('content.issue_date') }}</th>
                                <th>{{ __('content.expiry_date') }}</th>
                                <th>{{ __('content.document_number') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($user_documents) > 0)
                                @php $counter = ($user_documents->currentpage()-1) * $user_documents->perpage() + 1; @endphp
                                @foreach ($user_documents as $user_document)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $user_document->user->application->appIdentifierId() ?? '-' }}</td>
                                        <td>{{ $user_document->user->getUserHolderName() }}</td>
                                        <td>{{ ucfirst(str_replace('_', ' ', $user_document->type)) }}</td>
                                        <td>{{ $user_document->issue_date ?? '-' }}</td>
                                        <td>{{ $user_document->expiry_date ?? '-' }}</td>
                                        <td>{{ $user_document->document_number ?? '-' }}</td>
                                        <td>{{ $user_document->created_at ?? '-' }}</td>
                                        <td>{{ $user_document->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('user-documents.show', $user_document->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-user_document')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('user-documents.destroy', $user_document->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $user_documents])
                </div>
            </div>
        </div>
    </div>

@endsection
