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
                <form class="form-horizontal" action="{{ route('webinars.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('title') ?? '' }}" name="title"
                                placeholder="{{ __('content.title') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="influencer" value="{{ $request->get('influencer') ?? '' }}"
                                class="form-control" placeholder="{{ __('content.influencer') }}" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="language" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.language') }}"
                                title="{{ __('content.language') }}" data-actions-box="true">
                                @foreach ($languages as $language_id => $language_name)
                                    <option @if (old('language') && in_array($language_id, old('language'))) selected @endif value="{{ $language_id }}"
                                        @if ($request->language == $language_id) selected @endif>{{ $language_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="assignees_ids[]" class="form-control selectpicker" multiple
                                data-live-search="true" data-live-search-placeholder="{{ __('content.organizers') }}"
                                title="{{ __('content.organizers') }}" data-actions-box="true">
                                @foreach ($assignees as $assignee)
                                    <option value="{{ $assignee->id }}"
                                    @if ($request->assignees_ids && in_array($assignee->id, $request->assignees_ids)) selected @endif>
                                        {{ $assignee->getUserHolderName() ?: 'No Assignees' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="registered_users" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.registered_users') }}"
                                title="{{ __('content.registered_users') }}" data-actions-box="true">
                                <option @if (old('registered_users') || $request->registered_users == 'desc') selected @endif value="desc">
                                    {{ __('content.most_registered_users') }}</option>
                                <option @if (old('registered_users') || $request->registered_users == 'asc') selected @endif value="asc">
                                    {{ __('content.least_registered_users') }}</option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="status" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.status') }}"
                                title="{{ __('content.status') }}" data-actions-box="true">
                                <option @if (old('status') || $request->status == 'coming') selected @endif value="coming">
                                    {{ __('content.in_progress') }}</option>
                                <option @if (old('status') || $request->status == 'finished') selected @endif value="finished">
                                    {{ __('content.finished') }}</option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="start_from">{{ __('content.start_from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="start_from" aria-describedby="start_from"
                                    value="{{ $request->start_from ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="start_to">{{ __('content.start_to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="start_to" aria-describedby="start_to"
                                    value="{{ $request->start_to ?? '' }}">
                            </div>
                        </div>

                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('webinars.index') }}">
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
            <h4 class="card-title">{{ __('content.webinars') }}</h4>
            <div class="heading-elements">

                @can('export-webinar')
                    <a class="btn btn-warning text-white @if (count($webinars) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('webinars.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
                @can('create-webinar')
                <a class="btn btn-success" href="{{ route('webinars.create') }}"><i class="la la-plus"></i> <span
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
                                <th>{{ __('content.banner') }}</th>
                                <th>{{ __('content.title') }}</th>
                                <th>{{ __('content.registered_users') }}</th>
                                <th>{{ __('content.influencer') }}</th>
                                <th>{{ __('content.speaker_avatar') }}</th>
                                <th>{{ __('content.employee_name') }}</th>
                                <th>{{ __('content.language') }}</th>
                                <th>{{ __('content.start_time') }}</th>
                                <th>{{ __('content.duration') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($webinars) > 0)
                                @php $counter = ($webinars->currentpage()-1) * $webinars->perpage() + 1; @endphp
                                @foreach ($webinars as $webinar)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td style="min-width:100px">
                                            <a class='img-viewer-modal thumbnail' href='#img-viewer-modal'
                                                data-toggle='modal'
                                                data-asset-url="{{ asset('storage/webinars/' . $webinar->banner) }}">
                                                <span class="bg-image w-100"
                                                    style="height:5rem;background-image:url({{ asset('storage/webinars/' . $webinar->banner) }})"></span>
                                            </a>
                                        </td>

                                        <td>{{ $webinar->title }}</td>
                                        <td>
                                            {{ trans_choice('content.users_count', $webinar->webinar_users_count ?? 0) }}
                                        </td>
                                        <td>{{ $webinar->influencer_name }}</td>

                                        <td style="min-width:100px">
                                            <a class='img-viewer-modal thumbnail' href='#img-viewer-modal'
                                                data-toggle='modal'
                                                data-asset-url="{{ asset('storage/webinars/' . $webinar->speaker_avatar) }}">
                                                :
                                                <span class="bg-image w-100"
                                                    style="height:5rem;background-image:url({{ asset('storage/webinars/' . $webinar->speaker_avatar) }})"></span>
                                            </a>
                                        </td>
                                        <td>
                                            @if (count($webinar->webinarAssignee) > 0)
                                                @foreach ($webinar->webinarAssignee as $assignee)
                                                    {{ $loop->first ? '' : ', ' }}
                                                    {{ $assignee->assignee->getUserHolderName() }}
                                                @endforeach
                                            @else
                                                {{ 'No Assignee' }}
                                            @endif
                                        </td>
                                        <td>{{ $webinar->language->name ?? '-' }} </td>
                                        <td>{{ date('Y-m-d h:i', strtotime($webinar->start_time)) }}</td>
                                        <td>{{ $webinar->duration }}</td>

                                        <td>
                                            <span
                                                class="badge
                                            @if ($webinar::$statusses[$webinar->status] == 'active') badge-outline-success
                                            @elseif($webinar::$statusses[$webinar->status] == 'cancelled')
                                                badge-outline-danger
                                            @elseif($webinar::$statusses[$webinar->status] == 'inactive')
                                                badge-outline-danger @endif
                                                ">
                                                {{ $webinar::$statusses[$webinar->status] }}
                                            </span>
                                        </td>

                                        <td>{{ $webinar->created_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('webinars.show', $webinar->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-webinar')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('webinars.destroy', $webinar->id) }}"
                                                            data-method="DELETE">
                                                            {{ __('content.delete') }}
                                                        </a>
                                                    @endcan

                                                    <a class="dropdown-item"
                                                        href="{{ route('webinar-users', $webinar->id) }}">
                                                        {{ __('content.users') }}
                                                    </a>
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="12">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $webinars])
                </div>
            </div>
        </div>
    </div>

@endsection
