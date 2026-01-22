@extends('templates.crm.layout')
@section('content')

    @if ($tree)
        <organization-chart-viewer :value='@json($tree)'></organization-chart-viewer>
    @endif

@endsection
