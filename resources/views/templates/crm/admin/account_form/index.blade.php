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
                <form class="form-horizontal" action="{{ route('account-forms.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('key') ?? '' }}" name="key"
                                placeholder="{{ __('content.key') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('category') ?? '' }}" name="category"
                                placeholder="{{ __('content.category') }}" class="form-control" />
                        </div>

								<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
									<select class="form-control selectpicker" name="website" data-live-search="true" >
										<option value="">{{ __('content.website') }}</option>
										@foreach ($affiliateWebsiteArr as $w_id => $w_name)
											<option value="{{ $w_id }}" @if ($request->get('website') == $w_id) selected @endif>{{ $w_name }}</option>
										@endforeach
									</select>
							  </div>
                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                       id="has_versions" name="has_versions"
                                       @if ($request->get('has_versions')) checked @endif>
                                <label class="custom-control-label text-capitalize" for="has_versions">
                                    {{ __('content.has_versions') }}
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('account-forms.index') }}">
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
            <h4 class="card-title">{{ __('content.account_forms') }}</h4>
            <div class="heading-elements">
                @can('view-account_form_category')
                    <a class="btn btn-dark" href="{{ route('account-form-categories.index') }}">
                        <i class="las la-stream"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.account_form_categories') }}</span>
                    </a>
                @endcan

                @can('download-account_form')
                   <a class="btn btn-secondary text-white @if (count($accountForms) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('account-forms.download') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-save"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.download') }}</span>
                    </a>
                @endcan

                @can('export-account_form')
                   <a class="btn btn-warning text-white @if (count($accountForms) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('account-forms.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('create-account_form')
                    <a class="btn btn-success" href="{{ route('account-forms.create') }}">
                        <i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.key') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.account_form_category') }}</th>
                                <th>{{ __('content.website') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($accountForms) > 0)
                                @php $counter = ($accountForms->currentpage()-1) * $accountForms->perpage() + 1; @endphp
                                @foreach ($accountForms as $accountForm)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $accountForm->key ?? '-' }}</td>
                                        <td>{{ $accountForm->name }}</td>
                                        <td>{{ $accountForm->accountFormCategory->name ?? '' }}</td>
                                        <td>
                                            @if (array_key_exists($accountForm->id, $affiliateWebsite) && count($affiliateWebsite[$accountForm->id]))
                                                {!! implode(',<br/>', $affiliateWebsite[$accountForm->id]) !!}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $accountForm->created_at ?? '-' }}</td>
                                        <td>{{ $accountForm->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('account-forms.show', $accountForm->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-account_form')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('account-forms.destroy', $accountForm->id) }}"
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
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $accountForms])
                </div>
            </div>
        </div>
    </div>

@endsection
