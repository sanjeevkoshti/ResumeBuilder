console.log('chatbot.js file has been loaded');

const initChatbot = () => {
    const chatbotToggle = document.getElementById('chatbotToggle');
    const chatbotWindow = document.getElementById('chatbotWindow');
    const chatbotClose = document.getElementById('chatbotClose');
    const chatbotMessages = document.getElementById('chatbotMessages');
    const chatbotInput = document.getElementById('chatbotInput');
    const chatbotSend = document.getElementById('chatbotSend');

    if (!chatbotToggle || !chatbotWindow) {
        console.warn('Chatbot elements not found');
        return;
    }

    console.log('Chatbot initialized');

    let chatHistory = JSON.parse(localStorage.getItem('resume_ai_history')) || [];

    // Load existing history into UI
    if (chatHistory.length > 0) {
        // Clear initial message if history exists
        chatbotMessages.innerHTML = '';
        chatHistory.forEach(msg => {
            const sender = msg.role === 'user' ? 'user' : 'bot';
            addMessage(msg.content, sender, false);
        });
    }

    // Toggle Chat Window
    chatbotToggle.addEventListener('click', () => {
        console.log('Chatbot toggle clicked');
        chatbotWindow.classList.toggle('active');
        if (chatbotWindow.classList.contains('active')) {
            chatbotInput.focus();
        }
    });

    chatbotClose.addEventListener('click', () => {
        chatbotWindow.classList.remove('active');
    });

    // Save history helper
    function saveHistory() {
        localStorage.setItem('resume_ai_history', JSON.stringify(chatHistory));
    }

    // Send Message
    async function sendMessage() {
        const message = chatbotInput.value.trim();
        if (!message) return;

        // Add user message to UI
        addMessage(message, 'user');
        chatbotInput.value = '';

        // Add typing indicator
        const typingId = addTypingIndicator();

        try {
            const response = await fetch('resume_ai_handler.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    message: message,
                    history: chatHistory
                })
            });

            const data = await response.json();
            removeTypingIndicator(typingId);

            if (data.response) {
                addMessage(data.response, 'bot');
                chatHistory.push({ role: 'user', content: message });
                chatHistory.push({ role: 'assistant', content: data.response });

                // Limit history (last 20 messages for better context)
                if (chatHistory.length > 20) chatHistory = chatHistory.slice(-20);
                saveHistory();
            } else if (data.error) {
                addMessage("Sorry, I encountered an error. Please try again later.", 'bot', false);
                console.error('Chatbot Error:', data.error);
            }
        } catch (error) {
            removeTypingIndicator(typingId);
            addMessage("Connection error. Please check your internet.", 'bot', false);
            console.error('Fetch Error:', error);
        }
    }

    function addMessage(text, sender, shouldScroll = true) {
        const msgDiv = document.createElement('div');
        msgDiv.className = `message ${sender}`;
        msgDiv.textContent = text;
        chatbotMessages.appendChild(msgDiv);
        if (shouldScroll) {
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        }
    }

    function addTypingIndicator() {
        const id = 'typing-' + Date.now();
        const indicator = document.createElement('div');
        indicator.className = 'message bot';
        indicator.id = id;
        indicator.innerHTML = `
            <div class="typing-indicator">
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
            </div>
        `;
        chatbotMessages.appendChild(indicator);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        return id;
    }

    function removeTypingIndicator(id) {
        const el = document.getElementById(id);
        if (el) el.remove();
    }

    chatbotSend.addEventListener('click', sendMessage);
    chatbotInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });
};

// Robust initialization for production environments
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initChatbot);
} else {
    initChatbot();
}
