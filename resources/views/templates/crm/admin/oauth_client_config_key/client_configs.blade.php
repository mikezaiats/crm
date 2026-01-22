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
                <form action="{{ route('oauth-client-config-keys.edit-client-keys' , ['client_id' => request('client_id')]) }}"
                    method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="type" class="form-control selectpicker"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.input_type') }}"
                                    title="{{ __('content.input_type') }}">
                                <option value="">{{ __('content.input_type') }}</option>
                                @foreach ($input_types as $value => $name)
                                    <option value="{{ $value }}"
                                            @if ($value == request('type')) selected @endif>{{ ucwords($name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="client_id" class="form-control selectpicker"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.oauth_clients') }}"
                                    title="{{ __('content.oauth_clients') }}">
                                <option value="">{{ __('content.oauth_client') }}</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}"
                                            @if ($client->id == request('client_id')) selected @endif>{{ ucwords($client->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('oauth-client-config-keys.edit-client-keys' , ['client_id' => request('client_id')]) }}">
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
            <h4 class="card-title">{{ __('content.oauth_client_config_keys') }}</h4>

            <div class="heading-elements">
                @can('update-client-keys-oauth_client_config_key')
                    <button class="btn btn-sm btn-success" type="submit" form="update-client-keys">
                        <span>{{ __('content.update') }}</span>
                    </button>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <form id="update-client-keys"
                            enctype="multipart/form-data"
                            method="POST"
                            action="{{route('oauth-client-config-keys.update-client-keys' , ['id' => request('client_id')])}}">
                        @csrf
                        <table class="table ">
                            <tbody>
                                @if (count($configKeys) > 0)
                                    @foreach ($configKeys as $group => $keys)
                                        <tr>
                                            <td colspan="4" class="text-center bg-dark">
                                                <h5 class="mb-0 text-white fw-bold">
                                                    {{ __('content.' . $group) . ' ' . __('content.configurations') }}
                                                </h5>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <table class="table table-hover configs-table">
                                                    <thead>
                                                    <tr>
                                                        <th class="w-5">#</th>
                                                        <th class="w-40">{{ __('content.name') }}</th>
                                                        <th class="w-40">{{ __('content.key') }}</th>
                                                        <th class="w-50">{{ __('content.value') }}</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($keys as $key)
                                                            @php $value = $key->clients->firstWhere('id' , request('client_id'))?->pivot?->value @endphp
                                                            <tr>
                                                                <td>{{ $key->id }}</td>
                                                                <td>{{ $key->name }}</td>
                                                                <td>{{ $key->slug }}</td>
                                                                <td>
                                                                    @switch($key->type)
                                                                        @case('field-checkbox')
                                                                            <div
                                                                                class="custom-control custom-checkbox">
                                                                                <input name="values[{{$key->id}}]"
                                                                                        value="true"
                                                                                        @checked(old("values.$key->id" , $value)  == 'true')
                                                                                        type="checkbox"
                                                                                        class="custom-control-input"
                                                                                        id="values_{{$key->id}}">

                                                                                <label class="custom-control-label"
                                                                                        for="values_{{$key->id}}"></label>
                                                                            </div>
                                                                            @break
                                                                        @case('field-file')
                                                                            <div
                                                                                class="d-flex align-items-center pr-2">
                                                                                <input type="file"
                                                                                        id="values_{{$key->id}}"
                                                                                        name="values[{{$key->id}}]"
                                                                                        class="form-control h-100 col-9 mr-2">
                                                                                @php $img_path = asset('storage/uploads/'.$value); @endphp
                                                                                @if ($value)
                                                                                    <input type="hidden"
                                                                                            id="values_{{$key->id}}"
                                                                                            name="values[{{$key->id}}]"
                                                                                            value="{{ old("values.$key->id" , $value)}}"
                                                                                            class="form-control">

                                                                                    <div class="col-3">
                                                                                        <img src="{{ $img_path }}"
                                                                                                class="img-thumbnail w-100">
                                                                                    </div>

                                                                                @endif
                                                                            </div>
                                                                            @break
                                                                        @case('field-textarea')
                                                                        @case('field-wysiwyg')
                                                                            <textarea rows="5"
                                                                                id="values_{{$key->id}}"
                                                                                name="values[{{$key->id}}]"
                                                                                class="form-control @if ($key->type == 'field-wysiwyg') wysiwyg @endif">{{old("values.$key->id" , $value)}}</textarea>

                                                                            @break
                                                                        @case('field-mt-groups-select')
                                                                            @component('components.mt-group-select-component',[
                                                                                'id' => 'values_'.$key->id,
                                                                                'name' => 'values['.$key->id.']',
                                                                                'selected' => $value,
                                                                                ])
                                                                            @endcomponent
                                                                            @break
                                                                        @default
                                                                            <input type="text"
                                                                                id="values_{{$key->id}}"
                                                                                name="values[{{$key->id}}]"
                                                                                value="{{ old("values.$key->id" , $value)}}"
                                                                                class="form-control">
                                                                    @endswitch
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4">{{ __('content.no_data_available') }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
