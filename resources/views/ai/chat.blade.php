@extends('layouts.app')

@section('title', 'AI Assistant - Climbing Store')
@section('subtitle', 'Chiedi al nostro Esperto AI')

@section('content')

<div class="ai-chat-container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <!-- Chat Card -->
            <div class="chat-card">
                <div class="chat-header">
                    <div class="ai-avatar">
                        <div class="avatar-circle">
                            🤖
                        </div>
                        <div class="status-indicator"></div>
                    </div>
                    <div>
                        <h4>Assistente AI Climbing</h4>
                        <p class="mb-0">
                            <span class="status-online">●</span>
                            Online e pronto ad aiutarti
                        </p>
                    </div>
                </div>

                <!-- Messages Area -->
                <div class="chat-messages" id="chatMessages">
                    <!-- Welcome Message -->
                    <div class="message ai-message">
                        <div class="message-avatar">🤖</div>
                        <div class="message-content">
                            <strong>Assistente AI</strong>
                            <p>Ciao! 👋 Sono l'assistente AI di Climbing Store. Posso aiutarti a:</p>
                            <ul>
                                <li>Scegliere l'equipaggiamento giusto</li>
                                <li>Rispondere a domande tecniche</li>
                                <li>Consigliarti prodotti in base al tuo budget</li>
                                <li>Darti consigli di sicurezza</li>
                            </ul>
                            <p>Come posso aiutarti oggi? 😊</p>
                        </div>
                    </div>
                </div>

                <!-- Input Area -->
                <div class="chat-input-area">
                    <form id="chatForm">
                        @csrf
                        <div class="input-wrapper">
                            <input type="text" 
                                   id="messageInput" 
                                   placeholder="Scrivi qui la tua domanda..." 
                                   autocomplete="off"
                                   required>
                            <button type="submit" id="sendButton">
                                <i class="bi bi-send-fill"></i>
                            </button>
                        </div>
                    </form>
                    <div class="quick-questions">
                        <button class="quick-btn" data-question="Sono principiante, cosa mi serve per iniziare?">
                            🧗 Equipaggiamento base
                        </button>
                        <button class="quick-btn" data-question="Quale imbracatura consigli per arrampicata sportiva?">
                            🎒 Imbracature
                        </button>
                        <button class="quick-btn" data-question="Ho un budget di 200€, cosa posso comprare?">
                            💰 Budget 200€
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
.ai-chat-container {
    padding: 40px 0;
    min-height: calc(100vh - 600px);
}

/* Chat Card */
.chat-card {
    background: white;
    border-radius: 25px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    overflow: hidden;
}

/* Chat Header */
.chat-header {
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    padding: 25px 30px;
    display: flex;
    align-items: center;
    gap: 20px;
    color: white;
}

.ai-avatar {
    position: relative;
}

.avatar-circle {
    width: 60px;
    height: 60px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.status-indicator {
    position: absolute;
    bottom: 2px;
    right: 2px;
    width: 15px;
    height: 15px;
    background: #28a745;
    border-radius: 50%;
    border: 3px solid white;
    animation: pulse 2s infinite;
}

.chat-header h4 {
    margin: 0;
    font-weight: bold;
}

.chat-header p {
    opacity: 0.9;
    font-size: 0.9rem;
}

.status-online {
    color: #28a745;
}

/* Messages Area */
.chat-messages {
    padding: 30px;
    height: 500px;
    overflow-y: auto;
    background: #f8f9fa;
}

.message {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.message-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.3rem;
}

.user-message .message-avatar {
    background: linear-gradient(135deg, #007bff, #0056b3);
}

.message-content {
    background: white;
    padding: 15px 20px;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    max-width: 80%;
}

.message-content strong {
    display: block;
    color: var(--climb-orange);
    margin-bottom: 8px;
    font-size: 0.9rem;
}

.user-message .message-content strong {
    color: #007bff;
}

.message-content p {
    margin: 0 0 10px 0;
    line-height: 1.6;
    color: #2c3e50;
}

.message-content p:last-child {
    margin-bottom: 0;
}

.message-content ul {
    margin: 10px 0;
    padding-left: 20px;
}

.message-content li {
    margin: 5px 0;
    color: #6c757d;
}

.user-message {
    flex-direction: row-reverse;
}

.user-message .message-content {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
}

.user-message .message-content p {
    color: white;
}

/* Typing Indicator */
.typing-indicator {
    display: flex;
    gap: 15px;
    padding: 20px;
    align-items: center;
}

.typing-dots {
    display: flex;
    gap: 5px;
    padding: 10px 15px;
    background: white;
    border-radius: 15px;
}

.typing-dots span {
    width: 8px;
    height: 8px;
    background: var(--climb-orange);
    border-radius: 50%;
    animation: typing 1.4s infinite;
}

.typing-dots span:nth-child(2) {
    animation-delay: 0.2s;
}

.typing-dots span:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes typing {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-10px); }
}

