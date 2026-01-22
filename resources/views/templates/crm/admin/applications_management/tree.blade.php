    @if ($tree)
        <organization-chart-viewer :value='@json($tree)'
            no-subordinates-translate="{{ __('content.no_subordinates') }}"></organization-chart-viewer>
    @endif
