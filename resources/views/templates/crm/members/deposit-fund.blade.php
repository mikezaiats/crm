@extends('templates.crm.client-layout')
@section('content')

    @include('templates.crm.members.deposit-layout' , ['slug' => $slug])
    
@endsection
