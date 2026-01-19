<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formación Política - El Grodito Vidaure</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --naranja-principal: #FF6600;
            --naranja-oscuro: #E55A00;
            --naranja-claro: #FF8C42;
            --blanco: #FFFFFF;
            --gris-oscuro: #333333;
            --gris-medio: #666666;
            --gris-claro: #F5F5F5;
            --gris-borde: #DDDDDD;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: var(--gris-oscuro);
        }
        
        .seccion-encabezado {
            color: var(--blanco);
            padding: 120px 0 80px 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .banner-img-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
        }

        .banner-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            filter: brightness(0.6);
        }

        .banner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to right, 
                rgba(17, 16, 16, 0.75),  /* 80% opacidad */
                rgba(40, 15, 0, 0.85) /* 85% opacidad */
            );
            z-index: -1;
        }


        .contenido-banner {
            position: relative;
            z-index: 1;
        }
        
        .badge-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .badge {
            background-color: rgba(255, 255, 255, 0.25); /* Más transparente */
            padding: 8px 20px;
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .titulo-principal {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .titulo-principal h1 {
            
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 10px;
            text-shadow: 0 0 1px rgba(0, 0, 0, 0.8), 
                        3px 3px 10px rgba(0, 0, 0, 0.5), /* Sombra más fuerte */
                        0 0 20px rgba(255, 255, 255, 0.2); /* Brillo suave alrededor */
            color: #FFFFFF;
        }

        
        .titulo-principal h2 {
            font-size: 1.8rem;
            font-weight: 400;
            opacity: 0.95;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.4),
                        0 0 15px rgba(255, 255, 255, 0.15);
            color: #FFFFFF;
        }
        
        .descripcion {
            max-width: 800px;
            margin: 0 auto 40px;
            text-align: center;
            font-size: 1.2rem;
            line-height: 1.6;
            padding: 0 20px;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.4),
                        0 0 10px rgba(255, 255, 255, 0.1);
            color: #F8F8F8; /* Un blanco ligeramente más suave */
        }

        .descripcion strong {
            color: #FFC107; /* Amarillo dorado para destacar */
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
        }
        
        .video-container {
            display: flex;
            justify-content: center;
            margin-bottom: 50px;
        }
        
        .btn-video {
            background-color: rgba(255, 255, 255, 0.95); /* Menos transparente */
            color: var(--naranja-principal);
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3),
                        0 0 15px rgba(255, 255, 255, 0.2); /* Brillo adicional */
        }
        
        .btn-video:hover {
            background-color: rgba(255, 255, 255, 1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4),
                        0 0 20px rgba(255, 255, 255, 0.3);
        }
        
        .btn-video i {
            font-size: 1.5rem;
        }
        
        .acceso-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .logo-acceso {
            text-align: center;
            margin-bottom: 10px;
        }
        
        .logo-acceso h3 {
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: 2px;
            margin: 0;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5),
                        0 0 15px rgba(255, 165, 0, 0.3);
            color: #FFFFFF;
        }
        
        .btn-acceso {
            background-color: transparent;
            color: var(--blanco);
            border: 2px solid var(--blanco);
            padding: 12px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 180px;
        }
        
        .btn-acceso:hover {
            background-color: var(--blanco);
            color: var(--naranja-principal);
        }
        
        .btn-registro {
            background-color: var(--blanco);
            color: var(--naranja-principal);
            border: 2px solid var(--blanco);
        }
        
        .btn-registro:hover {
            background-color: transparent;
            color: var(--blanco);
        }
        
        /* Sección 2: Programas */
        .seccion-programas {
            padding: 80px 0;
            background-color: var(--blanco);
        }
        
        .titulo-seccion {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .titulo-seccion h2 {
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--gris-oscuro);
            margin-bottom: 15px;
        }
        
        .subtitulo-seccion {
            text-align: center;
            font-size: 1.3rem;
            color: var(--gris-medio);
            margin-bottom: 50px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            padding: 0 20px;
        }
        
        .separador {
            height: 1px;
            background-color: var(--gris-borde);
            width: 100%;
            margin: 40px 0;
        }
        
        .programa-destacado {
            background-color: var(--gris-claro);
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 50px;
            border-left: 5px solid var(--naranja-principal);
        }
        
        .etiqueta-nuevo {
            display: inline-block;
            background-color: var(--naranja-principal);
            color: var(--blanco);
            padding: 6px 15px;
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .programa-destacado h3 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--gris-oscuro);
            margin-bottom: 10px;
        }
        
        .fecha-programa {
            font-size: 1.1rem;
            color: var(--gris-medio);
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .descripcion-programa {
            font-size: 1.1rem;
            line-height: 1.7;
            color: var(--gris-oscuro);
            margin-bottom: 30px;
        }
        
        .btn-ver-programas {
            background-color: var(--naranja-principal);
            color: var(--blanco);
            border: none;
            padding: 12px 35px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-ver-programas:hover {
            background-color: var(--naranja-oscuro);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 102, 0, 0.2);
        }
        
        .programas-lista {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .programa-card {
            background-color: var(--blanco);
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--gris-borde);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        
        .programa-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: var(--naranja-claro);
        }
        
        .programa-card h4 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gris-oscuro);
            margin-bottom: 20px;
            min-height: 70px;
        }
        
        .btn-ir-programa {
            background-color: transparent;
            color: var(--naranja-principal);
            border: 2px solid var(--naranja-principal);
            padding: 10px 25px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: auto;
            text-align: center;
            width: 100%;
        }
        
        .btn-ir-programa:hover {
            background-color: var(--naranja-principal);
            color: var(--blanco);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .titulo-principal h1 {
                font-size: 2.5rem;
            }
            
            .titulo-principal h2 {
                font-size: 1.4rem;
            }
            
            .descripcion {
                font-size: 1.1rem;
                padding: 0 15px;
            }
            
            .btn-video {
                padding: 12px 30px;
                font-size: 1.1rem;
            }
            
            .acceso-container {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }
            
            .logo-acceso h3 {
                font-size: 1.8rem;
            }
            
            .titulo-seccion h2 {
                font-size: 2.2rem;
            }
            
            .subtitulo-seccion {
                font-size: 1.1rem;
            }
            
            .programa-destacado {
                padding: 25px;
            }
            
            .programa-destacado h3 {
                font-size: 1.7rem;
            }
        }
        
        @media (max-width: 480px) {
            .titulo-principal h1 {
                font-size: 2rem;
            }
            
            .badge {
                padding: 6px 15px;
                font-size: 0.8rem;
            }
            
            .btn-video {
                padding: 10px 25px;
                font-size: 1rem;
            }
            
            .titulo-seccion h2 {
                font-size: 1.8rem;
            }
            
            .programas-lista {
                grid-template-columns: 1fr;
            }
        }

        /* Añade esto al CSS general */
        .navbar {
            transition: all 0.3s ease;
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
        }

        .nav-link {
            margin: 0 15px;
            font-size: 1.1rem;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: var(--naranja-principal) !important;
        }

        /* Ajuste para contenido cuando hay menú fijo */
        body {
            padding-top: 80px; /* Añade espacio para el menú fijo */
        }

        .programa-img-container {
            width: 100%;
            height: 180px;
            overflow: hidden;
            border-radius: 8px 8px 0 0;
            margin-bottom: 20px;
        }

        .programa-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform 0.3s ease;
        }

        .programa-card:hover .programa-img {
            transform: scale(1.05);
        }
        .programas-ocultos {
            display: none; /* Oculto por defecto */
            /* Elimina las propiedades de transform/opacity si usas jQuery */
        }
        /* Menú naranja degradado */
        .menu-naranja {
            background: linear-gradient(135deg, var(--naranja-principal) 0%, var(--naranja-oscuro) 100%);
            padding: 15px 0;
            box-shadow: 0 4px 15px rgba(229, 90, 0, 0.3);
            transition: all 0.3s ease;
        }

        .menu-naranja .navbar-brand {
            color: white !important;
            font-size: 1.5rem;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
        }

        .menu-naranja .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            margin: 0 15px;
            font-size: 1.1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .menu-naranja .nav-link:hover,
        .menu-naranja .nav-link.active {
            color: white !important;
            transform: translateY(-2px);
        }

        .menu-naranja .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: white;
            border-radius: 2px;
        }

        /* Efecto scroll en el menú */
        .menu-naranja.scrolled {
            padding: 10px 0;
            background: linear-gradient(135deg, var(--naranja-oscuro) 0%, #CC5500 100%);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        /* Toggler button para modo móvil */
        .menu-naranja .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.5);
        }

        .menu-naranja .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.9%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Footer */
        .footer-custom {
            background: linear-gradient(135deg, #391e0a 0%, #99583a 100%); /* Canela oscuro */
            color: #F5DEB3; /* Color trigo claro para contraste */
            padding: 60px 0 30px;
            margin-top: 80px;
        }

        .footer-title {
            color: #FFD700; /* Dorado */
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--naranja-principal);
            border-radius: 2px;
        }

        .footer-content {
            font-size: 1rem;
            line-height: 1.6;
        }

        .contact-icons {
            margin-top: 20px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .contact-item i {
            color: var(--naranja-principal);
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }

        .contact-info {
            margin-top: 10px;
        }

        .info-item {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            align-items: flex-start;
        }

        .info-item i {
            color: var(--naranja-principal);
            font-size: 1.3rem;
            margin-top: 3px;
            width: 24px;
            text-align: center;
        }

        .info-item strong {
            color: #FFD700;
            display: block;
            margin-bottom: 5px;
        }

        .info-item p {
            margin: 0;
            color: #F5DEB3;
        }

        /* Sección Lema */
        .lema-container {
            text-align: center;
            padding: 30px 20px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            border: 1px solid rgba(255, 215, 0, 0.2);
        }

        .lema-icon {
            font-size: 3rem;
            color: #FFD700;
            margin-bottom: 20px;
        }

        .lema-title {
            color: #FFFFFF;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .lema-subtitle {
            color: var(--naranja-principal);
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .lema-text {
            font-size: 1.1rem;
            font-style: italic;
            color: #F5DEB3;
            margin-bottom: 25px;
            line-height: 1.5;
            padding: 0 10px;
        }

        .lema-signature {
            border-top: 1px solid rgba(255, 215, 0, 0.3);
            padding-top: 20px;
            margin-top: 20px;
        }

        .lema-signature p {
            margin: 5px 0;
            color: #FFFFFF;
            font-weight: 500;
        }

        .candidatura {
            color: var(--naranja-principal) !important;
            font-weight: 600 !important;
        }

        .partido {
            color: #FFD700 !important;
            font-size: 0.9rem;
        }

        /* Línea divisoria */
        .footer-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.3), transparent);
            margin: 40px 0 30px;
        }

        /* Footer inferior */
        .footer-bottom {
            padding-top: 20px;
        }

        .copyright {
            color: rgba(162, 152, 134, 0.7);
            font-size: 0.9rem;
        }

        .footer-social {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }

        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 215, 0, 0.1);
            color: #F5DEB3;
            border-radius: 50%;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 215, 0, 0.2);
        }

        .social-icon:hover {
            background-color: var(--naranja-principal);
            color: #FFFFFF;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .footer-custom {
                padding: 40px 0 20px;
                text-align: center;
            }
            
            .footer-title::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .contact-item, .info-item {
                justify-content: center;
                text-align: left;
            }
            
            .lema-container {
                padding: 20px 15px;
            }
            
            .lema-subtitle {
                font-size: 2rem;
            }
            
            .footer-social {
                justify-content: center;
                margin-top: 20px;
            }
            
            .copyright {
                text-align: center;
                margin-bottom: 15px;
            }
        }

        @media (max-width: 480px) {
            .footer-title {
                font-size: 1.3rem;
            }
            
            .lema-title {
                font-size: 1.5rem;
            }
            
            .lema-subtitle {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Menú Superior -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top menu-naranja">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">EL GORDITO VIDAURE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active fw-medium" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="#nosotros">Nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="#actividades">Actividades</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

   <!-- Sección 1: Encabezado y Banner -->
    <section class="seccion-encabezado" id="seccion-1">
        <!-- Imagen de fondo como banner -->
        <div class="banner-img-container">
            <img src="{{asset('img/banner_desktop.png')}}"" alt="Banner El Grodito Vidaure" class="banner-img">
            <div class="banner-overlay"></div>
        </div>
        
        <div class="container contenido-banner">
            <div class="badge-container">
                <div class="badge">¡Súmate! 💪🟡</div>
                {{-- <div class="badge">Certificado</div>
                <div class="badge">Gratuito</div> --}}
            </div>
            
            <div class="titulo-principal">
                <h1>Bienvenido al Programa de Formación Política</h1>
                <h2>de El Grodito Vidaure</h2>
            </div>
            
            <div class="descripcion">
                Iniciativa educativa promovida por <strong>El Grodito Vidaure</strong>, candidato a diputado por el Partido Fuerza Popular, con el objetivo de empoderar a los peruanos con los conocimientos necesarios para participar activamente en la construcción de un Perú más justo y próspero.
            </div>
            <div class="video-container">
                <a href="https://web.facebook.com/Belen2022" target="_blank" class="btn-video" >
                    <i class="fas fa-play-circle"></i> Ver video
                </a>
            </div>
            
            <div class="logo-acceso">
                <h3>FORMACIÓN POLÍTICA</h3>
            </div>
            
            <div class="acceso-container">
                <button class="btn-acceso btn-registro" id="btnRegistro">Registro</button>
                <button class="btn-acceso" id="btnIngresar">Ingresar</button>
            </div>
        </div>
    </section>


    

    <!-- Sección 2: Programas -->
    <section class="seccion-programas" id="seccion-2">
        <div class="container">
            <div class="titulo-seccion">
                <h2>Nuestros programas</h2>
            </div>
            
            <div class="subtitulo-seccion">
                Accede a cursos gratuitos y certifícate al completar cada programa.
            </div>
            
            <div class="separador"></div>
            
            <!-- Programa Destacado -->
            <div class="programa-destacado">
                <div class="etiqueta-nuevo">Nuevo Programa</div>
                <h3>GORDITO VIDAURRE CONSIDERA QUE TIENE TODA LA ACEPTACIÓN PARA SER ELEGIDO DIPUTADO EN LORETO</h3>
                <div class="fecha-programa">Enero 2026</div>
                <div class="descripcion-programa">
                    <p>En el tablero político rumbo al 2026 el Gordito Vidaurre considera que tiene toda la aceptación para ser elegido diputado por Loreto. Su candidatura por Loreto reúne factores que hoy pesan más que los discursos, pues tiene un partido, experiencia y calle.
                    Vidaurre va con Fuerza Popular, una organización política que históricamente siempre ha puesto escaños en Loreto. No es un experimento ni una aventura improvisada. Es una maquinaria electoral conocida en la región y que sabe cómo trabajar procesos electorales con resultados.
                    Pero el partido no camina solo. Vidaurre ya demostró que da la talla. Su gestión en Belén lo puso a prueba en uno de los distritos más complejos de la región. Ahí no bastan promesas: se necesita carácter, gestión y cercanía con la gente. Y eso es precisamente lo que ha construido: un perfil popular, directo y con resultados visibles, incluso con recursos limitados.
                    </p>
                    <p>En campaña, Vidaurre prioriza el contacto directo con la población, recorre barrios y comunidades, y consolida una presencia constante en el territorio, un factor clave que hoy se traduce en respaldo ciudadano.
                    En la cédula electoral será fácil identificarlo: Vidaurre es el K3.
                    </p>
                </div>
                <button class="btn-ver-programas" id="btnVerMasProgramas">
                    <i class="fas fa-plus"></i> Ver más programas
                </button>
            </div>
            
            <!-- Programas OCULTOS (se mostrarán al hacer clic) -->
            <div class="programas-ocultos" id="programasOcultos">
                <div class="programa-card">
                    <div class="programa-img-container">
                        <img src="{{ asset('img/programa_visible1.png') }}" alt="Programa 5" class="programa-img">
                    </div>
                    <h4>Liderazgo Comunitario</h4>
                    <button class="btn-ir-programa" data-programa="liderazgo">
                        Ir al programa <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
                
                <div class="programa-card">
                    <div class="programa-img-container">
                        <img src="{{ asset('img/programa_visible2.png') }}" alt="Programa 6" class="programa-img">
                    </div>
                    <h4>Transparencia en la Gestión Pública</h4>
                    <button class="btn-ir-programa" data-programa="transparencia">
                        Ir al programa <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>





            <!-- Lista de Programas -->
            <div class="programas-lista">
                <div class="programa-card">
                    <div class="programa-img-container">
                        <img src="{{ asset('img/vidaure1.png') }}" alt="Gestores Naranjas" class="programa-img">
                    </div>
                    <h4>VIDAURA: POR UN PAÍS MÁS JUSTO DIGNO DONDE VIVIR</h4>
                    <button class="btn-ir-programa" data-programa="gestores">
                        Ir al programa <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
                
                <div class="programa-card">
                    <div class="programa-img-container">
                        <img src="{{ asset('img/vidaure2.png') }}" alt="Emprendedores Naranjas" class="programa-img">
                    </div>
                    <h4>ELOCUENCIA DEL VIDAURE MOTIVA A LOS JÓVENES</h4>
                    <button class="btn-ir-programa" data-programa="emprendedores">
                        Ir al programa <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
                
                <div class="programa-card">
                    <div class="programa-img-container">
                        <img src="{{ asset('img/vidaure3.png') }}" alt="La obra de Alberto Fujimori" class="programa-img">
                    </div>
                    <h4>VIDAURE PARTICIPA EN OBRAS, COLABORANDO CON LA POBLACIÓN</h4>
                    <button class="btn-ir-programa" data-programa="obra-fujimori">
                        Ir al programa <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
                
                <div class="programa-card">
                    <div class="programa-img-container">
                        <img src="{{ asset('img/vidaure4.png') }}" alt="La vida de Alberto Fujimori" class="programa-img">
                    </div>
                    <h4>VIDAURRE RECORRE SANTA CLARA Y REFUERZA SU CONFIANZA CON LA GENTE</h4>
                    <button class="btn-ir-programa" data-programa="vida-fujimori">
                        Ir al programa <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Footer -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row">
                <!-- Sección 1: Datos de contacto -->
                <div class="col-md-4 mb-4">
                    <h4 class="footer-title">Contacto Directo</h4>
                    <div class="footer-content">
                        <p>Estamos para atender tus consultas y propuestas. Tu voz es importante para construir un Loreto mejor.</p>
                        <div class="contact-icons">
                            <div class="contact-item">
                                <i class="fas fa-clock"></i>
                                <span>Atención: Lunes a Viernes 9am - 6pm</span>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-comments"></i>
                                <span>Consultas y sugerencias siempre abiertas</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sección 2: Información de contacto -->
                <div class="col-md-4 mb-4">
                    <h4 class="footer-title">Información de Contacto</h4>
                    <div class="footer-content">
                        <div class="contact-info">
                            <div class="info-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Dirección:</strong>
                                    <p>Riomar A3, Belén, Iquitos - Loreto</p>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Teléfono:</strong>
                                    <p>(065) 123-4567</p>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong>Correo:</strong>
                                    <p>contacto@gorditovidaurre.com</p>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fab fa-facebook"></i>
                                <div>
                                    <strong>Facebook:</strong>
                                    <p><a href="https://web.facebook.com/Belen2022" target="_blank">/GorditoVidaurreOficial</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sección 3: Lema -->
                <div class="col-md-4 mb-4">
                    <div class="lema-container">
                        <div class="lema-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h3 class="lema-title">El Gordito Vidaurre</h3>
                        <h2 class="lema-subtitle">Diputado 2026</h2>
                        <p class="lema-text">"Trabajando hombro a hombro por un Loreto más justo, próspero y con oportunidades para todos."</p>
                        <div class="lema-signature">
                            <p>— Gordito Vidaurre</p>
                            <p class="candidatura">Candidato a Diputado por Loreto</p>
                            <p class="partido">Partido Fuerza Popular</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Línea divisoria -->
            <div class="footer-divider"></div>
            
            <!-- Copyright -->
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-6">
                        <p class="copyright">© 2024 El Gordito Vidaurre. Todos los derechos reservados.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div class="footer-social">
                            <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery y Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Sección 1
            $('#btnVerVideo').click(function() {
                alert('Funcionalidad de video - Se implementará con un modal o reproductor');
                // Aquí puedes agregar la funcionalidad para mostrar un modal con el video
            });
            
            $('#btnRegistro').click(function() {
                alert('Redirigiendo al formulario de registro');
                // window.location.href = '/registro';
            });
            
            $('#btnIngresar').click(function() {
                alert('Redirigiendo al inicio de sesión');
                // window.location.href = '/login';
            });
            
            // Efecto hover en botones de acceso
            $('.btn-acceso').hover(
                function() {
                    $(this).css('transform', 'translateY(-2px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );
            
            // Versión con animación jQuery
            $('#btnVerMasProgramas').click(function() {
                const $btn = $(this);
                const $programasOcultos = $('#programasOcultos');
                
                if ($programasOcultos.is(':visible')) {
                    // Ocultar con slideUp
                    $programasOcultos.slideUp(500, function() {
                        $btn.html('<i class="fas fa-plus"></i> Ver más programas');
                        $btn.removeClass('girar');
                    });
                } else {
                    // Mostrar con slideDown
                    $programasOcultos.slideDown(500, function() {
                        $btn.html('<i class="fas fa-minus"></i> Ver menos programas');
                        $btn.addClass('girar');
                    });
                }
            });
            
            // Botones "Ir al programa"
            $('.btn-ir-programa').click(function() {
                const programa = $(this).data('programa');
                const nombres = {
                    'gestores': 'Gestores Naranjas',
                    'emprendedores': 'Emprendedores Naranjas',
                    'obra-fujimori': 'La obra de Alberto Fujimori',
                    'vida-fujimori': 'La vida de Alberto Fujimori'
                };
                
                alert(`Redirigiendo al programa: ${nombres[programa]}`);
                // window.location.href = `/programas/${programa}`;
            });
            
            // Efecto hover en tarjetas de programas
            $('.programa-card').hover(
                function() {
                    $(this).find('.btn-ir-programa').css({
                        'background-color': 'var(--naranja-principal)',
                        'color': 'var(--blanco)'
                    });
                },
                function() {
                    $(this).find('.btn-ir-programa').css({
                        'background-color': 'transparent',
                        'color': 'var(--naranja-principal)'
                    });
                }
            );
        });

        $(window).scroll(function() {
            if ($(window).scrollTop() > 50) {
                $('.menu-naranja').addClass('scrolled');
            } else {
                $('.menu-naranja').removeClass('scrolled');
            }
        });

        // Smooth scroll para enlaces del menú
        $('.navbar-nav a').on('click', function(e) {
            if (this.hash !== '') {
                e.preventDefault();
                const hash = this.hash;
                $('html, body').animate({
                    scrollTop: $(hash).offset().top - 70
                }, 800);
                
                // Actualizar clase activa
                $('.nav-link').removeClass('active');
                $(this).addClass('active');
            }
        });
    </script>
</body>
</html>     