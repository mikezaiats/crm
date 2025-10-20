// checking if service workers and push are supported
$base_url = $('meta[name=base-url]').attr("content");
$public_key = $('meta[name=push-token]').attr("content");
$csrf_token = $('meta[name=csrf-token]').attr("content");

function initServiceWorker() {
    if (!"serviceWorker" in navigator) {
        //service worker isn't supported
        return;
    }

    //don't use it here if you use service worker
    //for other stuff.
    if (!"PushManager" in window) {
        //push isn't supported
        return;
    }
  
    //register the service worker
    navigator.serviceWorker.register("/js/pub/serviceworker.min.js")
    .then(function() {
        initPush();
    })
    .catch((err) => {
        console.log(err)
    });
}

function initPush() {
    if (!navigator.serviceWorker.ready) {
        return;
    }
    new Promise(function (resolve, reject) {
        const permissionResult = Notification.requestPermission(function (result) {
            resolve(result);
        });
   
        if (permissionResult) {
            permissionResult.then(resolve, reject);
        }
    })
    .then((permissionResult) => {
        if (permissionResult !== 'granted') {
            throw new Error('We weren\'t granted permission.');
        }
        subscribeUser();
    });
}

function subscribeUser() {
    // to check if a service worker is registered and active.
    navigator.serviceWorker.ready
    .then(function(registration) {
        const subscribeOptions = {
            userVisibleOnly: true,
            // convert our public key to appropriate format
            applicationServerKey: urlBase64ToUint8Array($public_key)
        };

        return registration.pushManager.subscribe(subscribeOptions);
    })
    .then((pushSubscription) => {
        storePushSubscription(pushSubscription);
    });
}

function storePushSubscription(pushSubscription) {
    fetch($base_url + '/store-push-notification', {
        method: 'POST',
        body: JSON.stringify(pushSubscription),
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-Token': $csrf_token
        }
    })
    .then((res) => {
        return res.json();
    })
    .then((res) => {
        console.log(res)
    })
    .catch((err) => {
        console.log(err)
    });
}

function urlBase64ToUint8Array(base64String) {
    var padding = '='.repeat((4 - base64String.length % 4) % 4);
    var base64 = (base64String + padding)
        .replace(/\-/g, '+')
        .replace(/_/g, '/');

    var rawData = window.atob(base64);
    var outputArray = new Uint8Array(rawData.length);

    for (var i = 0; i < rawData.length; ++i) {
        outputArray[i] = rawData.charCodeAt(i);
    }
    return outputArray;
}

$(document).ready(function() {
    initServiceWorker();
});
