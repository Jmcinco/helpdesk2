// Chat Widget JavaScript
let currentSessionId = null;
let lastMessageTime = null;
let pollInterval = null;

document.addEventListener('DOMContentLoaded', function() {
    const chatWidget = document.getElementById('chatWidget');
    const chatWidgetHeader = document.getElementById('chatWidgetHeader');
    const minimizeChat = document.getElementById('minimizeChat');
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const chatMessages = document.getElementById('chatMessages');

    // Minimize/Maximize chat
    minimizeChat.addEventListener('click', function(e) {
        e.stopPropagation();
        chatWidget.classList.toggle('minimized');
        const icon = this.querySelector('i');
        if (chatWidget.classList.contains('minimized')) {
            icon.classList.remove('fa-minus');
            icon.classList.add('fa-plus');
        } else {
            icon.classList.remove('fa-plus');
            icon.classList.add('fa-minus');
        }
    });

    // Expand chat when clicking header
    chatWidgetHeader.addEventListener('click', function() {
        if (chatWidget.classList.contains('minimized')) {
            chatWidget.classList.remove('minimized');
            minimizeChat.querySelector('i').classList.remove('fa-plus');
            minimizeChat.querySelector('i').classList.add('fa-minus');
        }
    });

    // Handle form submission
    chatForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        await sendMessage();
    });

    // Check for active session on load
    checkActiveSession();
});

async function checkActiveSession() {
    try {
        const response = await fetch('/helpdesk2/chat/active');
        const data = await response.json();
        
        if (data.success && data.session) {
            currentSessionId = data.session.session_id;
            lastMessageTime = new Date().toISOString();
            loadMessages();
            startPolling();
        }
    } catch (error) {
        console.error('Error checking active session:', error);
    }
}

async function sendMessage() {
    const chatInput = document.getElementById('chatInput');
    const message = chatInput.value.trim();
    
    if (message === '') return;

    // Start session if not started
    if (!currentSessionId) {
        await startSession();
        if (!currentSessionId) {
            addSystemMessage('Failed to start chat session. Please try again.');
            return;
        }
    }

    // Add message to UI immediately
    addMessage(message, true, 'You', new Date());
    chatInput.value = '';

    try {
        const response = await fetch('/helpdesk2/chat/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                session_id: currentSessionId,
                message: message,
                created_at: new Date().toISOString().slice(0, 19).replace('T', ' ')
            })
        });

        const data = await response.json();

        if (!data.success) {
            addSystemMessage('Failed to send message: ' + (data.message || 'Unknown error'));
        } else {
            // Start polling if not already polling
            if (!pollInterval) {
                startPolling();
            }
        }
    } catch (error) {
        console.error('Error sending message:', error);
        addSystemMessage('Failed to send message: ' + error.message);
    }
}

async function startSession() {
    try {
        const response = await fetch('/helpdesk2/chat/start', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({})
        });

        const data = await response.json();

        if (data.success) {
            currentSessionId = data.session_id;
            lastMessageTime = new Date().toISOString();
            addSystemMessage('Connected to support team');
        } else {
            addSystemMessage('Failed to start session: ' + (data.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error starting chat:', error);
        addSystemMessage('Failed to connect to support: ' + error.message);
    }
}

async function loadMessages() {
    if (!currentSessionId) return;

    try {
        const response = await fetch(`/helpdesk2/chat/messages/${currentSessionId}`);
        const data = await response.json();

        if (data.success && data.messages) {
            const chatMessages = document.getElementById('chatMessages');
            chatMessages.innerHTML = '';

            data.messages.forEach(msg => {
                const isSent = msg.sender_id == data.current_user_id;
                const senderName = isSent ? 'You' : `${msg.firstName} ${msg.lastName}`;
                addMessage(msg.message, isSent, senderName, new Date(msg.created_at));
            });
        }
    } catch (error) {
        console.error('Error loading messages:', error);
    }
}

function startPolling() {
    if (pollInterval) return;

    pollInterval = setInterval(async () => {
        if (!currentSessionId || !lastMessageTime) return;

        try {
            const response = await fetch('/helpdesk2/chat/poll', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    session_id: currentSessionId,
                    since: lastMessageTime
                })
            });

            const data = await response.json();

            if (data.success && data.messages && data.messages.length > 0) {
                data.messages.forEach(msg => {
                    const isSent = msg.sender_id == data.current_user_id;
                    const senderName = isSent ? 'You' : `${msg.firstName} ${msg.lastName}`;
                    addMessage(msg.message, isSent, senderName, new Date(msg.created_at));
                    lastMessageTime = msg.created_at;
                });
            }
        } catch (error) {
            console.error('Error polling messages:', error);
        }
    }, 2000); // Poll every 2 seconds
}

function addMessage(message, isSent, senderName, timestamp) {
    const chatMessages = document.getElementById('chatMessages');

    const messageDiv = document.createElement('div');
    messageDiv.className = `chat-message ${isSent ? 'sent' : 'received'}`;

    const senderSpan = document.createElement('div');
    senderSpan.className = 'message-sender';
    senderSpan.textContent = senderName;

    const bubbleDiv = document.createElement('div');
    bubbleDiv.className = 'message-bubble';
    bubbleDiv.textContent = message;

    const timeSpan = document.createElement('div');
    timeSpan.className = 'message-time';
    timeSpan.textContent = formatTime(timestamp);

    messageDiv.appendChild(senderSpan);
    messageDiv.appendChild(bubbleDiv);
    messageDiv.appendChild(timeSpan);

    chatMessages.appendChild(messageDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function addSystemMessage(message) {
    const chatMessages = document.getElementById('chatMessages');

    const messageDiv = document.createElement('div');
    messageDiv.className = 'text-center text-muted my-2';
    messageDiv.innerHTML = `<small><i class="fas fa-info-circle"></i> ${message}</small>`;

    chatMessages.appendChild(messageDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function formatTime(date) {
    const d = new Date(date);
    const hours = d.getHours().toString().padStart(2, '0');
    const minutes = d.getMinutes().toString().padStart(2, '0');
    return `${hours}:${minutes}`;
}

