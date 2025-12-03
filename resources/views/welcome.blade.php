<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    
        <title>{{ config('app.name', 'Laravel') }}</title>
        
        <!-- Tu CSS personalizado directamente -->
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        
        <!-- Fonts (si los necesitas) -->
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">

        <x-header />
        <section id="inicio" class="hero">
            <div class="container">
                <h2>Casi Un Siglo de Energía: Ingeniería Eléctrica Zacatecana.</h2> 
                <p>Liderando la construcción y rehabilitación de redes eléctricas, transformando la infraestructura de México.</p>
                <a href="#contacto" class="btn-primary">¡Solicite su cotización!</a>
            </div>
        </section>

        <section id="servicios" class="section-white">
            <div class="container">
                <h3>Soluciones de Alta Confiabilidad en Infraestructura Eléctrica</h3>
                <div class="services-grid">
                    <div class="service-card">
                        <h4>Tendido y Transmisión</h4> 
                        <p>Diseño e instalación de líneas de transmisión de Alta y Extra Alta Tensión, cumpliendo normas CFE.</p>
                    </div>
                    <div class="service-card">
                        <h4>Subestaciones y Distribución</h4>
                        <p>Construcción integral de Subestaciones eléctricas, desde la obra civil hasta la energización.</p>
                    </div>
                    <div class="service-card">
                        <h4>Rehabilitación de Redes</h4>
                        <p>Modernización de sistemas obsoletos, refuerzo estructural y extensión de vida útil de redes antiguas.</p>
                    </div>
                    <div class="service-card">
                        <h4>Obra Civil Especializada</h4>
                        <p>Cimentación de torres, bases para transformadores y construcción de cuartos de control blindados.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Trabajos realizados:
        Pequeña Galerias-->
        <section id="proyectos" class="section-gray">
            <div class="container">
                <h3>Portafolio: Proyectos Emblemáticos en Zacatecas y México</h3>
                <div class="portafolio-grid">
                    
                    <div class="project-item item-large">
                        <img src="Interconexion.jpg" alt="Tendido de línea de alta tensión">
                        <div class="overlay"><h4>Interconexión Central Zacatecas</h4></div>
                    </div>
                    <div class="project-item">
                        <img src="Subestacion.webp" alt="Construcción de subestación">
                        <div class="overlay"><h4>Subestación Industrial "Minera"</h4></div>
                    </div>
                    <div class="project-item">
                        <img src="Rehabilitacion.jpg" alt="Rehabilitación de red urbana">
                        <div class="overlay"><h4>Rehabilitación de Redes Urbanas</h4></div>
                    </div>
                    
                </div>
                <a href="#" class="btn-secondary">Ver Galería Completa de Obras</a>
            </div>
        </section>

        <!-- Acerca de la empresa (Ver si puede juntarse "Proyectos")-->
        <section id="nosotros" class="section-white">
            <div class="container">
                <h3>CobreZac: Pioneros en infraestructura electrica Zacatecana</h3>
                <div class="mvv-grid">
                    <div class="mvv-item">
                        <h4><span class="icon"></span> Legado </h4>
                        <p>Con raíces profundas en Zacatecas, hemos crecido junto a las necesidades energéticas de la región.</p>
                    </div>
                    <div class="mvv-item">
                        <h4><span class="icon"></span> Experiencia Comprobada</h4>
                        <p>Nuestra experiencia cercana al centenario es la mayor garantía de calidad y cumplimiento técnico en cada proyecto.</p>
                    </div>
                    <div class="mvv-item">
                        <h4><span class="icon"></span> Certificaciones</h4>
                        <p>Empresa certificada bajo estándares de calidad ISO y autorizada para trabajar con redes de Alta Tensión a nivel nacional.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Referente -->
        <x-form />

    </body>

    <x-footer />


</html>
