@extends('templates.crm.layout')
@section('content')

<section>
    <div class="row">
        <div class="col-12">
            <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible" role="alert">
                <span class="alert-icon"><i class="la la-info-circle"></i></span>
                <p class="mb-0">{!! __('content.import_campaigns_samples_note', ['url' => asset_local('/assets/csv/import-leads-sheets/CampaignLead.xlsx')]) !!}</p>
            </div>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.import')}}</h4>
                </div>

                <div class="card-content">
                    <div class="card-body">
                        <form id="edit-contacts" class="form-horizontal" action="{{ route('campaign-leads.import') }}" method="POST" enctype="multipart/form-data">
                            <div class="form-body">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}

                                <div class="form-group row {{ $errors->has('account_manager') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="account_manager">{{__('content.file')}}</label>
                                    <div class="col-md-9">
                                        <div class="custom-file">
                                            <input type="file" name="file" id="file" placeholder="{{ __('content.choose_file') }}" class="custom-file-input">
                                            <label class="custom-file-label" for="file">{{ __('content.choose_file') }}</label>
                                        </div>
                                        @if ($errors->any())
                                            <span class="help-block">
                                                @foreach ($errors->all() as $error)
                                                    <strong>{{ $error}}</strong>
                                                    <br>
                                                @endforeach
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <div class="form-group row">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.upload') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
