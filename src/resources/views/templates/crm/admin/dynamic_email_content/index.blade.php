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
                <form class="form-horizontal" action="{{ route('dynamic-email-contents.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <input type="text" value="{{ $request->get('subject') ?? '' }}" name="subject" placeholder="{{ __('content.subject') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('dynamic-email-contents.index') }}">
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
			<h4 class="card-title">{{ __('content.email') }} {{ __('content.contents') }}</h4>
			<div class="heading-elements">
				@can('view-dynamic_email_tags')
					<a class="btn btn-dark" href="{{ route('dynamic-email-tags.index') }}"><i class="las la-hashtag"></i>
						<span class="d-lg-inline-block d-none">{{ __('content.dynamic_email_tags') }}</span>
					</a>
				@endcan

				@can('view-dynamic_email_templates')
					<a class="btn btn-dark" href="{{ route('dynamic-email-templates.index') }}"><i class="las la-at"></i>
						<span class="d-lg-inline-block d-none">{{ __('content.dynamic_email_templates') }}</span>
					</a>
				@endcan

				@can('create-dynamic_email_contents')
					<a class="btn btn-success" href="{{ route('dynamic-email-contents.create') }}"><i class="la la-plus"></i>
						<span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.subject') }}</th>
                                <th>{{ __('content.content') }}</th>
                                <th>{{ __('content.template') }}</th>
                                <th>{{ __('content.mail_key') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($contents->currentpage()-1) * $contents->perpage() + 1; @endphp
                            @forelse ($contents as $content)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $content->subject }}</td>
                                    <td>
                                        @if ($content->content)
                                            {{ __('content.set') }}
                                        @else
                                            <span class="text-warning">
                                                <i class="las la-exclamation-triangle"></i>
                                                <a class="dashed-border" href="{{ route('dynamic-email-contents.show', $content->id) }}">
                                                    {{ __('content.not_set') }}
                                                </a>
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $content->template?->title ?? __('content.not_set') }}</td>
                                    <td>{{ $content->mailKey->title ?? '-' }}</td>
                                    <td>{{ $content->created_at ?? '-' }}</td>
                                    <td>{{ $content->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('dynamic-email-contents.show', $content->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-dynamic_email_contents')
                                                        <a class="confirmation_dialog dropdown-item" data-url="{{ route('dynamic-email-contents.destroy', $content->id) }}" data-method="DELETE">
                                                            {{ __('content.delete') }}
                                                        </a>
                                                    @endcan
                                                </span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $contents])
                </div>
			</div>
		</div>
	</div>

@endsection
