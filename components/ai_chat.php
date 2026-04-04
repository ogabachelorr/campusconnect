<?php
// Ensure this snippet only appears for students
if (isset($_SESSION['role']) && $_SESSION['role'] === 'student') :
?>
<style>
/* 2026 AI Chat Widget Styles */
.ai-chat-widget {
    position: fixed;
    bottom: 30px;
    right: 30px;
    z-index: 9999;
    font-family: 'Outfit', sans-serif;
}

.ai-chat-btn {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    box-shadow: 0 10px 25px rgba(129, 140, 248, 0.4), var(--shadow-lg);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 2px solid rgba(255, 255, 255, 0.2);
}

.ai-chat-btn:hover {
    transform: scale(1.1) translateY(-5px);
    box-shadow: 0 15px 35px rgba(167, 139, 250, 0.6);
}

.ai-chat-btn i {
    font-size: 28px;
    color: white;
    animation: floatingIcon 3s infinite ease-in-out;
}

@keyframes floatingIcon {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-3px); }
}

.ai-chat-window {
    position: absolute;
    bottom: 85px;
    right: 0;
    width: 380px;
    height: 550px;
    background: rgba(15, 23, 42, 0.85);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 24px;
    box-shadow: var(--shadow-lg), 0 0 40px rgba(129, 140, 248, 0.2);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    transform: scale(0.9) translateY(20px);
    opacity: 0;
    pointer-events: none;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    transform-origin: bottom right;
}

.ai-chat-window.active {
    transform: scale(1) translateY(0);
    opacity: 1;
    pointer-events: all;
}

.ai-chat-header {
    background: linear-gradient(135deg, rgba(129, 140, 248, 0.2) 0%, rgba(167, 139, 250, 0.1) 100%);
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.ai-chat-header h3 {
    color: white;
    font-size: 16px;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.ai-chat-header h3 i {
    color: var(--primary);
}

.ai-close-btn {
    background: none;
    border: none;
    color: var(--text-muted);
    font-size: 20px;
    cursor: pointer;
    transition: color 0.3s;
}

.ai-close-btn:hover { color: var(--danger); }

.ai-chat-messages {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.chat-bubble {
    max-width: 85%;
    padding: 12px 16px;
    border-radius: 18px;
    font-size: 14px;
    line-height: 1.5;
    animation: fadeIn 0.3s ease;
}

.chat-bot {
    background: rgba(129, 140, 248, 0.15);
    color: #e2e8f0;
    align-self: flex-start;
    border-bottom-left-radius: 4px;
    border: 1px solid rgba(129, 140, 248, 0.2);
}

.chat-user {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
    align-self: flex-end;
    border-bottom-right-radius: 4px;
    box-shadow: 0 4px 10px rgba(129, 140, 248, 0.3);
}

.ai-typing {
    display: flex;
    gap: 5px;
    padding: 15px;
    align-self: flex-start;
}

.ai-typing span {
    width: 6px;
    height: 6px;
    background: var(--primary);
    border-radius: 50%;
    animation: typing 1.4s infinite ease-in-out both;
}
.ai-typing span:nth-child(1) { animation-delay: -0.32s; }
.ai-typing span:nth-child(2) { animation-delay: -0.16s; }
@keyframes typing {
    0%, 80%, 100% { transform: scale(0); }
    40% { transform: scale(1); }
}

.ai-chat-input-area {
    padding: 15px 20px;
    background: rgba(255, 255, 255, 0.02);
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    display: flex;
    gap: 12px;
}

.ai-chat-input-area input {
    flex: 1;
    background: rgba(15, 23, 42, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: white;
    padding: 12px 18px;
    border-radius: 20px;
    font-size: 14px;
    margin-bottom: 0;
    transition: all 0.3s;
}

.ai-chat-input-area input:focus {
    outline: none;
    border-color: var(--primary);
    background: rgba(15, 23, 42, 0.8);
}

.ai-chat-send {
    background: var(--primary);
    color: white;
    border: none;
    border-radius: 50%;
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
}

.ai-chat-send:hover {
    background: var(--accent);
    transform: scale(1.05);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<div class="ai-chat-widget">
    <div class="ai-chat-window" id="aiChatWindow">
        <div class="ai-chat-header">
            <h3><i class="fas fa-robot"></i> CampusBot</h3>
            <button class="ai-close-btn" id="aiCloseBtn"><i class="fas fa-times"></i></button>
        </div>
        <div class="ai-chat-messages" id="aiChatMessages">
            <div class="chat-bubble chat-bot">
                Hi! 👋 I'm your digital campus assistant. Ask me anything about your notices, exams, or events!
            </div>
        </div>
        <div class="ai-chat-input-area">
            <input type="text" id="aiChatInput" placeholder="Type a message..." autocomplete="off">
            <button class="ai-chat-send" id="aiSendBtn"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>
    
    <div class="ai-chat-btn" id="aiChatToggle">
        <i class="fas fa-sparkles"></i>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const chatToggle = document.getElementById('aiChatToggle');
    const chatWindow = document.getElementById('aiChatWindow');
    const closeBtn = document.getElementById('aiCloseBtn');
    const input = document.getElementById('aiChatInput');
    const sendBtn = document.getElementById('aiSendBtn');
    const messages = document.getElementById('aiChatMessages');

    chatToggle.addEventListener('click', () => {
        chatWindow.classList.toggle('active');
        if (chatWindow.classList.contains('active')) input.focus();
    });

    closeBtn.addEventListener('click', () => {
        chatWindow.classList.remove('active');
    });

    const appendMessage = (text, type) => {
        const div = document.createElement('div');
        div.className = `chat-bubble chat-${type}`;
        div.innerHTML = text; // allow HTML from backend formatting
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    };

    const showTyping = () => {
        const div = document.createElement('div');
        div.className = 'ai-typing';
        div.id = 'aiTypingIndicator';
        div.innerHTML = '<span></span><span></span><span></span>';
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    };

    const removeTyping = () => {
        const ind = document.getElementById('aiTypingIndicator');
        if (ind) ind.remove();
    };

    const sendMessage = async () => {
        const msg = input.value.trim();
        if (!msg) return;

        appendMessage(msg, 'user');
        input.value = '';
        showTyping();

        try {
            // NOTE: URL depends on where it's included, assume /CAMPUSCONNECT_PROJECT/api/chat.php
            const root = window.location.pathname.split('/')[1] || 'CAMPUSCONNECT_PROJECT';
            const response = await fetch(`/${root}/api/chat.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: msg })
            });
            const data = await response.json();
            
            removeTyping();
            if (data.success) {
                appendMessage(data.content, 'bot');
            } else {
                appendMessage("Oops, I encountered an error: " + data.error, 'bot');
            }
        } catch (err) {
            removeTyping();
            appendMessage("Network error. Please try again later.", 'bot');
        }
    };

    sendBtn.addEventListener('click', sendMessage);
    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });
});
</script>
<?php endif; ?>
