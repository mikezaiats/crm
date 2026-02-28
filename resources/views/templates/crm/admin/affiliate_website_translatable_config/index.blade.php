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
                <form class="form-horizontal"
                    action="{{ route('affiliate-website-translatable-configs.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="website" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.affiliate_website') }}"
                                title="{{ __('content.affiliate_website') }}">
                                <option value="">{{ __('content.affiliate_website') }}</option>
                                @foreach ($websites as $id => $name)
                                    <option value="{{ $id }}"
                                        @if ($id == $request->get('website')) selected @endif>{{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="type" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.input_type') }}"
                                title="{{ __('content.input_type') }}">
                                <option value="">{{ __('content.input_type') }}</option>
                                @foreach ($input_types as $type)
                                    <option value="{{ $type }}"
                                        @if ($type == $request->get('type')) selected @endif>{{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('key') ?? '' }}" name="key"
                                placeholder="{{ __('content.key') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('value') ?? '' }}" name="value"
                                placeholder="{{ __('content.value') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('affiliate-website-translatable-configs.index') }}">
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
            <h4 class="card-title">{{ __('content.websites_translatable_config') }}</h4>
            <div class="heading-elements">
                @can('create-affiliate_website_config')
                    <a class="btn btn-success"
                        href="{{ route('affiliate-website-translatable-configs.create') }}"><i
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
                                <th>{{ __('content.website_name') }}</th>
                                <th>{{ __('content.key') }}</th>
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($affiliateWebsiteConfig) > 0)
                                @php $counter = ($affiliateWebsiteConfig->currentpage()-1) * $affiliateWebsiteConfig->perpage() + 1; @endphp
                                @foreach ($affiliateWebsiteConfig as $config)
                                    <tr>
                                        <td>{{ $counter++ }} </td>
                                        <td>{{ $config->affiliateWebsite?->name ?? '-' }} </td>
                                        <td>{{ $config->key }}</td>
                                        <td>{{ $config->type ?? '-' }}</td>
                                        <td>{{ $config->created_at ?? '-' }}</td>
                                        <td>{{ $config->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('affiliate-website-translatable-configs.show', $config->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-affiliate_website_translatable_config')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('affiliate-website-translatable-configs.destroy', $config->id) }}"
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
                                    <td colspan="7">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $affiliateWebsiteConfig])
                </div>
            </div>
        </div>
    </div>

@endsection
