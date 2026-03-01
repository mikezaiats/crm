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
                            <form class="form-horizontal" action="{{ route('mt-group-spec-swaps.index') }}" method="GET"
                                class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <select name="mt_group_spec" id="mt_group_spec" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.mt_group_specification') }}"
                                            title="{{ __('content.mt_group_specification') }}">
                                            <option value="">{{ __('content.mt_group_specification') }}</option>
                                            @foreach ($mtGroupSpecs as $spec_id => $spec_name)
                                                <option @if ($request->get('mt_group_spec') == $spec_id) selected @endif
                                                    value="{{ $spec_id }}">{{ $spec_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('symbol') ?? '' }}" name="symbol"
                                            placeholder="{{ __('content.symbol') }}" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                            href="{{ route('mt-group-spec-swaps.index') }}">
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
                        <h4 class="card-title">{{ __('content.mt_specs_swaps') }}</h4>
                        <div class="heading-elements">
                            @if (!$preview)
                                @can('create-swap')
                                    <a class="btn btn-success" href="{{ route('mt-group-spec-swaps.create') }}"><i
                                            class="la la-plus"></i> <span
                                            class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
                                @endcan
                            @endif
                        </div>
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            @if (!$preview)
                                                <th>#</th>
                                                <th>{{ __('content.mt_group_specification') }}</th>
                                            @endif

                                            <th>{{ __('content.symbol') }}</th>
                                            <th>{{ __('content.grace_period') }}</th>
                                            <th>{{ __('content.storage_fees') }}</th>

                                            @if (!$preview)
                                                <th>{{ __('content.created_at') }}</th>
                                                <th>{{ __('content.updated_at') }}</th>
                                                <th>{{ __('content.action') }}</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($preview)
                                            @foreach ($swapPreview as $swap)
                                                <tr>
                                                    <td>{{ $swap['symbol'] }}</td>
                                                    <td class="{{ $swap['grace_period'] == '0' ? 'text-danger' : '' }}">
                                                        {{ $swap['grace_period'] }}</td>
                                                    <td class="{{ $swap['storage_fee'] == '0' ? 'text-danger' : '' }}">
                                                        {{ $swap['storage_fee'] }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            @if (count($mtGroupSpecSwaps) > 0)
                                                @php $counter = ($mtGroupSpecSwaps->currentpage()-1) * $mtGroupSpecSwaps->perpage() + 1; @endphp
                                                @foreach ($mtGroupSpecSwaps as $swaps)
                                                    <tr>
                                                        <td>{{ $counter++ }}</td>
                                                        <td>{{ $swaps->offerAccountType->account_name ?? '-' }}</td>
                                                        <td>{{ $swaps->symbol }}</td>
                                                        <td>{{ $swaps->grace_period ?? '0' }}</td>
                                                        <td>{{ $swaps->storage_fee ?? '0' }}</td>
                                                        <td>{{ $swaps->created_at ?? '-' }}</td>
                                                        <td>{{ $swaps->updated_at ?? '-' }}</td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <a id="ActionNav" data-boundary="window"
                                                                    data-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="true">
                                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                                </a>
                                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                        href="{{ route('mt-group-spec-swaps.show', $swaps->id) }}">{{ __('content.show') }}
                                                                    </a>
                                                                    @can('delete-swap')
                                                                        <a class="dropdown-item confirmation_dialog"
                                                                            data-url="{{ route('mt-group-spec-swaps.destroy', $swaps->id) }}"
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
                                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                                </tr>
                                            @endif
                                        @endif
                                    </tbody>
                                </table>
                                @if (isset($mtGroupSpecSwaps))
                                    @include('templates.pub.paginator', ['model' => $mtGroupSpecSwaps])
                                @endisset
                        </div>

                        @if ($preview)
                            <form class="form-horizontal" action="{{ route('mt-group-spec-swaps.store') }}"
                                method="POST">
                                @csrf
                                <input type="hidden" name='file_name' value="{{ $file_name }}" />
                                <input type="hidden" name='mt_group_spec_id' value="{{ $mt_group_spec_id }}" />
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-success">{{ __('content.publish') }}</button>
                                    <a href="{{ route('mt-group-spec-swaps.index') }}"
                                        class="btn btn-danger">{{ __('content.cancel') }}</a>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
