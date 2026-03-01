@php
    $morphClass = $comments->getMorphClass();
    $morphid = $comments->getParentKey();
    $comments = $comments->latest('id')->get();
    $comments_action_types = \App\Models\Comment::$comments_action_types;
@endphp

<div class="row">
    <div class="col-12">
        @if(auth()->user()?->can('create-comment'))
            <div class="card">
                <div class="card-body">
                    <form class="form-horizontal" action="{{ route('comments.store') }}" method="POST" enctype="multipart/form-data">
                        <div class="form-body">
                            @csrf
                            <div class="form-group row">
                                <div class="col-12">
                                    @if(isset($comments_action_types))
                                        <input id="actionTypeSetter" type="hidden" name="action_type" value="">
                                        @foreach($comments_action_types as $id => $array)
                                            <a onclick="setActionType('{{$id}}' , '{{__('content.trans_template') }} {{__('content.' . $array['type_trans'])}}')" href="javascript:void(0)"  
                                                class="btn btn-dark btn-sm" data-title="tooltip"  data-placement="top" title="{{__('content.' . $array['type_trans'])}}">
                                                <i class="{{$array['class']}} la-2x font-widht-bold"></i>
                                            </a>
                                        @endforeach
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('internal_comment') ? ' has-error' : '' }}">
                                <div class="col-12">
                                    <input type="hidden" name="model_id" value="{{ $morphid }}"/>
                                    <input type="hidden" name="model_type" value="{{ $morphClass }}"/>
                                    <textarea id="commentArea" name="internal_comment" class="form-control" rows="4" placeholder="{{__('content.write_comments')}}"></textarea>
                                    <script>
                                        $('#commentArea').html('{{ old("internal_comment") }}')
                                    </script>
                                    @if ($errors->has('internal_comment'))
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
                                            <input  name="attachment" type="file" class="custom-file-input" id="inputGroupFilCv" aria-describedby="inputGroupFilCv">
                                            <label class="custom-file-label mb-0" for="inputGroupFilCv">{{ __('content.attachment') }}</label>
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
                </div>
            </div>
        @endif
    </div>

    @if (count($timeline) > 0)
        <div class="col-12">
            @foreach($timeline as $item)
                <div class="card mb-05">
                    <div class="card-content">
                        <div class="card-body">
                            <div class="media-list media-bordered">
                                <div class="media p-0">
                                    <span class="media-left align-self-center">
                                        @if(isset($comments_action_types[$item['action_type']]['class']))
                                            <i class="la-3x {{$comments_action_types[$item['action_type']]['class']}}"></i>
                                        @elseif (isset($item['direction']))
                                            <img class="filter-invert" style="width: 35px" src="{{ asset_local('templates/crm/partials/imgs/ziwo_voip/' .$item['direction']. '.svg') }}"/>
                                        @else
                                            <i class="las la-comment la-3x font-widht-bold"></i>
                                        @endif
                                    </span>
                                    <div class="media-body break-word">
                                        @isset($item['comment'])
                                            <p>{!! $item['comment'] !!}</p>
                                        @endisset

                                        @if(!empty($item['attachment']))
                                            @php
                                                $path = $item['attachment'];
                                                $path_extension = substr($path, -3);
                                                $path_src = asset('/storage/comments/'. $path);
                                            @endphp

                                            @if ($path_extension == "pdf" || $path_extension == "PDF")
                                                <a class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                    <p> <i class="las la-paperclip"></i>  {{ __('content.attachment') }}</p>
                                                </a>
                                            @else
                                                <a class='img-viewer-modal d-block' href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                    <p><i class="las la-paperclip"></i>  {{ __('content.attachment') }}</p>
                                                </a>
                                            @endif
                                        @endif

                                        @isset($item['duration'])
                                            <span class="text-capitalize">
                                                @if ($item['status'] == 'answered')
                                                    @php $color='text-success' @endphp
                                                @elseif($item['status'] == 'failed')
                                                    @php $color='text-danger'@endphp
                                                @endif

                                                <span class="{{$color ?? ''}}">{{ $item['status'] }}</span>

                                                @if ($item['status'] == 'answered')
                                                - {{$item['duration']}} {{ __('content.seconds')}}
                                                @endif
                                            </span>
                                        @endisset

                                        <ul class="list-inline list-timeline-actions mb-0 x-small text-muted">
                                            @if (auth()->user()?->can('edit-comment')
                                                && array_key_exists('admin_user_id', $item)
                                                && $item['admin_user_id'] == auth()->user()?->id)
                                                <li>
                                                    <a class="dashed-border" href="{{ route('comments.edit', $item['id']) }}" title="{{ __('content.edit') }}">
                                                        {{ __('content.edit') }}
                                                    </a>
                                                </li>
                                            @endif

                                            @if(array_key_exists('comment_log', $item)
                                                && $item['comment_log']
                                                && count($item['comment_log']) > 1)
                                                <li>
                                                    <label for="comment_{{ $item['id'] }}"  data-html="true">
                                                        <del>
                                                            <a href="{{ route('show-comment-history', $item['id'] ) }}">
                                                                {{ __('content.edited') }}
                                                            </a>
                                                        </del>
                                                    </label>
                                                </li>
                                            @endif

                                            @if (auth()->user()?->can('delete-comment')
                                                && array_key_exists('admin_user_id', $item)
                                                && $item['admin_user_id'] == auth()->user()?->id)
                                                <li>
                                                    <a class="confirmation_dialog dashed-border" data-url="{{ route('comments.destroy', $item['id']) }}" data-method="DELETE" title="{{ __('content.delete') }}">
                                                        {{ __('content.delete') }}
                                                    </a>
                                                </li>
                                            @endif

                                            <li data-title="tooltip" data-placement="top" data-original-title="{{ $item['created_date'] }}">
                                                {{ $item['created_at'] }}
                                            </li>

                                            @isset($item['created_by'])
                                                <li class="text-secondary">
                                                    {{ __('content.by') }} {{$item['created_by']}}
                                                </li>
                                            @endisset
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        @if(auth()->user()?->cannot('create-comment'))
            <div class="card mb-05">
                <div class="card-content">
                    <div class="card-body">
                        <div class="media">
                            <div class="media-left pr-1">
                            <span class="avatar border rounded width-50 height-50">
                                <img class="rounded" src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}">
                            </span>
                            </div>
                            <div class="media-body text-wrap">
                                <p class="text-dark text-bold-600">INGOT Brokers</p>
                                <p>{{ __('content.no_comment') }}</p>

                                <ul class="list-inline-block mb-05">
                                    <li class="text-muted x-small">{{ date('Y-m-d H:i:s') }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>
