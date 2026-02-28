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
                            <form class="form-horizontal" action="{{ route('mt-accounts.index') }}" method="GET"
                                class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <select name="mt_type" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.account_type') }}"
                                            title="{{ __('content.account_type') }}">
                                            <option value="">{{ __('content.account_type') }}</option>
                                            @foreach ($types as $key => $val)
                                                <option value="{{ $key }}"
                                                    @if ($key == $request->get('mt_type')) selected @endif>
                                                    {{ $val }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                            placeholder="{{ __('content.name') }}" class="form-control" />
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('login') ?? '' }}" name="login"
                                            placeholder="{{ __('content.mt_login') }}" class="form-control" />
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('group') ?? '' }}" name="group"
                                            placeholder="{{ __('content.group') }}" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                            href="{{ route('mt-accounts.index', ['list_name' => request()->input('list_name')]) }}">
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
                        <h4 class="card-title">{{ __('content.metatrader_accounts') }} </h4>
                        <div class="heading-elements">
                            @can('create-mt_account')
                                <a class="btn btn-success" href="{{ route('mt-accounts.create') }}"><i
                                        class="la la-plus"></i> {{ __('content.create') }}</a>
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
                                            <th>{{ __('content.user_name') }}</th>
                                            <th>{{ __('content.mt_login') }}</th>
                                            <th>{{ __('content.group') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.updated_at') }}</th>
                                            <th>{{ __('content.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($mt_accounts) > 0)
                                            @php $counter = ($mt_accounts->currentpage()-1) * $mt_accounts->perpage() + 1; @endphp
                                            @foreach ($mt_accounts as $mt_account)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>
                                                        @foreach ($mt_account->application->user as $user)
                                                            {{ $loop->first ? '' : ', ' }}
                                                            {{ $user->getUserHolderName() }}
                                                        @endforeach
                                                    </td>
                                                    <td>{{ $mt_account->login }}</td>
                                                    <td>{{ $mt_account->mtGroup->name ?? '' }}</td>
                                                    <td>{{ $mt_account->created_at ?? '-' }}</td>
                                                    <td>{{ $mt_account->updated_at ?? '-' }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                            </a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                    href="{{ route('mt-accounts.show', $mt_account->id) }}">
                                                                    {{ __('content.show') }}
                                                                </a>

                                                                @can('delete-mt_account')
                                                                    <a class="confirmation_dialog dropdown-item"
                                                                        data-url="{{ route('mt-accounts.destroy', $mt_account->id) }}"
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
                                @include('templates.pub.paginator', ['model' => $mt_accounts])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
