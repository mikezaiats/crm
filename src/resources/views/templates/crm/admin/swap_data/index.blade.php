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
                <form class="form-horizontal" action="{{ route('swaps.index') }}" method="GET"  class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <input type="text" value="{{ $category_selected ?? '' }}" name="category"
                                    placeholder="{{ __('content.category') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <input type="text" value="{{ $instrument_selected ?? '' }}" name="instrument"
                                    placeholder="{{ __('content.instrument') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                    <i class="la la-search"></i> {{ __('content.search') }}
                                </button>
                                <a class="btn btn-outline-danger btn-loading" href="{{ route('swaps.index') }}">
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
			<h4 class="card-title">{{ __('content.swaps') }}</h4>
			<div class="heading-elements">
				@if (!$preview)
					@can('create-swap_category')
						<a class="btn btn-dark" href="{{ route('swap-categories.index') }}">
                            <i class="las la-stream"></i> <span
                                class="d-lg-inline-block d-none">{{ __('content.swap_categories') }}</span>
						</a>
					@endcan
					@can('create-swap')
						<a class="btn btn-success" href="{{ route('swaps.create') }}"><i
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
									<th>{{ __('content.category') }}</th>
								@endif

								<th>{{ __('content.instrument') }}</th>

								@if (!$preview)
									<th>{{ __('content.websites') }}</th>
									<th>{{ __('content.volume') }}</th>
									<th>{{ __('content.created_at') }}</th>
									<th>{{ __('content.updated_at') }}</th>
									<th>{{ __('content.action') }}</th>
								@endif
							</tr>
						</thead>
						<tbody>
							@if ($preview)
								@foreach ($swapPreview as $swaps)
									<tr>
										<td>{{ $swaps }}</td>
									</tr>
								@endforeach
							@else
								@if (count($swapData) > 0)
									@php $counter = ($swapData->currentpage()-1) * $swapData->perpage() + 1; @endphp
									@foreach ($swapData as $swaps)
											<tr>
												<td>{{ $counter++ }}</td>
												<td>{{ $swaps->SwapCategory->name ?? '-' }}</td>
												<td>{{ $swaps->symbol }}</td>
												<td>
													@php $sites = json_decode((string) $swaps->websites, true) ?? []; @endphp
													@forelse ($sites as $site_id)
                                                        @if (array_key_exists($site_id, $affiliateWebsiteArr))
                                                            {{ $affiliateWebsiteArr[$site_id] }}
                                                            {!! !$loop->last ? '<br/>' : '' !!}
                                                        @endif
													@empty
														-
													@endforelse
												</td>
												<td>{{ $swaps->volume ?? '-' }}</td>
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
                                                                href="{{ route('swaps.show', $swaps->id) }}">{{ __('content.show') }}
                                                            </a>
                                                            @can('delete-swap')
                                                                <a class="dropdown-item confirmation_dialog"
                                                                        data-url="{{ route('swaps.destroy', $swaps->id) }}"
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
										<td colspan="6">{{ __('content.no_data_available') }}</td>
									</tr>
								@endif
							@endif
						</tbody>
					</table>
					@if (isset($swapData))
						@include('templates.pub.paginator', ['model' => $swapData])
					@endisset
				</div>

				@if ($preview)
					<form class="form-horizontal" action="{{ route('swaps.store') }}" method="POST">
						{{ csrf_field() }}
						<input type="hidden" name='file_name' value="{{ $file_name }}" />
						<input type="hidden" name='swap_category_id' value="{{ $swap_category_id }}" />
						<input type="hidden" name='websites' value="{{ $websites }}" />
						<div class="form-actions">
							<button type="submit" class="btn btn-success">{{ __('content.publish') }}</button>
						</div>
					</form>
				@endif
			</div>
		</div>
	</div>

@endsection
