@extends('templates.crm.members.deposit-layout')
@section('content')

    <div class="row h-100">
        <div class="col-md-12 text-center my-auto">
            <div class="mb-2">
                <i class="spinner la la-sync la-6x"></i>
            </div>
            <h3>{{__('content.redirected_soon_wait')}}</h3>
            <form class="post-redirect-form" id="hidden-form" method="POST" action="{{$redirect_url}}">
                @foreach($data as $key => $value)
                    <input type="hidden" name="{{$key}}" value="{{$value}}"/>
                @endforeach
            </form>
            <script type="application/javascript"> $( ".post-redirect-form" ).first().submit();</script>
        </div>
    </div>

@endsection
