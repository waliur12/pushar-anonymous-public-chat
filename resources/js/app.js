import './bootstrap';

// Wait until DOM is loaded
document.addEventListener('DOMContentLoaded', () => {

    const messagesEl = document.getElementById('messages');
    const inputEl = document.getElementById('message');
    const buttonEl = document.getElementById('sendBtn');

    // function appendMessage(conversation) {
    //     const li = document.createElement('li');
    //     li.innerText = conversation.user + ': ' + conversation.message;
    //     messagesEl.appendChild(li);
    // }
    function appendMessage(conversation, isOwn = false) {
    const li = document.createElement('li');

    li.classList.add('message');
    li.classList.add(isOwn ? 'host' : 'guest');

    li.innerText = conversation.user + ': ' + conversation.message;

    messagesEl.appendChild(li);
}

    function clearMessages() {
        messagesEl.innerHTML = '';
    }

    // Load existing messages
    axios.get('/conversations')
        .then(res => {
            res.data.forEach(msg => appendMessage(msg));
        });

    // Send message
    buttonEl.addEventListener('click', () => {
        // axios.post('/conversations/store', {
        //     message: inputEl.value
        // }).then((res) => {
        //     appendMessage(res.data);
        //     inputEl.value = '';
        // });
        const msg = inputEl.value.trim();
        if (!msg) return;

        axios.post('/conversations/store', { message: msg }).then(res => {
            appendMessage(res.data, true); // 👈 mark as host
            inputEl.value = '';
        });
    });

    // // Echo listener
    // Echo.channel('public-chat')
    //     .listen('NewMessage', (e) => {
    //         console.log(e);
    //         appendMessage(e.conversation);
    //     });

    // Clear chat button
    clearBtn.addEventListener('click', () => {
        axios.post('/conversations/clear').then(() => {
            clearMessages();
        });
    });

    // Listen for new messages
    Echo.channel('public-chat')
        .listen('NewMessage', (e) => {
                 appendMessage(e.conversation, false); // 👈 guest
            })
        .listen('ClearChat', () => clearMessages()); // Listen for ClearChat event

});
