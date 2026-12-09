<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hospedaje Pro — Gestiona tu hotel de forma inteligente</title>
    <!-- Google Fonts: Montserrat -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/landing.css') }}" rel="stylesheet">
    <style>
        /* ESTILO GLOBAL: Fondo líquido oscuro con luces difusas neón */
        .m-body {
            font-family: 'Montserrat', sans-serif !important;
            background-color: #060810 !important;
            color: #f8fafc !important;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* NAVBAR CON GLASSMORPHISM OSCURO */
        .m-nav {
            background: rgba(6, 8, 16, 0.75) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        .m-brand, .m-navlinks a { color: #f8fafc !important; }

        /* HERO PRINCIPAL CON LUCES LÍQUIDAS DIFUSAS (FUCSIA Y CIAN) */
        .m-hero {
            padding-top: 150px !important;
            padding-bottom: 100px !important;
            background: 
                radial-gradient(circle at 15% 25%, rgba(139, 92, 246, 0.3) 0%, transparent 45%),
                radial-gradient(circle at 85% 75%, rgba(6, 182, 212, 0.25) 0%, transparent 45%),
                radial-gradient(circle at 50% 50%, rgba(236, 72, 153, 0.2) 0%, transparent 55%),
                #060810 !important;
            position: relative;
        }

        .m-badge {
            background: rgba(255, 255, 255, 0.05) !important;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            color: #e2e8f0 !important;
            padding: 8px 18px;
            border-radius: 30px;
        }

        .m-hero h1 { color: #ffffff !important; }
        .m-hero p.lead { color: #94a3b8 !important; }

        /* Tarjetas de estadísticas estilo cristal puro */
        .m-stat {
            background: rgba(255, 255, 255, 0.03) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            border-radius: 20px !important;
            padding: 20px !important;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        }
        .m-stat .n span { color: #22d3ee !important; }
        .m-stat .l { color: #94a3b8 !important; }

        /* SECCIÓN FUNCIONES (Con tu foto real y tarjetas de cristal neón) */
        .m-section#funciones {
            width: 100% !important;
            max-width: 100% !important;
            padding: 100px 0 !important;
            background: linear-gradient(rgba(10, 14, 28, 0.35), rgba(10, 14, 28, 0.45)), url('https://cdn.pixabay.com/photo/2021/12/11/07/59/hotel-6862159_1280.jpg') no-repeat center center !important;
            background-size: cover !important;
            background-attachment: fixed !important;    
        }
        .m-section#funciones h2, .m-section#funciones .sub {
            color: #ffffff !important;
            text-shadow: 0 2px 15px rgba(0,0,0,0.9);
        }
        .m-section#funciones > * {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .m-feature {
            background: rgba(10, 12, 22, 0.7) !important;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 20px 40px 0 rgba(0, 0, 0, 0.5);
            border-radius: 24px !important;
            transition: transform 0.3s ease, border-color 0.3s ease;
        }
        .m-feature:hover {
            transform: translateY(-5px);
            border-color: rgba(236, 72, 153, 0.5) !important;
            background: rgba(10, 12, 22, 0.82) !important;
        }
        .m-feature h3 { color: #ffffff !important; }
        .m-feature p { color: #cbd5e1 !important; }

        /* SECCIÓN PRECIOS CON LUCES FLUIDAS */
        .m-pricing {
            background: 
                radial-gradient(circle at 10% 50%, rgba(6, 182, 212, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 90% 50%, rgba(236, 72, 153, 0.15) 0%, transparent 40%),
                #060810 !important;
            padding: 100px 0 !important;
        }
        .m-pricing h2 { color: #ffffff !important; }
        .m-pricing .sub { color: #94a3b8 !important; }

        .m-price {
            background: rgba(255, 255, 255, 0.03) !important;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            border-radius: 26px !important;
            color: #f8fafc !important;
            transition: transform 0.3s ease;
        }
        .m-price:hover { transform: translateY(-6px); }
        .m-price.feat {
            background: rgba(255, 255, 255, 0.06) !important;
            border: 2px solid #ec4899 !important;
            box-shadow: 0 20px 40px 0 rgba(236, 72, 153, 0.25);
        }
        .m-price h3, .m-price .amt { color: #ffffff !important; }
        .m-price ul li { color: #cbd5e1 !important; }

        /* CTA BAND Y FOOTER */
        .m-cta-band {
            background: rgba(10, 12, 22, 0.8) !important;
            backdrop-filter: blur(16px);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 80px 20px !important;
            text-align: center;
        }
        .m-cta-band h2 { color: #ffffff !important; }
        .m-cta-band p { color: #94a3b8 !important; }

        .m-foot {
            background: #04050a !important;
            border-top: 1px solid rgba(255, 255, 255, 0.04);
            color: #64748b !important;
            padding: 30px 0 !important;
        }

        /* BOTONES DE CRISTAL / NEÓN */
        .m-btn {
            border-radius: 14px !important;
            backdrop-filter: blur(10px);
            font-weight: 600 !important;
            letter-spacing: 0.5px;
            transition: all 0.3s ease !important;
        }
        .m-btn-brand {
            background: linear-gradient(135deg, #06b6d4, #3b82f6) !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            box-shadow: 0 4px 20px rgba(6, 182, 212, 0.4);
        }
        .m-btn-gold {
            background: linear-gradient(135deg, #ec4899, #8b5cf6) !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            box-shadow: 0 4px 20px rgba(236, 72, 153, 0.4);
        }
        .m-btn-ghost {
            background: rgba(255, 255, 255, 0.05) !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
        }
        .m-btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.15);
        }

        @media (max-width: 768px) {
            .m-nav {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 10px 14px !important;
                gap: 8px;
            }

            .m-brand {
                font-size: 1rem !important;
                white-space: nowrap;
                margin: 0 auto;
            }

            .m-navlinks {
                display: flex !important;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                max-width: 360px;
                gap: 10px;
            }

            .m-navlinks a[href="#funciones"],
            .m-navlinks a[href="#precios"] {
                display: none !important;
            }

            .m-navlinks a[href*="login"] {
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
                padding: 8px 14px !important;
                font-size: 0.85rem !important;
                font-weight: 600 !important;
                color: #ffffff !important;
                background: rgba(255, 255, 255, 0.08) !important;
                border: 1px solid rgba(34, 211, 238, 0.45) !important;
                border-radius: 14px !important;
                box-shadow: 0 4px 16px rgba(6, 182, 212, 0.2);
                white-space: nowrap;
                text-decoration: none;
            }

            .m-navlinks .m-btn-brand {
                padding: 8px 14px !important;
                font-size: 0.85rem !important;
                white-space: nowrap;
            }
        }

    </style>
</head>
<body class="m-body">

<!-- Navbar -->
<nav class="m-nav" id="nav">
    <a href="{{ route('landing') }}" class="m-brand"><span class="m-logo"><i class="bi bi-buildings-fill"></i></span> Hospedaje Pro</a>
    <div class="m-navlinks">
        <a href="#funciones">Funciones</a>
        <a href="#precios">Precios</a>
        <a href="{{ route('login') }}">Iniciar sesión</a>
        <a href="{{ route('registro') }}" class="m-btn m-btn-brand"><i class="bi bi-rocket-takeoff"></i> Prueba gratis</a>
    </div>
</nav>

<!-- Hero -->
<header class="m-hero">
    <div class="m-hero-inner">
        <span class="m-badge">🏨 Plataforma SaaS #1 para Hoteles y Hospedajes en LATAM</span>
        <h1>Gestiona tu hotel<br><span class="m-gradient-text" style="color: #22d3ee; font-style: italic;">de forma inteligente</span></h1>
        <p class="lead">Todo lo que necesitas para administrar reservas, huéspedes, facturación y habitaciones. Sin complicaciones, desde cualquier dispositivo.</p>
        <div class="m-hero-cta">
            <a href="{{ route('registro') }}" class="m-btn m-btn-gold"><i class="bi bi-rocket-takeoff"></i> Comenzar gratis — 30 días</a>
            <a href="#precios" class="m-btn m-btn-ghost"><i class="bi bi-tag"></i> Ver precios</a>
        </div>
        <div class="m-stats">
            <div class="m-stat"><div class="n"><span>500+</span></div><div class="l">Hoteles activos</div></div>
            <div class="m-stat"><div class="n"><span>120k+</span></div><div class="l">Reservas gestionadas</div></div>
            <div class="m-stat"><div class="n"><span>99.9%</span></div><div class="l">Uptime garantizado</div></div>
            <div class="m-stat"><div class="n"><span>30 días</span></div><div class="l">Prueba gratuita</div></div>
        </div>
    </div>
</header>

<!-- Funciones -->
<section class="m-section" id="funciones">
    <h2>Todo tu hospedaje en un solo lugar</h2>
    <p class="sub">Una plataforma completa pensada para la operación diaria de hoteles, hostales y casas de hospedaje.</p>
    <div class="m-feature-grid">
        <div class="m-feature"><div class="ic"><i class="bi bi-journal-check"></i></div><h3>Reservas y Check-in</h3><p>Crea reservas en segundos, controla check-in/check-out y el estado de cada habitación en tiempo real.</p></div>
        <div class="m-feature"><div class="ic"><i class="bi bi-calendar3"></i></div><h3>Calendario y Disponibilidad</h3><p>Visualiza la ocupación por día y habitación con un calendario claro e interactivo.</p></div>
        <div class="m-feature gold"><div class="ic"><i class="bi bi-receipt"></i></div><h3>Facturación e IGV</h3><p>Emite comprobantes, registra pagos (efectivo, tarjeta, Yape) y controla las cuentas por cobrar.</p></div>
        <div class="m-feature"><div class="ic"><i class="bi bi-brush"></i></div><h3>Housekeeping</h3><p>Tablero de limpieza y mantenimiento para coordinar al equipo y dejar las habitaciones listas.</p></div>
        <div class="m-feature"><div class="ic"><i class="bi bi-bar-chart-line"></i></div><h3>Reportes y Tarifas</h3><p>Ingresos, ocupación, habitaciones más rentables y tarifas por temporada alta o baja.</p></div>
        <div class="m-feature gold"><div class="ic"><i class="bi bi-phone"></i></div><h3>Multiplataforma</h3><p>Diseño responsivo: administra tu hotel desde la computadora, la tablet o el celular.</p></div>
    </div>
</section>

<!-- Precios -->
<section class="m-pricing">
    <div class="m-section" id="precios">
        <h2>Planes para cada hospedaje</h2>
        <p class="sub">Empieza gratis y escala cuando lo necesites. Sin permanencia.</p>
        <div class="m-price-grid">
            @foreach ($planes as $plan)
                <div class="m-price {{ $plan->slug === 'pro' ? 'feat' : '' }}">
                    @if ($plan->slug === 'pro')<span class="tag">MÁS POPULAR</span>@endif
                    <h3>{{ $plan->nombre }}</h3>
                    <div class="amt">
                        @if ($plan->precio_mensual > 0) S/ {{ number_format($plan->precio_mensual, 0) }}<small>/mes</small>
                        @else Gratis @endif
                    </div>
                    <ul>
                        <li><i class="bi bi-check-circle-fill"></i> {{ $plan->limiteHabitaciones() }} habitaciones</li>
                        <li><i class="bi bi-check-circle-fill"></i> {{ $plan->limiteUsuarios() }} usuarios</li>
                        <li><i class="bi bi-{{ $plan->permite_reportes ? 'check-circle-fill' : 'dash-circle text-muted' }}"></i> Reportes y exportación</li>
                        <li><i class="bi bi-{{ $plan->permite_temporadas ? 'check-circle-fill' : 'dash-circle text-muted' }}"></i> Tarifas de temporada</li>
                    </ul>
                    <a href="{{ route('registro') }}" class="m-btn {{ $plan->slug === 'pro' ? 'm-btn-gold' : 'm-btn-brand' }}" style="width:100%">Elegir {{ $plan->nombre }}</a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA final -->
<section class="m-cta-band">
    <h2>Lleva tu hotel al siguiente nivel</h2>
    <p>Únete a cientos de hospedajes que ya gestionan su operación con Hospedaje Pro.</p>
    <a href="{{ route('registro') }}" class="m-btn m-btn-gold"><i class="bi bi-rocket-takeoff"></i> Crear mi cuenta gratis</a>
</section>

<footer class="m-foot">
    © {{ date('Y') }} Hospedaje Pro · Plataforma de gestión hotelera ·
    <a href="{{ route('login') }}" style="color:#9fb2cb">Iniciar sesión</a>
</footer>

<script>
    const nav = document.getElementById('nav');
    const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 30);
    document.addEventListener('scroll', onScroll); onScroll();
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const t = document.querySelector(a.getAttribute('href'));
            if (t){ e.preventDefault(); t.scrollIntoView({behavior:'smooth'}); }
        });
    });
</script>
</body>
</html>