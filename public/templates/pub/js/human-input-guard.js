// Prevent tools like Fake Filler from filling form data automatically
document.addEventListener('DOMContentLoaded', init);

function init() {
    if (!isProd() || !isEnabledPage()) return;

    const selectState = new WeakMap();
    const checkboxState = new WeakMap();

    watchSelects(selectState);
    protectTextInputs();
    protectSelects(selectState);
    protectCheckboxes(checkboxState);
}

function isProd() {
    const env = document
        .querySelector('meta[name="environment"]')
        ?.getAttribute('content');

    return env === 'production' || env === 'prod' || env === 'stg-prod';
}

function isEnabledPage() {
    const pageUrl = document.
        querySelector('meta[name="current-url"]')
        ?.getAttribute('content');
    return pageUrl?.includes('open-account');
}

function isUntrusted(e) {
    return !e.isTrusted;
}

function watchSelects(selectState) {
    const remember = select => {
        if (!selectState.has(select)) {
            selectState.set(select, select.value);
        }
    };

    const observer = new MutationObserver(mutations => {
        for (const m of mutations) {
            for (const node of m.addedNodes) {
                if (node.nodeType !== 1) continue;

                if (node.tagName === 'SELECT') {
                    remember(node);
                }

                node.querySelectorAll?.('select').forEach(remember);
            }
        }
    });

    observer.observe(document.body, { childList: true, subtree: true });
}

function protectTextInputs() {
    document.addEventListener(
        'input',
        e => {
            const el = e.target;

            if (
                (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') &&
                !['checkbox', 'radio'].includes(el.type) &&
                isUntrusted(e)
            ) {
                el.value = '';
                el.dispatchEvent(new Event('change', { bubbles: true }));
            }
        },
        true
    );
}

function protectSelects(selectState) {
    document.addEventListener(
        'change',
        e => {
            const el = e.target;
            if (el.tagName !== 'SELECT') return;

            if (!selectState.has(el)) {
                selectState.set(el, el.value);
            }

            if (isUntrusted(e)) {
                el.value = selectState.get(el);
                e.preventDefault();
                e.stopImmediatePropagation();
            }
        },
        true
    );
}

function protectCheckboxes(checkboxState) {
    document.addEventListener(
        'change',
        e => {
            const el = e.target;
            if (el.tagName !== 'INPUT' || el.type !== 'checkbox') return;

            if (!checkboxState.has(el)) {
                checkboxState.set(el, el.checked);
            }

            if (isUntrusted(e)) {
                el.checked = checkboxState.get(el);
                e.preventDefault();
                e.stopImmediatePropagation();
            } else {
                checkboxState.set(el, el.checked);
            }
        },
        true
    );
}


// Password Toggle - is-password
function initPasswordToggle() {
    document
        .querySelectorAll('input.is-password:not([data-toggle-init])')
        .forEach(input => {
            if (!input.parentElement) return;

            input.dataset.toggleInit = 'true';
            input.parentElement.classList.add('position-relative');

            input.insertAdjacentHTML('afterend', `
                <button type="button" class="btn btn-link password-toggle-btn" tabindex="-1">
                    <i class="las la-eye"></i>
                </button>
            `);

            input.nextElementSibling.addEventListener('click', function () {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                this.innerHTML = isPassword
                    ? '<i class="las la-eye-slash"></i>'
                    : '<i class="las la-eye"></i>';
            });
        });
}

// Initial load
document.addEventListener('DOMContentLoaded', initPasswordToggle);

// Livewire navigation
document.addEventListener('livewire:navigated', initPasswordToggle);

// Livewire DOM updates
if (window.Livewire) {
    Livewire.hook('morph.updated', initPasswordToggle);
}
