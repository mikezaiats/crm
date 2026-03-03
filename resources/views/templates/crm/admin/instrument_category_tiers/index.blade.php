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
				<form class="form-horizontal" action="{{ route('instrument-category-tiers.index') }}" method="GET">
					<div class="form-group row mb-0">
						<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
							<select name="instrument_category_id" id="instrument_category_id" class="form-control selectpicker"
									title="{{ __('content.instrument_category') }}"
									data-live-search="true"
									data-live-search-placeholder="{{ __('content.instrument_category') }}"
									data-max-options="15">
								@foreach ($instrumentCategories as $id => $name)
									<option value="{{ $id }}"
											@selected($request->get('instrument_category_id') == $id)> {{ $name }}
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
							<a class="btn btn-outline-danger btn-loading" href="{{ route('instrument-category-tiers.index') }}">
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
			<h4 class="card-title">{{ __('content.instrument_category_tiers') }} </h4>
			<div class="heading-elements">
				@can('create-instrument_category_tiers')
					<a class="btn btn-success" href="{{ route('instrument-category-tiers.create') }}">
						<i class="la la-plus"></i> <span
								class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
							<th>{{ __('content.instrument_category') }}</th>
							<th>{{ __('content.from') }}</th>
							<th>{{ __('content.to') }}</th>
							<th>{{ __('content.tier_capacity') }}</th>
							<th>{{ __('content.max_leverage') }}</th>
							<th>{{ __('content.created_at') }}</th>
							<th>{{ __('content.updated_at') }}</th>
							<th>{{ __('content.action') }}</th>
						</tr>
						</thead>
						<tbody>
						@if (count($instrumentCategoryTiers) > 0)
							@php $counter = ($instrumentCategoryTiers->currentpage()-1) * $instrumentCategoryTiers->perpage() + 1; @endphp
							@foreach ($instrumentCategoryTiers as $instrumentCategoryTier)
								<tr>
									<td>{{ $counter++ }}</td>
									<td>{{ $instrumentCategoryTier->instrumentCategory->name ?? '-' }}</td>
									<td>{{ $instrumentCategoryTier->volume_from ?? '-' }}</td>
									<td>{{ $instrumentCategoryTier->volume_to ?? '-' }}</td>
									<td>{{ ($instrumentCategoryTier->volume_to - $instrumentCategoryTier->volume_from) ?? '-' }}</td>
									<td>{{ $instrumentCategoryTier->max_leverage ?? '-' }}</td>
									<td>{{ $instrumentCategoryTier->created_at ?? '-' }}</td>
									<td>{{ $instrumentCategoryTier->updated_at ?? '-' }}</td>
									<td>
										<div class="dropdown">
											<a id="ActionNav" data-boundary="window" data-toggle="dropdown"
											   aria-haspopup="true" aria-expanded="true">
												<i class="la la-ellipsis-v la-2x align-middle"></i>
											</a>
											<span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
												   href="{{ route('instrument-category-tiers.show', $instrumentCategoryTier->id) }}">{{ __('content.show') }}
                                                </a>
                                                @can('delete-instrument_category_tiers')
													<a class="dropdown-item confirmation_dialog"
													   data-url="{{ route('instrument-category-tiers.destroy', $instrumentCategoryTier->id) }}"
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
					@include('templates.pub.paginator', ['model' => $instrumentCategoryTiers])
				</div>
			</div>
		</div>
	</div>
@endsection
