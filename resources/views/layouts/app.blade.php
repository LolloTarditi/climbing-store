<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <link href="{{ asset('/css/app.css') }}" rel="stylesheet" />
  <title>@yield('title', 'Climbing Store')</title>
  <style>
    :root {
      --climb-orange: #ff6b35;
      --climb-blue: #004e89;
      --climb-gray: #2c3e50;
      --climb-light: #f7f7f7;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--climb-light);
    }

    /* Navbar con texture roccia */
    .navbar-climb {
      background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      border-bottom: 3px solid var(--climb-orange);
    }

    .navbar-climb .navbar-brand {
      font-weight: bold;
      font-size: 1.5rem;
      color: white !important;
      text-transform: uppercase;
      letter-spacing: 2px;
    }

    .navbar-climb .navbar-brand::before {
      content: "⛰️ ";
    }

    .navbar-climb .nav-link {
      color: rgba(255,255,255,0.85) !important;
      font-weight: 500;
      margin: 0 10px;
      padding: 8px 16px !important;
      border-radius: 20px;
      transition: all 0.3s;
      position: relative;
    }

    .navbar-climb .nav-link:hover {
      background-color: var(--climb-orange);
      color: white !important;
      transform: translateY(-2px);
    }

    /* Badge Carrello */
    .cart-badge {
      position: absolute;
      top: -5px;
      right: 5px;
      background: linear-gradient(135deg, #dc3545, #c82333);
      color: white;
      border-radius: 50%;
      width: 20px;
      height: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.7rem;
      font-weight: bold;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }

    /* Dropdown Menu */
    .dropdown-menu {
      border: none;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.15);
      margin-top: 10px;
      background: white;
    }

    .dropdown-item {
      padding: 10px 20px;
      transition: all 0.3s;
      border-radius: 10px;
      margin: 5px;
      color: #2c3e50;
    }

    .dropdown-item:hover {
      background-color: var(--climb-orange);
      color: white;
      transform: translateX(5px);
    }

    /* Header Hero con immagine montagna */
    .masthead-climb {
      background: linear-gradient(rgba(0,78,137,0.8), rgba(44,62,80,0.9)), 
                  url('https://images.unsplash.com/photo-1522163182402-834f871fd851?w=1600') center/cover;
      padding: 60px 0;
      border-bottom: 5px solid var(--climb-orange);
      position: relative;
      overflow: hidden;
    }

    .masthead-climb::before {
      content: "";
      position: absolute;
      bottom: -2px;
      left: 0;
      right: 0;
      height: 100px;
      background: linear-gradient(to bottom, transparent, var(--climb-light));
    }

    .masthead-climb h2 {
      font-weight: bold;
      font-size: 2.5rem;
      text-shadow: 3px 3px 6px rgba(0,0,0,0.5);
      letter-spacing: 1px;
    }

    .masthead-climb .climb-icon {
      font-size: 3rem;
      margin-bottom: 15px;
      animation: bounce 2s infinite;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    /* Container con margini */
    .content-container {
      background: white;
      border-radius: 15px;
      padding: 30px;
      margin: 30px auto;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    /* Cards prodotti */
    .card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      transition: all 0.3s;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    .card-img-top {
      border-bottom: 3px solid var(--climb-orange);
    }

    /* Footer montagna */
    .footer-climb {
      background: linear-gradient(to top, #1a1a1a 0%, #2c3e50 100%);
      color: rgba(255,255,255,0.8);
      padding: 40px 0;
      margin-top: 60px;
      position: relative;
    }

    .footer-climb::before {
      content: "";
      position: absolute;
      top: -50px;
      left: 0;
      right: 0;
      height: 50px;
      background: linear-gradient(to top, #1a1a1a, transparent);
    }

    .footer-climb a {
      color: var(--climb-orange);
      text-decoration: none;
      font-weight: bold;
      transition: all 0.3s;
    }

    .footer-climb a:hover {
      color: #ff8c5a;
      text-decoration: underline;
    }

    /* Bottoni tema climbing */
    .btn-climb {
      background: linear-gradient(135deg, var(--climb-orange) 0%, #ff8c5a 100%);
      border: none;
      color: white;
      font-weight: bold;
      padding: 10px 25px;
      border-radius: 25px;
      transition: all 0.3s;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .btn-climb:hover {
      background: linear-gradient(135deg, #ff8c5a 0%, var(--climb-orange) 100%);
      transform: scale(1.05);
      box-shadow: 0 5px 15px rgba(255,107,53,0.4);
      color: white;
    }

    /* Accenti arancioni */
    .text-climb {
      color: var(--climb-orange);
    }

    .bg-climb {
      background-color: var(--climb-orange);
    }
  </style>
</head>

<body>
  <!-- header -->
  <nav class="navbar navbar-expand-lg navbar-dark navbar-climb py-3">
    <div class="container">
      <a class="navbar-brand" href="{{route('Myindex')}}">Climbing Store</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
        aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
        <div class="navbar-nav ms-auto">
          <a class="nav-link" href="{{route('Myindex')}}">
            <i class="bi bi-house-door me-1"></i>Home
          </a>
          <a class="nav-link" href="{{route('MyCatalog')}}">
            <i class="bi bi-grid me-1"></i>Catalogo
          </a>
          <a class="nav-link" href="{{route('MyAbout')}}">
            <i class="bi bi-info-circle me-1"></i>Chi Siamo
          </a>
          
          <!-- CARRELLO -->
          <a class="nav-link position-relative" href="{{ route('cart.index') }}">
            <i class="bi bi-cart3 me-1"></i>Zaino
            @php
              $cartCount = \App\Http\Controllers\CartController::getCartCount();
            @endphp
            @if($cartCount > 0)
              <span class="cart-badge">{{ $cartCount }}</span>
            @endif
          </a>
          
          <!-- ADMIN - Solo se loggato E admin -->
          <!-- ADMIN - Solo se loggato E admin -->
            @auth
              @if(auth()->user()->is_admin)
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="bi bi-shield-check me-1"></i>Admin
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item" href="{{ route('admin.home') }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="{{ route('MyAdminProducts') }}">
                        <i class="bi bi-box me-2"></i>Prodotti
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="{{ route('admin.returns.index') }}">
                        <i class="bi bi-arrow-return-left me-2"></i>Gestione Resi
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="{{ route('admin.stats') }}">
                        <i class="bi bi-graph-up me-2"></i>Statistiche
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="{{ route('admin.customers') }}">
                        <i class="bi bi-people me-2"></i>Clienti
                      </a>
                    </li>
                  </ul>
                </li>
              @endif
            @endauth
          
          <!-- LOGIN/LOGOUT -->
          @guest
            <a class="nav-link" href="{{ route('login') }}">
              <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </a>
            <a class="nav-link" href="{{ route('register') }}">
              <i class="bi bi-person-plus me-1"></i>Registrati
            </a>
          @else
            <!-- Dropdown Utente -->
            <!-- Dropdown Utente -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item" href="{{ route('profile.index') }}">
                    <i class="bi bi-person me-2"></i>Profilo
                  </a>
                </li>
                <li>
                  <a class="dropdown-item" href="{{ route('returns.my-orders') }}">
                    <i class="bi bi-box-seam me-2"></i>I Miei Ordini
                  </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <a class="dropdown-item" href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                  </a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                  </form>
                </li>
              </ul>
            </li>
          @endguest
        </div>
      </div>
    </div>
  </nav>

  <header class="masthead-climb text-white text-center">
    <div class="container d-flex align-items-center flex-column">
      <div class="climb-icon">🧗‍♂️</div>
      <h2>@yield('subtitle', 'Attrezzatura per Arrampicata')</h2>
      <p class="lead mb-0">GUARDALO, OSSERVALO, STUDIALO, COMPRENDILO...... E FALLO!</p>
    </div>
  </header>
  <!-- header -->

  <div class="container my-5">
    @yield('content')
  </div>

  <!-- footer -->
  <footer class="footer-climb text-center">
    <div class="container">
      <div class="row mb-4">
        <div class="col-md-4">
          <h5 class="text-white mb-3"><i class="bi bi-shop me-2"></i>Climbing Store</h5>
          <p class="small">La tua passione, il nostro equipaggiamento</p>
        </div>
        <div class="col-md-4">
          <h5 class="text-white mb-3"><i class="bi bi-envelope me-2"></i>Contatti</h5>
          <p class="small">info@climbingstore.com<br>+39 123 456 7890</p>
        </div>
        <div class="col-md-4">
          <h5 class="text-white mb-3"><i class="bi bi-share me-2"></i>Social</h5>
          <div>
            <a href="#" class="me-3"><i class="bi bi-facebook"></i></a>
            <a href="#" class="me-3"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-youtube"></i></a>
          </div>
        </div>
      </div>
      <hr class="border-secondary">
      <small>
        Copyright © 2025 - Developed by 
        <a href="https://twitter.com/danielgarax" target="_blank">Daniel Correa</a> & <b>Paola Vallejo</b>
      </small>
    </div>
  </footer>
  <!-- footer -->
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

  <!-- AI Chat Bubble -->
<div class="ai-bubble-container" id="aiBubble">
    <button class="ai-bubble-btn" id="bubbleBtn" title="Chatta con l'AI">
        <i class="bi bi-robot"></i>
        <span class="bubble-badge">AI</span>
    </button>
    
    <div class="ai-bubble-chat" id="bubbleChat">
        <div class="bubble-header">
          <div class="bubble-header-content">
            <div class="bubble-avatar">🤖</div>
              <div>
                  <strong>Assistente AI</strong>
                  <small>Online</small>
              </div>
            </div>
        <div style="display: flex; gap: 10px; align-items: center;">
          <button class="clear-chat-btn" onclick="clearBubbleConversation()" title="Pulisci chat">
              <i class="bi bi-trash"></i>
          </button>
          <button class="bubble-close" id="bubbleClose">
              <i class="bi bi-x-lg"></i>
          </button>
        </div>
  </div>
        
        <div class="bubble-messages" id="bubbleMessages">
            <div class="bubble-message ai-msg">
                <div class="msg-avatar">🤖</div>
                <div class="msg-text">
                    Ciao! Come posso aiutarti? 😊
                </div>
            </div>
        </div>
        
        <div class="bubble-input">
            <input type="text" 
                   id="bubbleInput" 
                   placeholder="Scrivi qui..."
                   autocomplete="off">
            <button id="bubbleSend">
                <i class="bi bi-send-fill"></i>
            </button>
        </div>
    </div>
</div>

<style>
/* AI Bubble Container */
.ai-bubble-container {
    position: fixed;
    bottom: 30px;
    right: 30px;
    z-index: 9999;
}

/* Bubble Button */
.ai-bubble-btn {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    border: none;
    color: white;
    font-size: 2rem;
    cursor: pointer;
    box-shadow: 0 8px 25px rgba(255,107,53,0.4);
    transition: all 0.3s;
    position: relative;
    animation: bounce 2s infinite;
}

.ai-bubble-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 12px 35px rgba(255,107,53,0.6);
}

.bubble-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #28a745;
    color: white;
    padding: 3px 8px;
    border-radius: 10px;
    font-size: 0.7rem;
    font-weight: bold;
}

/* Bubble Chat */
.ai-bubble-chat {
    position: absolute;
    bottom: 80px;
    right: 0;
    width: 380px;
    height: 550px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    display: none;
    flex-direction: column;
    overflow: hidden;
}

.ai-bubble-chat.active {
    display: flex;
    animation: slideUp 0.3s ease;
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Bubble Header */
.bubble-header {
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    padding: 15px 20px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.bubble-header-content {
    display: flex;
    align-items: center;
    gap: 12px;
}

.bubble-avatar {
    width: 40px;
    height: 40px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.bubble-header strong {
    display: block;
    font-size: 1rem;
}

.bubble-header small {
    opacity: 0.9;
    font-size: 0.8rem;
}

.bubble-close {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s;
}

.bubble-close:hover {
    background: rgba(255,255,255,0.3);
}

/* Bubble Messages */
.bubble-messages {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
    background: #f8f9fa;
}

.bubble-message {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
    animation: fadeIn 0.3s ease;
}

.msg-avatar {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.1rem;
}

.user-msg .msg-avatar {
    background: linear-gradient(135deg, #007bff, #0056b3);
}

.msg-text {
    background: white;
    padding: 10px 15px;
    border-radius: 12px;
    max-width: 75%;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    font-size: 0.9rem;
    line-height: 1.5;
}

.user-msg {
    flex-direction: row-reverse;
}

.user-msg .msg-text {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
}

/* Bubble Input */
.bubble-input {
    padding: 15px;
    background: white;
    border-top: 1px solid #e9ecef;
    display: flex;
    gap: 10px;
}

.bubble-input input {
    flex: 1;
    padding: 10px 15px;
    border: 2px solid #e9ecef;
    border-radius: 20px;
    font-size: 0.9rem;
}

.bubble-input input:focus {
    outline: none;
    border-color: var(--climb-orange);
}

.bubble-input button {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    border: none;
    border-radius: 50%;
    color: white;
    cursor: pointer;
    transition: all 0.3s;
}

.bubble-input button:hover {
    transform: scale(1.1);
}

/* Scrollbar */
.bubble-messages::-webkit-scrollbar {
    width: 6px;
}

.bubble-messages::-webkit-scrollbar-thumb {
    background: var(--climb-orange);
    border-radius: 10px;
}

/* Responsive */
@media (max-width: 768px) {
    .ai-bubble-chat {
        width: calc(100vw - 40px);
        height: calc(100vh - 150px);
    }
}
</style>
<!-- Aggiungi questo CSS dopo gli altri stili del bubble -->
<style>
/* Product Cards in Chat */
.product-cards {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 10px;
}

.product-card-chat {
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 12px;
    display: flex;
    gap: 12px;
    transition: all 0.3s;
    text-decoration: none;
    color: inherit;
}

.product-card-chat:hover {
    border-color: var(--climb-orange);
    box-shadow: 0 5px 15px rgba(255,107,53,0.2);
    transform: translateX(5px);
}

.product-img-chat {
    width: 70px;
    height: 70px;
    border-radius: 8px;
    object-fit: cover;
    background: #f8f9fa;
}

.product-info-chat {
    flex: 1;
}

.product-name-chat {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 5px;
    font-size: 0.9rem;
}

.product-price-chat {
    color: #28a745;
    font-weight: bold;
    font-size: 1rem;
}

.product-view-btn {
    align-self: center;
    padding: 8px 15px;
    background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
    color: white;
    border-radius: 15px;
    font-size: 0.85rem;
    font-weight: 600;
    white-space: nowrap;
}

/* User Preferences Badge */
.preferences-badge {
    background: linear-gradient(135deg, rgba(0,123,255,0.1), rgba(0,86,179,0.05));
    border-left: 3px solid #007bff;
    padding: 8px 12px;
    border-radius: 8px;
    margin-top: 10px;
    font-size: 0.85rem;
}

.preferences-badge strong {
    color: #007bff;
}

/* Clear Chat Button */
.clear-chat-btn {
    background: rgba(220,53,69,0.1);
    color: #dc3545;
    border: none;
    padding: 6px 12px;
    border-radius: 12px;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.3s;
    margin-left: auto;
}

.clear-chat-btn:hover {
    background: #dc3545;
    color: white;
}
</style>

<!-- SOSTITUISCI lo script esistente del bubble chat con questo -->
<script>
// Bubble Chat Functionality AVANZATO
const bubbleBtn = document.getElementById('bubbleBtn');
const bubbleChat = document.getElementById('bubbleChat');
const bubbleClose = document.getElementById('bubbleClose');
const bubbleInput = document.getElementById('bubbleInput');
const bubbleSend = document.getElementById('bubbleSend');
const bubbleMessages = document.getElementById('bubbleMessages');

// Toggle chat
bubbleBtn.addEventListener('click', () => {
    bubbleChat.classList.add('active');
    bubbleInput.focus();
});

bubbleClose.addEventListener('click', () => {
    bubbleChat.classList.remove('active');
});

// Send message
async function sendBubbleMessage() {
    const message = bubbleInput.value.trim();
    if (!message) return;
    
    // Add user message
    addBubbleMessage(message, 'user');
    bubbleInput.value = '';
    
    // Show typing
    showBubbleTyping();
    
    try {
        const response = await fetch('{{ route("ai.chat") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: message })
        });
        
        const data = await response.json();
        removeBubbleTyping();
        
        if (data.success) {
            // Add AI response
            addBubbleMessage(data.message, 'ai', data.products, data.preferences);
        } else {
            addBubbleMessage('Errore. Riprova!', 'ai');
        }
    } catch (error) {
        console.error('Error:', error);
        removeBubbleTyping();
        addBubbleMessage('Errore di connessione! Assicurati che Ollama sia in esecuzione.', 'ai');
    }
}

bubbleSend.addEventListener('click', sendBubbleMessage);
bubbleInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') sendBubbleMessage();
});

function addBubbleMessage(text, type, products = null, preferences = null) {
    const msgDiv = document.createElement('div');
    msgDiv.className = `bubble-message ${type}-msg`;
    
    let productsHTML = '';
    if (products && products.length > 0) {
        productsHTML = '<div class="product-cards">';
        products.forEach(product => {
            const imgSrc = product.image || 'https://via.placeholder.com/70?text=No+Image';
            productsHTML += `
                <a href="${product.url}" class="product-card-chat" target="_blank">
                    <img src="${imgSrc}" alt="${product.name}" class="product-img-chat" onerror="this.src='https://via.placeholder.com/70?text=No+Image'">
                    <div class="product-info-chat">
                        <div class="product-name-chat">${product.name}</div>
                        <div class="product-price-chat">€${parseFloat(product.price).toFixed(2)}</div>
                    </div>
                    <div class="product-view-btn">Vedi</div>
                </a>
            `;
        });
        productsHTML += '</div>';
    }
    
    let preferencesHTML = '';
    if (preferences && Object.keys(preferences).length > 0) {
        preferencesHTML = '<div class="preferences-badge"><strong>🎯 Profilo rilevato:</strong> ';
        const prefs = [];
        if (preferences.level) prefs.push(`Livello ${preferences.level}`);
        if (preferences.budget) prefs.push(`Budget €${preferences.budget}`);
        if (preferences.type) prefs.push(`${preferences.type}`);
        preferencesHTML += prefs.join(' • ') + '</div>';
    }
    
    msgDiv.innerHTML = `
        <div class="msg-avatar">${type === 'ai' ? '🤖' : '👤'}</div>
        <div class="msg-text">
            ${text}
            ${productsHTML}
            ${preferencesHTML}
        </div>
    `;
    
    bubbleMessages.appendChild(msgDiv);
    bubbleMessages.scrollTop = bubbleMessages.scrollHeight;
}

function showBubbleTyping() {
    const typing = document.createElement('div');
    typing.id = 'bubbleTyping';
    typing.className = 'bubble-message ai-msg';
    typing.innerHTML = `
        <div class="msg-avatar">🤖</div>
        <div class="msg-text">
            <span class="typing-dot">●</span>
            <span class="typing-dot">●</span>
            <span class="typing-dot">●</span>
        </div>
    `;
    bubbleMessages.appendChild(typing);
    bubbleMessages.scrollTop = bubbleMessages.scrollHeight;
}

function removeBubbleTyping() {
    const typing = document.getElementById('bubbleTyping');
    if (typing) typing.remove();
}

// Clear conversation
async function clearBubbleConversation() {
    if (confirm('Vuoi cancellare tutta la conversazione?')) {
        try {
            await fetch('{{ route("ai.clear") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            bubbleMessages.innerHTML = `
                <div class="bubble-message ai-msg">
                    <div class="msg-avatar">🤖</div>
                    <div class="msg-text">
                        Conversazione cancellata! Come posso aiutarti? 😊
                    </div>
                </div>
            `;
        } catch (error) {
            console.error('Error clearing conversation:', error);
        }
    }
}
</script>

<script>
// Bubble Chat Functionality
const bubbleBtn = document.getElementById('bubbleBtn');
const bubbleChat = document.getElementById('bubbleChat');
const bubbleClose = document.getElementById('bubbleClose');
const bubbleInput = document.getElementById('bubbleInput');
const bubbleSend = document.getElementById('bubbleSend');
const bubbleMessages = document.getElementById('bubbleMessages');

// Toggle chat
bubbleBtn.addEventListener('click', () => {
    bubbleChat.classList.add('active');
    bubbleInput.focus();
});

bubbleClose.addEventListener('click', () => {
    bubbleChat.classList.remove('active');
});

// Send message
async function sendBubbleMessage() {
    const message = bubbleInput.value.trim();
    if (!message) return;
    
    // Add user message
    addBubbleMessage(message, 'user');
    bubbleInput.value = '';
    
    // Show typing
    showBubbleTyping();
    
    try {
        const response = await fetch('{{ route("ai.chat") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: message })
        });
        
        const data = await response.json();
        removeBubbleTyping();
        
        if (data.success) {
            addBubbleMessage(data.message, 'ai');
        } else {
            addBubbleMessage('Errore. Riprova!', 'ai');
        }
    } catch (error) {
        removeBubbleTyping();
        addBubbleMessage('Errore di connessione!', 'ai');
    }
}

bubbleSend.addEventListener('click', sendBubbleMessage);
bubbleInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') sendBubbleMessage();
});

function addBubbleMessage(text, type) {
    const msgDiv = document.createElement('div');
    msgDiv.className = `bubble-message ${type}-msg`;
    msgDiv.innerHTML = `
        <div class="msg-avatar">${type === 'ai' ? '🤖' : '👤'}</div>
        <div class="msg-text">${text}</div>
    `;
    bubbleMessages.appendChild(msgDiv);
    bubbleMessages.scrollTop = bubbleMessages.scrollHeight;
}

function showBubbleTyping() {
    const typing = document.createElement('div');
    typing.id = 'bubbleTyping';
    typing.className = 'bubble-message ai-msg';
    typing.innerHTML = `
        <div class="msg-avatar">🤖</div>
        <div class="msg-text">
            <span class="typing-dot">●</span>
            <span class="typing-dot">●</span>
            <span class="typing-dot">●</span>
        </div>
    `;
    bubbleMessages.appendChild(typing);
    bubbleMessages.scrollTop = bubbleMessages.scrollHeight;
}

function removeBubbleTyping() {
    const typing = document.getElementById('bubbleTyping');
    if (typing) typing.remove();
}
</script>

<style>
.typing-dot {
    animation: typing 1.4s infinite;
    opacity: 0.4;
}
.typing-dot:nth-child(2) { animation-delay: 0.2s; }
.typing-dot:nth-child(3) { animation-delay: 0.4s; }
</style>

</body>
</html>