<div>
	@foreach ($questions as $question)

		@php
			$fieldName = "$inputName.{$question['id']}";
		@endphp

		<div class="form-group row @error($fieldName) is-invalid @enderror">

			<label class="col-md-3 label-control"
				   for="{{$fieldName}}">
				{{ $question['name'] }}
			</label>

			@switch($question['type'])

				{{-- text and number --}}
				@case('text')
				@case('number')
					<div class="col-md-6">
						<input type="{{$question['type'] }}"
							   class="form-control @error($fieldName) is-invalid @enderror"
							   wire:key="{{ $fieldName }}"
							   wire:model.defer="{{ $fieldName }}"
							   placeholder="{{ $question['name'] }}"
								@disabled($disableInputs)
						/>
						@error($fieldName)
						<div class="help-block">{{ $message }}</div>
						@enderror
					</div>
					@break

					{{-- radio and checkbox --}}
				@case('checkbox')
				@case('radio')
					<div class="col-md-6">
						@foreach ($question['answers'] as $answer)
							<div class="custom-control custom-{{ $question['type'] }} custom-control">
								<input id="{{$fieldName}}_{{$answer['id']}}"
									   class="custom-control-input @error($inputName) is-invalid @enderror"
									   type="{{ $question['type'] }}"
									   value="{{ $answer['id'] }}"

									   @if($question['type'] == 'radio')
										   wire:model.defer="{{ $fieldName }}"
									   @else
										   wire:model.defer="{{ "$fieldName.{$answer['id']}" }}"
										@endif

										@checked(data_get($this , $fieldName) == (string)$answer['id'])
										@disabled($disableInputs) />
								<label class="custom-control-label" for="{{$fieldName}}_{{$answer['id']}}">
									{{ $answer['name'] }}
								</label>
							</div>
						@endforeach

						@error($inputName)
						<div class="help-block">{{ $message }}</div>
						@enderror
					</div>
					@break

					{{-- select --}}
				@default
					<div class="col-md-6 @error($fieldName) is-invalid @enderror">
						<select class="form-control selectpicker"
								wire:model.defer="{{ $fieldName }}"
								wire:key="{{ $fieldName }}"
								data-live-search="true"
								data-size="5"
								data-live-search-placeholder="{{  __('content.search') }}"
								@disabled($disableInputs)
								title="{{  __('content.select') }}">
							@foreach ($question['answers'] as $answer)
								<option value="{{ $answer['id'] }}"> {{ $answer['name'] }} </option>
							@endforeach
						</select>

						@error($fieldName)
						<div class="help-block">
							{{ $message }}</div>
						@enderror
					</div>
			@endswitch
		</div>
	@endforeach
</div>