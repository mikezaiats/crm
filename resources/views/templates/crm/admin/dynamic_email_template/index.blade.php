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

            <form class="form-horizontal" action="{{ route('dynamic-email-templates.index') }}" method="GET" class="form-horizontal">
                <div class="form-group row mb-0">
                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                        <input type="text" value="{{ $request->get('title') ?? '' }}" name="title" placeholder="{{ __('content.title') }}" class="form-control" />
                    </div>

                </div>
                <div class="form-group row mb-0">
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                            <i class="la la-search"></i> {{ __('content.search') }}
                        </button>
                        <a class="btn btn-outline-danger btn-loading" href="{{ route('dynamic-email-templates.index') }}">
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
        <h4 class="card-title">{{ __('content.email') }} {{ __('content.templates') }}</h4>
        <div class="heading-elements">
            @can('create-dynamic_email_templates')
            	<a class="btn btn-success" href="{{ route('dynamic-email-templates.create') }}"><i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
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
                            <th>{{ __('content.banner') }}</th>
                            <th>{{ __('content.title') }}</th>
                            <th>{{ __('content.description') }}</th>
                            <th>{{ __('content.status') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.updated_at') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($templates as $template)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>

                            <td style="min-width:100px">
                                @php
                                $bg_postion = $template->banner_id ? 'background-position: top;' : 'background-position: center;';
                                $bgImg = asset($template->banner_id ? 'storage/dynamic-email-templates/' . $template->banner_id : 'templates/crm/default/imgs/campaign/image-placeholder.png');
                                @endphp
                                <a class='img-viewer-modal thumbnail' href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $bgImg }}">
                                    <span class="bg-image" style="{{ $bg_postion }} height: 5rem ; background-image:url('{{ $bgImg }}')"></span>
                                </a>
                            </td>
                            <td>{{ $template->title }}</td>
                            </td>
                            <td>{{ $template->description ?? '-' }}</td>
                            <td>
                                @if($template->status == 1)
                                <span class="badge badge-success">{{ __('content.active') }}</span>
                                @else
                                <span class="badge badge-danger">{{ __('content.status_inactive') }}</span>
                                @endif
                            </td>
                            <td>{{ $template->created_at ?? '-' }}</td>
                            <td>{{ $template->updated_at ?? '-' }}</td>
                            <td>
                                <div class="dropdown">
                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                        <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                    </a>
                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('dynamic-email-templates.show', $template->id) }}">
                                            {{ __('content.show') }}
                                        </a>
                                        @can('delete-dynamic_email_templates')
                                        <a class="confirmation_dialog dropdown-item" data-url="{{ route('dynamic-email-templates.destroy', $template->id) }}" data-method="DELETE">
                                            {{ __('content.delete') }}
                                        </a>
                                        @endcan
                                    </span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8">{{ __('content.no_data_available') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                @include('templates.pub.paginator', ['model' => $templates])
            </div>
        </div>
    </div>
</div>

@endsection
