<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramBotController extends Controller
{
    public function handleWebhook(Request $request)
    {
        $update = Telegram::getWebhookUpdate();
        $message = $update->getMessage();

        if (!$message) return response('OK', 200);

        $chatId = $message->getChat()->getId();
        $nombreCliente = $message->getChat()->getFirstName() ?? 'Alumno';
        $idDuena = 6931104233;

        // --- GESTIÓN DE CONTACTO (TELÉFONO) ---
        if ($message->has('contact')) {
            $telefono = $message->getContact()->getPhoneNumber();
            Telegram::sendMessage([
                'chat_id' => $idDuena,
                'text' => "☎️ *NUEVO TELÉFONO RECIBIDO*\n\nAlumno: $nombreCliente\nTeléfono: `$telefono`",
                'parse_mode' => 'Markdown'
            ]);
            return $this->enviarRespuesta($chatId, "✅ ¡Gracias! Hemos pasado tu contacto a administración. Te llamaremos pronto.");
        }

        if (!$message->has('text')) return response('OK', 200);
        $text = mb_strtolower($message->getText(), 'UTF-8');

        // --- NOTIFICACIÓN A LA DUEÑA ---
        if ($chatId != $idDuena) {
            try {
                $username = $message->getChat()->getUsername();
                $enlace = $username ? "https://t.me/$username" : "tg://user?id=$chatId";
                Telegram::sendMessage([
                    'chat_id' => $idDuena,
                    'text' => "🔔 *MENSAJE DE:* $nombreCliente\n💬: $text\n🔗 [RESPONDER]($enlace)",
                    'parse_mode' => 'Markdown'
                ]);
            } catch (\Exception $e) {}
        }

        // --- NAVEGACIÓN PRINCIPAL ---
        if (in_array($text, ['/start', 'hola', 'menú', '🔙 volver al inicio'])) {
            return $this->enviarMenuPrincipal($chatId, "¡Hola $nombreCliente! 👋 Bienvenido a *Autoescuela Cano*.\n\n¿De qué permiso quieres consultar información y precios?");
        }

        // --- SUBMENÚ DE CATEGORÍAS ---
        if (str_contains($text, 'precio') || $text == '/precios') {
            return $this->enviarMenuCategorias($chatId);
        }

        // --- PERMISOS DE COCHE ---
        if (str_contains($text, 'permisos de coche')) {
            return $this->enviarMenuCoche($chatId);
        }

        if (str_contains($text, '🚗 curso b presencial')) {
            return $this->enviarDetallePermiso($chatId, "🚗 *CURSO B PRESENCIAL - 300€*", "• Curso teórico\n• Tramitación de expediente\n• Material didáctico\n• Acceso a test\n• Resolución de preguntas online\n• Tasa Oficial Jefatura Tráfico");
        }

        if (str_contains($text, '💻 curso betflix')) {
            return $this->enviarDetallePermiso($chatId, "💻 *CURSO BETFLIX (B DESDE CASA) - 300€*", "• Curso teórico online\n• Tramitación de expediente\n• Materiales didácticos\n• Acceso test online\n• Profesor online para consultas\n• Tasa Oficial Jefatura Tráfico");
        }

        if (str_contains($text, '🏆 curso completo b')) {
            return $this->enviarDetallePermiso($chatId, "🏆 *CURSO COMPLETO B (TEÓRICO+10) - 600€*", "• Curso teórico\n• Tramitación de expediente\n• 11 prácticas de 45 min\n• Materiales didácticos\n• Acceso test online\n• Profesor online para dudas\n• Tasa Jefatura de tráfico");
        }

        // --- PERMISOS DE MOTO ---
        if (str_contains($text, 'permisos de moto')) {
            return $this->enviarMenuMoto($chatId);
        }

        if (str_contains($text, '🛵 permiso am (ciclomotor)')) {
            return $this->enviarDetallePermiso($chatId, "🛵 *PERMISO AM TEÓRICO - 250€*", "• Automático/Manual\n• Matrícula\n• Tramitación de expediente\n• Material didáctico\n• Examen Teórico\n• Examen práctico\n• 1 Clase pista\n• Tasa Oficial Jefatura Tráfico");
        }

        if (str_contains($text, '🏍️ permiso a1/a2')) {
            return $this->enviarDetallePermiso($chatId, "🏍️ *PERMISO A1 / A2 TEÓRICO - 300€*", "• Automático/Manual\n• Matrícula\n• Tramitación de expediente\n• Material didáctico\n• Teórico para prueba común/específico\n• Primer Examen Teórico\n• Tasa Oficial Jefatura Tráfico");
        }

        if (str_contains($text, '⚡ permiso a (moto potente)')) {
            return $this->enviarDetallePermiso($chatId, "⚡ *PERMISO A - 300€*", "• Matrícula\n• Material didáctico\n• 3 Horas Teóricas\n• 4 Horas Circulación\n• 2 Horas Circulación\n• Tasas de la Jefatura Provincial de Tráfico");
        }

        // --- PESADOS Y OTROS ---
        if (str_contains($text, '🚚 camión / bus')) {
            return $this->enviarMenuPesados($chatId);
        }

        if (str_contains($text, '🚛 permiso c (camión)')) {
            return $this->enviarDetallePermiso($chatId, "🚛 *PERMISO C - 300€*", "• Matrícula\n• Tramitación de expediente\n• Material didáctico\n• Teórico prueba común/específico\n• Tasa Oficial Jefatura Tráfico");
        }

        if (str_contains($text, '🚌 permiso d (bus)')) {
            return $this->enviarDetallePermiso($chatId, "🚌 *PERMISO D - 300€*", "• Matrícula\n• Tramitación de expediente\n• Material Didáctico\n• Teórico prueba Específico\n• Tasa Oficial Jefatura Provincial Tráfico");
        }

        if (str_contains($text, '📦 otros packs')) {
            return $this->enviarMenuPacks($chatId);
        }

        if (str_contains($text, '💎 paquete 3 sesiones')) {
            return $this->enviarDetallePermiso($chatId, "💎 *PAQUETE 3 SESIONES - 200€*", "• 3 consultas privadas programadas según tu conveniencia.\n• Válido por 6 meses.");
        }

        if (str_contains($text, '📈 pack 10 prácticas')) {
            return $this->enviarDetallePermiso($chatId, "📈 *PACK 10 PRÁCTICAS - 300€*", "• 10 prácticas de coche por la zona de examen.");
        }

        // --- INFORMACIÓN ESTÁTICA ---
        if (str_contains($text, 'horario')) {
            return $this->enviarRespuesta($chatId, "🕒 *HORARIO CONTINUO:*\nLunes a Viernes: 10:00 a 21:00.");
        }

        if (str_contains($text, 'ubicación') || str_contains($text, '📍')) {
            return $this->enviarRespuesta($chatId, "📍 *UBICACIÓN:*\nAv. Gutiérrez Mellado, 50, Molina de Segura.\n[Abrir en Google Maps](https://www.google.com/maps/search/?api=1&query=Autoescuela+Cano+Molina+de+Segura)");
        }

        if (str_contains($text, 'contacto')) {
            return $this->pedirTelefono($chatId);
        }

        return $this->enviarRespuesta($chatId, "🤔 No te entiendo. Usa los botones del menú.");
    }

    // --- MENÚS DE NAVEGACIÓN ---

    private function enviarMenuPrincipal($chatId, $texto) {
        $keyboard = [['💰 Ver Permisos y Precios'], ['🕒 Horarios', '📍 Ubicación'], ['📞 Contacto']];
        return $this->responderConTeclado($chatId, $texto, $keyboard);
    }

    private function enviarMenuCategorias($chatId) {
        $keyboard = [['🚗 Permisos de Coche', '🏍️ Permisos de Moto'], ['🚚 Camión / Bus', '📦 Otros Packs'], ['🔙 Volver al Inicio']];
        return $this->responderConTeclado($chatId, "📂 *Selecciona una categoría:*", $keyboard);
    }

    private function enviarMenuCoche($chatId) {
        $keyboard = [['🚗 Curso B Presencial'], ['💻 Curso Betflix'], ['🏆 Curso Completo B'], ['🔙 Volver al Inicio']];
        return $this->responderConTeclado($chatId, "🚗 *Opciones Permiso B:*", $keyboard);
    }

    private function enviarMenuMoto($chatId) {
        $keyboard = [['🛵 Permiso AM (Ciclomotor)'], ['🏍️ Permiso A1/A2'], ['⚡ Permiso A (Moto potente)'], ['🔙 Volver al Inicio']];
        return $this->responderConTeclado($chatId, "🏍️ *Opciones de Moto:*", $keyboard);
    }

    private function enviarMenuPesados($chatId) {
        $keyboard = [['🚛 Permiso C (Camión)'], ['🚌 Permiso D (Bus)'], ['🔙 Volver al Inicio']];
        return $this->responderConTeclado($chatId, "🚚 *Permisos Profesionales:*", $keyboard);
    }

    private function enviarMenuPacks($chatId) {
        $keyboard = [['💎 Paquete 3 sesiones'], ['📈 Pack 10 prácticas'], ['🔙 Volver al Inicio']];
        return $this->responderConTeclado($chatId, "📦 *Packs Especiales:*", $keyboard);
    }

    // --- FUNCIONES AUXILIARES ---

    private function enviarDetallePermiso($chatId, $titulo, $info) {
        $mensaje = "$titulo\n\n$info\n\n🔗 *Más info y reserva:* [Pulsar aquí](https://www.cano-autoescuela.com/precios-y-packs)";
        return $this->enviarRespuesta($chatId, $mensaje);
    }

    private function pedirTelefono($chatId) {
        $keyboard = [[['text' => '📱 ENVIAR MI TELÉFONO', 'request_contact' => true]], ['🔙 Volver al Inicio']];
        return $this->responderConTeclado($chatId, "📞 Pulsa el botón para que administración te llame y resuelva tus dudas:", $keyboard);
    }

    private function responderConTeclado($chatId, $texto, $keyboard) {
        return Telegram::sendMessage([
            'chat_id' => $chatId,
            'text' => $texto,
            'parse_mode' => 'Markdown',
            'reply_markup' => json_encode(['keyboard' => $keyboard, 'resize_keyboard' => true])
        ]);
    }

    private function enviarRespuesta($chatId, $texto) {
        return Telegram::sendMessage([
            'chat_id' => $chatId,
            'text' => $texto,
            'parse_mode' => 'Markdown',
            'disable_web_page_preview' => false
        ]);
    }
}
