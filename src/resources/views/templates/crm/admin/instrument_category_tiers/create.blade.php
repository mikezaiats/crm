@extends('templates.crm.layout')
@section('content')

	<section>
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h4 class="card-title">{{__('content.create') }} {{__('content.category_tiers')}}</h4>
					</div>
					<div class="card-content">
						<div class="card-body">
							<form class="form-horizontal" action="{{ route('instrument-category-tiers.store') }}"
								  method="POST" enctype="multipart/form-data">
								<div class="form-body">
									@csrf
									<div class="form-group row @error('instrument_category_id') is-invalid @enderror">
										<label class="col-md-3 label-control"
											   for="instrument_category_id">{{__('content.instrument_category')}}</label>
										<div class="col-md-9">
											<select id="instrument_category_id"
													name="instrument_category_id"
													class="form-control selectpicker"
													data-live-search="true"
													data-live-search-placeholder="{{__('content.instrument_category')}}"
													title="{{__('content.instrument_category')}}">
												<option value="">{{ __('content.category') }}</option>
												@foreach($instrumentCategories as $id => $name)
													<option value="{{$id}}"
															@selected(old('instrument_category_id') == $id)>
														{{$name}}
													</option>
												@endforeach
											</select>

											@error('instrument_category_id')
											<span class="help-block">
													<strong>{{ $message }}</strong>
												</span>
											@enderror
										</div>
									</div>


									<div class="form-group row @error('volume_from') is-invalid @enderror">
										<label class="col-md-3 label-control"
											   for="volume_from">{{__('content.volume_from')}}</label>
										<div class="col-md-9">
											<input type="text"
												   id="volume_from" name="volume_from"
												   value="{{ old('volume_from')}}"
												   class="form-control">
											@error('volume_from')
											<span class="help-block">
                                                    <strong>{{ $message }}</strong>
                                                </span>
											@enderror
										</div>
									</div>

									<div class="form-group row @error('volume_to') is-invalid @enderror">
										<label class="col-md-3 label-control"
											   for="volume_to">{{__('content.volume_to')}}</label>
										<div class="col-md-9">
											<input type="text" id="volume_to" name="volume_to"
												   value="{{ old('volume_to')}}" class="form-control">
											@error('volume_to')
											<span class="help-block">
                                                    <strong>{{ $message }}</strong>
                                                </span>
											@enderror
										</div>
									</div>
									<div class="form-group row @error('max_leverage') is-invalid @enderror">
										<label class="col-md-3 label-control"
											   for="max_leverage">{{__('content.max_leverage')}}</label>
										<div class="col-md-9">
											<input type="text" id="max_leverage" name="max_leverage"
												   value="{{ old('max_leverage')}}" class="form-control">
											@error('max_leverage')
											<span class="help-block">
                                                    <strong>{{ $message }}</strong>
                                                </span>
											@enderror
										</div>
									</div>

									<div class="form-actions">
										<div class="row">
											<div class="offset-md-3 col-md-9">
												<button type="submit"
														class="btn btn-md btn-outline-dark btn-loading">
													{{ __('content.create') }}
												</button>
											</div>
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

@endsection
