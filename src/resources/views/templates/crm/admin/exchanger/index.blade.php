@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.exchangers') }}</h4>
            <div class="heading-elements">
                @can('create-exchanger')
                    <a class="btn btn-success" href="{{ route('exchanger.create') }}"><i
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
                                <th>{{ __('content.alias') }}</th>
                                <th>{{ __('content.agent') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($exchangers) > 0)
                                @php $counter = ($exchangers->currentpage()-1) * $exchangers->perpage() + 1; @endphp
                                @foreach ($exchangers as $exchanger)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $exchanger->alias ?? '-' }}</td>
                                        <td>{{ $exchanger->application?->mainUser?->getUserHolderName() ?? '-' }}</td>
                                        <td>{{ $exchanger->created_at ?? '-' }}</td>
                                        <td>{{ $exchanger->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('exchanger.show', $exchanger->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-exchanger')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('exchanger.destroy', $exchanger->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $exchangers])
                </div>
            </div>
        </div>
    </div>

@endsection
