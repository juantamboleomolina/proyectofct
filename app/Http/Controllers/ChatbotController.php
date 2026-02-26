<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function handleMessage(Request $request)
    {
        // 1. Recibimos el mensaje del usuario y lo pasamos a minúsculas
        $userMessage = strtolower($request->input('message'));

        // 2. Respuesta por defecto por si no entendemos lo que dice
        $botReply = "¡Hola! Soy el asistente virtual de la Autoescuela. Puedes preguntarme sobre nuestros horarios, el precio de las clases o dónde estamos.";

        // 3. Lógica del bot (Buscamos palabras clave en su mensaje)
        if (str_contains($userMessage, 'horario') || str_contains($userMessage, 'abierta')) {

            $botReply = "🕒 Nuestro horario es de Lunes a Viernes de 09:00 a 14:00 y de 16:00 a 20:00.";

        } elseif (str_contains($userMessage, 'precio') || str_contains($userMessage, 'cuanto valen') || str_contains($userMessage, 'cuestan')) {

            $botReply = "💰 Tenemos varias ofertas:\n- Matrícula: 50€\n- 1 Clase práctica: 28€\n- Bono de 10 clases: 250€";

        } elseif (str_contains($userMessage, 'donde') || str_contains($userMessage, 'ubicación') || str_contains($userMessage, 'direccion')) {

            $botReply = "📍 Estamos en la Calle Mayor, número 15. ¡Pásate cuando quieras!";

        }

        // 4. Devolvemos la respuesta en formato JSON (ideal para conectar con WhatsApp o un frontend)
        return response()->json([
            'reply' => $botReply
        ]);
    }
}
