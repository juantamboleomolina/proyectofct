<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Asistente Autoescuela CANO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-dark: #0f172a;
            --panel-bg: #1e293b;
            --accent-green: #00dc82;
            --accent-glow: rgba(0, 220, 130, 0.4);
            --text-white: #f8fafc;
            --text-dark: #0f172a;
            --glass-bg: rgba(30, 41, 59, 0.75);
            --border-color: rgba(255, 255, 255, 0.1);
            --danger-color: #ef4444; /* Color rojo para borrar */
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }

        body {
            height: 100vh;
            background-color: var(--bg-dark);
            background-image: radial-gradient(circle at 50% 0%, #1e293b 0%, #0f172a 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: var(--text-white);
        }

        .chat-container {
            width: 100%;
            max-width: 450px;
            height: 85vh;
            max-height: 750px;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
        }

        /* --- Cabecera --- */
        .chat-header {
            padding: 20px;
            background: rgba(15, 23, 42, 0.8);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 15px;
            z-index: 10;
        }

        .bot-avatar {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #00dc82 0%, #009640 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 0 15px var(--accent-glow);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .header-info h3 {
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .status-badge {
            font-size: 0.75rem;
            color: var(--accent-green);
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background-color: var(--accent-green);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--accent-green);
            animation: pulse 2s infinite;
        }

        /* --- Chat Box --- */
        .chat-box {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .chat-box::-webkit-scrollbar { width: 6px; }
        .chat-box::-webkit-scrollbar-track { background: transparent; }
        .chat-box::-webkit-scrollbar-thumb { background-color: rgba(255, 255, 255, 0.1); border-radius: 10px; }

        .message {
            max-width: 85%;
            padding: 14px 18px;
            font-size: 0.95rem;
            line-height: 1.5;
            position: relative;
            animation: slideUp 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .message.bot {
            align-self: flex-start;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            color: #e2e8f0;
            border-radius: 4px 18px 18px 18px;
        }

        .message.user {
            align-self: flex-end;
            background: var(--accent-green);
            color: var(--text-dark);
            font-weight: 500;
            border-radius: 18px 18px 4px 18px;
            box-shadow: 0 5px 15px rgba(0, 220, 130, 0.2);
        }

        /* --- Input Area --- */
        .input-area-container {
            padding: 20px;
            background: rgba(15, 23, 42, 0.9);
            border-top: 1px solid var(--border-color);
        }

        .input-wrapper {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            border-radius: 50px;
            padding: 8px 8px 8px 25px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .input-wrapper:focus-within {
            border-color: var(--accent-green);
            box-shadow: 0 0 0 2px rgba(0, 220, 130, 0.2);
            background: rgba(255, 255, 255, 0.08);
        }

        .input-wrapper input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: white;
            font-size: 1rem;
        }

        .input-wrapper input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        /* Botón Enviar */
        .send-btn {
            width: 42px;
            height: 42px;
            background: var(--accent-green);
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            margin-left: 5px;
        }

        .send-btn:hover {
            transform: scale(1.1);
            background: #00c070;
            box-shadow: 0 0 15px var(--accent-green);
        }

        .send-btn svg {
            width: 20px;
            height: 20px;
            stroke: var(--text-dark);
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            margin-left: -2px;
        }

        /* NUEVO: Botón Limpiar */
        .clear-btn {
            width: 42px;
            height: 42px;
            background: transparent; /* Fondo transparente por defecto */
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            margin-left: 5px;
            opacity: 0.6;
        }

        .clear-btn:hover {
            background-color: rgba(239, 68, 68, 0.2); /* Rojo suave */
            opacity: 1;
            transform: scale(1.1);
        }

        .clear-btn svg {
            width: 20px;
            height: 20px;
            stroke: var(--text-white); /* Icono blanco */
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* Al pasar el ratón, el icono se pone rojo */
        .clear-btn:hover svg {
            stroke: var(--danger-color);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(0, 220, 130, 0.7); }
            70% { box-shadow: 0 0 0 6px rgba(0, 220, 130, 0); }
            100% { box-shadow: 0 0 0 0 rgba(0, 220, 130, 0); }
        }
    </style>
</head>
<body>

<div class="chat-container">
    <div class="chat-header">
        <div class="bot-avatar">🤖</div>
        <div class="header-info">
            <h3>Asistente IA</h3>
            <div class="status-badge">
                <div class="status-dot"></div>
                En línea
            </div>
        </div>
    </div>

    <div class="chat-box" id="chat-box">
        <div class="message bot">
            ¡Hola! 👋 Soy la IA de <strong>Autoescuela CANO</strong>.<br><br>
            Estoy aquí para ayudarte con precios, horarios o dudas del teórico.
        </div>
    </div>

    <div class="input-area-container">
        <div class="input-wrapper">
            <input type="text" id="user-input" placeholder="Escribe tu mensaje..." autocomplete="off" onkeypress="handleKeyPress(event)">

            <button class="clear-btn" onclick="clearChat()" title="Limpiar conversación">
                <svg viewBox="0 0 24 24">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                </svg>
            </button>

            <button class="send-btn" onclick="sendMessage()" title="Enviar mensaje">
                <svg viewBox="0 0 24 24">
                    <line x1="22" y1="2" x2="11" y2="13"></line>
                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
    function handleKeyPress(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    }

    // Función para limpiar el chat
    function clearChat() {
        const chatBox = document.getElementById('chat-box');

        // Efecto visual: desvanece el contenido antes de borrarlo
        chatBox.style.opacity = '0';

        setTimeout(() => {
            // Reiniciamos el HTML solo con el mensaje de bienvenida
            chatBox.innerHTML = `
                <div class="message bot">
                    ¡Hola! 👋 Soy la IA de <strong>Autoescuela CANO</strong>.<br><br>
                    El chat se ha limpiado. ¿En qué puedo ayudarte ahora?
                </div>
            `;
            chatBox.style.opacity = '1'; // Vuelve a aparecer
        }, 200);
    }

    function sendMessage() {
        const inputField = document.getElementById('user-input');
        const message = inputField.value.trim();
        if (message === '') return;

        const chatBox = document.getElementById('chat-box');

        // Mensaje Usuario
        chatBox.innerHTML += `<div class="message user">${message}</div>`;
        inputField.value = '';
        chatBox.scrollTop = chatBox.scrollHeight;

        fetch('/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ message: message })
        })
            .then(response => response.json())
            .then(data => {
                setTimeout(() => {
                    chatBox.innerHTML += `<div class="message bot">${data.reply.replace(/\n/g, '<br>')}</div>`;
                    chatBox.scrollTop = chatBox.scrollHeight;
                }, 400);
            })
            .catch(error => {
                console.error('Error:', error);
                chatBox.innerHTML += `<div class="message bot" style="color: #ef4444;">⚠️ Error de conexión con el servidor.</div>`;
            });
    }
</script>

</body>
</html>
