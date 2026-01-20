@php
    $morphClass = $flag_types->getMorphClass();
    $morphid = $flag_types->getParentKey();
    $flag_types = $flag_types->latest('id')->get();
@endphp

<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{__('content.application_flags')}}</h4>
    </div>

    <div class="card-body li-separated">
        @if (count($flag_types) > 0)
            @foreach($flag_types as $record)
                <div class="media pb-1">
                    <div class="media-left pr-1">
                    <span class="avatar border rounded width-50 height-50">
                        @if(isset($record->commenter->profile_pic))
                            <img class="rounded" src="{{ asset('storage/users/'.$record->commenter->profile_pic) }}">
                        @else
                            <img class="rounded" src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}">
                        @endif
                    </span>
                    </div>
                    <div class="media-body text-wrap">
                        <p class="text-dark text-bold-600">{{ $record?->commenter?->full_name ?? __('content.system') }}</p>
                        <ul class="list-inline mb-05">
                            <li class="text-muted x-small">{{ $record->updated_at ?? $record->created_at }}</li>
                        </ul>
                        <p class="text-secondary m-0 text-wrap text-break x-small">
                            {{ $record->title }}
                        </p>
                        <div class="text-secondary m-0 text-wrap text-break x-small">
                            {!! $record->comment !!}
                        </div>

                        @if ($record->attachment)
                            @php
                                $path = $record->attachment;
                                $d_path_extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                $path_src = asset('/storage/flag-type/'. $path);
                                $modal_type = 'img';
                                $data_att_type = "asset";
                                if (in_array($d_path_extension, ['pdf'])){
                                    $modal_type = 'pdf';
                                } else if (in_array($d_path_extension, ['xlsx', 'xls'])){
                                    $modal_type = $data_att_type = 'excel';
                                }
                            @endphp

                            <a class="{{ $modal_type }}-viewer-modal small"
                                href="#{{ $modal_type }}-viewer-modal"
                                data-toggle='modal' data-{{ $data_att_type }}-url="{{ $path_src }}">
                                <i class="la la-paperclip"></i> {{ __('content.attachment') }}
                            </a>
                        @endif

                        <ul class="list-inline mb-0">
                            @if (auth()->user()?->can('edit-flag_type'))
                                <li class="mr-05">
                                    <a class="text-muted small" href="{{ route('flag-types.show', $record->id) }}">
                                        {{__('content.edit')}}
                                    </a>
                                </li>
                            @endif

                            @if(!$record->flagTypeLogs->isEmpty() && count($record->flagTypeLogs) > 1)
                                <li class="mr-05">
                                    <del>
                                        <a href="{{ route('show-flagtype-history', $record->id ) }}" class="text-muted small">
                                            {{ __('content.edited') }}
                                        </a>
                                    </del>
                                </li>
                            @endif

                            @if (auth()->user()->id == $record->admin_user_id && auth()->user()?->can('delete-flag_type'))
                                <li class="mr-05">
                                    <a class="text-muted small confirmation_dialog" data-url="{{ route('flag-types.destroy', $record->id) }}" data-method="DELETE">
                                        {{__('content.delete')}}
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            @endforeach
        @endif

        @can('create-flag_type')
            @if (count($flag_types) == 0)
                <div class="media mb-2">
                    <div class="media-left pr-1">
                        <span class="avatar border rounded width-50 height-50">
                            <img class="rounded" src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png')}}" alt="{{__('content.ingot_brokers')}}">
                        </span>
                    </div>
                    <div class="media-body break-word">
                        <p class="text-dark text-bold-600">{{__('content.ingot_brokers')}}</p>
                        <p class="text-secondary m-0 small">{{__('content.hello')}}, {{ auth()->user()?->first_name }},</p>
                        <ul class="list-inline mb-05 small">
                            <li class="text-muted x-small">{{ date('Y-m-d h:m:s') }}</li>
                        </ul>
                        <p class="text-secondary m-0">{{__('content.kindly_add_your_comments_about')}}</p>
                    </div>
                </div>
            @endif

            <form class="form-horizontal" action="{{ route('flag-types.store') }}" method="POST" enctype="multipart/form-data">
                <div class="form-body">
                    @csrf

                    <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                        <div class="col-12">
                            <input type="text" value="{{ old('title') }}" name="title" class="form-control" rows="4" placeholder="{{__('content.title')}}"/>
                            @if ($errors->has('title'))
                                <span class="help-block">
                                    {{ $errors->first('title') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                        <div class="col-12">
                            <input type="hidden" name="model_id" value="{{ $morphid }}"/>
                            <input type="hidden" name="model_type" value="{{ $morphClass }}"/>
                            <textarea value="{{ old('description') }}" name="description" class="form-control" rows="4" placeholder="{{__('content.write_comments')}}"></textarea>
                            @if ($errors->has('description'))
                                <span class="help-block">
                                    {{ $errors->first('description') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group mb-1">
                        <select class="form-control @error('color') is-invalid @enderror" name="color">
                            <option value="">{{__("content.color")}}</option>
                            @foreach(\App\Models\FlagType::COLORS as $key=> $color)
                                <option value="{{$key}}"  @if (!is_null(old('color')) && old('color') == $key) selected @endif>{{__("content.$color")}}</option>
                            @endforeach
                        </select>
                        @error('color')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group row {{ $errors->has('flag_attachment') ? ' has-error' : '' }}">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="la la-upload" aria-hidden="true"></i>
                                    </span>
                                </div>
                                <div class="custom-file">
                                    <input  name="flag_attachment" type="file" class="custom-file-input" id="inputGroupFlagFile" aria-describedby="inputGroupFlagFile">
                                    <label class="custom-file-label mb-0" for="inputGroupFlagFile">{{ __('content.attachment') }}</label>
                                </div>
                                @if ($errors->has('flag_attachment'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('flag_attachment') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($morphClass == 'App\Models\Application' && $application->appType->name == 'agent')
                        <div class="form-group row  {{ $errors->has('all_client') ? ' has-error' : '' }}">
                            <div class="col-12">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="all_client" name="all_client" value="1" {{ old('all_client') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="all_client">{{ __('content.check_client') }}</label>
                                @if ($errors->has('all_client'))
                                    <span class="help-block">
                                        {{ $errors->first('all_client') }}
                                    </span>
                                @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="form-group row mb-0">
                        <div class="col-12">
                            <button type="submit" class="btn btn-sm btn-dark btn-loading">{{ __('content.add_flag_type') }}</button>
                        </div>
                    </div>
                </div>
            </form>
        @endcan
    </div>
</div>
