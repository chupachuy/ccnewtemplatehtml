<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Comunicación Científica</title>
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&family=PT+Serif:ital,wght@0,400;0,700;1,400&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="fontawesome-pro-6/fontawesome6/pro/css/all.css">
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <!-- Main Style -->
    <?php $cssVersion = filemtime('style.css'); ?>
    <link rel="stylesheet" href="style.css?v=<?php echo $cssVersion; ?>">
</head>

<body>
    <header class="site-header shadow-sm bg-white">
        <div class="container-fluid px-4 py-2">
            <div class="row align-items-center justify-content-between">
                <!-- LOGOTIPO -->
                <div class="col-auto main-logo pe-md-4">
                    <a href="index.php" class="logo-link">
                        <img src="images/logo.svg" alt="Logotipo Comunicación Científica" width="120">
                    </a>
                </div>

                <!-- BOTÓN HAMBURGUESA (Solo móvil) -->
                <div class="col-auto d-md-none">
                    <button class="btn border-0 p-1 text-dark fs-3 mobile-menu-btn" id="mobileMenuBtn">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>

                <!-- CONTENIDO HEADER -->
                <div class="col-12 col-md header-col-content" id="headerContent">
                    <!-- Fila Superior: Utilidades (Iconos e Ingreso) -->
                    <div class="top-utility-bar d-flex justify-content-end align-items-center pb-2 mb-2 border-bottom">
                        <div class="icons-share d-flex gap-navbar align-items-center me-4">
                            <a href="#" title="Tamaño de texto"><i class="fa-light fa-lg fa-text-size"></i></a>
                            <a href="#" title="Modo oscuro"><i class="fa-light fa-lg fa-moon-stars"></i></a>
                            <a href="#" title="WhatsApp"><i class="fa-brands fa-lg fa-whatsapp"></i></a>
                            <a href="#" title="Inicio"><i class="fa-light fa-lg fa-house"></i></a>
                            <a href="#" title="Contacto"><i class="fa-light fa-lg fa-envelope"></i></a>
                            <a href="#" title="Compartir"><i class="fa-light fa-lg fa-share-nodes"></i></a>
                        </div>
                        <button class="btn btn-login rounded-pill">Ingreso / Registro</button>
                    </div>

                    <!-- Fila Principal: Buscador y Menú -->
                    <div class="search-principalmenu">
                        <!-- Buscador Minimalista Centrado -->
                        <div class="search-box mx-auto w-100 mb-2">
                            <form action="" class="search-form">
                                <div class="input-group input-group-lg search-container-clean shadow-sm">
                                    <input class="form-control search-input bg-transparent border-0" type="text"
                                        placeholder="BUSCAR (título, disciplina, autor)" aria-label="Buscar">
                                    <button class="btn btn-search px-4 bg-transparent border-0" type="submit">
                                        <i class="fa-regular fa-magnifying-glass fs-5 text-muted"></i>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Menú Navegación Centrado -->
                        <nav class="menu w-100">
                            <ul class="main-menu d-flex flex-wrap justify-content-end list-unstyled m-0 p-0 gap-3">
                                <li><a href="#">Open Access</a></li>
                                <li><a href="#">Eventos</a></li>
                                <li><a href="#">Nosotros</a></li>
                                <li><a href="#">Blog</a></li>
                                <li><a href="#">Servicios</a></li>
                                <li><a href="#">Contacto</a></li>
                                <li><a href="#">Transparencia editorial</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Script Menu Responsivo -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const headerContent = document.getElementById('headerContent');
        const icon = mobileBtn.querySelector('i');

        if (mobileBtn && headerContent) {
            mobileBtn.addEventListener('click', function() {
                headerContent.classList.toggle('active');
                if (headerContent.classList.contains('active')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-xmark');
                } else {
                    icon.classList.remove('fa-xmark');
                    icon.classList.add('fa-bars');
                }
            });
        }
    });
    </script>

    <!-- Tabs fallback -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function(tabBtn) {
            tabBtn.addEventListener('click', function(e) {
                e.preventDefault();
                var targetId = this.getAttribute('data-bs-target');
                var tabPane = document.querySelector(targetId);
                var parent = this.closest('.nav-tabs');
                if (parent) {
                    parent.querySelectorAll('.nav-link').forEach(function(link) {
                        link.classList.remove('active');
                    });
                }
                this.classList.add('active');
                if (tabPane) {
                    document.querySelectorAll('.tab-pane').forEach(function(pane) {
                        pane.classList.remove('show', 'active');
                    });
                    tabPane.classList.add('show', 'active');
                }
            });
        });
    });
    </script>