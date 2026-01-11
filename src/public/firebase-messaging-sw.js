importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js');

firebase.initializeApp({
    apiKey: "AIzaSyCP5ahvyjJxQuLU4cBz7uIvZaLXM-1_pkk",
    projectId: "notification-test-a0467",
    messagingSenderId: "62438406634",
    appId: "1:62438406634:web:e126b4c499d0633179da93",
});

const messaging = firebase.messaging();
messaging.setBackgroundMessageHandler(function({data:{title,body,icon}}) {
    return self.registration.showNotification(title,{body,icon});
});
