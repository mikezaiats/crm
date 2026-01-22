@extends('templates.crm.layout')
@section('content')

	<div class="card">
		<div class="card-header">
			<h4 class="card-title">{{__('content.show_tax_invoice')}}</h4>
			<div class="heading-elements">
				@can('view-tax_invoices')
					@if($invoice->status->isPending())
						<a class="confirmation_dialog btn btn-success text-white"
						   data-url="{{ route('tax-invoices.resubmit' , $invoice->id) }}"
						   data-method="GET">
							<i class="la la-location-arrow"></i>
							<span class="d-md-inline-block d-none">{{ __('content.resubmit') }}</span>
						</a>
					@endif
				@endcan

				@can('view-tax_invoices')
					@if($invoice->isReturnInvoice())
						<a class="btn btn-info text-white"
						   href="{{ route('tax-invoices.show' , $invoice->origin_invoice_id) }}">
							<i class="la la-eye"></i>
							<span class="d-md-inline-block d-none">{{ __('content.show_origin_invoice') }}</span>
						</a>
					@endif
				@endcan

				@can('return-tax_invoices')
					@if($invoice->isOriginInvoice())
						<a class="btn btn-danger text-white"
						   data-toggle="modal"
						   data-target="#returnInvoiceForm">
							<i class="la la-undo"></i>
							<span class="d-lg-inline-block d-none">
							{{ __('content.create_return_invoice') }}
						</span>
						</a>
					@endif
				@endcan

				@can('view-tax_invoices')
					<a class="btn btn-dark text-white" href="{{ route('tax-invoices.download' , $invoice->id) }}">
						<i class="la la-download"></i>
						<span class="d-md-inline-block d-none">{{ __('content.download') }}</span>
					</a>
				@endcan
			</div>
		</div>
		<div class="card-content">
            <div class="card-body">
                <div class="container mb-5 mt-3">
                    <div class="row d-flex mb-3">
                        <div class="col-12 text-center">
                            <h3 class="text-black mb-1">{{ $invoice->title }}</h3>
                            @if($invoice->qr_code)
                                <img class="border mb-1 rounded" src="{{ generate_qr($invoice->qr_code, 150) }}" title="Scan"/>
                            @endif
                            <p style="font-size: 20px;"><strong>#{{ $invoice->reference_number }}</strong></p>
                        </div>
                        <hr>
                    </div>

                    <div class="container">
                        <div class="row">
                            <div class="col-10 px-0">
                                <ul class="list-unstyled">
                                    <li class="text-muted">
                                        <span class="fw-bold"> To: </span> {{ config('services.taxation.buyer_name') }}
                                    </li>
                                    <li class="text-muted">Amman</li>
                                    <li class="text-muted">Jordan</li>
                                </ul>
                            </div>
                            <div class="col-2 px-0">
                                <ul class="list-unstyled">
                                    <li class="text-muted"><span class="fw-bold">ID: </span>
                                        #{{ $invoice->reference_number }}</li>
                                    <li class="text-muted">
                                        <span class="fw-bold">Issue Date: </span> {{ $invoice->issue_date->format('Y-m-d') }}
                                    </li>
                                    <li class="text-muted">
                                        <span class="fw-bold">Status: </span> {!! $invoice->status->getBadge() !!}
                                    </li>
                                    @if($invoice->isReturnInvoice())
                                        <li class="text-muted">
                                            <span class="fw-bold text-danger">Returned from: </span>
                                            {{ $invoice->originInvoice->reference_number }}
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>

                        <div class="row my-2 justify-content-center">
                            <table class="table table-striped table-borderless">
                                <thead style="background-color:#dc3545;" class="text-white">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Qty</th>
                                    <th scope="col">Unit Price</th>
                                    <th scope="col">Amount</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <th scope="row">1</th>
                                    <td>{{ $invoice->title }}</td>
                                    <td>{{ $invoice->quantity }}</td>
                                    <td>{{ $invoice->currency }} {{ $invoice->amount }}</td>
                                    <td>{{ $invoice->currency }} {{ $invoice->amount }}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-xl-8">
                                <p><strong>Description: </strong></p>
                                <p class="ms-3"> {{ $invoice->description }}</p>
                                @if($invoice->isReturnInvoice())
                                    <p class="mt-1"><strong> Return Reason: </strong></p>
                                    <p class="ms-3">  {{ $invoice->return_reason }}</p>
                                @endif
                            </div>
                            <div class="col-xl-3">
                                <ul class="list-unstyled">
                                    <li class="text-muted ms-3"><span class="text-black me-4">SubTotal: </span>
                                        {{ $invoice->currency }} {{ $invoice->amount }}
                                    </li>
                                    <li class="text-muted ms-3 mt-2"><span
                                                class="text-black me-4">Discount: </span> {{ $invoice->currency }}
                                        0.00
                                    </li>
                                </ul>
                                <p class="text-black float-start"><span
                                            class="text-black me-3"> Total Amount: </span><span
                                            style="font-size: 25px;">{{ $invoice->currency }} {{ $invoice->amount }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <hr>
                    </div>
                </div>
            </div>
		</div>
	</div>

	@if($invoice->isOriginInvoice())
		<div class="card">
			<div class="card-header">
				<h4 class="card-title">Return Invoices for #{{ $invoice->reference_number }}</h4>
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
								<th>{{__('content.return_reason')}}</th>
								<th>{{__('content.amount')}}</th>
								<th>{{__('content.quantity')}}</th>
								<th>{{__('content.issue_date')}}</th>
								<th>{{__('content.status')}}</th>
								<th>{{__('content.actions') }}</th>
							</tr>
							</thead>
							<tbody>
							@if (count($invoice->returnInvoices) > 0)
								@foreach ($invoice->returnInvoices as $returnInvoice)
									<tr>
										<td>{{ $loop->iteration }}</td>
										<td>{{ $returnInvoice->reference_number ?? '-' }}</td>
										<td>{{ $returnInvoice->title ?? '-'  }}</td>
										<td>{{ $returnInvoice->return_reason ?? '-'  }}</td>
										<td> {{ $returnInvoice->currency ?? '-' }} {{ $returnInvoice->amount ?? '-'  }}</td>
										<td>{{ $returnInvoice->quantity ?? '-' }}</td>
										<td>{{ $returnInvoice->issue_date->format('Y-m-d') ?? '-'  }}</td>
										<td>{!! $returnInvoice->status->getBadge() ?? '-' !!}</td>
										<td>
											<div class="dropdown">
												<a id="ActionNav" data-boundary="window" data-toggle="dropdown"
												   aria-haspopup="true" aria-expanded="true">
													<i class="la la-ellipsis-v la-2x align-middle"></i></a>
												</a>
												<span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
												   href="{{ route('tax-invoices.show', $returnInvoice->id) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                            </span>
											</div>
										</td>
									</tr>
								@endforeach
							@else
								<tr>
									<td colspan="9">{{ __('content.no_data_available') }}</td>
								</tr>
							@endif
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	@endif

	<div class="modal fade" id="returnInvoiceForm" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true">
		<div class="modal-lg modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="confirmModalLabel">Create Return Invoice for <strong>#{{ $invoice->reference_number }}</strong></h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
                    <form id="return-invoice-form" class="form-horizontal ajax_form" action="{{ route('tax-invoices.return' , $invoice->id) }}" method="POST">
                        @csrf
                        <div class="form-body">
                            <div class="alert alert-success" style="display:none;">
                                <span class="mb-0"></span>
                            </div>

                            <div class="alert alert-info" style="display:none;">
                                <span class="mb-0"></span>
                            </div>

                            {{-- Title --}}
                            <div class="form-group row @error('title') has-error @enderror">
                                <label class="col-md-3 label-control">Title :</label>
                                <div class="col-9">
                                    <input type="text"
                                            value="{{ 'Tax Invoice for #'.$invoice->issue_date->format('Y-m-d') }}"
                                            class="form-control"
                                            name="title"
                                            id="title"
                                            disabled>
                                    <span for="title"></span>
                                </div>
                            </div>

                            {{-- Quantity --}}
							<div class="form-group row @error('quantity') has-error @enderror">
								<label class="col-md-3 label-control">Returned Quantity :</label>
								<div class="col-9">
									<div class="input-group">
										<input type="text" value="{{ $invoice->quantity }}"
											   class="form-control"
											   name="quantity" id="quantity">

										@if($allowedQuantity <= 0)
											<span class="input-group-text">
												<strong class="mx-1 text-danger">All Quantity Returned</strong>
											</span>
										@else
											<span class="input-group-text">Of : <strong
														class="mx-1">{{ $allowedQuantity }}</strong>
											</span>
										@endif
									</div>

									<span for="quantity"></span>
								</div>
							</div>

                            {{-- Unit Price --}}
                            <div class="form-group row @error('unit_price') has-error @enderror">
                                <label class="col-md-3 label-control">Unit Price :</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input type="text" disabled class="form-control" name="unit_price" id="unit_price" value="{{ $invoice->amount }}">
                                        <span class="input-group-text">
											{{ $invoice->currency }}
										</span>
                                    </div>

                                    <span for="unit_price"></span>
                                </div>
                            </div>

							{{-- Total Amount --}}
							<div class="form-group row @error('amount') has-error @enderror">
								<label class="col-md-3 label-control">Total Amount :</label>
								<div class="col-9">
									<div class="input-group">
										<input type="text" readonly class="form-control" name="amount" id="amount" value="{{ $invoice->amount }}">
										<span class="input-group-text">
											{{ $invoice->currency }}
										</span>
									</div>

									<span for="amount"></span>
								</div>
							</div>

                            {{-- Return Reason --}}
                            <div class="form-group row @error('return_reason') has-error @enderror">
                                <label class="col-md-3 label-control">Return Reason :</label>
                                <div class="col-9">
                                    <textarea class="form-control" name="return_reason" id="return_reason" rows="5" maxlength="128">@if(is_local_env())Test Return Reason @endif</textarea>
                                    <span for="return_reason"></span>
                                </div>
                            </div>

                            {{-- Description --}}
                            <div class="form-group row @error('description') has-error @enderror">
                                <label class="col-md-3 label-control">Description :</label>
                                <div class="col-9">
                                    <textarea class="form-control" name="description" id="description" rows="5" maxlength="128">{{ $invoice->description }}</textarea>
                                    <span for="description"></span>
                                </div>
                            </div>
                        </div>
                    </form>
				</div>
				<div class="modal-footer">
					<button type="submit" form="return-invoice-form" class="btn btn-dark">{{__('content.submit')}}</button>
				</div>
			</div>
		</div>
	</div>

@endsection
