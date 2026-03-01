@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.cellxpert_default_rules') }}</h4>
            <div class="heading-elements">
                @can('create-app_relation')
                    <a class="btn btn-success" href="{{ route('cellxpert-default-rules.create') }}">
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
                                <th>{{ __('content.account_type') }}</th>
                                <th>{{ __('content.countries') }}</th>
                                <th>{{ __('content.cellxpert_affiliate_id') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($cellxpertDefaultRules) > 0)
                                @php $counter = ($cellxpertDefaultRules->currentpage()-1) * $cellxpertDefaultRules->perpage() + 1; @endphp
                                @foreach ($cellxpertDefaultRules as $rule)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            @if (array_key_exists($rule->app_type_id, $app_types))
                                                {{ $app_types[$rule->app_type_id] }}
                                                {!! !$loop->last ? '<br/>' : '' !!}
                                            @endif
                                        </td>
                                        <td>
                                            @forelse ((array) $rule->country_ids as $country_id)
                                                @if (array_key_exists($country_id, $countries))
                                                    {{ $countries[$country_id] }}
                                                    {!! ($loop->first ? '' : $loop->index % 20 == 0) ? '<br/>' : ', ' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>

                                        <td>{{ $rule->affiliate_id }}</td>
                                        <td>{{ $rule->created_at ?? '-' }}</td>
                                        <td>{{ $rule->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('cellxpert-default-rules.edit', $rule->id) }}">
                                                        {{ __('content.edit') }}
                                                    </a>

                                                    @can('delete-cellxpert-default-rules')
                                                        <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('cellxpert-default-rules.destroy', $rule->id) }}"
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
                                    <td colspan="9">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $cellxpertDefaultRules])
                </div>
            </div>
        </div>
    </div>

@endsection
