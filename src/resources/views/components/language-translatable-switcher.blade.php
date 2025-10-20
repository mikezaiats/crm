<div>
    <div class="dropdown">
        <a id="LanguageNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
            <i class="la la-language la-2x align-middle mr-0"></i>

            <span class="font-weight-bold border-dashed">
                <span class="text-uppercase">{{  $model->locale ?? '' }}</span>
                {{__('content.translation')}}
            </span>
        </a>
        <span aria-labelledby="LanguageNav" class="dropdown-menu dropdown-menu-right mt-2">
            @foreach(supported_locales() as $key => $value)
                <a class="dropdown-item @if($key ==  $model->locale) active @endif" href="{{ route($routeName, [$model->id, $key]) }}">
                    {{ $value['name'] }}
                </a>
            @endforeach
        </span>
    </div>
</div>
