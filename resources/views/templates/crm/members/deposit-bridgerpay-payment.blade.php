@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <section class="jumbotron mb-0 rounded-0">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <script src="{{ $cashier_url }}/cashier" data-cashier-key="{{ $cashier_key }}"   data-cashier-token="{{ $cashier_token }}"></script>
                </div>
            </div>
        </div>
    </section>

@endsection
