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
                <form class="form-horizontal" action="{{ route('seminar-users', ['id' => $id]) }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('email') ?? '' }}" name="email"
                                placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('mobile') ?? '' }}" name="mobile"
                                placeholder="{{ __('content.mobile') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="country_ids[]" id="country" class="form-control selectpicker" multiple
                                data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}"
                                title="{{ __('content.country') }}">
                                <option value="">{{ __('content.country') }}</option>
                                @foreach ($countries as $c_id => $name)
                                    <option value="{{ $c_id }}" @if ($request->country_ids && in_array($c_id, $request->country_ids)) selected @endif>
                                        {{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="attend" id="attend" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.attend') }}"
                                title="{{ __('content.attend') }}">
                                <option value="">{{ __('content.select') }}</option>
                                <option value="1" @if ($request->attend == '1') selected @endif>
                                    {{ __('content.attend') }}</option>
                                <option value="0" @if ($request->attend == '0') selected @endif>
                                    {{ __('content.doesnt_attend') }}</option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('source') ?? '' }}" name="source"
                                placeholder="{{ __('content.source') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_date">{{ __('content.from_date') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_date" aria-describedby="from_date"
                                    value="{{ $request->from_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_date">{{ __('content.to_date') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_date" aria-describedby="to_date"
                                    value="{{ $request->to_date ?? '' }}">
                            </div>
                        </div>


                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('seminar-users', ['id' => $id]) }}">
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
            <h4 class="card-title">{{ __('content.registered_users') }} ({{ $seminar_users->total() }})</h4>
            <div class="heading-elements">
                @can('export-seminar')
                    <a class="btn btn-warning text-white @if (count($seminar_users) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('seminars.export', $id) }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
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
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.mobile') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.register_date') }}</th>
                                <th>{{ __('content.source') }}</th>
                                <th>{{ __('content.attend') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($seminar_users as $user)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $user->first_name . ' ' . $user->last_name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->mobile }}</td>
                                    <td>{{ $user->country->name }}</td>
                                    <td>{{ $user->created_at ?? '-' }}</td>
                                    <td>{{ $user->source ?? '-' }}</td>
                                    <td>
                                        <div class="status badge
                                        @if ($user->attend == '1') badge badge-success
                                        @else
                                        badge badge-danger @endif">

                                            {{ $user->attend ? __('content.attend') : __('content.doesnt_attend') }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $seminar_users])
                </div>
            </div>
        </div>
    </div>
@endsection
