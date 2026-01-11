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
                <form class="form-horizontal" action="{{ route('faqs.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->question ?? '' }}" name="question"
                                placeholder="{{ __('content.question') }}" class="form-control" />
                        </div>

                        @if (count($affiliate_websites) > 0)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="entity[]" id="entity" class="form-control selectpicker"
                                    title="{{ __('content.entity') }}"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.entity') }}"
                                    data-actions-box="true"
                                    data-max-options="15"
                                    multiple>
                                    @foreach ($affiliate_websites as $entity_id => $entity_name)
                                        <option value="{{ $entity_id }}"
                                            @if ($request->get('entity') && in_array($entity_id, $request->get('entity'))) selected @endif>{{ $entity_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if (count($faq_categories) > 0)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="category" id="category" class="form-control selectpicker"
                                    title="{{ __('content.category') }}"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.category') }}">
                                    <option value="">{{ __('content.category') }}</option>
                                    @foreach ($faq_categories as $id => $name)
                                        <option value="{{ $id }}"
                                            @if ($request->get('category') == $id) selected @endif>{{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('faqs.index') }}">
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
            <h4 class="card-title">{{ __('content.faqs') }}</h4>
            <div class="heading-elements">
                @can('view-faq')
                    <a class="btn btn-dark" href="{{ route('faq-categories.index') }}">
                        <i class="las la-stream"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.faq_categories') }}</span>
                    </a>
                @endcan

                @can('export-faq')
                    <a class="btn btn-warning text-white @if (count($faqs) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('faqs.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('create-faq')
                    <a class="btn btn-success" href="{{ route('faqs.create') }}">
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
                                <th>{{ __('content.question') }}</th>
                                <th>{{ __('content.category') }}</th>
                                <th>{{ __('content.websites') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($faqs) > 0)
                                @php $counter = ($faqs->currentpage()-1) * $faqs->perpage() + 1; @endphp
                                @foreach ($faqs as $faq)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $faq->question }}</td>
                                        <td>{{ $faq->faqCategory->name ?? '-' }}</td>
                                        <td>
                                            @if ($affiliate_websites && count($faq->websites ?? []) > 0)
                                                @php $aff_websites = []; @endphp
                                                @foreach ($affiliate_websites as $site_id => $name)
                                                    @if (in_array($site_id, $faq->websites))
                                                        @php $aff_websites[] .= $name @endphp
                                                    @endif
                                                @endforeach
                                                {!! implode(',<br/>', $aff_websites) !!}
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>{{ $faq->created_at ?? '-' }}</td>
                                        <td>{{ $faq->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('faqs.show', $faq->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-faq')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('faqs.destroy', $faq->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $faqs])
                </div>
            </div>
        </div>
    </div>

@endsection
