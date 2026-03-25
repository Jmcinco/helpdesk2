<!-- Chat Widget -->
<div id="chatWidget" class="chat-widget">
    <div class="chat-widget-header" id="chatWidgetHeader">
        <div class="d-flex align-items-center justify-content-between w-100">
            <div class="d-flex align-items-center">
                <i class="fas fa-comments me-2"></i>
                <span id="chatHeaderTitle">Support Chat</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success" id="chatStatus">Online</span>
                <button class="btn btn-sm btn-link text-white p-0" id="minimizeChat">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        </div>
    </div>
    
    <div class="chat-widget-body" id="chatWidgetBody">
        <div id="chatMessages" class="chat-messages">
            <div class="text-center text-muted py-4">
                <i class="fas fa-comments fa-3x mb-3"></i>
                <p>Start a conversation with our support team</p>
            </div>
        </div>
        
        <div class="chat-input-container">
            <form id="chatForm" class="d-flex gap-2">
                <input 
                    type="text" 
                    id="chatInput" 
                    class="form-control" 
                    placeholder="Type your message..." 
                    autocomplete="off"
                    required
                >
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.chat-widget {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 350px;
    max-height: 500px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 40px rgba(0,0,0,0.16);
    display: flex;
    flex-direction: column;
    z-index: 1000;
    transition: all 0.3s ease;
}

.chat-widget.minimized {
    max-height: 60px;
}

.chat-widget.minimized .chat-widget-body {
    display: none;
}

.chat-widget-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px;
    border-radius: 10px 10px 0 0;
    cursor: pointer;
    user-select: none;
}

.chat-widget-body {
    display: flex;
    flex-direction: column;
    height: 440px;
}

.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 15px;
    background: #f8f9fa;
}

.chat-message {
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
}

.chat-message.sent {
    align-items: flex-end;
}

.chat-message.received {
    align-items: flex-start;
}

.message-bubble {
    max-width: 70%;
    padding: 10px 15px;
    border-radius: 15px;
    word-wrap: break-word;
}

.chat-message.sent .message-bubble {
    background: #667eea;
    color: white;
    border-bottom-right-radius: 5px;
}

.chat-message.received .message-bubble {
    background: white;
    color: #333;
    border-bottom-left-radius: 5px;
}

.message-sender {
    font-size: 0.75rem;
    color: #6c757d;
    margin-bottom: 3px;
    padding: 0 5px;
}

.message-time {
    font-size: 0.7rem;
    color: #6c757d;
    margin-top: 3px;
    padding: 0 5px;
}

.chat-input-container {
    padding: 15px;
    background: white;
    border-top: 1px solid #dee2e6;
    border-radius: 0 0 10px 10px;
}

.chat-input-container input {
    border-radius: 20px;
}

.chat-input-container button {
    border-radius: 50%;
    width: 40px;
    height: 40px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Scrollbar styling */
.chat-messages::-webkit-scrollbar {
    width: 6px;
}

.chat-messages::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.chat-messages::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
}

.chat-messages::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>

