// importScripts("https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js");
// importScripts("https://www.gstatic.com/firebasejs/10.8.0/firebase-messaging.js");

// firebase.initializeApp({
//     apiKey: "AIzaSyAKMA91lr9DCD8h8GYVtD66TnBsn6i2S6M",
//     authDomain: "focus-vim-407015.firebaseapp.com",
//     projectId: "focus-vim-407015",
//     storageBucket: "focus-vim-407015.appspot.com",
//     messagingSenderId: "869062552417",
//     appId: "1:869062552417:web:98c3dbada21fbd6d3e3320",
//     databaseURL: "...",
// });

// const messaging = firebase.messaging();

// messaging.setBackgroundMessageHandler(function (payload) {
//     const promiseChain = clients
//         .matchAll({
//             type: "window",
//             includeUncontrolled: true
//         })
//         .then(windowClients => {
//             for (let i = 0; i < windowClients.length; i++) {
//                 const windowClient = windowClients[i];
//                 windowClient.postMessage(payload);
//             }
//         })
//         .then(() => {
//             const title = payload.notification.title;
//             const options = {
//                 body: payload.notification.score
//             };
//             return registration.showNotification(title, options);
//         });
//     return promiseChain;
// });
// self.addEventListener('notificationclick', function (event) {
//     console.log('notification received: ', event)
// });