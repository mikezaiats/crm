@extends('templates.site.external')

@section('content')
    <div class="container" dir="ltr">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-12">
                <div class="card shadow-sm">
                    <div class="card-body p-4" style="text-align: left">
                        <h4 class="font-weight-bold mb-1">Fix SharePoint URL</h4>
                        <p class="text-muted mb-4">Paste your broken SharePoint link below to get the updated URL.</p>

                        <div class="form-group">
                            <textarea
                                id="old-url"
                                class="form-control"
                                placeholder="Paste the old SharePoint URL here"
                                rows="4"
                                autocomplete="off"
                            ></textarea>
                        </div>

                        <button id="fix-btn" class="btn btn-primary btn-block mb-3">Fix URL</button>

                        <div id="error-msg" class="alert alert-danger d-none" role="alert"></div>

                        <div id="result-area" class="d-none">
                            <div class="form-group">
                                <label class="text-muted small mb-1">Fixed URL</label>
                                <textarea id="new-url" class="form-control" rows="4" readonly></textarea>
                            </div>
                            <div class="d-flex" style="gap: 0.5rem;">
                                <button id="copy-btn" class="btn btn-outline-secondary flex-fill">Copy</button>
                                <button id="open-btn" class="btn btn-success flex-fill">Open in new tab</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    (function () {
        var oldInput   = document.getElementById('old-url');
        var fixBtn     = document.getElementById('fix-btn');
        var errorMsg   = document.getElementById('error-msg');
        var resultArea = document.getElementById('result-area');
        var newUrl     = document.getElementById('new-url');
        var copyBtn    = document.getElementById('copy-btn');
        var openBtn    = document.getElementById('open-btn');

        function showError(msg) {
            errorMsg.textContent = msg;
            errorMsg.classList.remove('d-none');
            resultArea.classList.add('d-none');
        }

        function hideError() {
            errorMsg.classList.add('d-none');
            errorMsg.textContent = '';
        }

        fixBtn.addEventListener('click', function () {
            var value = oldInput.value.trim();

            if (!value) {
                showError('Please paste a URL first.');
                return;
            }

            try {
                new URL(value.match(/^https?:\/\//i) ? value : 'https://' + value);
            } catch (e) {
                showError('The text you pasted does not appear to be a valid URL.');
                return;
            }

            if (value.indexOf('_ingotbrokers_com') === -1) {
                showError('The URL is not a valid SharePoint URL.');
                return;
            }

            var fixed = value.split('_ingotbrokers_com').join('_ingot_io');

            hideError();
            newUrl.value = fixed;
            resultArea.classList.remove('d-none');
        });

        copyBtn.addEventListener('click', function () {
            var original = copyBtn.textContent;

            function onCopied() {
                copyBtn.textContent = 'Copied!';
                setTimeout(function () {
                    copyBtn.textContent = original;
                }, 2000);
            }

            if (navigator.clipboard) {
                navigator.clipboard.writeText(newUrl.value).then(onCopied);
            } else {
                newUrl.select();
                document.execCommand('copy');
                onCopied();
            }
        });

        openBtn.addEventListener('click', function () {
            var url = newUrl.value.trim();
            if (!/^https?:\/\//i.test(url)) {
                url = 'https://' + url;
            }
            window.open(url, '_blank', 'noopener,noreferrer');
        });
    })();
</script>
@endsection
