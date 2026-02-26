<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Simulador Chatbot Autoescuela</title>
    <style>
body { font-family: Arial, sans-serif; background-color: #ece5dd; display: flex; justify-content: center; padding: 20px; }
        .chat-container { width: 100%; max-width: 400px; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .chat-header { background: #075e54; color: white; padding: 15px; text-align: center; font-weight: bold; }
        .chat-box { height: 400px; overflow-y: auto; padding: 15px; display: flex; flex-direction: column; background-image: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png'); }
        .message { max-width: 80%; padding: 10px; border-radius: 10px; margin-bottom: 10px; word-wrap: break-word; }
        .message.user { background: #dcf8c6; align-self: flex-end; }
            .message.bot { background: white; align-self: flex-start; border: 1px solid #ccc; }
            .input-area { display: flex; padding: 10px; background: #f0f0f0; }
        .input-area input { flex: 1; padding: 10px; border-radius: 20px; border: 1px solid #ccc; outline: none; }
                .input-area button { background: #128c7e; color: white; border: none; padding: 10px 15px; margin-left: 10px; border-radius: 50%; cursor: pointer; }
                    </style>
</head>
<body>

<div class="chat-container">
    <div class="chat-header">Autoescuela Bot 🚗</div>
    <div class="chat-box" id="chat-box">
        <div class="message bot">¡Hola! Soy el asistente virtual de la Autoescuela. ¿En qué te puedo ayudar?</div>
    </div>
    <div class="input-area">
        <input type="text" id="user-input" placeholder="Escribe un mensaje..." onkeypress="handleKeyPress(event)">
        <button onclick="sendMessage()">Enviar</button>
    </div>
</div>

<script>
    function handleKeyPress(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    }

    function sendMessage() {
        const inputField = document.getElementById('user-input');
        const message = inputField.value.trim();
        if (message === '') return;

        const chatBox = document.getElementById('chat-box');

        // Mostrar el mensaje del usuario
        chatBox.innerHTML += `<div class="message user">${message}</div>`;
        inputField.value = '';
        chatBox.scrollTop = chatBox.scrollHeight;

        // Enviar el mensaje a Laravel (al ChatbotController)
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
            // Mostrar la respuesta del bot
            chatBox.innerHTML += `<div class="message bot">${data.reply.replace(/\n/g, '<br>')}</div>`;
            chatBox.scrollTop = chatBox.scrollHeight;
        })
        .catch(error => {
            console.error('Error:', error);
            chatBox.innerHTML += `<div class="message bot">Lo siento, ha ocurrido un error de conexión.</div>`;
        });
    }
</script>

</body>
</html>
