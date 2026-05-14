<?php
/**
 * AI Chatbot Component
 * Premium Glassmorphism Design
 */
?>
<style>
    :root {
        --ai-primary: #0ea5e9;
        --ai-secondary: #6366f1;
        --ai-bg: rgba(255, 255, 255, 0.7);
        --ai-text: #1e293b;
        --ai-glass: rgba(255, 255, 255, 0.15);
        --ai-blur: blur(20px);
        --ai-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.15);
    }

    .ai-chat-container {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 1000;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }

    /* Floating Button */
    .ai-chat-button {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--ai-primary), var(--ai-secondary));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 8px 30px rgba(99, 102, 241, 0.4);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none;
        outline: none;
        position: relative;
    }

    .ai-chat-button:hover {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 12px 40px rgba(99, 102, 241, 0.5);
    }

    .ai-chat-button svg {
        width: 30px;
        height: 30px;
        transition: transform 0.3s ease;
    }

    .ai-chat-button.active svg {
        transform: rotate(90deg) scale(0);
        opacity: 0;
    }

    .ai-chat-button .close-icon {
        position: absolute;
        opacity: 0;
        transform: rotate(-90deg) scale(0);
        transition: all 0.3s ease;
    }

    .ai-chat-button.active .close-icon {
        opacity: 1;
        transform: rotate(0) scale(1);
    }

    /* Notification Badge */
    .ai-notification {
        position: absolute;
        top: -2px;
        right: -2px;
        width: 14px;
        height: 14px;
        background: #ef4444;
        border: 2.5px solid white;
        border-radius: 50%;
        animation: pulse-notify 2s infinite;
    }

    @keyframes pulse-notify {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
        70% { transform: scale(1.1); box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }

    /* Chat Window */
    .ai-chat-window {
        position: absolute;
        bottom: 85px;
        right: 0;
        width: 380px;
        height: 580px;
        background: var(--ai-bg);
        backdrop-filter: var(--ai-blur);
        -webkit-backdrop-filter: var(--ai-blur);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 24px;
        box-shadow: var(--ai-shadow);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        transform-origin: bottom right;
        transform: scale(0) translateY(40px);
        opacity: 0;
        transition: all 0.5s cubic-bezier(0.19, 1, 0.22, 1);
        pointer-events: none;
    }

    .ai-chat-window.active {
        transform: scale(1) translateY(0);
        opacity: 1;
        pointer-events: auto;
    }

    /* Header */
    .ai-chat-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(99, 102, 241, 0.1));
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .ai-header-avatar {
        width: 42px;
        height: 42px;
        background: linear-gradient(135deg, var(--ai-primary), var(--ai-secondary));
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
    }

    .ai-header-info h4 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: var(--ai-text);
    }

    .ai-status {
        font-size: 12px;
        color: #10b981;
        display: flex;
        align-items: center;
        gap: 5px;
        margin-top: 2px;
    }

    .ai-status::before {
        content: '';
        width: 8px;
        height: 8px;
        background: #10b981;
        border-radius: 50%;
        display: inline-block;
    }

    /* Messages area */
    .ai-chat-messages {
        flex: 1;
        padding: 24px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 16px;
        scrollbar-width: thin;
        scrollbar-color: rgba(0,0,0,0.1) transparent;
    }

    .ai-chat-messages::-webkit-scrollbar {
        width: 4px;
    }

    .ai-chat-messages::-webkit-scrollbar-thumb {
        background: rgba(0,0,0,0.1);
        border-radius: 10px;
    }

    .ai-message {
        max-width: 80%;
        padding: 12px 16px;
        border-radius: 18px;
        font-size: 14.5px;
        line-height: 1.5;
        position: relative;
        animation: slide-up 0.4s ease-out backwards;
    }

    @keyframes slide-up {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .ai-message.bot {
        align-self: flex-start;
        background: white;
        color: var(--ai-text);
        border-bottom-left-radius: 4px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }

    .ai-message.user {
        align-self: flex-end;
        background: linear-gradient(135deg, var(--ai-primary), var(--ai-secondary));
        color: white;
        border-bottom-right-radius: 4px;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.2);
    }

    /* Typing Indicator */
    .ai-typing {
        display: flex;
        gap: 4px;
        padding: 8px 12px;
        background: white;
        border-radius: 14px;
        width: fit-content;
        margin-bottom: 5px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .ai-typing.visible { opacity: 1; }

    .ai-dot {
        width: 6px;
        height: 6px;
        background: #cbd5e1;
        border-radius: 50%;
        animation: blink 1.4s infinite both;
    }

    .ai-dot:nth-child(2) { animation-delay: 0.2s; }
    .ai-dot:nth-child(3) { animation-delay: 0.4s; }

    @keyframes blink {
        0%, 80%, 100% { opacity: 0.3; transform: scale(0.9); }
        40% { opacity: 1; transform: scale(1.1); }
    }

    /* Footer / Input */
    .ai-chat-footer {
        padding: 16px 20px 24px;
        border-top: 1px solid rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.1);
    }

    .ai-input-wrapper {
        display: flex;
        align-items: center;
        background: white;
        border-radius: 16px;
        padding: 6px 6px 6px 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border: 1px solid rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .ai-input-wrapper:focus-within {
        border-color: var(--ai-primary);
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
    }

    .ai-input-wrapper input {
        flex: 1;
        border: none;
        outline: none;
        padding: 8px 0;
        font-size: 14px;
        color: var(--ai-text);
        background: transparent;
    }

    .ai-send-btn {
        width: 38px;
        height: 38px;
        background: linear-gradient(135deg, var(--ai-primary), var(--ai-secondary));
        color: white;
        border: none;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .ai-send-btn:hover {
        transform: scale(1.05);
        filter: brightness(1.1);
    }

    .ai-send-btn svg {
        width: 20px;
        height: 20px;
    }

    @media (max-width: 480px) {
        .ai-chat-window {
            width: calc(100vw - 40px);
            height: 70vh;
            right: -10px;
        }
    }
</style>

<div class="ai-chat-container">
    <!-- Chat Window -->
    <div class="ai-chat-window" id="aiChatWindow">
        <div class="ai-chat-header">
            <div class="ai-header-avatar">AI</div>
            <div class="ai-header-info">
                <h4>Trợ lý Antigravity</h4>
                <div class="ai-status">Đang trực tuyến</div>
            </div>
            <div style="margin-left: auto; font-size: 10px; color: #64748b; font-weight: 600; background: #f1f5f9; padding: 4px 8px; border-radius: 8px;">
                Powered by Gemini
            </div>
        </div>

        <div class="ai-chat-messages" id="aiMessages">
            <div class="ai-message bot">
                Xin chào! Tôi là trợ lý ảo của WebDoAn. Tôi có thể giúp gì cho bạn hôm nay?
            </div>
            <div class="ai-quick-actions" id="aiQuickActions">
                <button class="quick-action">Sản phẩm hôm nay</button>
                <button class="quick-action">Giao hàng bao lâu?</button>
                <button class="quick-action">Thanh toán ra sao?</button>
                <button class="quick-action">Liên hệ hotline</button>
            </div>
        </div>

<style>
    .ai-quick-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 5px;
        padding: 0 5px;
    }
    .quick-action {
        background: white;
        border: 1px solid var(--ai-primary);
        color: var(--ai-primary);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .quick-action:hover {
        background: var(--ai-primary);
        color: white;
    }
</style>

        <div class="ai-chat-footer">
            <div class="ai-typing" id="aiTyping">
                <div class="ai-dot"></div>
                <div class="ai-dot"></div>
                <div class="ai-dot"></div>
            </div>
            <form id="aiChatForm" class="ai-input-wrapper">
                <input type="text" id="aiInput" placeholder="Nhập câu hỏi của bạn..." autocomplete="off">
                <button type="submit" class="ai-send-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Floating Toggle Button -->
    <button class="ai-chat-button" id="aiChatToggle">
        <div class="ai-notification"></div>
        <!-- Bot Icon -->
        <svg fill="currentColor" viewBox="0 0 64 64" class="bot-icon">
            <path d="M32 2c16.568 0 30 13.432 30 30s-13.432 30-30 30-30-13.432-30-30 13.432-30 30-30zm0 6c-13.255 0-24 10.745-24 24s10.745 24 24 24 24-10.745 24-24-10.745-24-24-24zm12 18a4 4 0 1 1 0 8 4 4 0 0 1 0-8zm-24 0a4 4 0 1 1 0 8 4 4 0 0 1 0-8zm12 20a14 14 0 0 1-12.247-7.243.75.75 0 1 1 1.308-.732 12.5 12.5 0 0 0 21.878 0 .75.75 0 1 1 1.308.732A13.998 13.998 0 0 1 32 46z"></path>
        </svg>
        <!-- Close Icon -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="close-icon">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
    </button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('aiChatToggle');
        const chatWindow = document.getElementById('aiChatWindow');
        const chatForm = document.getElementById('aiChatForm');
        const aiInput = document.getElementById('aiInput');
        const aiMessages = document.getElementById('aiMessages');
        const typingIndicator = document.getElementById('aiTyping');
        const notification = toggleBtn.querySelector('.ai-notification');

        // Toggle chat window
        toggleBtn.addEventListener('click', () => {
            const isActive = chatWindow.classList.toggle('active');
            toggleBtn.classList.toggle('active');
            notification.style.display = 'none';
            
            if (isActive) {
                aiInput.focus();
            }
        });

        // Handle Quick Actions
        document.getElementById('aiQuickActions').addEventListener('click', (e) => {
            if (e.target.classList.contains('quick-action')) {
                const text = e.target.textContent;
                sendMessage(text);
                document.getElementById('aiQuickActions').style.display = 'none';
            }
        });

        // Handle submission
        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = aiInput.value.trim();
            if (!message) return;
            sendMessage(message);
        });

        async function sendMessage(message) {
            // Add user message
            addMessage(message, 'user');
            aiInput.value = '';

            // Show typing indicator
            typingIndicator.classList.add('visible');
            aiMessages.scrollTop = aiMessages.scrollHeight;

            try {
                // Call actual AI API
                const response = await fetch('/WebDoAn/Chatbot/ask', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: message })
                });
                
                const data = await response.json();
                
                // Hide typing, show bot response
                typingIndicator.classList.remove('visible');
                addMessage(data.reply, 'bot');
            } catch (error) {
                typingIndicator.classList.remove('visible');
                addMessage("Xin lỗi, tôi đang gặp chút sự cố kết nối. Vui lòng thử lại sau!", 'bot');
            }
        }

        function addMessage(text, sender) {
            const msgDiv = document.createElement('div');
            msgDiv.className = `ai-message ${sender}`;
            msgDiv.innerHTML = formatMessage(text);
            aiMessages.appendChild(msgDiv);
            aiMessages.scrollTop = aiMessages.scrollHeight;
        }

        function formatMessage(text) {
            // Basic Markdown simulation
            let formatted = text
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>') // Bold
                .replace(/\*(.*?)\*/g, '<em>$1</em>') // Italic
                .replace(/^\- (.*$)/gim, '<li>$1</li>') // List items
                .replace(/\n/g, '<br>'); // New lines
            
            if (formatted.includes('<li>')) {
                formatted = '<ul>' + formatted + '</ul>';
            }
            
            return formatted;
        }
    });
</script>
