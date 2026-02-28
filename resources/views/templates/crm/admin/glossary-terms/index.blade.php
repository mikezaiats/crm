@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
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
                            <form class="form-horizontal" action="{{ route('glossary-terms.index') }}"
                                  method="GET"
                                  class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->term ?? '' }}" name="term"
                                               placeholder="{{ __('content.term') }}" class="form-control"/>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->definition ?? '' }}" name="definition"
                                               placeholder="{{ __('content.definition') }}" class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                           href="{{ route('glossary-terms.index') }}">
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
                        <h4 class="card-title">{{ __('content.glossary_terms') }}</h4>
                        <div class="heading-elements">
                            @can('create-glossary_term')
                                <a class="btn btn-success" href="{{ route('glossary-terms.create') }}"><i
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
                                        <th>{{ __('content.term') }}</th>
                                        <th>{{ __('content.definition') }}</th>
                                        <th>{{ __('content.created_at') }}</th>
                                        <th>{{ __('content.updated_at') }}</th>
                                        <th>{{ __('content.action') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if (count($glossaryTerms) > 0)
                                        @php $counter = ($glossaryTerms->currentpage()-1) * $glossaryTerms->perpage() + 1; @endphp
                                        @foreach ($glossaryTerms as $glossaryTerm)
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td>{{ $glossaryTerm->term }}</td>
                                                <td class="text-wrap">{{ $glossaryTerm->definition }}</td>
                                                <td>{{ $glossaryTerm->created_at ?? '-' }}</td>
                                                <td>{{ $glossaryTerm->updated_at ?? '-' }}</td>
                                                <td>
                                                    <div class="dropdown">
                                                        <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                           aria-haspopup="true" aria-expanded="true">
                                                            <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                        </a>
                                                        <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                   href="{{ route('glossary-terms.show', $glossaryTerm->id) }}">{{ __('content.show') }}
                                                                </a>
                                                                @can('delete-glossary_term')
                                                                <a class="dropdown-item confirmation_dialog"
                                                                   data-url="{{ route('glossary-terms.destroy', $glossaryTerm->id) }}"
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
                                            <td colspan="5">{{ __('content.no_data_available') }}</td>
                                        </tr>
                                    @endif
                                    </tbody>
                                </table>
                                @include('templates.pub.paginator', ['model' => $glossaryTerms])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
