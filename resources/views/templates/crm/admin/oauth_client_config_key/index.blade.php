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
                            <form class="form-horizontal" action="{{ route('oauth-client-config-keys.index') }}"
                                  method="GET"
                                  class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                               placeholder="{{ __('content.name') }}" class="form-control"/>
                                    </div>

                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('slug') ?? '' }}" name="slug"
                                               placeholder="{{ __('content.slug') }}" class="form-control"/>
                                    </div>

                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <select name="type" class="form-control selectpicker"
                                                data-live-search="true"
                                                data-live-search-placeholder="{{ __('content.input_type') }}"
                                                title="{{ __('content.input_type') }}">
                                            <option value="">{{ __('content.input_type') }}</option>
                                            @foreach ($input_types as $value => $name)
                                                <option value="{{ $value }}"
                                                        @if ($value == $request->get('type')) selected @endif>{{ ucwords($name) }}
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
                                           href="{{ route('oauth-client-config-keys.index') }}">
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
                        <h4 class="card-title">{{ __('content.oauth_client_config_keys') }}</h4>
                        <div class="heading-elements">
                            @can('create-oauth_client_config_key')
                                <a class="btn btn-success" href="{{ route('oauth-client-config-keys.create') }}">
                                    <i class="la la-plus"></i>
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
                                        <th>{{ __('content.slug') }}</th>
                                        <th>{{ __('content.type') }}</th>
                                        <th>{{ __('content.group') }}</th>
                                        <th>{{ __('content.created_at') }}</th>
                                        <th>{{ __('content.action') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if (count($keys) > 0)
                                        @php $counter = ($keys->currentpage()-1) * $keys->perpage() + 1; @endphp
                                        @foreach ($keys as $key)
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td>{{ $key->name }}</td>
                                                <td>{{ $key->slug }}</td>
                                                <td>{{ ucwords($key->type) }}</td>
                                                <td>{{ $key->group }}</td>
                                                <td>{{ $key->created_at ?? '-' }}</td>
                                                <td>
                                                    <div class="dropdown">
                                                        <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                           aria-haspopup="true" aria-expanded="true">
                                                            <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                        </a>

                                                        <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                   href="{{ route('oauth-client-config-keys.show', $key->id) }}">{{ __('content.show') }}
                                                                  </a>
                                                             @can('delete-oauth_client_config_key')
                                                                <a class="dropdown-item confirmation_dialog"
                                                                   data-url="{{ route('oauth-client-config-keys.destroy', $key->id) }}"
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
                                            <td colspan="5">{{ __('content.no_data_available') }}</td>
                                        </tr>
                                    @endif
                                    </tbody>
                                </table>
                                @include('templates.pub.paginator', ['model' => $keys])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
