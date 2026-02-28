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
                <form class="form-horizontal" action="{{ route('partnership-leads.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('email') }}" name="email"
                                placeholder="{{ __('content.email_address') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('phone') }}" name="phone"
                                placeholder="{{ __('content.phone_number') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="status" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.status') }}"
                                title="{{ __('content.status') }}">
                                <option value="">{{ __('content.status') }}</option>
                                <option value="0" @if ($request->get('status') !== null && !$request->get('status')) selected="selected" @endif>
                                    {{ __('content.not_contacted') }}</option>
                                <option value="1" @if ($request->get('status')) selected="selected" @endif>
                                    {{ __('content.contacted') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('partnership-leads.index') }}">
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
            <h4 class="card-title">{{ __('content.partnership_leads') }}</h4>
            <div class="heading-elements">
                @can('create-partnership_leads')
                    <a class="btn btn-success" href="{{ route('partnership-leads.create') }}"><i class="la la-plus"></i>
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
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.phone_number') }}</th>
                                @if ($display_account_manager)
                                    <th>{{ __('content.account_manager') }}</th>
                                @endif
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($partnership_leads) > 0)
                                @php $counter = ($partnership_leads->currentpage()-1) * $partnership_leads->perpage() + 1; @endphp
                                @foreach ($partnership_leads as $item)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $item->user->getUserHolderName() }}</td>
                                        <td>{{ $item->user->email }}</td>
                                        <td>{{ $item->user->getUserPhone() }}</td>
                                        @if ($display_account_manager)
                                            <td>
                                                @php $app = $item->user->application; @endphp
                                                @if ($app->appRelation && $app->appRelation->followerApplication)
                                                    @php  $userRelation = $app->appRelation->followerApplication->user->first(); @endphp
                                                    {{ $userRelation->first_name }}
                                                    {{ $userRelation->last_name ?? '' }}
                                                @else
                                                    <span
                                                        class='text-warning font-weight-light'>{{ __('content.not_assigned') }}</span>
                                                @endif
                                            </td>
                                        @endif
                                        <td>
                                            <div
                                                class="status badge
                                                @if ($item->status == '1') badge-outline-success
                                                @elseif ($item->status == '-1')
                                                    badge-outline-danger
                                                @else
                                                    badge-outline-warning @endif">
                                                {{ $item::$statuses[$item->status] }}
                                            </div>
                                        </td>
                                        <td>{{ $item->created_at ?? '-' }}</td>
                                        <td>{{ $item->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('partnership-leads.show', $item->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-partnership_lead')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('partnership-leads.destroy', $item->id) }}"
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
                                    <td colspan="{{ $display_account_manager ? '8' : '9' }}">
                                        {{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $partnership_leads])
                </div>
            </div>
        </div>
    </div>

@endsection
