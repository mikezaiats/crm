@isset($comments)
    @php
        $morphClass = $comments->getMorphClass();
        $morphid = $comments->getParentKey();
        $comments = $comments->with(['commenter', 'commentLog'])->latest('id')->get();
        if (!isset($is_approved_trans)) {
            $is_approved_trans = false;
        }
        $can_delete_comment = auth()->user()?->can('delete-comment');
        $can_edit_comment = auth()->user()?->can('edit-comment');
    @endphp

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.internal_comments')}}</h4>
        </div>
        <div class="card-body li-separated">
            @if (count($comments) > 0)
                @foreach($comments as $record)
                    <div class="media pb-1 @if($record->deleted_at) deleted-item @endif">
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
                            <p class="text-dark text-bold-600">{{ $record?->commenter?->full_name }}</p>
                            <ul class="list-inline-block mb-05">
                                <li class="text-muted x-small">{{ $record->updated_at ?? $record->created_at }}</li>
                                @if ($record->deleted_at)
                                    <li class="text-muted x-small">{{ __('content.deleted_at') }}: {{ $record->deleted_at }}</li>
                                @endif
                            </ul>

                            <p class="text-secondary m-0 text-wrap text-break x-small">{{ $record->comment }}</p>

                            @if ($record->attachment)
                                @php
                                    $path = $record->attachment;
                                    $d_path_extension = pathinfo($path, PATHINFO_EXTENSION);
                                    $path_src = asset('/storage/comments/'. $path);
                                    $modal_type = strtolower($d_path_extension) == 'pdf' ? 'pdf' : 'img';
                                @endphp

                                <a class="{{ $modal_type }}-viewer-modal small"
                                    href="#{{ $modal_type }}-viewer-modal"
                                    data-toggle='modal' data-asset-url="{{ $path_src }}">
                                    <i class="la la-paperclip"></i> {{ __('content.attachment') }}
                                </a>
                            @endif

                            <ul class="list-inline mb-0">
                                @if (!$record->deleted_at && $can_edit_comment  && !$is_approved_trans
                                    && (auth()->user()->id == $record->admin_user_id || auth()->user()->isAdmin()))
                                    <li class="mr-05">
                                        <a class="text-muted small" href="{{ route('comments.show', $record->id) }}">
                                            {{__('content.edit')}}
                                        </a>
                                    </li>
                                @endif

                                @if(!$record->commentLog->isEmpty() && count($record->commentLog) > 1)
                                    <li class="mr-05">
                                        <del>
                                            <a href="{{ route('show-comment-history', $record->id ) }}" class="text-muted small">
                                                {{ __('content.edited') }}
                                            </a>
                                        </del>
                                    </li>
                                @endif

                                @if (!$record->deleted_at && $can_delete_comment && !$is_approved_trans
                                    && (auth()->user()->id == $record->admin_user_id || auth()->user()->isAdmin()))
                                    <li class="mr-05">
                                        <a class="text-muted small confirmation_dialog" data-url="{{ route('comments.destroy', $record->id) }}" data-method="DELETE">
                                            {{__('content.delete') }}
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                @endforeach
            @endif

            @can('create-comment')
                @if (count($comments) == 0)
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

                <form class="form-horizontal mt-1" action="{{ route('comments.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        @csrf

                        <div class="form-group row {{ $errors->has('internal_comment') ? ' has-error' : '' }}">
                            <div class="col-12">
                                <input type="hidden" name="model_id" value="{{ $morphid }}"/>
                                <input type="hidden" name="model_type" value="{{ $morphClass }}"/>
                                <textarea value="{{ old('internal_comment') }}" name="internal_comment" class="form-control" rows="4" placeholder="{{__('content.write_comments')}}"></textarea>
                                @if ($errors->has('comment'))
                                    <span class="help-block">
                                        {{ $errors->first('internal_comment') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('attachment') ? ' has-error' : '' }}">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="la la-upload" aria-hidden="true"></i>
                                        </span>
                                    </div>
                                    <div class="custom-file">
                                        <input  name="attachment" type="file" class="custom-file-input" id="inputGroupCommentFile" aria-describedby="inputGroupCommentFile">
                                        <label class="custom-file-label mb-0" for="inputGroupCommentFile">{{ __('content.attachment') }}</label>
                                    </div>
                                    @if ($errors->has('attachment'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('attachment') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-12">
                                <button type="submit" class="btn btn-sm btn-dark btn-loading">{{ __('content.add_comment') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            @endcan
        </div>
    </div>
@endif
