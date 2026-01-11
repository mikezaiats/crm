document.addEventListener("DOMContentLoaded", function () {
    if (typeof turnstile !== 'undefined') {
        initTurnstile();
    } else {
        window.onloadTurnstileCallback = initTurnstile;
    }
});

function initTurnstile() {
    let turnstileElement = document.querySelector("[x-ref='turnstile']");
    if (!turnstileElement) return;

    let inputName = turnstileElement.getAttribute("data-input-name");

    let options = {
        sitekey: turnstileElement.getAttribute("data-sitekey"),
        callback: function (token) {
            Livewire.find(turnstileElement.closest("[wire\\:id]").getAttribute("wire:id"))
                .set(inputName, token);
        },
        errorCallback: function () {
            Livewire.find(turnstileElement.closest("[wire\\:id]").getAttribute("wire:id"))
                .set(inputName, null);
        }
    };

    turnstile.render(turnstileElement, options);
}

window.resetCaptcha = function () {
    let turnstileElement = document.querySelector("[x-ref='turnstile']");
    if (turnstileElement) {
        turnstile.reset(turnstileElement);
    }
};

window.addEventListener('reset-captcha', () => resetCaptcha());
