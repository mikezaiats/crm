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
                <form class="form-horizontal" action="{{ route('email-tags.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="type" class="form-control" placeholder="{{ __('content.type') }}"
                                value="{{ $request->get('type') }}" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="key" class="form-control" placeholder="{{ __('content.key') }}"
                                value="{{ $request->get('key') }}" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="content" class="form-control" placeholder="{{ __('content.content') }}"
                                value="{{ $request->get('content') }}" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="affiliate_website" id="affiliate_website" class="form-control selectpicker"
                                title="{{ __('content.affiliate_website') }}"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.affiliate_website') }}">
                                <option value="">{{ __('content.affiliate_website') }}</option>
                                @foreach ($affiliate_websites as $e_key => $e_name)
                                    <option value="{{ $e_key }}" @if ($request->get('affiliate_website') == $e_key) selected @endif>
                                        {{ $e_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('email-tags.index') }}">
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
            <h4 class="card-title">{{ __('content.email_tags') }}</h4>
            <div class="heading-elements">

                @can('export-email_tags')
                    <a class="btn btn-warning text-white @if (count($email_tags) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('email-tags.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
                @can('create-email_tags')
                    <a class="btn btn-success" href="{{ route('email-tags.create') }}"><i class="la la-plus"></i> <span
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
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.key') }}</th>
                                <th>{{ __('content.website') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($email_tags->currentpage()-1) * $email_tags->perpage() + 1; @endphp
                            @forelse ($email_tags as $email)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $email->type }}</td>
                                    <td>{{ $email->key }}</td>
                                    <td>
                                        @forelse($email->websites_ids as  $id)
                                            {{ $affiliate_websites[$id] ?? null }} <br/>
                                        @empty
                                            -
                                        @endforelse
                                    </td>
                                    <td>{{ $email->created_at ?? '-' }}</td>
                                    <td>{{ $email->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('email-tags.show', $email->id) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                                @can('delete-email_tags')
                                                    <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('email-tags.destroy', $email->id) }}"
                                                        data-method="DELETE">
                                                        {{ __('content.delete') }}
                                                    </a>
                                                @endcan
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $email_tags])
                </div>
            </div>
        </div>
    </div>

@endsection