/* Input Area */
.chat-input-area {
    padding: 20px 30px;
    background: white;
    border-top: 2px solid #f0f0f0;
}

.input-wrapper {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

.input-wrapper input {
    flex: 1;
    padding: 15px 20px;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    font-size: 1rem;
    transition: all 0.3s;
}

.input-wrapper input:focus {
    outline: none;
    border-color: var(--climb-orange);
    box-shadow: 0 0 0 4px rgba(255,107,53,0.1);
}

.input-wrapper button {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.input-wrapper button:hover {
    transform: scale(1.1);
    box-shadow: 0 5px 15px rgba(255,107,53,0.4);
}

.input-wrapper button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Quick Questions */
.quick-questions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.quick-btn {
    padding: 8px 16px;
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 20px;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s;
    color: #6c757d;
    font-weight: 600;
}

.quick-btn:hover {
    border-color: var(--climb-orange);
    background: var(--climb-orange);
    color: white;
}

/* Scrollbar */
.chat-messages::-webkit-scrollbar {
    width: 8px;
}

.chat-messages::-webkit-scrollbar-thumb {
    background: var(--climb-orange);
    border-radius: 10px;
}
</style>

<script>
// Chat functionality
const chatForm = document.getElementById('chatForm');
const messageInput = document.getElementById('messageInput');
const chatMessages = document.getElementById('chatMessages');
const sendButton = document.getElementById('sendButton');

// Handle form submit
chatForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const message = messageInput.value.trim();
    
    if (!message) return;
    
    // Add user message
    addMessage(message, 'user');
    messageInput.value = '';
    
    // Show typing indicator
    showTypingIndicator();
    
    // Disable input
    sendButton.disabled = true;
    messageInput.disabled = true;
    
    try {
        // Send to AI
        const response = await fetch('{{ route("ai.chat") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: message })
        });
        
        const data = await response.json();
        
        // Remove typing indicator
        removeTypingIndicator();
        
        if (data.success) {
            // Add AI response
            addMessage(data.message, 'ai');
        } else {
            addMessage('Mi dispiace, c\'è stato un errore. Riprova!', 'ai');
        }
    } catch (error) {
        removeTypingIndicator();
        addMessage('Errore di connessione. Assicurati che Ollama sia in esecuzione!', 'ai');
    }
    
    // Re-enable input
    sendButton.disabled = false;
    messageInput.disabled = false;
    messageInput.focus();
});

// Add message to chat
function addMessage(text, type) {
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${type}-message`;
    
    const avatar = type === 'ai' ? '🤖' : '👤';
    const name = type === 'ai' ? 'Assistente AI' : 'Tu';
    
    messageDiv.innerHTML = `
        <div class="message-avatar">${avatar}</div>
        <div class="message-content">
            <strong>${name}</strong>
            <p>${text}</p>
        </div>
    `;
    
    chatMessages.appendChild(messageDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

// Show typing indicator
function showTypingIndicator() {
    const typingDiv = document.createElement('div');
    typingDiv.className = 'typing-indicator';
    typingDiv.id = 'typingIndicator';
    typingDiv.innerHTML = `
        <div class="message-avatar">🤖</div>
        <div class="typing-dots">
            <span></span>
            <span></span>
            <span></span>
        </div>
    `;
    chatMessages.appendChild(typingDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

// Remove typing indicator
function removeTypingIndicator() {
    const typing = document.getElementById('typingIndicator');
    if (typing) typing.remove();
}

// Quick questions
document.querySelectorAll('.quick-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        messageInput.value = btn.dataset.question;
        chatForm.dispatchEvent(new Event('submit'));
    });
});
</script>

@endsection