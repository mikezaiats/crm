@if ($company_name)
    <footer class="footer footer-static footer-light navbar-border">
        <p class="clearfix blue-grey lighten-2 text-sm-center mb-0 px-2">
            <span class="float-md-left d-block d-md-inline-block float-md-right">
                &copy; {{__('content.copy_right_signature', ['date' => date("Y"), 'COMPANY_NAME' => $company_name])}}
            </span>
        </p>
    </footer>
@endif
