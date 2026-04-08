<!DOCTYPE html>
<html>

<head>
    <title>Chat</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])
    <style>
    body {
        font-family: Arial, sans-serif;
        max-width: 600px;
        margin: 50px auto;
    }

    /* #messages {
        list-style: none;
        padding: 0;
        border: 1px solid #ddd;
        min-height: 200px;
        max-height: 400px;
        overflow-y: auto;
        margin-bottom: 20px;
        border-radius: 5px;
        padding: 10px;
        background-color: #f9f9f9;
    } */


     #messages {
        list-style: none;
        padding: 10px;
        border: 1px solid #ddd;
        height: 300px;
        overflow-y: auto;
        background: #f9f9f9;
    }

    /* #messages li {
        padding: 5px 10px;
        margin-bottom: 5px;
        border-radius: 4px;
        background-color: #e1f5fe;
    } */

    input#message {
        padding: 10px;
        width: calc(100% - 140px);
        border-radius: 5px;
        border: 1px solid #ccc;
        margin-right: 10px;
    }

    button {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
        transition: all 0.2s ease;
        margin-right: 5px;
    }

    button#sendBtn {
        background-color: #4caf50;
        color: white;
    }

    button#sendBtn:hover {
        background-color: #45a049;
    }

    button#clearBtn {
        background-color: #f44336;
        color: white;
    }

    button#clearBtn:hover {
        background-color: #d32f2f;
    }

    .message {
        padding: 8px 12px;
        margin-bottom: 8px;
        border-radius: 10px;
        max-width: 70%;
        clear: both;
    }

    /* 👤 Host (you) */
    .host {
        background: linear-gradient(#aa00ff calc(100vh - 455px + 48px), #0070f6 calc(100% - 56px), #0070f6);
        color: #fff;
        margin-left: auto;
        text-align: right;
    }

    /* 👥 Others */
    .guest {
        background-color: #F0F0F0;
        color: #080809;
        margin-right: auto;
        text-align: left;
    }
</style>
</head>

<body>

    <h2>Public Chat</h2>

    <ul id="messages"></ul>

    <div style="display: flex; align-items: center; margin-top: 10px;">
    <input type="text" id="message" placeholder="Type a message">
    <button id="sendBtn">Send</button>
    <button id="clearBtn">Clear</button>
    </div>
    {{-- @vite(['resources/js/app.js']) --}}
    <script>
        // let messages = document.getElementById('messages');

    // function appendMessage(conversation) {
    //     let li = document.createElement('li');
    //     li.innerText = conversation.user + ': ' + conversation.message;
    //     messages.appendChild(li);
    // }

    // function sendMessage() {
    //     let message = document.getElementById('message').value;

    //     axios.post('/conversations/store', {
    //         message: message
    //     }).then(() => {
    //         document.getElementById('message').value = '';
    //     });
    // }

    // // Load old messages
    // axios.get('/conversations')
    //     .then(res => {
    //         res.data.forEach(msg => appendMessage(msg));
    //     });

    // // Listen for realtime messages
    // Echo.channel('public-chat')
    //     .listen('NewMessage', (e) => {
    //         appendMessage(e.conversation);
    //     });
    </script>

</body>

</html>
