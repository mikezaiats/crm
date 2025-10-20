<form @cannot('access-user-account') wire:submit.prevent=""  @endcannot class="form-horizontal" enctype="multipart/form-data" action="{{ route('store-corporate-documents') }}" method="POST">
    <div class="form-body">
        {{ method_field('PUT') }}
        {{ csrf_field() }}
        @include('templates.crm.partials.corporate-documents-form')
    </div>
</form>
