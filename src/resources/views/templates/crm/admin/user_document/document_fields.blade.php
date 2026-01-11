@php
    $values = [];
    foreach(['type','path','user_id'] as $field){
        if(old($field) || !isset($user_document)){
            $values[$field] = old($field);
        }else{
            $values[$field] = $user_document->$field;
        }
    }
@endphp

@if(count($users))
    <div class="form-group row {{ $errors->has('user_id') ? ' has-error' : '' }}">
        <label class="col-md-3 label-control" for="user_id">{{__('content.user_name')}}</label>
        <div class="col-md-9">
            <select {{ $readonly ?? '' }} id="user_id" name="user_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.user_name')}}" title="{{__('content.user_name')}}">
                <option value=''>{{__('content.user_name')}}</option>
                @foreach($users as $user)
                <option value="{{$user->id}}" @if(old('user_id') || (isset($user_document->user_id) && $user_document->user_id) == $user->id) selected @endif>
                    {{ $user->first_name }} {{ $user->last_name ?? '' }}
                </option>
                @endforeach
            </select>
            @if ($errors->has('user_id'))
                <span class="help-block">
                    <strong>{{ $errors->first('user_id') }}</strong>
                </span>
            @endif
        </div>
    </div>
@endif

<div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="type">{{__('content.type')}}</label>
    <div class="col-md-9">
        <select id="type" name="type" class="form-control selectpicker" {{ $readonly ?? '' }} data-live-search="true" data-live-search-placeholder="{{__('content.type')}}" title="{{__('content.type')}}">
            <option value=''>{{ __('content.type') }}</option>
            @foreach($document_types as $document_type_id=>$document_type_name)
                <option value="{{$document_type_id}}" @if($document_type_id==$values['type']) selected  @endif>{{$document_type_name}}</option>
            @endforeach
        </select>
        @if ($errors->has('type'))
            <span class="help-block">
                <strong>{{ $errors->first('type') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('path') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="path">{{__('content.document')}}</label>
    <div class="input-group col-md-9">
        <div class="custom-file">
            <input type="file" id="path" name="path" value="{{ old('path')}}" class="custom-file-input" {{ $readonly ?? '' }}>
            <label class="custom-file-label" for="path">{{ __('content.choose_file') }}</label>
        </div>

        @if (isset($values['path']))
            @php
                $path = $values['path'];
                $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                $path_src = asset('/storage/user-documents/' . $path);
            @endphp

            <div class="input-group-append">
                @if (strtolower($path_extention) == 'pdf')
                    <button type="button" class='btn btn-outline-secondary pdf-viewer-modal'
                            href='#pdf-viewer-modal' data-toggle='modal'
                            data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </button>
                @elseif ($path_extention == 'docx')
                    <a download type="button" class='btn btn-outline-secondary'
                    href='{{ $path_src }}'>
                        <i class="las la-cloud-download-alt"></i>
                    </a>
                @else
                    <button type="button" class='btn btn-outline-secondary img-viewer-modal'
                            href='#img-viewer-modal' data-toggle='modal'
                            data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </button>
                @endif
            </div>
        @endif

        @if ($errors->has('path'))
            <span class="help-block">
                <strong>{{ $errors->first('path') }}</strong>
            </span>
        @endif
    </div>
</div>
