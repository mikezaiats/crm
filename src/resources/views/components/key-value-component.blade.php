@php
    $defaultValues = old($name , ($defaultValues ?? []));
@endphp

<div class="form-group row">
    <label class="col-md-3 label-control"
           for="symbol_group_id">{{ $label }}</label>
    <div class="col-lg-9">
        @error($name)
        <span class="help-block">
               {{ $message }}
         </span>
        @enderror
        @if(!blank($defaultValues))
            @foreach($defaultValues as $row)
                <div class="input-group @if(!$loop->first) mt-1 @endif" id="keyValueRow">
                    <input type="text" name="{{$name}}[{{$loop->index + 1}}][key]" class="form-control mr-2"
                           placeholder="{{__('content.key')}}" value="{{$row['key']}}">
                    <input type="text" name="{{$name}}[{{$loop->index + 1}}][value]" class="form-control mr-1"
                           placeholder="{{__('content.value')}}" value="{{$row['value']}}">
                    <div class="input-group-append">
                        <button class="btn btn-danger"
                                id="DeleteRow"
                                type="button">
                            <i class="la la-trash"></i>
                        </button>
                    </div>
                </div>
            @endforeach
        @else
            <div class="input-group" id="keyValueRow">
                <input type="text" name="{{$name}}[1][key]" class="form-control mr-2"
                       placeholder="{{__('content.key')}}">
                <input type="text" name="{{$name}}[1][value]" class="form-control mr-1"
                       placeholder="{{__('content.value')}}">
                <div class="input-group-append">
                    <button class="btn btn-danger"
                            id="DeleteRow"
                            type="button">
                        <i class="la la-trash"></i>
                    </button>
                </div>
            </div>
        @endif
        <div id="newInputs"></div>
        <button id="rowAdder" type="button" class="btn btn-dark btn-sm mt-2">
            {{__('content.add_row')}}
            <i class="la la-plus"></i>
        </button>
    </div>
</div>

@section('scripts')
    <script type="text/javascript">
        var rowNumber =  $("div[id*='keyValueRow']").length;
        $("#rowAdder").click(function () {
            rowNumber++;
            newRowAdd =
                '<div class="input-group mt-1" id="keyValueRow">' +
                '<input type="text" name="config[' + rowNumber + '][key]" placeholder="' + '{{__('content.key')}}' + '" class="form-control mr-2">' +
                '<input type="text" name="config[' + rowNumber + '][value]" placeholder="' + '{{__('content.value')}}' + '" class="form-control mr-1">' +
                '<div class="input-group-append">' +
                '<button class="btn btn-danger" id="DeleteRow" type="button">' +
                '<i class="la la-trash"></i>' +
                '</button></div></div>';
            $('#newInputs').append(newRowAdd);
        });
        $("body").on("click", "#DeleteRow", function () {
            $(this).parents("#row").remove();
        })
    </script>
@endsection
