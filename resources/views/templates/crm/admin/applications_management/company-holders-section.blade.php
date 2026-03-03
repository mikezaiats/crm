<section id="company-holders">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.company_holders') }}</h4>
                    <div class="heading-elements">
                        @can('create-company_holder')
                            <a class="btn btn-success"
                                href="{{ route('company-holders.create', ['company_id' => $company->id]) }}"><i
                                    class="la la-plus"></i> <span
                                    class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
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
                                        <th>{{ __('content.name') }}</th>
                                        <th>{{ __('content.gender') }}</th>
                                        <th>{{ __('content.email') }}</th>
                                        <th>{{ __('content.country') }}</th>
                                        <th>{{ __('content.birthdate') }}</th>
                                        <th>{{ __('content.created_at') }}</th>
                                        @canany(['view-company_holder', 'delete-company_holder'])
                                            <th>{{ __('content.action') }}</th>
                                        @endcanany
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($company_holders) > 0)
                                        @php $counter = 1; @endphp
                                        @foreach ($company_holders as $company_holder)
                                            @php
                                                $company_holder = $company_holder->user ?? $company_holder;
                                                try {
                                                        $company_holder->load('country');
                                                    } catch (\Throwable $th) {}
                                            @endphp
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td>{{ $company_holder->name ?? $company_holder->first_name . ' ' . $company_holder->last_name ?? '-' }}
                                                </td>
                                                <td>{{ $company_holder->gender->name ?? '-' }}</td>
                                                <td>{{ $company_holder->email ?? '-' }}</td>
                                                <td>{{ $company_holder->country->name ?? '-' }}</td>
                                                <td>{{ $company_holder->birthdate ?? '-' }}</td>
                                                <td>{{ $company_holder->created_at ?? '-' }}</td>
                                                @canany(['view-company_holder', 'delete-company_holder'])
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                            </a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                @can('view-company_holder')
                                                                    <a class="dropdown-item"
                                                                        href="{{ $company_holder->application_id ? route('manage-applications.show', [$company_holder->application_id, 'profile-information']) : route('company-holders.show', $company_holder->id) }}">
                                                                        {{ __('content.show') }}
                                                                    </a>
                                                                @endcan

                                                                @can('delete-company_holder')
                                                                    <a class="dropdown-item confirmation_dialog"
                                                                        data-url="{{ route('company-holders.destroy', $company_holder->id) }}"
                                                                        data-method="DELETE">
                                                                        {{ __('content.delete') }}
                                                                    </a>
                                                                @endcan
                                                            </span>
                                                        </div>
                                                    </td>
                                                @endcanany
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td
                                                colspan="@canany(['view-company_holder', 'delete-company_holder']) 8 @else 7 @endcanany">
                                                {{ __('content.no_data_available') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
