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
				<form class="form-horizontal" action="{{ route('tax-invoices.index') }}" method="GET">
					<div class="form-group row mb-0">

						<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
							<input type="text" value="{{ $request->get('reference_number') ?? '' }}"
								   name="reference_number"
								   placeholder="{{ __('content.reference_number') }}" class="form-control"/>
						</div>

						<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text" id="issue_date">{{ __('content.issue_date') }}</span>
								</div>
								<input type="date" class="form-control" name="issue_date" aria-describedby="issue_date"
									   value="{{ $request->issue_date ?? '' }}">
							</div>
						</div>

						<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
							<select name="status"
									id="status"
									data-live-search-placeholder="{{ __('content.status') }}"
									class="form-control text-capitalize selectpicker"
									title="{{ __('content.status') }}"
									data-live-search="true">
								<option value="" selected>{{ __('content.status') }}</option>
								@foreach($statuses as $value => $label)
									<option data-content="{{$label}}"
											value="{{$value}}"
											@selected($request->has('status') && ($request->integer('status') === $value))>
									</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="form-group row mb-0">
						<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
							<div class="custom-control custom-checkbox">
								<input type="checkbox"
									   class="custom-control-input"
									   id="is_return"
									   name="is_return"
									   value="1"
									   @checked($request->boolean('is_return'))>
								<label class="custom-control-label" for="is_return">{{ __('content.is_return_invoice') }}</label>
							</div>
						</div>
					</div>
					<div class="form-group row mb-0">
						<div class="col-xl-12 col-lg-12 col-md-12">
							<button type="submit" class="btn btn-md btn-outline-dark btn-loading">
								<i class="la la-search"></i> {{ __('content.search') }}
							</button>
							<a class="btn btn-outline-danger btn-loading"
							   href="{{ route('tax-invoices.index') }}">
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
			<h4 class="card-title">{{ __('content.tax_invoices') }}</h4>
			<div class="heading-elements">
				@can('export-tax_invoices')
					<a class="btn btn-warning text-white @if (!$invoices->isNotEmpty()) disabled @endif"
						data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
					   	href="{{ route('tax-invoices.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
						<i class="la la-download"></i>
                        <span class="d-md-inline-block d-none">{{ __('content.export') }}</span>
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
							<th>{{__('content.reference_number')}}</th>
							<th>{{__('content.title')}}</th>
							<th>{{__('content.amount')}}</th>
							<th>{{__('content.quantity')}}</th>
							<th>{{__('content.issue_date')}}</th>
							<th>{{__('content.status')}}</th>
							<th>{{__('content.actions') }}</th>
						</tr>
						</thead>
						<tbody>
                            @if (count($invoices) > 0)
                                @php $counter = ($invoices->currentpage()-1) * $invoices->perpage() + 1; @endphp
                                @foreach ($invoices as $invoice)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $invoice->reference_number ?? '-' }}</td>
                                        <td>{{ $invoice->title ?? '-'  }}</td>
                                        <td>{{ $invoice->currency ?? '-' }} {{ $invoice->amount ?? '-'  }}</td>
                                        <td>{{ $invoice->quantity ?? '-' }}</td>
                                        <td>{{ $invoice->issue_date->format('Y-m-d') ?? '-'  }}</td>
                                        <td>{!! $invoice->status->getBadge() ?? '-' !!}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a href="{{ route('tax-invoices.show', $invoice->id) }}"
                                                        class="dropdown-item">
                                                        {{ __('content.show') }}
                                                    </a>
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
					@include('templates.pub.paginator', ['model' => $invoices])
				</div>
			</div>
		</div>
	</div>

@endsection
