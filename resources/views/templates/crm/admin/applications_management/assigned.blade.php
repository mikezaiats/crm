@extends('templates.crm.layout')
@section('content')

    @php $day_param_exist = \Request::exists('day') @endphp
    @php $month_param_exist = \Request::exists('acquisition-month') @endphp

     @canany(['daily-kpi-acquisition_report', 'monthly-kpi-acquisition_report'])
         <div class="card">
             <div class="card-header pb-0">
                 <h4 class="card-title mb-xl-0 mb-2">{{ __('content.kpis') }}</h4>
             </div>
             <div class="card-content">
                 <div class="card-body tab-dark">
                     <ul class="nav nav-tabs nav-underline no-hover-bg nav-justified">
                         @can('daily-kpi-acquisition_report')
                             <li class="nav-item">
                                 <a class="nav-link {{ $day_param_exist ? 'active' : ( $month_param_exist ? '' : 'active' ) }}" id="daily-tab" data-toggle="tab" href="#dailyTab" aria-controls="dailyTab" aria-expanded="true">{{__('content.daily')}}</a>
                             </li>
                         @endcan
                         @can('monthly-kpi-acquisition_report')
                             <li class="nav-item">
                                 <a class="nav-link {{ $month_param_exist ? 'active' : '' }}" id="monthly-tab" data-toggle="tab" href="#monthlyTab" aria-controls="monthlyTab" aria-expanded="false">{{__('content.monthly')}}</a>
                             </li>
                         @endcan
                     </ul>
                     <div class="tab-content pt-1">
                         @can('daily-kpi-acquisition_report')
                             <div role="tabpanel" class="tab-pane {{ $day_param_exist ? 'active':  ( $month_param_exist ? '' : 'active' ) }}" id="dailyTab" aria-labelledby="active-tab32" aria-expanded="true">
                                 @include('templates.crm.admin.dashboard.partials.acquisition_daily_kpi')
                             </div>
                         @endcan

                         @can('monthly-kpi-acquisition_report')
                             <div class="tab-pane {{ $month_param_exist ? 'active' : '' }} " id="monthlyTab" role="tabpanel" aria-labelledby="monthly-tab" aria-expanded="false">
                                 @include('templates.crm.admin.dashboard.partials.acquisition_monthly_kpi')
                             </div>
                         @endcan
                     </div>
                 </div>
             </div>
         </div>
     @endcanany

    @can('kpi-retention_report')
        @include('templates.crm.admin.dashboard.partials.retention_kpi')
    @endcan

    @canany(['persian-retention-role' , 'persian-kpis'])
        @include('templates.crm.admin.dashboard.partials.kpis.retention-kpi')
    @endcan

    @canany(['persian-acquisition-role', 'persian-kpis'])
        @include('templates.crm.admin.dashboard.partials.kpis.acquisition-kpi')
    @endcan

    @livewire('recently-assigned-apps')

@endsection
