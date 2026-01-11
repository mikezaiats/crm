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

        <div class="card-content card-filters collapse {{ collapsed_filter() }} ">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('voip-extensions.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" class="form-control" name="extension"
                                value="{{ $request->extension ?? '' }}"
                                placeholder="{{ __('content.extension') }}" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('voip-extensions.index') }}">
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
            <h4 class="card-title">{{ __('content.extensions') }}</h4>
            <div class="heading-elements">
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.extension') }}</th>
                                <th>{{ __('content.caller_id_name') }}</th>
                                <th>{{ __('content.caller_id_number') }}</th>
                                <th>{{ __('content.group') }}</th>
                                <th>{{ __('content.enabled') }}</th>
                                <th>{{ __('content.recording') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($extentions) > 0)
                                @php $counter = ($extentions->currentpage()-1) * $extentions->perpage() + 1; @endphp
                                @foreach ($extentions as $extention)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $extention->extension == '' ? '-' : $extention->extension }}
                                        </td>
                                        <td>{{ $extention->effective_caller_id_name == '' ? '-' : $extention->effective_caller_id_name }}
                                        </td>
                                        <td>{{ $extention->outbound_caller_id_number == '' ? '-' : $extention->outbound_caller_id_number }}
                                        </td>
                                        <td>{{ $extention->call_group == '' ? '-' : $extention->call_group }}
                                        </td>
                                        <td>{{ $extention->user_record == '' ? '-' : $extention->user_record }}
                                        </td>
                                        <td>{{ $extention->enabled == '' ? '-' : $extention->enabled }}</td>
                                        <td>
                                            <a class="btn btn-sm btn-warning" data-placement="top"
                                                data-title="tooltip" title="{{ __('content.show') }}"
                                                href="{{ route('voip-extensions.show', $extention->extension) }}"><i
                                                    class="la la-eye text-white"></i></a>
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
                    @include('templates.pub.paginator', ['model' => $extentions])
                </div>
            </div>
        </div>
    </div>

@endsection
