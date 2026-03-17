<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autoescuela CANO | Next Gen Driving</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-dark: #0f172a;
            --accent-green: #00dc82; /* Verde Neón Moderno */
            --accent-glow: rgba(0, 220, 130, 0.5);
            --text-white: #f8fafc;
            --text-grey: #94a3b8;
            --glass-bg: rgba(30, 41, 59, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }

        body {
            height: 100vh;
            background-color: var(--bg-dark);
            /* Imagen de fondo oscura y de alta calidad con superposición */
            background-image:
                linear-gradient(to bottom, rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.95)),
                url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?q=80&w=1920&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            color: var(--text-white);
        }

        /* Efecto de luz ambiental de fondo */
        body::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(0, 220, 130, 0.15) 0%, rgba(0,0,0,0) 70%);
            top: -100px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 0;
            animation: pulseLight 8s infinite alternate;
        }

        .container {
            position: relative;
            z-index: 10;
            max-width: 900px;
            padding: 40px;
            text-align: center;
            /* Efecto cristal (Glassmorphism) */
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: slideUp 1s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        /* La L Flotante y Brillante */
        .badge-container {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        .l-plate {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #00b060 0%, #009640 100%);
            color: white;
            font-size: 50px;
            font-weight: 900;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 12px;
            box-shadow: 0 0 30px var(--accent-glow); /* Resplandor neón */
            border: 2px solid rgba(255,255,255,0.2);
            animation: float 6s ease-in-out infinite;
            transform-style: preserve-3d;
        }

        h1 {
            font-size: 4rem;
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -2px;
            margin-bottom: 20px;
            background: linear-gradient(to right, #ffffff, #94a3b8);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        h1 span {
            color: var(--accent-green);
            background: none;
            -webkit-text-fill-color: var(--accent-green);
            text-shadow: 0 0 20px rgba(0, 220, 130, 0.3);
        }

        p {
            font-size: 1.25rem;
            color: var(--text-grey);
            margin-bottom: 50px;
            font-weight: 300;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Botón Moderno */
        .cta-button {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 18px 45px;
            font-size: 1.1rem;
            font-weight: 600;
            color: #0f172a; /* Texto oscuro para contraste */
            background: var(--accent-green);
            text-decoration: none;
            border-radius: 100px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 0 20px var(--accent-glow);
            overflow: hidden;
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: 0.5s;
        }

        .cta-button:hover {
            transform: scale(1.05) translateY(-2px);
            box-shadow: 0 0 40px var(--accent-glow);
            background: #00cba0;
        }

        .cta-button:hover::before {
            left: 100%;
        }

        .cta-button svg {
            width: 20px;
            height: 20px;
            transition: transform 0.3s ease;
        }

        .cta-button:hover svg {
            transform: translateX(5px);
        }

        /* Footer pequeño */
        .features {
            margin-top: 40px;
            display: flex;
            justify-content: center;
            gap: 20px;
            font-size: 0.9rem;
            color: var(--text-grey);
            opacity: 0.7;
        }

        .features span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Animaciones */
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(-3deg); }
            50% { transform: translateY(-10px) rotate(3deg); }
        }

        @keyframes pulseLight {
            0% { opacity: 0.5; transform: translateX(-50%) scale(1); }
            100% { opacity: 0.8; transform: translateX(-50%) scale(1.2); }
        }

        /* Responsivo */
        @media (max-width: 768px) {
            h1 { font-size: 2.5rem; }
            .container { padding: 20px; width: 90%; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="badge-container">
        <div class="l-plate">L</div>
    </div>

    <h1>Autoescuela <span>CANO</span></h1>
    <p>Olvídate de las esperas. Consulta precios, horarios y gestiona tus clases con nuestra IA de última generación.</p>

    <a href="{{ url('/simulador-chat') }}" class="cta-button">
        Iniciar Asistente
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
    </a>

    <div class="features">
        <span>✓ Disponible 24/7</span>
        <span>•</span>
        <span>✓ Respuesta Inmediata</span>
    </div>
</div>

</body>
</html>
